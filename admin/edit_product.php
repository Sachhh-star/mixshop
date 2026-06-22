<?php
session_start();
require_once '../db.php';
$pdo = connectDB();

// 1. Beveiliging
if (!isset($_SESSION['users']) || $_SESSION['users']->role !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// 2. Product ophalen
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $product = $stmt->fetch(PDO::FETCH_OBJ);

    if (!$product) {
        die("Product niet gevonden!");
    }
} else {
    header("Location: add_product.php");
    exit();
}

// 3. Update verwerken
if (isset($_POST['update_btn'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $price = $_POST['price'];
    $desc = $_POST['description'];
    $categ = $_POST['category'];

    $sql = "UPDATE products SET name = :name, price = :price, description = :desc, category = :categ WHERE id = :id";
    $stmt = $pdo->prepare($sql);

    if ($stmt->execute(['name' => $name, 'price' => $price, 'desc' => $desc, 'categ' => $categ, 'id' => $id])) {
        header("Location: add_product.php");
        exit();
    } else {
        echo "Er ging iets mis.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Product Bewerken | Admin</title>
    <link rel="stylesheet" href="edit_product.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">


</head>

<body>

    <div class="edit-card">
        <h2><i class="fas fa-edit"></i>Product Edit</h2>

        <form method="POST">
            <input type="hidden" name="id" value="<?= $product->id; ?>">

            <div class="input-group">
                <label>Name Product</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product->name); ?>" required>
            </div>

            <div class="input-group">
                <label>Price (€)</label>
                <input type="number" step="0.01" name="price" value="<?= $product->price; ?>" required>
            </div>

            <div class="input-group">
                <label>category</label>
                <input type="text" name="category" value="<?= htmlspecialchars($product->category); ?>" required>

            </div>

            <div class="input-group">
                <label>Beschrijving</label>
                <textarea name="description"><?= $product->description; ?></textarea>
            </div>

            <button type="submit" name="update_btn" class="btn-save">Save</button>
            <a href="add_product.php" class="btn-cancel">Cancel</a>
        </form>
    </div>

</body>

</html>