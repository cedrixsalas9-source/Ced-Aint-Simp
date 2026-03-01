<?php
include 'config.php';

$id    = (int)$_POST['id'];
$name  = $_POST['name'];
$price = $_POST['price'];
$stock = $_POST['stock'];

$stmt = $conn->prepare("UPDATE products SET name=?, price=?, stock=? WHERE id=?");
$stmt->bind_param("sdii", $name, $price, $stock, $id);
$stmt->execute();
$stmt->close();

header("Location: table.php");
exit;
?>
