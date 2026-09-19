<?php
header("Content-Type: application/json");
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = $data['username'] ?? '';
$email = $data['email'] ?? '';
$password = $data['password'] ?? '';

if(!$username || !$email || !$password){
    echo json_encode(["status"=>"error","message"=>"ข้อมูลไม่ครบ"]);
    exit;
}

// 🔥 เข้ารหัส password
$hash = password_hash($password, PASSWORD_DEFAULT);

// 🔥 เพิ่ม role = admin
$stmt = $pdo->prepare("
    INSERT INTO users (username, email, password, role)
    VALUES (?, ?, ?, 'admin')
");

$stmt->execute([$username, $email, $hash]);

echo json_encode(["status"=>"success"]);
?>