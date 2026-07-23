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

        $stmt = $pdo->prepare("SELECT id, uname, email FROM tbl_ui_login WHERE email = :email AND pass = :pass");
        $stmt->execute(['email' => $email, 'pass' => $hashedPassword]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode([
                "status"  => "success",
                "success" => true,
                "message" => "Login Successful",
                "token"   => "dummy_token_123",
                "user"    => $user,
            ]);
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
