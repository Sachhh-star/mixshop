<?php
session_start();
require_once '../db.php';
$pdo = connectDB();

if (!isset($_SESSION['users']) || $_SESSION['users']->role !== 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $productDelete = $pdo->prepare('DELETE FROM users WHERE id=:id');
    $productDelete->bindParam('id', $id);
    $productDelete->execute();

}
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header('location:login.php');
    exit();
}
$addProduct = $pdo->prepare('SELECT * FROM users');
$addProduct->execute();
$product = $addProduct->fetchAll(PDO::FETCH_OBJ);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Product</title>
    <link rel="stylesheet" href="style_add.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="sidebar">
        <h2><i class="fas fa-shop"></i> MIX SHOP</h2>
        <ul>
            <li><a href="add_product.php"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Orders</a></li>
            <li><a href="adminUser.php" class="active"><i class="fas fa-users"></i> Users</a></li>
            <form action="../Logout.php" method="post">
                <li><button type="submit" name="logout"><i class="fas fa-sign-out-alt"></i> Log Out</button>

                </li>
            </form>
        </ul>
    </div>
    <div class="main-content">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($product as $p): ?>
                    <tr>
                        <td><?= $p->id; ?></td>
                        <td><?= htmlspecialchars($p->name); ?></td>
                        <td><?= $p->email; ?></td>
                        <td><?= $p->role; ?></td>
                        <td>
                            <a href="edit_user.php?id=<?= $p->id; ?>" class="btn-edit">Update</a>

                            <a href="adminUser.php?delete=<?= $p->id; ?>" class="btn-delete"
                                onclick="return confirm('Are you sure?')" name="delete">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</table>

</html>