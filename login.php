<?php
session_start();


// 已登录直接跳 read.php
if (isset($_SESSION['matric'])) {
    header("Location: read.php");
    exit;
}

$message = "";
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $message = "Registration successful! Please login.";
} elseif (isset($_GET['error']) && $_GET['error'] == 1) {
    $message = "Login failed! Matric or password incorrect. Please register if you don't have an account.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head><link rel="stylesheet" href="style.css">

    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>
    <h1>Login</h1>
    <?php if (!empty($message)) : ?>
        <p style="color:red;"><?php echo $message; ?></p>
    <?php endif; ?>

    <form action="authenticate.php" method="post">
        <label for="matric">Matric:</label>
        <input type="text" name="matric" id="matric" required><br><br>

        <label for="password">Password:</label>
        <input type="password" name="password" id="password" required><br><br>

        <input type="submit" name="submit" value="Login">
    </form>

    <br>
    <a href="register_form.php"><button>Register</button></a>
</body>
</html>
