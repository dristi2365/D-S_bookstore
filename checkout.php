<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }
$cart = $_SESSION['cart'] ?? [];
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !$cart) { header('Location: cart.php'); exit; }

try {
  $pdo->beginTransaction();
  $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, 0)")->execute([$_SESSION['user_id']]);
  $orderId = $pdo->lastInsertId();
  $total = 0;

  foreach ($cart as $id => $qty) {
    $update = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?");
    $update->execute([$qty, $id, $qty]);
    if ($update->rowCount() === 0) throw new Exception('Not enough stock.');

    $find = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $find->execute([$id]);
    $price = $find->fetchColumn();

    $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?,?,?,?)")
        ->execute([$orderId, $id, $qty, $price]);
    $total += $price * $qty;
  }

  $pdo->prepare("UPDATE orders SET total = ? WHERE id = ?")->execute([$total, $orderId]);
  $pdo->commit();
  unset($_SESSION['cart']);
  header("Location: payment.php?order_id=$orderId");
  exit;
} catch (Exception $e) {
  $pdo->rollBack();
  require 'header.php';
  echo '<h2>Checkout failed</h2><p>Not enough stock or a database error. No order was saved.</p>';
  echo '<a href="cart.php">Back to cart</a></main></body></html>';
}