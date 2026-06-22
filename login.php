<?php

include_once "header.php";
if (isset($_POST['login'])) {
  $login = $pdo->prepare("SELECT * FROM users WHERE email = :email");
  $login->bindParam("email", $_POST['email']);
  $login->execute();
  if ($login->rowCount() === 1) {
    $user = $login->fetchObject();
    $hash = $user->password;
    if (password_verify($_POST['password'], $hash)) {
      $_SESSION['users'] = $user;
      if ($user->role === "customer") {
        header("location: index.php");
        exit();
      } elseif ($user->role === "admin") {
        header("location: admin/add_product.php");
        exit();
      }
    } else {
      echo "<h1>Your password is not correct</h1>";
    }
  } else {
    echo '<h1>Your Email is not correct</h1>';
  }
}
?>
<div class="wrapper-login">
    <form action="login.php" method="post">
        <h1>Login</h1>
        <div class="input-box">
            <input class="input" type="email" placeholder="email.." name="email" required>
            <i class='bx bxs-user'></i>
        </div>
        <div class="input-box">
            <input type="password" placeholder="Password" name="password" required>
            <i class='bx bxs-lock-alt'></i>
        </div>
        <div class="remember-forgot">
            <label><input type="checkbox">Remember Me</label>
            <a href="rest_password.php">Forgot Password</a>
        </div>
        <button type="submit" name="login" class="btn">Login</button>

        <div class="register-link">
            <p>Dont have an account? <a href="register.php" name="register">Register</a></p>
        </div>
    </form>
</div>
 <?php
include 'footer.php';?>
