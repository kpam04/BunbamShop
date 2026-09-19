<?php 
require 'db.php';

$name = $_POST['name'];
$price = $_POST['price'];

$imagePath = "";

if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){

    $imageName = time() . "_" . $_FILES['image']['name'];

    $target = "../images/" . $imageName;

    move_uploaded_file($_FILES['image']['tmp_name'], $target);

    // ✅ เก็บเฉพาะชื่อไฟล์
    $imagePath = $imageName;
}

$stmt = $pdo->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
$stmt->execute([$name, $price, $imagePath]);

echo json_encode(["status"=>"success"]);
?>