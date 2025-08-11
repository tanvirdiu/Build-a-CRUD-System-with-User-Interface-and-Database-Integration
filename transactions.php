<?php
require 'templates/header.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

// Borrow book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrow'])) {
    $book_id = (int)$_POST['book_id'];
    $member_id = (int)$_POST['member_id'];
    $borrow_date = $_POST['borrow_date'];
    $due_date = $_POST['due_date'];

    // check availability
    $stmt = $conn->prepare('SELECT available_copies FROM books WHERE id=? LIMIT 1');
    $stmt->bind_param('i',$book_id); $stmt->execute(); $bk = $stmt->get_result()->fetch_assoc();
    if ($bk && $bk['available_copies'] > 0) {
        $stmt = $conn->prepare('INSERT INTO transactions (book_id,member_id,borrow_date,due_date,status) VALUES (?,?,?,?, "Borrowed")');
        $stmt->bind_param('iiss',$book_id,$member_id,$borrow_date,$due_date);
        $stmt->execute();
        // decrement available
        $stmt = $conn->prepare('UPDATE books SET available_copies = available_copies - 1 WHERE id=?');
        $stmt->bind_param('i',$book_id); $stmt->execute();
    }
    header('Location: transactions.php'); exit();
}

// Return book
if (isset($_GET['return'])) {
    $id = (int)$_GET['return'];
    $return_date = date('Y-m-d');
    $stmt = $conn->prepare('SELECT book_id FROM transactions WHERE id=? LIMIT 1'); $stmt->bind_param('i',$id); $stmt->execute(); $tr = $stmt->get_result()->fetch_assoc();
    if ($tr) {
        $book_id = (int)$tr['book_id'];
        $stmt = $conn->prepare('UPDATE transactions SET status="Returned", return_date=? WHERE id=?');
        $stmt->bind_param('si',$return_date,$id); $stmt->execute();
        $stmt = $conn->prepare('UPDATE books SET available_copies = available_copies + 1 WHERE id=?'); $stmt->bind_param('i',$book_id); $stmt->execute();
    }
    header('Location: transactions.php'); exit();
}

// Delete transaction
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM transactions WHERE id=?'); $stmt->bind_param('i',$id); $stmt->execute();
    header('Location: transactions.php'); exit();
}

// fetch lists
$books = $conn->query('SELECT id,title,author,available_copies FROM books ORDER BY title');
$members = $conn->query('SELECT id,name FROM members ORDER BY name');
$transactions = $conn->query('SELECT t.*, b.title, m.name FROM transactions t JOIN books b ON t.book_id=b.id JOIN members m ON t.member_id=m.id ORDER BY t.id DESC');
?>
<div class="main-card">
  <h2>Borrow / Return</h2>
  <form method="post" style="margin-bottom:14px;display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end">
    <div style="flex:1">
      <label>Book</label>
      <select name="book_id" required>
        <option value="">-- select book --</option>
        <?php while($b = $books->fetch_assoc()): ?>
          <option value="<?=$b['id']?>"><?=htmlspecialchars($b['title'].' — '.$b['author'].' ('.$b['available_copies'].' available)')?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div style="flex:1">
      <label>Member</label>
      <select name="member_id" required>
        <option value="">-- select member --</option>
        <?php while($m = $members->fetch_assoc()): ?>
          <option value="<?=$m['id']?>"><?=htmlspecialchars($m['name'])?></option>
        <?php endwhile; ?>
      </select>
    </div>
    <div style="min-width:150px">
      <label>Borrow Date</label>
      <input type="date" name="borrow_date" value="<?=date('Y-m-d')?>" required>
    </div>
    <div style="min-width:150px">
      <label>Due Date</label>
      <input type="date" name="due_date" value="<?=date('Y-m-d', strtotime('+14 days'))?>" required>
    </div>
    <div>
      <button class="btn" name="borrow" type="submit">Borrow</button>
    </div>
  </form>

  <h3>Recent Transactions</h3>
  <table class="table">
    <thead><tr><th>ID</th><th>Book</th><th>Member</th><th>Borrowed</th><th>Due</th><th>Returned</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php while($t = $transactions->fetch_assoc()): ?>
        <tr>
          <td><?=$t['id']?></td>
          <td><?=htmlspecialchars($t['title'])?></td>
          <td><?=htmlspecialchars($t['name'])?></td>
          <td><?=htmlspecialchars($t['borrow_date'])?></td>
          <td><?=htmlspecialchars($t['due_date'])?></td>
          <td><?=htmlspecialchars($t['return_date'] ?? '')?></td>
          <td><?=$t['status']?></td>
          <td class="actions">
            <?php if ($t['status'] === 'Borrowed'): ?>
              <a href="transactions.php?return=<?=$t['id']?>">Return</a>
            <?php endif; ?>
            <a class="delete" href="transactions.php?delete=<?=$t['id']?>" onclick="return confirm('Delete this record?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require 'templates/footer.php'; ?>
