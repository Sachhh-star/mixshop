<?php
include_once "include/header.php";

include "db.php";
$pdo = connectDB();

if (isset($_POST['register'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $name = $_POST['naam'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $chekEmail = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $chekEmail->bindParam("email", $email);
    $chekEmail->execute();
    if ($chekEmail->rowCount() > 0) {
        echo 'This account is used';
    } else {
        if ($password === $confirm_password) {
            if (strlen($password) >= 8)
                
                 {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $addUser = $pdo->prepare("INSERT INTO users(name,email,password) VALUES(:name,:email,:password)");
                $addUser->bindParam(":name", $name);
                $addUser->bindParam(":email", $email);
                $addUser->bindParam(":password", $hashed_password);
                if ($addUser->execute()) {
                    header("Location: login.php?status=success");
                    exit();
                } else {
                    $error_message = 'Problem executing query';
                }
            } else {
                $error_message = 'The password must contain at least 8 characters.';
            }
        } else {
            $error_message = 'Passwords do not match';
        }
    }
}
include 'header.php';
?>

    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>


    <div class="wrapper-register">
        <form  action="register.php" method="POST">
            <h1>Registration</h1>
            <div class="input-box-register">
                <div class="input-field">
                    <input type="text" placeholder="name..." name="naam" required>
                    <i class='bx bxs-user' ></i>
                </div>
            </div>
            <div class="input-box-register">
                <div class="input-field">
                    <input type="email" placeholder="Email"  name="email" required>
                    <i class='bx bxs-envelope' ></i>
                </div>
                </div>
                <div class="input-box-register">
                <div class="input-field">
                    <input type="password" placeholder="Password" name="password" required>
                    <i class='bx bxs-lock-alt' ></i>
                </div>
                  <div class="input-field">
                    <input type="password" placeholder="Confirm Password" name="confirm_password"required>
                    <i class='bx bxs-lock-alt' ></i>
                </div>
                </div>
                <label><input type="checkbox" required>I hereby declare that the above information provided is true and correct </label>
                <p class="butn" >Do you have a account?<a href="login.php"  >Login!</a></p>
            
                <button type="submit" name="register" class="btn">Register</button>
                
        </form>
    </div>

 <?php
include 'footer.php';?>