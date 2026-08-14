<?php
header('Content-Type: application/json');

$host = 'localhost';
$db   = 'ads'; // <--- Magaca saxda ah ee database-kaaga ee phpMyAdmin
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email    = $_POST['email'] ?? '';
        $password = trim($_POST['password'] ?? '');

        if (empty($email) || empty($password)) {
            echo json_encode(["status" => "error", "success" => false, "message" => "Fadlan buuxi meelaha banaan"]);
            exit();
        }

        // Waxaan isticmaaleynaa md5($password) sababtoo ah database-kaaga sidaas ayuu ugu jiraa
        $hashedPassword = md5($password);

        $stmt = $pdo->prepare("SELECT id, uname, email, student_id, is_verified, status, profile_img FROM tbl_ui_login WHERE email = :email AND pass = :pass");
        $stmt->execute(['email' => $email, 'pass' => $hashedPassword]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Check status (1, '1', 'active', 'true')
            $rawStatus = isset($user['status']) ? (string)$user['status'] : '1';
            $isActive  = ($rawStatus === '1' || strtolower($rawStatus) === 'active' || strtolower($rawStatus) === 'true');

            // Check is_verified (1, '1', 'active', 'true')
            $rawVerified = isset($user['is_verified']) ? (string)$user['is_verified'] : '1';
            $isVerified  = ($rawVerified === '1' || strtolower($rawVerified) === 'active' || strtolower($rawVerified) === 'true');

            if (!$isActive) {
                echo json_encode([
                    "status"      => "error",
                    "success"     => false,
                    "is_verified" => 0,
                    "message"     => "Account-kaagu waa uu xiran yahay (Account Inactive). Fadlan la xiriir maamulaha.",
                    "user"        => $user,
                ]);
            } else if (!$isVerified) {
                echo json_encode([
                    "status"      => "error",
                    "success"     => false,
                    "is_verified" => 0,
                    "message"     => "Account-kaaga weli ma xaqiijin maamulaha (Verification Pending). Fadlan sug ilaa Admin-ku ka ansixiyo.",
                    "user"        => $user,
                ]);
            } else {
                echo json_encode([
                    "status"      => "success",
                    "success"     => true,
                    "is_verified" => 1,
                    "message"     => "Login Successful",
                    "token"       => "dummy_token_123",
                    "user"        => $user,
                ]);
            }
        } else {
            echo json_encode([
                "status"  => "error",
                "success" => false,
                "message" => "Email ama Password waa qalad",
            ]);
        }
    }
} catch (PDOException $e) {
    echo json_encode([
        "status"  => "error",
        "success" => false,
        "message" => "Database Connection Error: " . $e->getMessage(),
    ]);
}
