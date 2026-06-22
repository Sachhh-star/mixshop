<?php
session_start();
include '../db.php';
$pdo = connectDB();
if (!isset($_SESSION['users']) || $_SESSION['users']->role !== 'admin') {
    header('location: login.php');
    exit();
}
$stmt = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC');
$orders = $stmt->fetchAll(PDO::FETCH_OBJ);


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_add.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <title>product</title>
    <style>
        
        
    </style>
</head>

<body>
    <div class="sidebar">

        <h2><i class="fas fa-shop"></i> MIX SHOP</h2>
        <ul>
            <li><a href="add_product.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php" class="active"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="adminUser.php"><i class="fas fa-users"></i> Users</a></li>
            <form action="../Logout.php" method="post">
                <li><button type="submit" name="logout"><i class="fas fa-sign-out-alt"></i> Log Out</button>

                </li>
            </form>
        </ul>
    </div>





    <div class="main-content">
        <table>
                <tr>
                    <th>name</th>
                    <th>email</th>
                    <th>total_price</th>
                    <th>Time</th>
                    <th>Order</th>

                </tr>
                
            <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= $order->name ?></td>
                        <td><?= $order->email ?></td>
                        <td>&euro; <?= $order->total_price ?></td>
                        <td><?= $order->created_at ?></td>
                        <td><a href="order_details.php?id=<?= $order->id; ?>" class="btn-product">View</a></td>
                    </tr>
                </div>

            <?php endforeach; ?>
        </table>
    </div>

</body>

</html>