<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #6a11cb, #2575fc);
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .dashboard {
      max-width: 800px;
      margin: 80px auto;
      padding: 30px;
      background-color: #111336;
      border-radius: 20px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
      color: white;
    }

    .dashboard h1 {
      text-align: center;
      margin-bottom: 40px;
    }

    .buttons {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
      justify-content: center;
    }

    .btn {
      padding: 20px;
      border-radius: 10px;
      font-size: 18px;
      font-weight: bold;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      transition: transform 0.2s ease;
    }

    .btn:hover {
      transform: scale(1.05);
    }

    .home {
      background-color: #007bff;
    }

    .product {
      background-color: #ff851b;
    }

    .user {
      background-color: #6f42c1;
    }

    .logout {
      margin-top: 40px;
      text-align: center;
    }

    .logout a {
      background: #dc3545;
      color: white;
      padding: 10px 20px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }

    .logout a:hover {
      background: #c82333;
    }
  </style>
</head>
<body>

  <div class="dashboard">
    <h1>Admin Dashboard</h1>
    <p style="text-align: center;">Logged in as <strong><?php echo $_SESSION['admin']; ?></strong></p>

    <div class="buttons">
      <a href="index.php" class="btn home">🏠 Home</a>
      <a href="product_management.php" class="btn product">📦 Product Management</a>
      <a href="user_management.php" class="btn user">👤 User Management</a>
    </div>

    <div class="logout">
      <a href="logout.php">Logout</a>
    </div>
  </div>

</body>
</html>