<?php
require_once 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $type = ($_POST['type'] ?? 'Staff') === 'Admin' ? 'Admin' : 'Staff';

    if (empty($name) || empty($email) || empty($password)) {
        $errors[] = 'Please fill required fields.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name,email,password,user_type) VALUES (?,?,?,?)");
        $stmt->bind_param('ssss', $name, $email, $hash, $type);
        if ($stmt->execute()) {
            header('Location: login.php'); exit;
        } else {
            $errors[] = 'Error: ' . $stmt->error;
        }
    }
}
require 'templates/header.php';
?>
<div class="main-card">
  <h2>Register</h2>
  <?php if (!empty($errors)): ?>
    <div class="card error">
      <?php foreach($errors as $e) echo '<div style="color:#c92a2a">'.htmlspecialchars($e).'</div>'; ?>
    </div>
  <?php endif; ?>
  <form method="post" class="form">
    <div class="form-row">
      <div class="col"><input name="name" placeholder="Full name" required></div>
      <div class="col"><input name="email" type="email" placeholder="Email" required></div>
    </div>
    <div class="form-row">
      <div class="col"><input name="password" type="password" placeholder="Password" required></div>
      <div class="col"><input name="confirm_password" type="password" placeholder="Confirm Password" required></div>
    </div>
    <div class="form-row">
      <div class="col">
        <select name="type">
          <option value="Staff">Staff</option>
          <option value="Admin">Admin</option>
        </select>
      </div>
      <div class="col"><button class="btn" type="submit">Register</button></div>
    </div>
  </form>
  <p>Already have an account? <a href="login.php">Login</a></p>
</div>
<?php require 'templates/footer.php'; ?>
