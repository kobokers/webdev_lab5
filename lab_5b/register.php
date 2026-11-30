<!DOCTYPE html>
<html lang="en">

<head>
    <title>Registration</title>
</head>

<body>
    <form action="register_process.php" method="post">
        Matric: <input type="text" name="matric" maxlength="10" required><br>
        Name: <input type="text" name="name" maxlength="100" required><br>
        Password: <input type="password" name="password" required><br>
        Role:
        <select name="role" required>
            <option value="">Please select</option>
            <option value="student">student</option>
            <option value="lecturer">lecturer</option>
        </select><br>
        <input type="submit" value="Submit">
    </form>
</body>

</html>