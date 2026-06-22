<?php
include 'header.php';
$sql = "SELECT * FROM products WHERE category = 'games' LIMIT 5 ";
$games_stmt = $pdo->query($sql);
$alle_producten = $games_stmt->fetchAll(PDO::FETCH_ASSOC);
$mysql = "SELECT * FROM products WHERE category = 'accessories' LIMIT 5 ";
$acc_stmt = $pdo->query($mysql);
$producten = $acc_stmt->fetchAll(PDO::FETCH_ASSOC);
if (isset($_POST['shop'])) {
    header("Location: product.php");
    exit();
}
if (isset($_GET['games'])) {
    header("Location: product.php?category=games");
    exit();
}
if (isset($_GET['accessories'])) {
    header("Location: product.php?category=accessories");
    exit();

}

?>
<main>
    <section>
        <div class="main">
            <div class="contaeine">
                <h1><span>MIX</span>SHOP</h1>
                <h2>Discover Tomorrow's Tech Today</h2>
                <form method="POST">
                    <button class="main_btn" name="shop">SHOP NOW</button>
                </form>
            </div>
        </div>
    </section>
    <section>
        <div class="trending-container">
            <span>Trending</span>
            <div class="trendingHeader">
                <h1>Trending Game</h1>
                <form method="GET">
                    <button class="btn_class" name="games">View all</button>
                </form>
            </div>
            <div class="trending-cards">
                <?php foreach ($alle_producten as $row): ?>
                    <div class="card">
                        <a href="product_info.php?id=<?= $row['id'] ?>"><img src="product_foto/<?= $row['image']; ?>"
                                class="card-img"></a>
                        <div class="card-info">
                            <div class="card-name">
                                <p>Game</p>
                                <h3><?= $row['name']; ?></h3>
                                <h4 style="color: green; font-size:24px;">&euro; <?= $row['price']; ?></h4>
                            </div>
                            <form action="cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <input type="hidden" name="name" value="<?= $row['name']; ?>">
                                <input type="hidden" name="price" value="<?= $row['price']; ?>">
                                <input type="hidden" name="image" value="<?= $row['image']; ?>">

                                <input type="hidden" name="return_to" value="index.php">

                                <button type="submit" name="add_to_cart" class="btn-icon">
                                    <i class="bx bx-shopping-bag"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="trending-container">
            <span>Accessories</span>
            <div class="trendingHeader">
                <h1>Accessories</h1>
                <form method="GET">
                    <button class="btn_class" name="accessories">View all</button>
                </form>
            </div>
            <div class="trending-cards">
                <?php foreach ($producten as $row): ?>
                    <div class="card">
                        <a href="product_info.php?id=<?= $row['id'] ?>"><img src="product_foto/<?= $row['image']; ?>"
                                class="card-img"></a>
                        <div class="card-info">
                            <div class="card-name">
                                <p>Accessory</p>
                                <h3><?= $row['name']; ?></h3>
                                <h4 style="color: green; font-size:24px;">&euro; <?= $row['price']; ?></h4>
                            </div>
                            <form action="cart.php" method="POST" style="display:inline;">
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <input type="hidden" name="name" value="<?= $row['name']; ?>">
                                <input type="hidden" name="price" value="<?= $row['price']; ?>">
                                <input type="hidden" name="image" value="<?= $row['image']; ?>">
                                <input type="hidden" name="return_to" value="index.php">

                                <button type="submit" name="add_to_cart" class="btn-icon">
                                    <i class="bx bx-shopping-bag"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php
include 'footer.php'; ?>