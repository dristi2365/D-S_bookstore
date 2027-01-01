<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$id = (int)($_GET['order_id'] ?? 0);
$find = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
$find->execute([$id, $_SESSION['user_id']]);
$order = $find->fetch();

if ($order && $order['status'] !== 'paid' && $_SERVER['REQUEST_METHOD'] === 'POST') {
  $status = ($_POST['result'] ?? '') === 'success' ? 'paid' : 'failed';
  $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?")->execute([$status, $id]);
  $order['status'] = $status;
}
require 'header.php';
?>
<?php if (!$order): ?>
  <p>Order not found.</p>
<?php elseif ($order['status'] === 'paid'): ?>
  <h2>Payment Successful</h2>
  <p>Receipt for order #<?= $order['id'] ?></p>
  <p>Customer: <?= htmlspecialchars($_SESSION['name']) ?></p>
  <p>Amount paid: Rs. <?= $order['total'] ?></p>
<?php else: ?>
  <h2>Dummy Payment</h2>
  <?php if ($order['status'] === 'failed'): ?>
    <p style="color:red">Payment Failed. Please try again.</p>
  <?php endif; ?>
  <p>Order #<?= $order['id'] ?>, total Rs. <?= $order['total'] ?></p>
  <form method="post">
    <button name="result" value="success">Simulate successful payment</button>
    <button name="result" value="failed">Simulate failed payment</button>
  </form>
<?php endif; ?>
</main></body></html>