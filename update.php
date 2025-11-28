<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'Database.php';
include 'User.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $original_matric = $_POST['original_matric'];
    $new_matric = $_POST['matric'];
    $name = $_POST['name'];
    $role = $_POST['role'];

    $database = new Database();
    $db = $database->getConnection();

    $sql = "UPDATE users SET matric=?, name=?, role=? WHERE matric=?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("ssss", $new_matric, $name, $role, $original_matric);
    $stmt->execute();
    $stmt->close();
    $db->close();

    header("Location: read.php");
    exit;
}
