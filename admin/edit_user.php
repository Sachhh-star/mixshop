<?php
session_start();
require_once '../db.php';
$pdo = connectDB();

if (!isset($_SESSION['users']) || $_SESSION['users']->role !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $users = $pdo->prepare("SELECT * FROM users WHERE id = :id");
    $users->execute(['id' => $id]);
    $getUser = $users->fetch(PDO::FETCH_OBJ);

    if (!$getUser) {
        exit("Product not found!");
    }
}

if (isset($_POST['update_btn'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    $update = "UPDATE users SET name = :name, email = :email, role = :role WHERE id = :id";
    $users = $pdo->prepare($update);
    $users->bindParam('name', $name);
    $users->bindParam('email', $email);
    $users->bindParam('role', $role);
    $users->bindParam('id', $id);
    $users->execute();
    header("Location: adminUser.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<link rel="stylesheet" href="edit_product.css">

<body><div class="edit-card">
    <h2>Edit Product</h2>
    
        <form method="POST">
            <input type="hidden" name="id" value="<?= $getUser->id; ?>">
            <div class="input-group">

                <label>Name:</label><br>
                <input type="text" name="name" value="<?= htmlspecialchars($getUser->name); ?>" required><br><br>
            </div>
            <div class="input-group">
                <label>Email:</label><br>
                <input type="email" step="0.01" name="email" value="<?= $getUser->email; ?>" required><br><br>
            </div>
            <div class="input-group">
                <label>Role:</label><br>
                <textarea name="role"><?= htmlspecialchars($getUser->role); ?></textarea><br><br>
            </div>

            <button type="submit" name="update_btn"  class="btn-save">Save Changes</button>
            <a href="adminUser.php" class="btn-cancel">Cancel</a>
        </form>
    </div>
</body>

</html>