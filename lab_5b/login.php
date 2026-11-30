<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Login</title>
</head>

<body>
    <form action="login_process.php" method="post">
        Matric: <input type="text" name="matric" required><br>
        Password: <input type="password" name="password" required><br>
        <input type="submit" value="Login">
    </form>
    <br><br>
    <a href="register.php">Register</a> here if you have not.
</body>

</html>