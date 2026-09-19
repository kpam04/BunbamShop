<?php
header("Content-Type: application/json");
require 'db.php';

$id = $_POST['id'] ?? '';
$name = $_POST['name'] ?? '';
$price = $_POST['price'] ?? '';

if(!$id || !$name || !$price){
    echo json_encode(["status"=>"error","message"=>"ข้อมูลไม่ครบ"]);
    exit;
}

try {

    $imagePath = null;

    // 🔥 ถ้ามีรูป
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){

        $fileTmp = $_FILES['image']['tmp_name'];
        $fileName = time() . "_" . $_FILES['image']['name'];

        // 🔥 โฟลเดอร์ images (ใช้ของคุณ)
        $target = "../images/" . $fileName;

        if(move_uploaded_file($fileTmp, $target)){
            $imagePath = $fileName; // เก็บเฉพาะชื่อไฟล์
        }
    }

    // 🔥 update logic
    if($imagePath){
        $stmt = $pdo->prepare("
            UPDATE products 
            SET name=?, price=?, image=? 
            WHERE id=?
        ");
        $stmt->execute([$name, $price, $imagePath, $id]);
    } else {
        $stmt = $pdo->prepare("
            UPDATE products 
            SET name=?, price=? 
            WHERE id=?
        ");
        $stmt->execute([$name, $price, $id]);
    }

    echo json_encode(["status"=>"success"]);

} catch (PDOException $e){
    echo json_encode([
        "status"=>"error",
        "message"=>$e->getMessage()
    ]);
}
?>