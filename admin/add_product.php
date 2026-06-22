<?php

session_start();

require_once '../db.php';
$pdo = connectDB();

if (!isset($_SESSION['users']) || $_SESSION['users']->role !== 'admin') {
    header("Location: ../login.php");
    exit();
} else {
    $userName = $_SESSION['users']->name;
}

if (isset($_POST['addProduct'])) {
    $addProduct = $pdo->prepare("INSERT INTO products(name,price,description,image,category) VALUES(:name,:price,:description,:image,:category) ");
    $addProduct->bindParam('name', $_POST['name']);
    $addProduct->bindParam('price', $_POST['price']);
    $addProduct->bindParam('description', $_POST['description']);


    $image = isset($_POST['image']) ? $_POST['image'] : '';
    $addProduct->bindParam('image', $image);

    $addProduct->bindParam('category', $_POST['category']);

    $addProduct->execute();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $productDelete = $pdo->prepare('DELETE FROM products WHERE id=:id');
    $productDelete->bindParam('id', $id);
    $productDelete->execute();
}



$addProduct = $pdo->prepare('SELECT * FROM products');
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
        <div class="user-name">
            <span>Welcome back,</span>
            <?php echo $userName; ?>
        </div>
        <h2><i class="fas fa-shop"></i> MIX SHOP</h2>
        <ul>
            <li><a href="add_product.php" class="active"><i class="fas fa-box"></i> Products</a></li>
            <li><a href="orders.php"><i class="fas fa-shopping-cart"></i> Bestellingen</a></li>
            <li><a href="adminUser.php"><i class="fas fa-users"></i> Users</a></li>
            <form action="../Logout.php" method="post">
            <li><button type="submit" name="logout" ><i class="fas fa-sign-out-alt"></i> Log Out</button>
                
            </li></form>
        </ul>
    </div> 

    <div class="main-content">
        <div class="container">
            <form method="Post">
                <div class="input-box">
                    <label>Product Name:*<br>
                        <input type="text" placeholder="Product name..." name="name" required>
                    </label>
                </div>
                <div class="input-box">
                    <label>Price:*<br>
                        <input type="number" placeholder="Price &#8364;.." name="price" required>
                    </label>
                </div>
                <div class="input-box">
                    <label>description:*<br>
                        <input type="text" placeholder="description..." name="description">
                    </label>
                </div>
                <br>
                <div class="input-box">
                    <label>category:*<br>
                        <input type="text" placeholder="category..." name="category">
                    </label>
                </div>
                <div class="input-box">
                    <input type="file" name="image">
                </div>
                <br>
                <div class="btn">
                    <button name="addProduct">voeg</button>
                </div>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price &#8364;</th>
                    <th>Category</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($product as $p): ?>
                    <tr>
                        <td><?= $p->id; ?></td>
                        <td><?= htmlspecialchars($p->name); ?></td>
                        <td><?= $p->price; ?>&#8364;</td>

                        <td><?= htmlspecialchars($p->category); ?></td>

                        <td>
                            <a href="edit_product.php?id=<?= $p->id; ?>" class="btn-edit">Update</a>
                            <a href="add_product.php?delete=<?= $p->id; ?>" class="btn-delete"
                                onclick="return confirm('Are you sure?')" name="delete">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>

</html>