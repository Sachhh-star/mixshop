
<?php
 include 'header.php'; 

$category_filter = isset($_GET['category']) ? $_GET['category'] : '';

if ($category_filter) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = :cat ");
    $stmt->execute(['cat' => $category_filter]);
} else {
    $stmt = $pdo->query("SELECT * FROM products ");
    
}

$alle_games = $stmt->fetchAll(PDO::FETCH_ASSOC);

$cat_stmt = $pdo->query("SELECT DISTINCT category FROM products");
$categories = $cat_stmt->fetchAll(PDO::FETCH_ASSOC);
?>



<body> 


    <input type="checkbox" id="filter-toggle" />

   
   

   

    <div class="filter-sidebar">
        <div class="filter-header">
            <h3>Categories</h3>
            <label for="filter-toggle" class="close-filter"><i class='bx bx-x'></i></label>
        </div>
        <ul class="filter-list">
            <li><a href="product.php">Show All</a></li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="product.php?category=<?= htmlspecialchars($cat['category']); ?>">
                        <?= htmlspecialchars(ucfirst($cat['category'])); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <main>
        <section class="hero-title">
            <h1>GAMES COLLECTION</h1>
            <p>Explore the best titles available now</p>

            <label for="filter-toggle" class="filter-trigger-btn">
                <i class='bx bx-filter-alt'></i> Filter Categories
            </label>
        </section>

        <section class="products-container">
            <?php if (count($alle_games) > 0): ?>
                <?php foreach ($alle_games as $row): ?>
                    <div class="product-card">
                        <div class="image-box">
                            <a href="product_info.php?id=<?= $row['id'] ?>">
                                <img src="product_foto/<?= htmlspecialchars($row['image']); ?>"
                                    alt="<?= htmlspecialchars($row['name']); ?>">
                            </a>
                        </div>
                        <div class="card-content">
                            <h3><?= htmlspecialchars($row['name']); ?></h3>
                        
                        <div class="price-row">
                            <span class="price">€<?= number_format($row['price'], 2); ?></span>
                            
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']); ?>">
                                <input type="hidden" name="price" value="<?= $row['price']; ?>">
                                <input type="hidden" name="image" value="<?= $row['image']; ?>">
                                
                                <input type="hidden" name="return_to" value="product.php?category=<?= htmlspecialchars($category_filter); ?>">
                                
                                <button type="submit" name="add_to_cart" class="add-btn">
                                    <i class="bx bx-shopping-bag"></i>
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align:center; width:100%; grid-column: 1 / -1; padding: 50px;">
                <h3 style="color:#94a3b8;">No games found in this category.</h3>
                <a href="product.php" style="color:#3b82f6;">Show all products</a>
            </div>
        <?php endif; ?>
    </section>

    </main>

</body>

</html>