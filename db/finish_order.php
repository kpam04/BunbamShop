<?php
include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

// 🔥 debug ดูค่าที่รับมา
if(!$data){
  echo json_encode([
    "status"=>"error",
    "message"=>"no data received"
  ]);
  exit;
}

$order_id = $data['order_id'] ?? null;

if(!$order_id){
  echo json_encode([
    "status"=>"error",
    "message"=>"no order_id",
    "data"=>$data   // 👈 สำคัญมาก
  ]);
  exit;
}

$stmt = $pdo->prepare("
  UPDATE orders 
  SET completed = 1,
      status = 'เสร็จสิ้น'
  WHERE id = ?
");
$stmt->execute([$order_id]);

echo json_encode(["status"=>"success"]);
?>