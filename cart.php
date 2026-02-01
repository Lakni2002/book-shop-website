<?php
session_start();

// Initialize cart if not already set
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle POST request from form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book'], $_POST['price'])) {
    $book = $_POST['book'];
    $price = (int) $_POST['price'];
    $_SESSION['cart'][] = ['book' => $book, 'price' => $price];
    header("Location: cart.php"); // Prevent form resubmission
    exit();
}

// Clear cart
if (isset($_GET['clear'])) {
    $_SESSION['cart'] = [];
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Cart</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 30px; background: #f5f5f5; }
        h2 { text-align: center; margin-bottom: 30px; }
        table { width: 60%; margin: auto; border-collapse: collapse; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ccc; text-align: center; }
        .btn-group { text-align: center; margin-top: 30px; }
        .btn-group a {
            display: inline-block; margin: 10px; padding: 10px 20px;
            background: #ff6b81; color: white; text-decoration: none; border-radius: 6px;
        }
        .btn-group a:hover { background: #e74c3c; }
        .empty { text-align: center; font-size: 18px; color: #888; margin-top: 30px; }
    </style>
</head>
<body>

    <h2>Your Shopping Cart</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table>
            <tr>
                <th>Book Name</th>
                <th>Price (Rs)</th>
            </tr>
            <?php $total = 0; ?>
            <?php foreach ($_SESSION['cart'] as $item): ?>
                <tr>
                    <td><?= htmlspecialchars($item['book']) ?></td>
                    <td><?= number_format($item['price']) ?> /=</td>
                </tr>
                <?php $total += $item['price']; ?>
            <?php endforeach; ?>
            <tr>
                <th>Total</th>
                <th><?= number_format($total) ?> /=</th>
            </tr>
        </table>

        <div class="btn-group">
            <a href="cart.php?clear=true">🗑 Clear Cart</a>
            <a href="index.php">⬅ Back to Shop</a>
        </div>

    <?php else: ?>
        <p class="empty">🛒 Your cart is currently empty.</p>
        <div class="btn-group">
            <a href="index.php">⬅ Back to Shop</a>
        </div>
    <?php endif; ?>

</body>
</html>
