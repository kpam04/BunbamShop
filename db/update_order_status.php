<?php
header("Content-Type: application/json");
require 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$order_id = $data['order_id'] ?? null;
$status = $data['status'] ?? null;

if(!$order_id || !$status){
    echo json_encode(["status"=>"error","message"=>"missing data"]);
    exit;
}

try{

    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([$status, $order_id]);

    echo json_encode(["status"=>"success"]);

}catch(PDOException $e){
    echo json_encode(["status"=>"error","message"=>$e->getMessage()]);
}