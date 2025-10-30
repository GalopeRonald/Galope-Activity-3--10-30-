<?php
include 'config.php';

$sql = "SELECT * FROM products";
$result = $conn->query($sql);
?>
<?php 
$page = 'store';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Store | PC Store</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <nav class="navbar">
    <div class="logo">💻 PC Store</div>
    <div class="menu">
      <a href="index.php">Home</a>
      <a href="store.php" class="<?php echo $page == 'store' ? 'active' : ''; ?>">Store</a>
      <a href="cart.php">Cart</a>
      <a href="login.php">Login</a>
      <a href="contact.php">Contact</a>
    </div>
    <button class="toggle-btn" id="themeButton">🌙</button>
  </nav>

  <section class="content">
    <h1>Our Products</h1>
    <div class="store-grid">
      <?php
      $products = [
        ["Gaming PC", 50000, "High performance desktop for gamers.", "img/pc store4.jpg"],
        ["Laptop", 45000, "Portable and powerful for work and play.", "img/pc store5.jpg"],
        ["Accessories", 500, "Keyboards, mice, and more.", "img/pc store6.jpg"]
      ];

      foreach ($products as $p) {
        // Check if image file exists
        $image = file_exists($p[3]) ? $p[3] : 'img/no-image.jpg';

        echo "
        <div class='card'>
          <img src='{$image}' alt='{$p[0]}'>
          <h3>{$p[0]}</h3>
          <p>₱{$p[1]} - {$p[2]}</p>
          <button class='add-cart' data-product='{$p[0]}' data-price='{$p[1]}'>Add to Cart</button>
        </div>";
      }
      ?>
    </div>
  </section>

  <footer>&copy; <?php echo date('Y'); ?> PC Store. All Rights Reserved.</footer>
  <script src="javascript.js"></script>
</body>
</html>
