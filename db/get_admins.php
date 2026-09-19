<?php
require 'db.php';

$stmt = $pdo->prepare("SELECT id, username FROM users WHERE role='admin'");
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>