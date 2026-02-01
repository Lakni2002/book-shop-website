<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
$conn = new mysqli("localhost", "root", "", "bookshop_db");

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $price = floatval($_POST['price']);

    // Check for file upload errors
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageName = basename($_FILES['image']['name']);
        $imageTmp = $_FILES['image']['tmp_name'];
        $uploadDir = "uploads/";

        // Ensure upload folder exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $targetPath = $uploadDir . $imageName;

        // Move uploaded file
        if (move_uploaded_file($imageTmp, $targetPath)) {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO books (title, price, image) VALUES (?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("sds", $title, $price, $imageName);
                $stmt->execute();
                $stmt->close();
                header("Location: product_management.php");
                exit();
            } else {
                echo "Prepare failed: " . $conn->error;
            }
        } else {
            echo "Failed to move uploaded image.";
        }
    } else {
        echo "Please upload an image. Error code: " . $_FILES['image']['error'];
    }
}
?>

