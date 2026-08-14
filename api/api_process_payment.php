<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

if (!file_exists('../admin/php_files/config.php')) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Config missing"]);
    exit;
}

include '../admin/php_files/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => "error", "success" => false, "message" => "Invalid request method"]);
    exit;
}

$post_id    = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
$package_id = isset($_POST['package_id']) ? intval($_POST['package_id']) : 0;
$raw_phone  = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$price_in   = isset($_POST['price']) ? floatval($_POST['price']) : 0;

if ($post_id <= 0) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Invalid or missing Post ID."]);
    exit;
}

if (empty($raw_phone)) {
    echo json_encode(["status" => "error", "success" => false, "message" => "Fadlan geli nambarkaaga EVC Plus."]);
    exit;
}

// Clean phone number
$phone = preg_replace('/[^0-9]/', '', $raw_phone);

// Format 9-digit or 10-digit numbers into standard 12-digit 252XXXXXXXXX format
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

// Fetch package details
$package = $DB->query("SELECT duration, price FROM tbl_package WHERE id = :id", ['id' => $package_id]);

if (empty($package)) {
    $first_pkg = $DB->query("SELECT id, duration, price FROM tbl_package WHERE status = '1' ORDER BY id ASC LIMIT 1");
    if (!empty($first_pkg)) {
        $package_id = intval($first_pkg[0]['id']);
        $duration   = intval($first_pkg[0]['duration']);
        $price      = ($price_in > 0) ? $price_in : floatval($first_pkg[0]['price']);
    } else {
        $duration = 30;
        $price    = ($price_in > 0) ? $price_in : 10.0;
    }
} else {
    $duration = intval($package[0]['duration']);
    $price    = ($price_in > 0) ? $price_in : floatval($package[0]['price']);
}

$start_date = date('Y-m-d');
$end_date   = date('Y-m-d', strtotime('+' . $duration . ' days'));

// -------------------------------------------------------------
// WAAFIPAY (EVC PLUS) API CALL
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
        "merchantNo"      => "",
        "payerInfo"       => [
            "accountNo" => $phone,
        ],
        "transactionInfo" => [
            "referenceId" => "REF-" . $requestId,
            "invoiceId"   => "INV-" . rand(1000, 9999),
            "amount"      => $price,
            "currency"    => "USD",
            "description" => "Promote Ad ID: " . $post_id,
        ],
    ],
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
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
    $status   = isset($response_data->status) ? strtoupper(trim((string)$response_data->status)) : '';
    $pState   = (isset($response_data->params) && isset($response_data->params->state)) ? strtoupper(trim((string)$response_data->params->state)) : '';
    $errCode  = isset($response_data->errorCode) ? (string)$response_data->errorCode : '';

    $is_failed = in_array($respMsg, ['FAIL', 'FAILED', 'DECLINED', 'CANCELLED', 'CANCELED', 'REJECTED', 'ERROR'], true) ||
                 in_array($status, ['FAIL', 'FAILED', 'DECLINED', 'CANCELLED', 'CANCELED', 'REJECTED', 'ERROR'], true) ||
                 in_array($pState, ['FAIL', 'FAILED', 'DECLINED', 'CANCELLED', 'CANCELED', 'REJECTED', 'ERROR'], true);

    if (
        !$is_failed && (
            in_array($respCode, ['200', '2000', '2001', '0'], true) ||
            in_array($respMsg, ['SUCCESS', 'APPROVED', 'RTA', 'COMPLETED', 'PROCESSED', 'OK'], true) ||
            in_array($status, ['SUCCESS', 'COMPLETED', 'APPROVED'], true) ||
            in_array($pState, ['APPROVED', 'SUCCESS', 'COMPLETED'], true) ||
            ($errCode === '0' && ($respCode === '200' || !empty($respMsg)))
        )
    ) {
        $is_success = true;
        if (isset($response_data->params->transactionId) && !empty($response_data->params->transactionId)) {
            $txn_id = (string)$response_data->params->transactionId;
        } elseif (isset($response_data->params->issuerTransactionId) && !empty($response_data->params->issuerTransactionId)) {
            $txn_id = (string)$response_data->params->issuerTransactionId;
        } elseif (isset($response_data->transactionId) && !empty($response_data->transactionId)) {
            $txn_id = (string)$response_data->transactionId;
        } else {
            $txn_id = 'EVC-' . strtoupper(bin2hex(random_bytes(4)));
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

if ($is_success) {
    // 1. Approve post in ads table
    $DB->query("UPDATE ads SET approve = '1' WHERE aid = :id", ['id' => $post_id]);

    // 2. Insert or update tbl_featured_ads
    $existing = $DB->query("SELECT id FROM tbl_featured_ads WHERE post = :pid", ['pid' => $post_id]);
    if (!empty($existing)) {
        $DB->query("UPDATE tbl_featured_ads SET from_date = :from, to_date = :to WHERE post = :pid", [
            'from' => $start_date,
            'to'   => $end_date,
            'pid'  => $post_id,
        ]);
    } else {
        $DB->query("INSERT INTO tbl_featured_ads (post, from_date, to_date) VALUES (:pid, :from, :to)", [
            'pid'  => $post_id,
            'from' => $start_date,
            'to'   => $end_date,
        ]);
    }

    // 3. Record in tbl_payments
    $DB->query("INSERT INTO tbl_payments (post_id, txn_id, payment_gross, payment_status, date)
                VALUES (:pid, :txn, :amount, 'credit', NOW())", [
        'pid'    => $post_id,
        'txn'    => $txn_id,
        'amount' => $price,
    ]);

    echo json_encode([
        "status"      => "success",
        "success"     => true,
        "message"     => "Lacag-bixinta EVC Plus waa lagu guuleystay! Xayeysiiska ID #$post_id waa la shaqaysiiyay (Featured) ilaa " . date('d M, Y', strtotime($end_date)),
        "txn_id"      => $txn_id,
        "to_date"     => $end_date
    ]);
} else {
    $user_error = !empty($error_msg) ? $error_msg : "Lacag-bixinta waa la diaday ama ma guuleysan.";
    if (!empty($curl_error) && (stripos($curl_error, 'timeout') !== false || stripos($curl_error, 'timed out') !== false)) {
        $user_error = "Waqtigii USSD-ga waa ka dhacay (Timeout). Fadlan taleefankaaga ag dhawro oo markale isku day.";
    }
    echo json_encode([
        "status"  => "error",
        "success" => false,
        "message" => "EVC Plus Error: " . $user_error
    ]);
}
