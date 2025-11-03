<?php
include 'db.php';

$order_id = $_POST['order_id'];
$method = $_POST['method'];
$amount = $_POST['amount'];

$sql = "INSERT INTO payments (order_id, method, amount) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isd", $order_id, $method, $amount);
$stmt->execute();

$conn->query("UPDATE bulk_orders SET status='paid' WHERE id=$order_id");

header("Location: index.html");
?>