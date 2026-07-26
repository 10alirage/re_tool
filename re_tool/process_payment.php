<?php
if (! session_id()) {session_start();}

include 'admin/php_files/config.php';

// Celin haddii si toos ah loo soo boro faylkan iyadoon foomka la soo buuxin
if (! isset($_POST['pay_now'])) {
    header('Location: index.php');
    exit;
}

$phone      = trim($_POST['phone']);
$price      = floatval($_POST['price']);
$post_id    = intval($_POST['post_id']);
$package_id = intval($_POST['package_id']);

// Hubi in xogta muhiimka ah ay dhalatay
if (empty($phone) || $price <= 0 || $post_id <= 0) {
    header('Location: index.php');
    exit;
}

// Soo qaad mudada (duration) uu package-kan leeyahay
$package = $DB->query("SELECT duration FROM tbl_package WHERE id = :id", ['id' => $package_id]);

if (empty($package)) {
    header('Location: index.php');
    exit;
}

$duration   = intval($package[0]['duration']);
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
        "merchantNo"      => "252617655355", // <--- HALKAN KU DARR LAMBARKAAGA (Ku billow 25261)
        "payerInfo"       => [
            "accountNo" => $phone,
        ],
        "transactionInfo" => [
            "referenceId" => "REF-" . $requestId,
            "invoiceId"   => "INV-" . rand(1000, 9999),
            "amount"      => $price, // Qiimaha rasmiga ah ee package-ka
            "currency"    => "USD",
            "description" => "Promote Ad ID: " . $post_id,
        ],
    ],
];

// Ku dirista cURL POST
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);

$response = curl_exec($ch);
curl_close($ch);

$response_data = json_decode($response);

// -------------------------------------------------------------
// HUBINTA JAWABTA SERVER-KA WAAFIPAY
// -------------------------------------------------------------

if (isset($response_data->responseCode) && $response_data->responseCode == "200") {

    // Qaado nambarka risiidhka rasmiga ah ee WaafiPay ka soo laabtay
    $txn_id = $response_data->params->transactionId ?? 'EVC-' . strtoupper(bin2hex(random_bytes(4)));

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
    $_SESSION['payment_success'] = "Payment successful! Ad is now promoted. Transaction ID: " . $txn_id;
    header('Location: myads.php');
    exit;

} else {
    // Haddii lacag bixintu fashilanto (PIN khaldan, Cancel, ama lacag la'aan)
    $error_msg                 = isset($response_data->responseMsg) ? $response_data->responseMsg : "Payment failed or canceled.";
    $_SESSION['payment_error'] = "EVC Plus Error: " . $error_msg;
    header('Location: promote_ad.php?aid=' . $post_id);
    exit;
}
