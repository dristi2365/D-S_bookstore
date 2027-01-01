<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $cart = $_SESSION['cart'] ?? [];
  $stock = $pdo->query("SELECT id, stock FROM products")->fetchAll(PDO::FETCH_KEY_PAIR);

  if (isset($_POST['add'])) {
    $id = (int)$_POST['add'];
    if (isset($stock[$id])) $cart[$id] = min(($cart[$id] ?? 0) + 1, $stock[$id]);
  } else {
    foreach ($_POST['qty'] ?? [] as $id => $q) {
      if (isset($stock[$id])) $cart[$id] = min((int)$q, $stock[$id]);
    }
  }
  $_SESSION['cart'] = array_filter($cart, fn($q) => $q > 0);
  header('Location: cart.php');
  exit;
}

require 'header.php';
$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<h2>Your Cart</h2>
<?php if (!$cart): ?>
  <p>Your cart is empty.</p>
<?php else: ?>
<form method="post">
  <table cellpadding="10">
    <tr><th>Book</th><th>Price</th><th>Quantity</th><th>Subtotal</th></tr>
    <?php
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    foreach ($cart as $id => $q):
      $stmt->execute([$id]);
      $p = $stmt->fetch();
      $sub = $p['price'] * $q;
      $total += $sub;
    ?>
    <tr>
      <td><?= htmlspecialchars($p['title']) ?></td>
      <td>Rs. <?= $p['price'] ?></td>
      <td><input type="number" name="qty[<?= $id ?>]" value="<?= $q ?>" min="0" max="<?= $p['stock'] ?>"></td>
      <td>Rs. <?= number_format($sub, 2) ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
  <h3>Total: Rs. <?= number_format($total, 2) ?></h3>
  <button>Update cart</button>
</form>
<form method="post" action="checkout.php">
  <button>Checkout</button>
</form>
<?php endif; ?>
</main></body></html>