<?php
header("Content-Type: application/json");
require 'db.php';

$user_id = $_GET['user_id'] ?? null;

$stmt = $pdo->prepare("
SELECT * FROM orders
WHERE user_id = ?
ORDER BY created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach($orders as &$o){

  $items = $pdo->prepare("
  SELECT p.name, p.image, oi.quantity
  FROM order_items oi
  JOIN products p ON oi.product_id = p.id
  WHERE oi.order_id = ?
  ");
  $items->execute([$o['id']]);

  $o['items'] = $items->fetchAll(PDO::FETCH_ASSOC);
}

echo json_encode($orders);
?>