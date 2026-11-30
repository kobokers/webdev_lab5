<?php
session_start();
require "db.php";

$matric = $_POST['matric'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT matric, name, password, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $matric);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['matric'] = $user['matric'];
    $_SESSION['name'] = $user['name'];
    header("Location: users.php");
    exit;
}

echo "Invalid username or password, try <a href='login.php'>login</a> again.";
