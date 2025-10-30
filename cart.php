<?php include 'config.php'; ?>

<?php
$page = 'cart';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cart | PC Store</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar">
    <div class="logo">💻 PC Store</div>
    <div class="menu">
      <a href="index.php">Home</a>
      <a href="store.php">Store</a>
      <a href="cart.php" class="<?= $page == 'cart' ? 'active' : '' ?>">Cart</a>
      <a href="login.php">Login</a>
      <a href="contact.php">Contact</a>
    </div>
    <button class="toggle-btn" id="themeButton">🌙</button>
  </nav>

  <section class="content">
    <h1>Your Cart</h1>
    <table id="cartTable">
      <thead>
        <tr>
          <th>Product</th>
          <th>Price (₱)</th>
        </tr>
      </thead>
      <tbody id="cartItems"></tbody>
      <tfoot>
        <tr>
          <td><strong>Total</strong></td>
          <td id="cartTotal">₱0</td>
        </tr>
      </tfoot>
    </table>
    <button id="clearCartBtn">🗑️ Clear Cart</button>
    <p id="cartMessage"></p>
  </section>

  <footer>&copy; <?= date("Y"); ?> PC Store. All Rights Reserved.</footer>
  <script src="javascript.js"></script>
</body>
</html>
