<?php
header("Content-Type: application/json");
require 'db.php';

// รับค่า id
$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';

if(!$id){
    echo json_encode(["status"=>"error","message"=>"ไม่มี id"]);
    exit;
}

try {

    // 🔥 ดึงรูปก่อนลบ
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if($product && !empty($product['image'])){
        $filePath = "../" . $product['image'];

        // 🔥 ลบไฟล์รูป
        if(file_exists($filePath)){
            unlink($filePath);
        }
    }

    // 🔥 ลบสินค้าใน DB
    $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode(["status"=>"success"]);

} catch (PDOException $e){
    echo json_encode([
        "status"=>"error",
        "message"=>$e->getMessage()
    ]);
}
?>