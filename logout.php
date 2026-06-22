<?php
include 'header.php';
if (isset($_SESSION['logout'])) {
    header("location:login.php");
    exit();
}
if (isset($_POST['logout'])) {
    session_unset();
    session_destroy();
    header("location:login.php");
    exit();
}
?>