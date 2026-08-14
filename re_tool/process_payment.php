<?php
if (! session_id()) {session_start();}

include 'admin/php_files/config.php';

// Celin haddii si toos ah loo soo boro faylkan iyadoon foomka la soo buuxin
if (! isset($_POST['pay_now']) && ! isset($_POST['phone'])) {
    $_SESSION['payment_error'] = "Direct access not allowed. Please submit the payment form.";
    header('Location: myads.php');
    exit;
}

$phone      = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$price      = isset($_POST['price']) ? floatval($_POST['price']) : 0;
$post_id    = isset($_POST['post_id']) ? intval($_POST['post_id']) : 0;
$package_id = isset($_POST['package_id']) ? intval($_POST['package_id']) : 0;

// Hubi in xogta muhiimka ah ay dhalatay
if (empty($phone) || $post_id <= 0) {
    $_SESSION['payment_error'] = "Invalid payment data. Please specify a valid phone number and post ID.";
    header('Location: packages.php?aid=' . $post_id);
    exit;
}

// Soo qaad mudada (duration) uu package-kan leeyahay
$package = $DB->query("SELECT duration, price FROM tbl_package WHERE id = :id", ['id' => $package_id]);

if (empty($package)) {
    // If package not found, default to first available package or default duration
    $first_pkg = $DB->query("SELECT id, duration, price FROM tbl_package WHERE status = '1' LIMIT 1");
    if (! empty($first_pkg)) {
        $package_id = intval($first_pkg[0]['id']);
        $duration   = intval($first_pkg[0]['duration']);
        if ($price <= 0) {
            $price = floatval($first_pkg[0]['price']);
        }
    } else {
        $duration = 30; // fallback duration in days
    }
} else {
    $duration = intval($package[0]['duration']);
    if ($price <= 0) {
        $price = floatval($package[0]['price']);
    }
}

$start_date = date('Y-m-d');
$end_date   = date('Y-m-d', strtotime('+' . $duration . ' days'));

// -------------------------------------------------------------
// INTEGRATION-KA WAAFIPAY (EVC PLUS)
// -------------------------------------------------------------

$url       = "https://api.waafipay.net/asm";
$requestId = time();

// Diyaarinta xogta loo dirayo WaafiPay API
$payload = [
    "schemaVersion" => "1.0",
    "requestId"     => $requestId,
    "timestamp"     => date("Y-m-d H:i:s"),
    "channelName"   => "WEB",
    "serviceName"   => "API_PURCHASE",
    "serviceParams" => [
        "merchantUid"     => "M0910291",
        "apiUserId"       => "1000416",
        "apiKey"          => "API-675418888AHX",
        "paymentMethod"   => "mwallet_account",
        "merchantNo"      => "252617655355",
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

// Ku dirista cURL POST oo wata timeouts & SSL verifypeer handling
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
curl_setopt($ch, CURLOPT_TIMEOUT, 12);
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

// -------------------------------------------------------------
// HUBINTA JAWABTA SERVER-KA IYO KAYDINTA
// -------------------------------------------------------------

if ($is_success) {

    // 1. Ogolaan xayaysiiska (Approve the post)
    $DB->query("UPDATE ads SET approve = '1' WHERE aid = :id", ['id' => $post_id]);

    // 2. Ka dhig Featured Ad nidaamka dhexdiisa
    $existing = $DB->query("SELECT id FROM tbl_featured_ads WHERE post = :pid", ['pid' => $post_id]);

    if (! empty($existing)) {
        // Haddii uu horay ugu jiray, u kordhi taariikhda oo kaliya
        $DB->query("UPDATE tbl_featured_ads SET from_date = :from, to_date = :to WHERE post = :pid", [
            'from' => $start_date,
            'to'   => $end_date,
            'pid'  => $post_id,
        ]);
    } else {
        // Haddii uu ku cusub yahay, u geli saf cusub (New row)
        $DB->query("INSERT INTO tbl_featured_ads (post, from_date, to_date) VALUES (:pid, :from, :to)", [
            'pid'  => $post_id,
            'from' => $start_date,
            'to'   => $end_date,
        ]);
    }

    // 3. Ku kaydi xogta rasmiga ah ee lacagta miiska 'tbl_payments'
    $DB->query("INSERT INTO tbl_payments (post_id, txn_id, payment_gross, payment_status, date)
                VALUES (:pid, :txn, :amount, 'credit', NOW())", [
        'pid'    => $post_id,
        'txn'    => $txn_id,
        'amount' => $price,
    ]);

    // 4. Kaga bax fariin guul ah oo u rrar 'myads.php'
    $_SESSION['payment_success'] = "Payment successful via EVC Plus! Ad ID #" . $post_id . " is now promoted as Featured until " . date('d M, Y', strtotime($end_date)) . ". Transaction ID: " . $txn_id;
    header('Location: myads.php');
    exit;

} else {
    // Haddii lacag bixintu fashilanto
    $user_error = !empty($error_msg) ? $error_msg : "Lacag-bixinta waa la diaday ama ma guuleysan.";
    if (!empty($curl_error) && (stripos($curl_error, 'timeout') !== false || stripos($curl_error, 'timed out') !== false)) {
        $user_error = "Waqtigii USSD-ga waa ka dhacay (Timeout). Fadlan taleefankaaga ag dhawro oo markale isku day.";
    }
    $_SESSION['payment_error'] = "EVC Plus Error: " . $user_error;
    header('Location: packages.php?aid=' . $post_id);
    exit;
}

