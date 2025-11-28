<!DOCTYPE html>
<html lang="en">
<head><link rel="stylesheet" href="style.css">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
</head>

<body>
    <h1>Register</h1>

    <form action="insert.php" method="post">
        <label for="matric">Matric:</label>
        <input type="text" name="matric" id="matric" required><br><br>

        <label for="name">Full Name:</label>
        <input type="text" name="name" id="name" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>

        <label for="role">Role:</label>
        <select name="role" id="role" required>
            <option value="Student">Student</option>
            <option value="Lecturer">Lecturer</option>
          
        </select>
        <br><br>

        <input type="submit" value="Register">
    </form>

    <br>
    <a href="login.php"><button>Back to Login</button></a>
</body>
</html>
