<?php
include_once 'header.php';
$message = "";
$email = "";
if (isset($_GET['email'])) {
    $email = $_GET['email'];
} else {
    header('Location: login.php');
    exit();
}
if (isset($_POST['submit'])) {
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
    $targetEmail = $_POST['target_email'];
    if (empty($pass1) || empty($pass2)) {
        $message = "<div class='alert error'> Fill in both fields.</div>";
        exit();
    } elseif ($pass1 !== $pass2) {
        $message = "<div class='alert error'> The passwords do not match.</div>";
        exit();
    } elseif ($pass1 < 8) {
        $message = "<div class='alert error'> Password must be at least 8 characters long</div>";
        exit();
    } else {
        $hashed_password = password_hash($pass1, PASSWORD_DEFAULT);
    }
    $stmt = $pdo->prepare('UPDATE users SET password = :pwd WHERE email = :email');
    if ($stmt->execute(['pwd' => $hashed_password, 'email' => $targetEmail])) {
        header("refresh:1;url=login.php");
        exit();
    }

}


?>



<style>
    
</style>

<div class="reset-container">
    <div class="reset-box">
        <h2>New Password</h2>
        <p>Set a new password for <b><?= htmlspecialchars($email); ?></b></p>

        <?= $message; ?>

        <?php if (empty($message) || strpos($message, 'succesvol') === false): ?>
            <form method="POST">
                <input type="hidden" name="target_email" value="<?= htmlspecialchars($email); ?>">

                <div class="input-group">
                    <label>New Password</label>
                    <input type="password" name="pass1" required placeholder="Minimaal 5 tekens">
                </div>

                <div class="input-group">
                    <label>Confirm Password</label>
                    <input type="password" name="pass2" required placeholder="Typ het nog eens">
                </div>

                <button type="submit" name="submit" class="btn-submit">
                    Change Password </button>
            </form>
        <?php endif; ?>

    </div>
</div>

<?php include 'footer.php'; ?>