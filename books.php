<?php
require 'templates/header.php';
if (!isset($_SESSION['user_id'])) { header('Location: login.php'); exit(); }

// Add or update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['save_book'])) {
        $title = trim($_POST['title']);
        $author = trim($_POST['author']);
        $isbn = trim($_POST['isbn']);
        $year = empty($_POST['published_year']) ? null : $_POST['published_year'];
        $total = (int)$_POST['total_copies'];

        if (!empty($_POST['book_id'])) {
            // update
            $id = (int)$_POST['book_id'];
            // adjust available copies if total changed
            $stmt = $conn->prepare("SELECT total_copies, available_copies FROM books WHERE id=?");
            $stmt->bind_param('i',$id); $stmt->execute(); $r = $stmt->get_result()->fetch_assoc();
            $delta = $total - (int)$r['total_copies'];
            $new_available = max(0, (int)$r['available_copies'] + $delta);

            $stmt = $conn->prepare("UPDATE books SET title=?,author=?,isbn=?,published_year=?,total_copies=?,available_copies=? WHERE id=?");
            $stmt->bind_param('sssisii',$title,$author,$isbn,$year,$total,$new_available,$id);
            $stmt->execute();
        } else {
            $available = $total;
            $stmt = $conn->prepare("INSERT INTO books (title,author,isbn,published_year,total_copies,available_copies) VALUES (?,?,?,?,?,?)");
            $stmt->bind_param('sssiis',$title,$author,$isbn,$year,$total,$available);
            $stmt->execute();
        }
        header('Location: books.php'); exit();
    }
}

// Delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare('DELETE FROM books WHERE id=?');
    $stmt->bind_param('i',$id); $stmt->execute();
    header('Location: books.php'); exit();
}

// edit fetch
$editBook = null;
if (isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $stmt = $conn->prepare('SELECT * FROM books WHERE id=? LIMIT 1');
    $stmt->bind_param('i',$id); $stmt->execute(); $editBook = $stmt->get_result()->fetch_assoc();
}

// list
$res = $conn->query('SELECT * FROM books ORDER BY id DESC');
?>
<div class="main-card">
  <h2>Books</h2>
  <form method="post" style="margin-bottom:14px">
    <input type="hidden" name="book_id" value="<?=htmlspecialchars($editBook['id'] ?? '')?>">
    <div class="form-row">
      <div class="col"><input name="title" placeholder="Title" value="<?=htmlspecialchars($editBook['title'] ?? '')?>" required></div>
      <div class="col"><input name="author" placeholder="Author" value="<?=htmlspecialchars($editBook['author'] ?? '')?>" required></div>
    </div>
    <div class="form-row">
      <div class="col"><input name="isbn" placeholder="ISBN" value="<?=htmlspecialchars($editBook['isbn'] ?? '')?>"></div>
      <div class="col"><input name="published_year" placeholder="Year" value="<?=htmlspecialchars($editBook['published_year'] ?? '')?>"></div>
    </div>
    <div class="form-row">
      <div class="col"><input name="total_copies" type="number" min="1" value="<?=htmlspecialchars($editBook['total_copies'] ?? 1)?>" required></div>
      <div class="col"><button class="btn" type="submit" name="save_book"><?=isset($editBook) ? 'Update Book' : 'Add Book'?></button></div>
    </div>
  </form>

  <table class="table">
    <thead>
      <tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Year</th><th>Available</th><th>Actions</th></tr>
    </thead>
    <tbody>
      <?php while($row = $res->fetch_assoc()): ?>
        <tr>
          <td><?=$row['id']?></td>
          <td><?=htmlspecialchars($row['title'])?></td>
          <td><?=htmlspecialchars($row['author'])?></td>
          <td><?=htmlspecialchars($row['isbn'])?></td>
          <td><?=htmlspecialchars($row['published_year'])?></td>
          <td><?=$row['available_copies']?> / <?=$row['total_copies']?></td>
          <td class="actions">
            <a href="books.php?edit=<?=$row['id']?>">Edit</a>
            <a class="delete" href="books.php?delete=<?=$row['id']?>" onclick="return confirm('Delete this book?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
<?php require 'templates/footer.php'; ?>
