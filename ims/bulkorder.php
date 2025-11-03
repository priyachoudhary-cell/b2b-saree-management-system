<?php
include 'db.php';

$user_id = $_POST['user_id']; // You can pass this via session or hidden input
$saree_type = $_POST['saree_type'];
$quantity = $_POST['quantity'];
$notes = $_POST['notes'];

$prices = [
  "Banarasi" => 1200,
  "Kanjivaram" => 2500,
  "Cotton Printed" => 800,
  "Georgette" => 1000
];

$total = $prices[$saree_type] * $quantity;

$sql = "INSERT INTO bulk_orders (user_id, saree_type, quantity, notes, total_amount) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isisd", $user_id, $saree_type, $quantity, $notes, $total);
$stmt->execute();

$order_id = $stmt->insert_id;
header("Location: payment-options.html?order_id=$order_id&total=$total");
?>