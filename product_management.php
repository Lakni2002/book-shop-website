<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "bookshop_db");

// Handle delete
if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    $conn->query("DELETE FROM books WHERE id=$id");
    header("Location: product_management.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Management</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; padding: 20px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; background: #fff; }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        form { max-width: 500px; margin: 0 auto; background: #fff; padding: 20px; border-radius: 8px; }
        input[type="text"], input[type="number"], input[type="file"] {
            width: 90%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px; margin-top: 10px;
            border: none; border-radius: 5px;
            color: white; background: #007bff;
            cursor: pointer;
        }
        button.delete { background-color:rgb(218, 41, 58); }
        button.edit { background-color: #ffc107; color: black; }
        .top-links { text-align: center; margin-bottom: 20px; }
        .top-links a { margin-right: 10px; text-decoration: none; color: #007bff; font-weight: bold; }
    </style>
</head>
<body>

<div class="top-links">
    <a href="admin_panel.php">← Back to Dashboard</a>
</div>

<h2>Add New Product</h2>
<form action="add_book.php" method="post" enctype="multipart/form-data">
    <input type="text" name="title" placeholder="Book Title" required>
    <input type="number" name="price" placeholder="Price (Rs)" required>
    <input type="file" name="image" required>
    <button type="submit">Add Book</button>
</form>

<h2>Book List</h2>
<table>
    <thead>
        <tr><th>ID</th><th>Image</th><th>Title</th><th>Price</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT * FROM books");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><img src="uploads/<?= $row['image'] ?>" width="60"></td>
            <td><?= htmlspecialchars($row['title']) ?></td>
            <td>Rs.<?= $row['price'] ?>/=</td>
            <td>
                <form action="edit_book.php" method="get" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" class="edit">Edit</button>
                </form>
                <form action="" method="post" style="display:inline;" onsubmit="return confirm('Delete this book?');">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <button type="submit" name="delete" class="delete">Delete</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
