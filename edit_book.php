<?php
$conn = new mysqli("localhost", "root", "", "bookshop_db");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $title = $_POST['title'];
    $price = $_POST['price'];
    
    if (!empty($_FILES['image']['name'])) {
        $imageName = $_FILES['image']['name'];
        $imageTmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($imageTmp, "uploads/" . $imageName);
        $conn->query("UPDATE books SET title='$title', price='$price', image='$imageName' WHERE id=$id");
    } else {
        $conn->query("UPDATE books SET title='$title', price='$price' WHERE id=$id");
    }
    header("Location: product_management.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
    <style>
        body { font-family: Arial; background:rgb(224, 150, 235); padding: 20px; }
        form { max-width: 500px; margin: auto; background: #fff; padding: 20px; border-radius: 10px; }
        input[type="text"], input[type="number"], input[type="file"] {
            width: 90%; padding: 10px; margin: 10px 0;
        }
        button { padding: 10px 15px; background:rgb(237, 44, 140); border: none; color: white; border-radius: 5px; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Edit Book</h2>
<form action="edit_book.php" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $book['id'] ?>">
    <input type="text" name="title" value="<?= htmlspecialchars($book['title']) ?>" required>
    <input type="number" name="price" value="<?= $book['price'] ?>" required>
    <input type="file" name="image">
    <p>Current Image: <img src="uploads/<?= $book['image'] ?>" width="60"></p>
    <button type="submit">Update Book</button>
</form>

</body>
</html>
