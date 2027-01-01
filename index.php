<?php
require 'db.php';
require 'header.php';

$search = $_GET['search'] ?? '';
$cat = $_GET['category'] ?? '';

$sql = "SELECT p.*, c.name AS category FROM products p
        JOIN categories c ON p.category_id = c.id
        WHERE p.title LIKE ?";
$params = ["%$search%"];
if ($cat !== '') { $sql .= " AND c.id = ?"; $params[] = $cat; }

$stmt = $pdo->prepare($sql . " ORDER BY c.id, p.title");
$stmt->execute($params);
$cats = $pdo->query("SELECT * FROM categories")->fetchAll();
?>
<form method="get">
  <input name="search" placeholder="Search books" value="<?= htmlspecialchars($search) ?>">
  <select name="category">
    <option value="">All categories</option>
    <?php foreach ($cats as $c): ?>
      <option value="<?= $c['id'] ?>" <?= $cat == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
    <?php endforeach; ?>
  </select>
  <button>Search</button>
</form>
<br>
<div class="grid">
<?php foreach ($stmt as $p): ?>
  <div class="card">
    <img src="images/<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['title']) ?>">
    <h3><?= htmlspecialchars($p['title']) ?></h3>
    <p><?= htmlspecialchars($p['author']) ?><br><?= htmlspecialchars($p['category']) ?></p>
    <strong>Rs. <?= $p['price'] ?></strong>
    <form method="post" action="cart.php">
  <button name="add" value="<?= $p['id'] ?>">Add to cart</button>
</form>
  </div>
<?php endforeach; ?>
</div>
</main></body></html>