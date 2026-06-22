<?php
session_start();
require_once '../db.php';
$pdo = connectDB();
if(isset($_POST['index'])){
if (!isset($_SESSION['users']) || $_SESSION['users']->role !== 'admin') {
    header("Location: ../index.php");
    exit();
}else{
    header("Location:orders.php") ;
    exit();
}

}


if (!isset($_GET['id'])) {
    header("Location: orders.php");
    exit();
}

$order_id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$order_id]);
$order = $stmt->fetch(PDO::FETCH_OBJ);

if (!$order) {
    echo "Bestelling niet gevonden.";
    exit();
}

$stmtDetails = $pdo->prepare("SELECT * FROM order_details WHERE order_id = ?");
$stmtDetails->execute([$order_id]);
$items = $stmtDetails->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order #<?= $order->id; ?> Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            min-height: 100vh;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px 0;
        }

        .container {
            width: 90%;
            max-width: 800px;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        /* Header Sectie */
        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding-bottom: 20px;
            margin-bottom: 20px;
        }

        .order-header h1 {
            margin: 0;
            font-size: 1.8rem;
            color: #fff;
        }

        

        .customer-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-box h3 {
            font-size: 1.1rem;
            color: #d017c7; /* Accent kleur */
            margin-bottom: 5px;
        }

        .info-box p {
            margin: 0;
            color: #eee;
            line-height: 1.5;
            font-size: 0.95rem;
        }

        .label {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #888;
            margin-bottom: 5px;
            display: block;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 20px;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 15px;
            overflow: hidden;
        }

        th {
            background-color: rgba(0, 77, 186, 0.6);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: #ddd;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: rgba(255, 255, 255, 0.05);
        }

        /* Totalen */
        .total-section {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 1.2rem;
        }

        .total-label {
            margin-right: 15px;
            color: #ccc;
        }

        .total-amount {
            font-weight: 700;
            color: #fff;
            background: linear-gradient(90deg, #441592, #d017c7);
            padding: 10px 20px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(208, 23, 199, 0.4);
        }

        .actions {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }

        .btn {
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-back {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ccc;
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-color: #fff;
        }

        .btn-print {
            background: #004dba;
            color: white;
            box-shadow: 0 4px 10px rgba(0, 77, 186, 0.4);
        }

        .btn-print:hover {
            background: #003a8c;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .container { padding: 20px; width: 95%; }
            .customer-info { grid-template-columns: 1fr; }
            .order-header { flex-direction: column; align-items: flex-start; gap: 10px; }
            .actions { flex-direction: column; gap: 10px; }
            .btn { width: 100%; justify-content: center; box-sizing: border-box; }
        }
    </style>
</head>

<body>

    <div class="container">
        
        <div class="order-header">
            <h1>Order</h1>
            <span class="order-date"><i class="far fa-calendar-alt"></i> <?= date("d-m-Y H:i", strtotime($order->created_at)); ?></span>
        </div>

        <div class="customer-info">
            <div class="info-box">
                <span class="label">Customer information</span>
                <h3><?= htmlspecialchars($order->name); ?></h3>
                <p><i class="fas fa-envelope"></i> <?= htmlspecialchars($order->email); ?></p>
            </div>
            <div class="info-box">
                <span class="label">Shipping address</span>
                <p><i class="fas fa-map-marker-alt"></i> <?= nl2br(htmlspecialchars($order->address)); ?></p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Number</th>
                    <th style="text-align:right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td>
                            <i class="fas fa-gamepad" style="color:#d017c7; margin-right:8px;"></i>
                            <?= htmlspecialchars($item->product_name); ?>
                        </td>
                        <td>€ <?= $item->price; ?></td>
                        <td>x <?= $item->quantity; ?></td>
                        <td style="text-align:right;">€ <?= number_format($item->price * $item->quantity, 2); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="total-section">
            <span class="total-label">Total paid:</span>
            <span class="total-amount">€ <?= $order->total_price; ?></span>
        </div>

        <div class="actions">
            <form  method="POST">
            <button name="index" class="btn btn-back">← Back to overview</button></form>
            <a href="#" onclick="window.print()" class="btn btn-print"><i class="fas fa-print"></i> Print Bon</a>
        </div>

    </div>

</body>
</html>