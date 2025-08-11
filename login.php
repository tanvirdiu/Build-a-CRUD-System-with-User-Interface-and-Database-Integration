<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare('SELECT id,name,password,user_type FROM users WHERE email=? LIMIT 1');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 1) {
        $user = $res->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            header('Location: dashboard.php'); exit;
        } else {
            $err = 'Invalid credentials.';
        }
    } else {
        $err = 'Email not found.';
    }
}
require 'templates/header.php';
?>
<div class="main-card">
  <h2>Login</h2>
  <?php if ($err) echo '<div style="color:#c92a2a">'.htmlspecialchars($err).'</div>'; ?>
  <form method="post">
    <input name="email" type="email" placeholder="Email" required>
    <input name="password" type="password" placeholder="Password" required>
    <div style="display:flex;gap:10px;align-items:center;margin-top:12px">
      <button class="btn" type="submit">Login</button>
      <a class="btn secondary" href="register.php">Register</a>
    </div>
  </form>
</div>
<?php require 'templates/footer.php'; ?>
