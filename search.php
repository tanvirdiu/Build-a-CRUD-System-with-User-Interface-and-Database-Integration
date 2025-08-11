<?php
require 'templates/header.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

$q = '';
$books = [];
$members = [];
if (isset($_GET['q'])) {
    $q = trim($_GET['q']);
    $like = "%{$q}%";
    $stmt = $conn->prepare('SELECT * FROM books WHERE title LIKE ? OR author LIKE ? OR isbn LIKE ?');
    $stmt->bind_param('sss',$like,$like,$like); $stmt->execute(); $books = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    $stmt = $conn->prepare('SELECT * FROM members WHERE name LIKE ? OR email LIKE ?');
    $stmt->bind_param('ss',$like,$like); $stmt->execute(); $members = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
?>
<div class="main-card">
  <h2>Search</h2>
  <form method="get" class="search-box">
    <input name="q" placeholder="Search books or members by name, title, author or ISBN" value="<?=htmlspecialchars($q)?>">
    <button class="btn" type="submit">Search</button>
  </form>

  <?php if ($q !== ''): ?>
    <h3>Books</h3>
    <?php if (count($books) === 0) echo '<div>No books found.</div>'; else: ?>
      <table class="table"><thead><tr><th>ID</th><th>Title</th><th>Author</th><th>Available</th></tr></thead><tbody>
      <?php foreach($books as $b): ?>
        <tr><td><?=$b['id']?></td><td><?=htmlspecialchars($b['title'])?></td><td><?=htmlspecialchars($b['author'])?></td><td><?=$b['available_copies']?></td></tr>
      <?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>

    <h3>Members</h3>
    <?php if (count($members) === 0) echo '<div>No members found.</div>'; else: ?>
      <table class="table"><thead><tr><th>ID</th><th>Name</th><th>Email</th></tr></thead><tbody>
        <?php foreach($members as $m): ?>
          <tr><td><?=$m['id']?></td><td><?=htmlspecialchars($m['name'])?></td><td><?=htmlspecialchars($m['email'])?></td></tr>
        <?php endforeach; ?>
      </tbody></table>
    <?php endif; ?>
  <?php endif; ?>
</div>
<?php require 'templates/footer.php'; ?>
