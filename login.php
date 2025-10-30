<?php include 'config.php'; ?>

<?php
$page = 'login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login | PC J&R Store</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar">
    <div class="logo">💻 PC J&R Store</div>
    <div class="menu">
      <a href="index.php">Home</a>
      <a href="store.php">Store</a>
      <a href="cart.php">Cart</a>
      <a href="login.php" class="<?= $page == 'login' ? 'active' : '' ?>">Login</a>
      <a href="contact.php">Contact</a>
    </div>
    <button class="toggle-btn" id="themeButton">🌙</button>
  </nav>

  <section class="content">
    <h1>Login</h1>
    <form id="loginForm">
      <input type="text" id="username" placeholder="Username" required><br><br>
      <input type="password" id="password" placeholder="Password" required><br><br>
      <button type="submit">Login</button>
    </form>
    <p id="loginMessage"></p>
  </section>

  <footer>&copy; <?= date("Y"); ?> 💻 PC J&R Store. All Rights Reserved.</footer>
  <script src="javascript.js"></script>
</body>
</html>
