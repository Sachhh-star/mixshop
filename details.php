<?php
include 'header.php';
$userEmail = $_SESSION['users']->email;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE email = :email ORDER BY created_at DESC");
$stmt->execute(['email' => $userEmail]);

$orders = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<style>
    .main-content {
        padding: 40px;
        display: flex;
        justify-content: center;
    }

    table {
        width: 100%;
        max-width: 1000px;
        border-collapse: collapse;
        margin-top: 20px;
        color: white;
    }

    th {
        text-align: left;
        padding: 15px;
        background: rgba(59, 130, 246, 0.2);
        border-bottom: 2px solid #3b82f6;
    }

    td {
        padding: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-view {
        background: #3b82f6;
        color: white;
        padding: 5px 15px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-view:hover {
        background: #2563eb;
    }
</style>

<div class="main-content">

    <?php if (count($orders) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Actie</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                    <tr>
                        <td><?= htmlspecialchars($order->name) ?></td>
                        <td><?= htmlspecialchars($order->email) ?></td>
                        <td style="color:#4ade80; font-weight:bold;">&euro; <?= $order->total_price ?></td>
                        <td><?= date("d-m-Y", strtotime($order->created_at)) ?></td>
                        <td>
                            <a href="admin/order_details.php?id=<?= $order->id; ?>" class="btn-view">Bekijk</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <h2 style="color:white;">You haven't placed any orders yet.</h2>
    <?php endif; ?>

</div>

</body>

</html>