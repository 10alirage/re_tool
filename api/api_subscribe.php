<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if (! file_exists('../admin/php_files/config.php')) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "success" => false, "message" => "Invalid request method"]);
    exit;
}

$uid       = isset($_POST['user_id']) ? intval($_POST['user_id']) : 0;
$raw_phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';

if ($uid <= 0) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Invalid User ID"]);
    exit;
}

if (empty($raw_phone)) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Fadlan geli nambarkaaga EVC Plus."]);
    exit;
}

// Clean non-digit characters
$phone = preg_replace('/[^0-9]/', '', $raw_phone);

// Format 9-digit or 10-digit numbers into standard 12-digit 252XXXXXXXXX format for WaafiPay
if (strlen($phone) == 9 && in_array(substr($phone, 0, 1), ['6', '7'])) {
    $phone = '252' . $phone;
} elseif (strlen($phone) == 10 && in_array(substr($phone, 0, 2), ['06', '07'])) {
    $phone = '252' . substr($phone, 1);
} elseif (strlen($phone) == 9) {
    $phone = '252' . $phone;
}

if (strlen($phone) != 12 || substr($phone, 0, 3) !== '252') {
    echo json_encode([
        "status"  => "error",
        "success" => false,
        "message" => "Nambarka EVC Plus waa qalad (" . htmlspecialchars($raw_phone) . "). Fadlan geli nambar sax ah e.g. 615XXXXXX ama 252615XXXXXX."
    ]);
    exit;
}

// -------------------------------------------------------------
// WAAFIPAY CURL JSON PAYLOAD (ANNUAL SUBSCRIPTION - TEST 0.01)
// -------------------------------------------------------------

$url       = "https://api.waafipay.net/asm";
$requestId = time() . rand(100, 999);

$payload = [
    "schemaVersion" => "1.0",
    "requestId"     => (string)$requestId,
    "timestamp"     => date("Y-m-d H:i:s"),
    "channelName"   => "WEB",
    "serviceName"   => "API_PURCHASE",
    "serviceParams" => [
        "merchantUid"     => "M0910291",
        "apiUserId"       => "1000416",
        "apiKey"          => "API-675418888AHX",
        "paymentMethod"   => "mwallet_account",
        "payerInfo"       => [
            "accountNo"   => $phone,
        ],
        "transactionInfo" => [
            "referenceId" => "SUB-REF-" . $requestId,
            "invoiceId"   => "INV-" . rand(10000, 99999),
            "amount"      => 0.01, // Test / Sandbox charge
            "currency"    => "USD",
            "description" => "Annual Subscription Test",
        ],
    ],
];

// Send cURL POST
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
curl_setopt($ch, CURLOPT_TIMEOUT, 35); // Allow 35s for USSD mobile prompt & PIN entry
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response   = curl_exec($ch);
$curl_error = curl_error($ch);
curl_close($ch);

$response_data = json_decode($response);
$is_success    = false;
$txn_id        = '';
$error_msg     = '';

if (!empty($response_data)) {
    $respCode = isset($response_data->responseCode) ? (string)$response_data->responseCode : '';
    $respMsg  = isset($response_data->responseMsg) ? strtoupper(trim((string)$response_data->responseMsg)) : '';
    $errCode  = isset($response_data->errorCode) ? (string)$response_data->errorCode : '';
    $status   = isset($response_data->status) ? strtoupper(trim((string)$response_data->status)) : '';
    $pState   = (isset($response_data->params) && isset($response_data->params->state)) ? strtoupper(trim((string)$response_data->params->state)) : '';

    if (
        in_array($respCode, ['200', '2000', '2001', '0'], true) ||
        in_array($respMsg, ['SUCCESS', 'APPROVED', 'RTA', 'COMPLETED', 'PROCESSED', 'OK'], true) ||
        in_array($status, ['SUCCESS', 'COMPLETED', 'APPROVED'], true) ||
        in_array($pState, ['APPROVED', 'SUCCESS', 'COMPLETED'], true) ||
        ($errCode === '0' && ($respCode === '200' || !empty($respMsg)))
    ) {
        $is_success = true;

        if (isset($response_data->params->transactionId) && !empty($response_data->params->transactionId)) {
            $txn_id = (string)$response_data->params->transactionId;
        } elseif (isset($response_data->params->issuerTransactionId) && !empty($response_data->params->issuerTransactionId)) {
            $txn_id = (string)$response_data->params->issuerTransactionId;
        } elseif (isset($response_data->transactionId) && !empty($response_data->transactionId)) {
            $txn_id = (string)$response_data->transactionId;
        } else {
            $txn_id = 'SUB-WAAFI-' . time() . rand(100, 999);
        }
    } else {
        $error_msg = !empty($respMsg) ? $respMsg : ("Transaction code: " . $respCode);
    }
} else {
    if (!empty($curl_error)) {
        $error_msg = "Connection Error: " . $curl_error;
    } else {
        $error_msg = "WaafiPay API ma soo celin xog sax ah.";
    }
}

// -------------------------------------------------------------
// SAVE / UPDATE SUBSCRIPTION RECORD ON STRICT SUCCESS
// -------------------------------------------------------------

if ($is_success) {
    $start_date  = date('Y-m-d H:i:s');
    $expiry_date = date('Y-m-d H:i:s', strtotime('+1 year'));

    // Check if user already has a subscription record
    $existing = $DB->single("SELECT sub_id FROM tbl_subscriptions WHERE user_id = :uid LIMIT 1", ['uid' => $uid]);

    if (!empty($existing)) {
        $DB->query(
            "UPDATE tbl_subscriptions 
             SET phone = :phone, 
                 txn_id = :txn, 
                 amount = 2.00, 
                 payment_method = 'EVC Plus', 
                 start_date = :sdate, 
                 expiry_date = :edate, 
                 status = 'active' 
             WHERE user_id = :uid",
            [
                'phone' => $phone,
                'txn'   => $txn_id,
                'sdate' => $start_date,
                'edate' => $expiry_date,
                'uid'   => $uid,
            ]
        );
    } else {
        $DB->query(
            "INSERT INTO tbl_subscriptions (user_id, phone, txn_id, amount, payment_method, start_date, expiry_date, status)
             VALUES (:uid, :phone, :txn, 2.00, 'EVC Plus', :sdate, :edate, 'active')",
            [
                'uid'   => $uid,
                'phone' => $phone,
                'txn'   => $txn_id,
                'sdate' => $start_date,
                'edate' => $expiry_date,
            ]
        );
    }

    // Record in tbl_payments
    $DB->query(
        "INSERT INTO tbl_payments (post_id, txn_id, payment_gross, payment_status, date)
         VALUES (0, :txn, 2.00, 'subscription', NOW())",
        [
            'txn' => $txn_id,
        ]
    );

    echo json_encode([
        "status"      => "success",
        "success"     => true,
        "message"     => "Rukumashadaada sanadlaha ah waa la shaqaysiiyay! Waad ku mahadsan tahay.",
        "txn_id"      => $txn_id,
        "expiry_date" => $expiry_date
    ]);

} else {
    $user_error = "Lacag-bixinta waa la diaday ama ma guuleysan.";
    if (!empty($curl_error) && (stripos($curl_error, 'timeout') !== false || stripos($curl_error, 'timed out') !== false)) {
        $user_error = "Waqtigii USSD-ga waa ka dhacay (Timeout). Fadlan taleefankaaga ag dhawro oo markale isku day.";
    } elseif (!empty($error_msg)) {
        $user_error .= " (" . $error_msg . ")";
    }
    echo json_encode([
        "status"  => "error",
        "success" => false,
        "message" => "Lacag Bixintu Kuma Guuleysan (EVC Plus Error): " . $user_error
    ]);
}
