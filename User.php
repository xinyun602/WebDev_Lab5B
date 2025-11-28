<?php
class User
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function createUser($matric, $name, $password, $role)
    {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $sql = "INSERT INTO users (matric, name, password, role) VALUES ('$matric', '$name', '$hashedPassword', '$role')";
        return $this->conn->query($sql);
    }

    public function getUsers()
    {
        $sql = "SELECT * FROM users";
        return $this->conn->query($sql);
    }

    public function getUser($matric)
    {
        $sql = "SELECT * FROM users WHERE matric = '$matric' LIMIT 1";
        $result = $this->conn->query($sql);
        return $result->fetch_assoc();
    }

    public function updateUser($matric, $name, $role)
    {
        $sql = "UPDATE users SET name='$name', role='$role' WHERE matric='$matric'";
        return $this->conn->query($sql);
    }

    public function deleteUser($matric)
    {
        $sql = "DELETE FROM users WHERE matric='$matric'";
        return $this->conn->query($sql);
    }
}
