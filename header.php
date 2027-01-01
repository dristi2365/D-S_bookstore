<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PageTurn Bookstore</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
  <strong>PageTurn</strong>
  <a href="index.php">Books</a>
  <a href="cart.php">Cart</a>

  <?php if (isset($_SESSION['user_id'])): ?>
    <span>Hi, <?= htmlspecialchars($_SESSION['name']) ?></span>
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a>
    <a href="register.php">Register</a>
  <?php endif; ?>
</nav>
<main>