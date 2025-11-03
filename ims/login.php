<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$role = $_POST['role'];

$sql = "INSERT INTO users (name, email, phone, role) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $name, $email, $phone, $role);
$stmt->execute();

$user_id = $stmt->insert_id;

if ($role === "buyer") {
  header("Location: products.html");
} else {
  header("Location: admin-dashboard.html");
}
?>