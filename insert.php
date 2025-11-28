<?php
include 'Database.php';
include 'User.php';
<link rel="stylesheet" href="style.css">

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

$user->createUser($_POST['matric'], $_POST['name'], $_POST['password'], $_POST['role']);

$db->close();

// Redirect to login page
header("Location: login.php?success=1");
exit;
