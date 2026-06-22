<?php
include 'header.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "<div style='padding:100px; text-align:center;'><h2>Product not found!</h2></div>";
        include 'footer.php';
        exit();
    }
} else {
    echo "location:='index.php';";
    exit();
}
?>

<style>
    .product-page-container {
        max-width: 1200px;
        margin: 40px auto;
        padding: 0 20px;
        display: flex;
        gap: 50px;
        align-items: flex-start;
    }

    .left-col {
        flex: 1.5;
    }

    .main-img {
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .desc-box {
        margin-top: 30px;
    }

    .desc-box h2 {
        font-size: 24px;
        color: #fff;
        margin-bottom: 15px;
        font-weight: 700;
        border-left: 4px solid #3b82f6;
        padding-left: 15px;
    }

    .desc-box p {
        color: #b0b5c1;
        line-height: 1.8;
        font-size: 15px;
    }

   .right-col {
        flex: 1;
        max-width: 400px;
        position: sticky;
        top: 100px;
    }

    .buy-card {
        background: #1b1e247f;
        padding: 30px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3);
    }

    .game-title {
        font-size: 28px;
        font-weight: 800;
        line-height: 1.2rem;
        margin-bottom: 20px;
        color: white;
    }



    .price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .old-price {
        text-decoration: line-through;
        color: #777;
        font-size: 16px;
    }

    .final-price {
        font-size: 32px;
        font-weight: 800;
        color: #fff;
    }

    .btn-buy {
        background: linear-gradient(90deg, #8b5cf6, #d946ef);
        color: white;
        width: 100%;
        padding: 15px;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
        text-transform: uppercase;
        letter-spacing: 1px;
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);
    }

    .btn-buy:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(139, 92, 246, 0.5);
    }

    .details-grid {
        margin-top: 20px;
        font-size: 13px;
    }

    .detail-item {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        color: #94a3b8;
    }

    .detail-item span:last-child {
        color: white;
        font-weight: 600;
    }

    .options-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
        margin-bottom: 20px;
    }

    .select-box {
        background: #23262e;
        border: 1px solid #2f343d;
        color: #fff;
        padding: 12px;
        border-radius: 8px;
        width: 100%;
        font-size: 14px;
        outline: none;
        cursor: pointer;
        font-family: 'Poppins', sans-serif;
    }
</style>

<div class="product-page-container">

    <div class="left-col">
        <img src="product_foto/<?= htmlspecialchars($product['image']); ?>" class="main-img" alt="Game">

        <div class="desc-box">
            <h2>About this game</h2>
            <p><?= nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>
    </div>

    <div class="right-col">
        <div class="buy-card">
            <h1 class="game-title"><?= htmlspecialchars($product['name']); ?></h1>



            <div class="price-row">
                <div>
                    <div class="old-price">€ <?= $product['price'] * 1.2; ?></div>
                    <div style="color:#d946ef; font-weight:bold; font-size:12px;">-20% DISCOUNT</div>
                </div>
                <div class="final-price">€ <?= $product['price']; ?></div>
            </div>
            <div class="options-grid">
                <select class="select-box">
                    <option>PC</option>
                </select>

            </div>

            <form action="cart.php" method="POST" class="action-buttons">
                <input type="hidden" name="id" value="<?= $product['id']; ?>">
                <input type="hidden" name="name" value="<?= htmlspecialchars($product['name']); ?>">
                <input type="hidden" name="price" value="<?= $product['price']; ?>">

                <input type="hidden" name="return_to" value="product_info.php?id=<?= $product['id']; ?>">

                <button type="submit" name="add_to_cart" class="btn-buy">
                    <i class="fas fa-shopping-cart"></i> In Shopping Cart
                </button>
            </form>
            <div class="details-grid">
                <div class="detail-item">
                    <span>category</span><span><?= htmlspecialchars($product['category']); ?></span>
                </div>

                <?php if (strtolower($product['category']) == 'games'): ?>
                    <div class="detail-item"><span>Platform</span><span>PC (Steam)</span></div>
                    <div class="detail-item"><span>region</span><span>Worldwide</span></div>
                <?php else: ?>
                    <div class="detail-item"><span>guarantee</span><span>2 Years</span></div>
                    <div class="detail-item"><span>Shipping</span><span>Free</span></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php include 'footer.php'; ?>