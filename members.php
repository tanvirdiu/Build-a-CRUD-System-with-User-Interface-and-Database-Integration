<?php
require 'templates/header.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_member'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if (!empty($_POST['member_id'])) {
        $id = (int)$_POST['member_id'];
        $stmt = $conn->prepare('UPDATE members SET name=?,email=?,phone=?,address=? WHERE id=?');
        $stmt->bind_param('ssssi',$name,$email,$phone,$address,$id);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare('INSERT INTO members (name,email,phone,address) VALUES (?,?,?,?)');
        $stmt->bind_param('ssss',$name,$email,$phone,$address);
        $stmt->execute();
    }
    header('Location: members.php'); exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM members WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
    header('Location: members.php'); exit();
}

$editMember = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM members WHERE id=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); $editMember = $stmt->get_result()->fetch_assoc();
}

$res = $conn->query('SELECT * FROM members ORDER BY id DESC');
?>
<div class="main-card">
  <h2>Members</h2>
  <form method="post">
    <input type="hidden" name="member_id" value="<?=htmlspecialchars($editMember['id'] ?? '')?>">
    <div class="form-row">
      <div class="col"><input name="name" placeholder="Full Name" value="<?=htmlspecialchars($editMember['name'] ?? '')?>" required></div>
      <div class="col"><input name="email" type="email" placeholder="Email" value="<?=htmlspecialchars($editMember['email'] ?? '')?>"></div>
    </div>
    <div class="form-row">
      <div class="col"><input name="phone" placeholder="Phone" value="<?=htmlspecialchars($editMember['phone'] ?? '')?>"></div>
      <div class="col"><input name="address" placeholder="Address" value="<?=htmlspecialchars($editMember['address'] ?? '')?>"></div>
    </div>
    <div class="form-row">
      <div class="col"><button class="btn" name="save_member" type="submit"><?=isset($editMember) ? 'Update' : 'Add'?></button></div>
    </div>
  </form>

  <table class="table">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Joined</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?=$row['id']?></td>
          <td><?=htmlspecialchars($row['name'])?></td>
          <td><?=htmlspecialchars($row['email'])?></td>
          <td><?=htmlspecialchars($row['phone'])?></td>
          <td><?=htmlspecialchars($row['created_at'])?></td>
          <td class="actions">
            <a href="members.php?edit=<?=$row['id']?>">Edit</a>
            <a class="delete" href="members.php?delete=<?=$row['id']?>" onclick="return confirm('Delete this member?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require 'templates/footer.php'; ?>
