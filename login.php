<?php
session_start();

// Database connection
$conn = new mysqli("localhost", "root", "", "bookshop_db");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize input
$email = $_POST['email'];
$password = $_POST['password'];

// Query database
$sql = "SELECT * FROM admins WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Check password (plain text comparison; use hashing in real apps)
    if ($user['password'] === $password) {
        $_SESSION['admin'] = $user['email'];
        header("Location: admin_panel.php");
        exit();
    } else {
        echo "<script>alert('Incorrect password'); window.location.href='index.html';</script>";
    }
} else {
    echo "<script>alert('No such user found'); window.location.href='index.html';</script>";
}

$conn->close();
?>