<?php
include 'config.php';

$name  = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$stmt = $conn->prepare("INSERT INTO products (name, price, stock) VALUES (?, ?, ?)");
$stmt->bind_param("sdi", $name, $price, $stock);
$stmt->execute();
$stmt->close();

header("Location: table.php");
exit;
?>
