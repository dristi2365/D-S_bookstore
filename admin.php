<?php
require 'db.php';
if (($_SESSION['role'] ?? '') !== 'admin') { header('Location: login.php'); exit; }
require 'header.php';
?>
<h2>Admin: <?= htmlspecialchars($_SESSION['name']) ?></h2>
<h3>Products</h3>
<?php foreach ($pdo->query("SELECT title, stock FROM products") as $p): ?>
  <p><?= htmlspecialchars($p['title']) ?> (stock: <?= $p['stock'] ?>)</p>
<?php endforeach; ?>
<h3>Orders</h3>
<?php foreach ($pdo->query("SELECT id, total, status FROM orders") as $o): ?>
  <p>#<?= $o['id'] ?>: Rs. <?= $o['total'] ?> (<?= $o['status'] ?>)</p>
<?php endforeach; ?>
<a href="logout.php">Logout</a>
</main></body></html>