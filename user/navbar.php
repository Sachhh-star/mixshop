<?php
include 'header.php';

if (isset($_POST['add_to_cart'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $image = $_POST['image'];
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

    if (isset($_POST['page']) && $_POST['page'] == 'index.php') {
        header("Location: index.php");
    } else {
        header("Location: cart.php");
    }
    exit();
}

if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $remove_id = $_GET['id'];

    unset($_SESSION['cart'][$remove_id]);
    header('location: cart.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>Winkelwagen</title>
    <style>
        /* body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f172a;
            background-image: radial-gradient(at 0% 0%, hsla(253, 16%, 7%, 1) 0, transparent 50%),
                radial-gradient(at 50% 0%, hsla(225, 39%, 30%, 1) 0, transparent 50%);
            color: #fff;
           
            justify-content: center;
            padding-top: 60px;
            margin: 0;
            min-height: 100vh;
        }  */

        .cart-img {
            width: 60px;
            /* Maak hem klein */
            height: 60px;
            object-fit: cover;
            /* Zorgt dat het plaatje niet uitrekt */
            border-radius: 8px;
            margin-right: 15px;
            vertical-align: middle;
        }

        .contaner {
            background: rgba(30, 41, 59, 0.7);
            width: 100%;
            max-width: 800px;
            border-radius: 16px;
            margin-top: 100px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
            padding: 40px;
            backdrop-filter: blur(10px);
            text-align: center;
            margin: auto;
            margin-top: 100px;

        }

        h2 {
            margin-top: 0;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 20px;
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

        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            display: block;


            transition: 0.3s;
        }

        .btn-pay {
            background: linear-gradient(135deg, #3b82f6, #8b5cf6);
            /* Paars/Blauwe gradient */
            color: white;
            margin: -30px;
            margin-bottom: 20px;
            width: 100%;
            text-align: center;
            font-size: 19px;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.4);
        }

        .btn-pay:hover {
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.6);
        }

        .btn-del {
            color: #ef4444;
            cursor: pointer;
            font-size: 15px;
            text-decoration: none;
            padding: 10px;
            border-radius: 10px;
            transition: 0.3s;
        }



        .btn-del:hover {
            color: #ff0000;
            text-decoration: underline;
            background: rgba(255, 255, 255, 0.1);
        }

        .empty {
            text-align: center;
            color: #94a3b8;
            padding: 60px;
        }

        .empty-link {
            color: #3b82f6;
            text-decoration: none;
            font-weight: bold;
            border-bottom: 2px solid #3b82f6;
        }
    </style>
</head>

<body>
    <div class="contaner">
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

                        <b><img src="product_foto/<?= $item['image']; ?>"
                                class="cart-img"><?= htmlspecialchars($item['name']) ?></b>
                        <span class="item-meta">
                            <i class="fas fa-tag"></i> €<?= $item['price'] ?> &nbsp;|&nbsp;
                            <i class="fas fa-layer-group"></i> Number: <?= $item['quantity'] ?>
                        </span>
                    </div>
                    <div class="item-action" style="display:flex; align-items:center; gap: 20px;">
                        <span
                            style="font-weight:bold; font-size: 1.1rem; color: #fff;">&euro;<?= number_format($subtotal, 2) ?></span>

                        <a href="cart.php?action=remove&id=<?= $id; ?>" class="btn-del">
                            <i class="fas fa-trash"></i> Remove
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>

            <div class="total">Total: <span>€<?= number_format($total, 2) ?></span></div>
            <a href="checkout.php" class="btn btn-pay"> Pay <i class="fas fa-arrow-right"></i></a>

        <?php else: ?>
            <div class="empty">
                <i class="fas fa-ghost" style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;"></i>
                <p style="font-size: 20px;">Your cart is still empty.</p>
                <br>
                <a href="index.php" class="empty-link">Go back to the shop</a>
            </div>
        <?php endif; ?>
    </div>

 <?php
include 'footer.php';?>