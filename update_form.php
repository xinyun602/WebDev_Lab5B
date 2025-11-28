<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['matric'])) {
    $original_matric = $_GET['matric'];

    $database = new Database();
    $db = $database->getConnection();

    $user = new User($db);
    $userDetails = $user->getUser($original_matric);
    $db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head><link rel="stylesheet" href="style.css">

    <meta charset="UTF-8">
    <title>Update User</title>
</head>
<body>
    <h2>Update User</h2>
    <form action="update.php" method="post">
        <input type="hidden" name="original_matric" value="<?php echo $userDetails['matric']; ?>">

        <label for="matric">Matric:</label>
        <input type="text" name="matric" id="matric" value="<?php echo $userDetails['matric']; ?>" required><br><br>

        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="<?php echo $userDetails['name']; ?>" required><br><br>

        <label for="role">Role:</label>
        <select name="role" id="role" required>
            <option value="Student" <?php if ($userDetails['role']=='Student') echo 'selected'; ?>>Student</option>
            <option value="Lecturer" <?php if ($userDetails['role']=='Lecturer') echo 'selected'; ?>>Lecturer</option>
            <option value="Admin" <?php if ($userDetails['role']=='Admin') echo 'selected'; ?>>Admin</option>
        </select><br><br>

        <input type="submit" value="Update">
    </form>
</body>
</html>
<?php
}
?>
