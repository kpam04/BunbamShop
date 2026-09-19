<?php
header("Content-Type: application/json");
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$order_id = $data['order_id'] ?? null;

if(!$order_id){
  echo json_encode(["status"=>"error"]);
  exit;
}

$stmt = $pdo->prepare("UPDATE orders SET completed = 1 WHERE id = ?");
$stmt->execute([$order_id]);

echo json_encode(["status"=>"success"]);