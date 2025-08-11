<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../db.php';

function is_logged_in() {
    return isset($_SESSION['user_id']);
}
function current_user_name() {
    return $_SESSION['user_name'] ?? '';
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Library System</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div class="container topbar-inner">
    <a href="dashboard.php" class="brand">Library System</a>
    <nav>
      <?php if (is_logged_in()): ?>
        <span class="muted">Hello, <?=htmlspecialchars(current_user_name())?></span>
        <a href="books.php">Books</a>
        <a href="members.php">Members</a>
        <a href="transactions.php">Transactions</a>
        <a href="logout.php" class="danger">Logout</a>
      <?php else: ?>
        <a href="/login.php">Login</a>
        <a href="/register.php">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
