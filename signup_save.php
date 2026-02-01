<?php
$conn = new mysqli("localhost", "root", "", "bookshop_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Sanitize input
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_BCRYPT);
$phone = $conn->real_escape_string($_POST['phone']);

// Insert into users table
$sql = "INSERT INTO users (name, email, password, phone) 
        VALUES ('$name', '$email', '$password', '$phone')";

if ($conn->query($sql) === TRUE) {
    // Redirect to login page
    header("Location: index.php#login?success=1");
    exit();
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
