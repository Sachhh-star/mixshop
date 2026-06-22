<?php
include 'header.php';



if (isset($_POST['add_to_cart'])) {

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];

    $image = isset($_POST['image']) ? $_POST['image'] : '';
    if (empty($image)) {
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row)
            $image = $row['image'];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity']++;
    } else {
        $_SESSION['cart'][$id] = [
            'name' => $name,
            'price' => $price,
            'image' => $image,
            'quantity' => 1
        ];
    }

    $redirect = (isset($_POST['page']) && $_POST['page'] == 'index.php') ? 'index.php' : 'cart.php';
    if (isset($_POST['return_to'])) {
        header("Location: " . $_POST['return_to']);
    } else {
        header("Location: cart.php");
    }
    exit();
}



if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    unset($_SESSION['cart'][$_GET['id']]);
    header('location:cart.php');
    exit();
}
?>

<style>
    .cart-box {
        background: rgba(30, 41, 59, 0.7);
        width: 100%;
        max-width: 900px;
        margin: 50px auto;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
    }

    h2 {
        margin-top: 0;
        color: #fff;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding-bottom: 20px;
        margin-bottom: 30px;
        font-size: 24px;
    }

    .item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        transition: 0.3s;
    }

    .item:hover {
        background: rgba(255, 255, 255, 0.03);
        border-radius: 8px;
    }

    .cart-img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 8px;
        margin-right: 15px;
        vertical-align: middle;
    }

    .item-info b {
        display: block;
        font-size: 1.1rem;
        color: #fff;
        margin-bottom: 5px;
    }

    .item-meta {
        color: #94a3b8;
        font-size: 0.9rem;
    }

    .total {
        text-align: right;
        font-size: 1.5rem;
        font-weight: 700;
        color: #fff;
        margin: 30px 0;
        padding-top: 20px;
        border-top: 2px solid rgba(255, 255, 255, 0.1);
    }

    .total span {
        color: #4ade80;
    }

    .btn-pay {
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        color: white;
        width: 100%;
        padding: 15px;
        border-radius: 8px;
        text-align: center;
        font-size: 1.1rem;
        font-weight: 600;
        text-decoration: none;
        display: block;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        transition: 0.3s;
    }

    .btn-pay:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
    }

    .btn-del {
        color: #ef4444;
        font-size: 14px;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
        padding: 8px 12px;
        border-radius: 6px;
        background: rgba(239, 68, 68, 0.1);
        transition: 0.3s;
    }

    .btn-del:hover {
        background: rgba(239, 68, 68, 0.2);
    }

    .empty {
        text-align: center;
        padding: 60px;
        color: #94a3b8;
    }

    .empty-link {
        color: #3b82f6;
        text-decoration: none;
        font-weight: bold;
        border-bottom: 2px solid #3b82f6;
    }
</style>

<div class="cart-box">
    <h2><i class="fas fa-shopping-bag"></i> My Shopping Cart</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
        <?php
        $total = 0;
        foreach ($_SESSION['cart'] as $id => $item):
            $subtotal = $item['price'] * $item['quantity'];
            $total += $subtotal;
            ?>
            <div class="item">
                <div class="item-info">
                    <b>
                        <img src="product_foto/<?= htmlspecialchars($item['image']); ?>" class="cart-img" alt="Product">
                        <?= htmlspecialchars($item['name']) ?>
                    </b>

                    <span class="item-meta">
                        <i class="fas fa-tag"></i> €<?= $item['price'] ?> &nbsp;|&nbsp;
                        <i class="fas fa-layer-group"></i> Number: <?= $item['quantity'] ?>
                    </span>
                </div>

                <div class="item-action" style="display:flex; align-items:center; gap: 20px;">
                    <span style="font-weight:bold; font-size: 1.1rem; color: #fff;">€<?= number_format($subtotal, 2) ?></span>

                    <a href="cart.php?action=remove&id=<?= $id; ?>" class="btn-del">
                        <i class="fas fa-trash"></i> Remove
                    </a>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="total">Total: <span>€<?= number_format($total, 2) ?></span></div>
        <a href="checkout.php" class="btn-pay">Pay <i class="fas fa-arrow-right"></i></a>

    <?php else: ?>
        <div class="empty">
            <i class="fas fa-ghost" style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;"></i>
            <p style="font-size: 1.2rem;">Your cart is still empty.</p>
            <br>
            <a href="index.php" class="empty-link">Go back to the shop</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>