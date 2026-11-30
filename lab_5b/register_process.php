<?php
require "db.php";

$matric = $_POST['matric'];
$name = $_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

$stmt = $conn->prepare("INSERT INTO users (matric, name, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $matric, $name, $password, $role);

if ($stmt->execute()) {
    echo "Registration successful. Please <a href='login.php'>login</a>.";
} else {
    echo "Registration failed: " . htmlspecialchars($stmt->error) . ". <a href='register.php'>Try again</a>.";
}
