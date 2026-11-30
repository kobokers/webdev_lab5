<?php
require "auth.php";
require "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old = $_POST['old_matric'];
    $matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $stmt = $conn->prepare("UPDATE users SET matric = ?, name = ?, role = ? WHERE matric = ?");
    $stmt->bind_param("ssss", $matric, $name, $role, $old);
    $stmt->execute();
    header("Location: users.php");
    exit;
}

$stmt = $conn->prepare("SELECT matric, name, role FROM users WHERE matric = ?");
$stmt->bind_param("s", $_GET['matric']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if (!$user) {
    die("User not found.");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Update User</title>
</head>

<body>
    <h1>Update User</h1>
    <form action="update.php" method="post">
        <input type="hidden" name="old_matric" value="<?php echo htmlspecialchars($user['matric']); ?>">
        Matric <input type="text" name="matric" value="<?php echo htmlspecialchars($user['matric']); ?>"><br>
        Name <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>"><br>
        Access Level <input type="text" name="role" value="<?php echo htmlspecialchars($user['role']); ?>"><br>
        <input type="submit" value="Update">
        <a href="users.php">Cancel</a>
    </form>
</body>

</html>