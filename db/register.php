<?php
header("Content-Type: application/json");

error_reporting(E_ALL);
ini_set('display_errors', 1);

require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

if(!$data){
    echo json_encode([
        "status" => "error",
        "message" => "No data received"
    ]);
    exit;
}

$email = $data['email'] ?? null;
$username = $data['username'] ?? null;
$passwordRaw = $data['password'] ?? null;
$house_number = $data['house_number'] ?? null;
$alley = $data['alley'] ?? null;
$phone = $data['phone'] ?? null;

if(!$email || !$username || !$passwordRaw){
    echo json_encode([
        "status" => "error",
        "message" => "Missing required fields"
    ]);
    exit;
}

$password = password_hash($passwordRaw, PASSWORD_DEFAULT);

try {

    $stmt = $pdo->prepare("
        INSERT INTO users (
            email,
            username,
            password,
            house_number,
            alley,
            phone,
            created_at
        )
        VALUES (?, ?, ?, ?, ?, ?, NOW())
    ");

    $stmt->execute([
        $email,
        $username,
        $password,
        $house_number,
        $alley,
        $phone
    ]);

    echo json_encode([
        "status" => "success"
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
