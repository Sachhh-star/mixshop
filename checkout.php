<?php
session_start();
include 'db.php';
$pdo = connectDB();
if(!isset($_SESSION['users'])){
  header('Location: checkoutuser.php');
  exit();
}
if (empty($_SESSION['cart'])) {
    header('location: cart.php');
    exit();
}

if (isset($_POST['checkout'])) {

    $getName = $_POST['name'];
    $getEmail = $_POST['email'];
    $getAddress = $_POST['address'];

    $total = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }


    $sql = "INSERT INTO orders (name, email, address, total_price) 
        VALUES (:naam, :email, :adres, :totaal)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'naam' => $getName,
        'email' => $getEmail,
        'adres' => $getAddress,
        'totaal' => $total
    ]);
    $order_id = $pdo->lastInsertId();
    $sqlDetail = "INSERT INTO order_details (order_id, product_name, price, quantity) VALUES (?, ?, ?, ?)";
    $stmtDetail = $pdo->prepare($sqlDetail);

    foreach ($_SESSION['cart'] as $item) {
        $stmtDetail->execute([
            $order_id,
            $item['name'],
            $item['price'],
            $item['quantity']
        ]);
    }
    unset($_SESSION['cart']);
    header('location: thankyou.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <title>Checkout</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #14161b;
            color: #fff;

            height: 100vh;
        }

        .container {

            margin-top: 200px;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
            display: flex;
            background: linear-gradient(135deg, #000000ff, #2b0b61, #000000ff);
            font-size: 20px;
            width: 50%;
            height: 50%;
            margin: auto;
            margin-top: 100px;
            padding: 20px 30px;
            border-radius: 20px;
            box-shadow: 0 0 5px #3700ff44, 0 0 25px rgba(255, 255, 255, 0.268),
                0 0 50px rgba(1, 14, 255, 0.27), 0 0 200px rgba(255, 255, 255, 0.268);
            align-items: center;
            justify-content: center;

        }



        h1 {
            margin: auto;

        }



        .container input {
            width: 100%;
            height: 100%;
            background: transparent;
            border: none;
            outline: none;
            border: 2px solid rgba(255, 255, 255, 1);
            border-radius: 40px;
            font-size: 16px;
            color: #fff;
            margin-bottom: 20px;
            padding: 20px 45px 20px 20px;
            transform: 0.3s ease;
        }

        .container input:focus {
            background-color: hsla(0, 0%, 12%, 0.60);
            box-shadow: 0 0 18px rgba(0, 183, 255, 0.08),
                0 6px 18px rgba(0, 0, 0, 0.6) inset;
            border-color: #fff;

        }

        input::placeholder {
            color: #ffffffb9;
            font-size: 16px;
        }

        .btn {
            display: flex;
            justify-content: flex-end;
            width: 120%;
        }

        .btn button {
            display: block;
            margin-left: auto;
            margin-right: 0;
            border: none;
            padding: 15px 0;
            margin-top: 60px;
            font-size: 20px;
            background-color: #00ff04ca;
            border-radius: 20px;
        }


        .container button:hover {
            background-color: #00ff04ff;
            cursor: pointer;
        }

        .text {
            display: inline-block;
            margin-top: 50px;
            margin-left: 20px;
        }
    </style>
</head>

<body>
    <div class="text">
        <h1><i class='bx bx-credit-card' style='color:#fffbfb'></i> Checkout</h1>
    </div>
    <div class="container">
        <form method="POST">
            <label>*Name:</label>
            <input type="text" name="name" required placeholder="Your full name...">
            <br>
            <label>*Email:</label>
            <input type="email" name="email" required placeholder="your@email.com...">
            <br>
            <label>*Address:</label>

            <input type="text" name="address" required placeholder="Streetname 123...">
            <br>
            <div class="btn">
                <button type="submit" class="btn" name="checkout">Place order</button>
            </div>
        </form>
    </div>
