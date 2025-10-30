<?php
$page = 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Home | PC Store</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  
  <nav class="navbar">
    <div class="logo">💻 PC Store</div>
    <div class="menu">
      <a href="index.php" class="<?= $page == 'home' ? 'active' : '' ?>">Home</a>
      <a href="store.php">Store</a>
      <a href="cart.php">Cart</a>
      <a href="login.php">Login</a>
      <a href="contact.php">Contact</a>
    </div>
    <button class="toggle-btn" id="themeButton">🌙</button>
  </nav>

  <section class="content">
    <h1>Welcome to PC Store</h1>
    <p>Find your perfect computer setup today!</p>

    <div class="store-grid">
      <?php
      $products = [
        ["Gaming PC", 50000, "High performance desktop for gamers.", "img/pc store4.jpg"],
        ["Laptop", 35000, "Portable and powerful for work and play.", "img/pc store5.jpg"],
        ["Accessories", 1200, "Keyboards, mice, and more.", "img/pc store6.jpg"]
      ];

      foreach ($products as $p) {
        // Check if image file exists
        $image = file_exists($p[3]) ? $p[3] : 'img/no-image.jpg';

        echo "
        <div class='card'>
          <img src='{$image}' alt='{$p[0]}'>
          <h3>{$p[0]}</h3>
          <p>₱{$p[1]} - {$p[2]}</p>
        </div>";
      }
      ?>
    </div>
  </section>

  <footer>&copy; <?= date("Y"); ?> PC Store. All Rights Reserved.</footer>
  <script src="javascript.js"></script>
</body>
</html>
