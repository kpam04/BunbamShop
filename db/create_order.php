<?php
header("Content-Type: application/json");
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'] ?? null;
$date = $data['pickup_date'] ?? null;
$time = $data['pickup_time'] ?? null;
$cart = $data['cart'] ?? [];

if(!$user_id || !$date || !$time || empty($cart)){
    echo json_encode(["status"=>"error","message"=>"ข้อมูลไม่ครบ"]);
    exit;
}

try {

    $pdo->beginTransaction();

    // 🔥 สร้าง order
    $stmt = $pdo->prepare("
        INSERT INTO orders (user_id, pickup_date, pickup_time, status, created_at)
        VALUES (?, ?, ?, 'กำลังเตรียม', NOW())
    ");
    $stmt->execute([$user_id, $date, $time]);

    $order_id = $pdo->lastInsertId();

    // 🔥 เพิ่มสินค้า
    $stmtItem = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, quantity)
        VALUES (?, ?, ?)
    ");

    foreach($cart as $item){
        $stmtItem->execute([
            $order_id,
            $item['id'],        // 🔥 ต้องเป็น product_id
            $item['quantity']
        ]);
    }

    $pdo->commit();

    echo json_encode(["status"=>"success"]);

} catch(Exception $e){

    $pdo->rollBack();

    echo json_encode([
        "status"=>"error",
        "message"=>$e->getMessage()
    ]);
}