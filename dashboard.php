<?php
session_start();
// For demo, let's say user is logged in as 'Tanvir Parvez'
if (!isset($_SESSION['user'])) {
    $_SESSION['user'] = 'Tanvir Parvez';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Library System Dashboard</title>
<style>
/* Reset & base */
* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(135deg, #e3f2fd 0%, #ffffff 100%);
  color: #2c3e50;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  line-height: 1.6;
  font-size: 16px;
}

/* Navigation */
nav {
  background: #ffffff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.07);
  padding: 0 30px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 64px;
  position: sticky;
  top: 0;
  z-index: 100;
}

nav .logo {
  font-weight: 800;
  font-size: 1.5rem;
  color: #007bff;
  text-decoration: none;
  letter-spacing: 1px;
  user-select: none;
  transition: color 0.3s ease;
}
nav .logo:hover {
  color: #0056b3;
}

nav ul {
  list-style: none;
  display: flex;
  gap: 1.4rem;
  align-items: center;
}
nav ul li a {
  color: #34495e;
  font-weight: 600;
  text-decoration: none;
  padding: 10px 16px;
  border-radius: 8px;
  transition: background-color 0.3s ease, color 0.3s ease;
  user-select: none;
}
nav ul li a:hover {
  background-color: #d6e9ff;
  color: #007bff;
  box-shadow: 0 2px 8px rgba(0,123,255,0.3);
}

nav .user-greeting {
  margin-right: 20px;
  font-weight: 600;
  font-size: 0.95rem;
  color: #34495e;
  user-select: none;
}

nav .logout-btn {
  background: #e74c3c;
  border: none;
  color: white;
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 700;
  cursor: pointer;
  box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3);
  transition: background-color 0.3s ease, box-shadow 0.3s ease;
  user-select: none;
}
nav .logout-btn:hover {
  background-color: #c0392b;
  box-shadow: 0 6px 15px rgba(192, 57, 43, 0.5);
}

/* Main content */
main {
  flex-grow: 1;
  padding: 50px 25px;
  max-width: 1000px;
  margin: 0 auto 60px;
}

.dashboard-box {
  background: #ffffff;
  border-radius: 16px;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  padding: 40px 45px;
  transition: box-shadow 0.3s ease;
}
.dashboard-box:hover {
  box-shadow: 0 14px 45px rgba(0,0,0,0.15);
}

.dashboard-box h2 {
  font-weight: 800;
  font-size: 2rem;
  margin-bottom: 20px;
  color: #2c3e50;
  letter-spacing: 0.03em;
}

.dashboard-box p {
  font-size: 1.1rem;
  margin-bottom: 25px;
  color: #555;
}

.quick-links a {
  display: inline-block;
  margin-right: 25px;
  text-decoration: none;
  font-weight: 700;
  color: #007bff;
  font-size: 1.05rem;
  padding: 10px 18px;
  border-radius: 12px;
  background: #e7f1ff;
  box-shadow: 0 3px 6px rgba(0,123,255,0.1);
  transition: background-color 0.3s ease, color 0.3s ease, transform 0.2s ease;
  user-select: none;
}
.quick-links a:hover {
  background-color: #007bff;
  color: #fff;
  box-shadow: 0 6px 12px rgba(0,123,255,0.4);
  transform: translateY(-2px);
}

/* Footer */
footer {
  text-align: center;
  padding: 20px 15px;
  background-color: #ffffff;
  font-size: 0.9rem;
  color: #7f8c8d;
  box-shadow: inset 0 1px 0 rgba(255,255,255,0.7);
  user-select: none;
}

/* Responsive */
@media (max-width: 700px) {
  nav {
    flex-wrap: wrap;
    height: auto;
    padding: 15px 20px;
  }
  nav .user-greeting {
    flex-basis: 100%;
    margin-bottom: 12px;
    text-align: center;
    order: 3;
  }
  nav ul {
    flex-basis: 100%;
    justify-content: center;
    margin-bottom: 12px;
    order: 2;
    gap: 12px;
  }
  nav ul li a, nav .logout-btn {
    padding: 8px 12px;
    font-size: 0.9rem;
  }
  main {
    padding: 30px 20px;
    margin-bottom: 40px;
  }
  .dashboard-box {
    padding: 30px 25px;
  }
  .dashboard-box h2 {
    font-size: 1.6rem;
  }
  .quick-links a {
    font-size: 1rem;
    padding: 8px 14px;
    margin-right: 15px;
  }
}

</style>
</head>
<body>
  <nav>
    <a href="dashboard.php" class="logo">Library System</a>
    <div class="user-greeting">Hello, <?php echo htmlspecialchars($_SESSION['user']); ?></div>
    <ul>
      <li><a href="books.php">Books</a></li>
      <li><a href="members.php">Members</a></li>
      <li><a href="transactions.php">Transactions</a></li>
      <li><form action="logout.php" method="post" style="display:inline;">
            <button class="logout-btn" type="submit">Logout</button>
          </form></li>
    </ul>
  </nav>

  <main>
    <section class="dashboard-box">
      <h2>Dashboard</h2>
      <p>Quick access:</p>
      <div class="quick-links">
        <a href="books.php">Manage Books</a>
        <a href="members.php">Manage Members</a>
        <a href="transactions.php">Borrow / Return</a>   
      </div>
    </section>
  </main>

  <footer>
    &copy; 2025 Library System
  </footer>
</body>
</html>
