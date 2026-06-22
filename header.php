<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

require_once 'db.php';
$pdo = connectDB();

$total_items = 0;
if (isset($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $item) {
    $total_items += $item['quantity'];
  }
}
if (isset($_GET['submit'])) {
  header('location:login.php');
  exit();
}
$isLoggedIn = isset($_SESSION['users']);
$userRole = $isLoggedIn ? $_SESSION['users']->role : null;
$isCustomer = ($userRole === 'customer');
$userName = $isCustomer ? $_SESSION['users']->name : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />    
    <link rel="stylesheet" href="overus.css" />
  <link rel="stylesheet" href="style_login_register.css">


  <link rel="stylesheet" href="style1.css">
  <link rel="stylesheet" href="style_footer.css">
  <link rel="stylesheet" href="style_product.css">
  <link rel="shortcut icon" href="icon.png" type="image/x-icon">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Science+Gothic:wght@100..900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="style_pass.css">
</head>

<body>
  <header>
    <nav class="top-header">
      <input type="checkbox" id="mobile-menu-wisslenknop" class="menu" />
      <div class="header-links">
        <a href="index.php">Mix<span>Shop</span></a>
      </div>
      <div class="container">
        <a href="index.php">Home</a>
        <a href="product.php">Shop</a>
        <a href="about_us.php">About us</a>
        <a href="contact.php">Contact</a>
        <a href="cart.php" style="position: relative; margin-right: 15px;">Cart
          <i class="bx bx-cart-download"></i>
          <?php if ($total_items > 0): ?>
            <span class="cart-badge"><?= $total_items ?></span>
          <?php endif; ?>
        </a>
        <?php if ($isCustomer): ?>
          <div class="logged-in-container">
            <div class="user-mini-profile">
              <div class="nav-avatar">
                <a href="users.php"> <?php echo mb_substr($userName, 0, 1, "UTF-8"); ?></a>
              </div>
              <span class="nav-username"><?php echo htmlspecialchars($userName); ?></span>
            </div>
            </form>
            <form action="logout.php" method="POST" style="margin: 0;">
              <button type="submit" name="logout" class="nav-logout-btn">Log Out</button>
            </form>
          </div>
        <?php else: ?>
          <form method="GET" style="margin:0;">
            <button type="submit" class="btn_class" name="submit">Sign in</button>
          </form>
        <?php endif; ?>
      </div>
      <label for="mobile-menu-wisslenknop" id="mobile-menu">&#9776;</label>
      <div id="mobile" class="container">
        <a href="index.php">Home</a>
        <a href="product.php">Shop</a>
        <a href="about_us.php">About us</a>
        <a href="contact.php">Contact</a>
        <a href="cart.php" style="position: relative; margin-right: 15px;">Cart
          <i class="bx bx-cart-download"></i>
          <?php if ($total_items > 0): ?>
            <span class="cart-badge"><?= $total_items ?></span>
          <?php endif; ?>
        </a>
        <?php if ($isCustomer): ?>
          <div class="nav-avatar">
                <a href="users.php"> <?php echo mb_substr($userName, 0, 1, "UTF-8"); ?></a>
              </div>
          <div style="text-align:center; color:white; padding:10px;">Hi, <?= htmlspecialchars($userName) ?></div>
          <form action="logout.php" method="POST">
            <button type="submit" name="logout" class="btn_class" style="width: calc(100% - 60px); margin: 10px 30px;">Log
              Out</button>
          </form>
        <?php else: ?>
          <form method="GET">
            <button type="submit" name="submit" class="btn_class">Sign in</button>
          </form>
        <?php endif; ?>
      </div>
    </nav>
  </header>
</body>
</html>