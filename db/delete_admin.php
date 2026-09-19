<?php
header("Content-Type: application/json");
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';

if(!$id){
    echo json_encode(["status"=>"error"]);
    exit;
}

$stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
$stmt->execute([$id]);

echo json_encode(["status"=>"success"]);
?>