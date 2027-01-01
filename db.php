<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bookstore;charset=utf8mb4", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$secure = ['login.php', 'register.php', 'checkout.php', 'payment.php'];
if (empty($_SERVER['HTTPS']) && in_array(basename($_SERVER['SCRIPT_NAME']), $secure)) {
  header('Location: https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], true, 307);
  exit;
}