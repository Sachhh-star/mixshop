<?php
function connectDB() {
    $username = 'root';
    $password = 'root';
    $pdo = new PDO('mysql:host=localhost; dbname=login_systeem;charset=utf8;', $username, $password);
    return $pdo;
   
}


?>