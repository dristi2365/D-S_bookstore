<?php
require 'db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
    $stmt->execute([$_POST['name'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT)]);
    $msg = 'Account created. You can log in now.';
  } catch (PDOException $e) {
   $msg = 'Could not register. That email may already be used.';
  }
}
require 'header.php';
?>
<h2>Register</h2>
<p><?= $msg ?></p>
<form method="post">
  <input name="name" placeholder="Name" required>
  <input type="email" name="email" placeholder="Email" required>
  <input type="password" name="password" placeholder="Password" required>
  <button>Register</button>
</form>
</main></body></html>