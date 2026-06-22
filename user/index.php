<?php
session_start();
$_SESSION['logout'];
// Logout Logic

// Session & Role Check
if (isset($_SESSION['users'])) {
    if ($_SESSION['users']->role === "customer") {
        $userName = $_SESSION['users']->name;
    } else {
        header("location:login.php");
        exit();
    }
} else {
    header('location:login.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Mixshop</title>
    <link rel="stylesheet" href="style_user.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>

    <nav class="navbar">
        <a href="#" class="logo"><span>MIX</span>SHOP</a>

        <div class="right-section">
            <a href="cart.php" class="cart-icon-container">
                <i class='bx bx-cart'></i>
                <span class="cart-badge">0</span>
            </a>

            <div class="user-section">

                <div class="user-info">
                    <div class="avatar">
                        <?php echo mb_substr($userName, 0, 1, "UTF-8"); ?>
                    </div>
                    <div class="user-name">
                        <span>Welcome back,</span>
                        <?php echo $userName; ?>
                    </div>
                </div>

                <div style="width: 1px; height: 25px; background: rgba(255,255,255,0.1); margin: 0 5px;"></div>

                <form action="logout.php" method="POST" style="margin:0;">
                    <button type="submit" name="logout" class="logout-btn">Log Out</button>
                </form>
            </div>
        </div>
    </nav>
    <main>
        
    </main>

</body>

</html>