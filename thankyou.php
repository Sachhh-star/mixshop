<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bedankt!</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #050134ff;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        .container {
            text-align: center;
            background:transparent;
            backdrop-filter: blur(30px);
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.84);
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #fff;
            margin-bottom: 10px;
        }

        p {
            color: #b0b5c1;
            margin-bottom: 30px;
            font-size: 16px;
            line-height: 1.5;
        }

        .success-icon {
            font-size: 80px;
            color: #2ecc71;
            /* Groen vinkje */
            margin-bottom: 20px;
        }

        .btn-home {
            display: inline-block;
            background: #0000ffff;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            transition: 0.2s;
        }

        .btn-home:hover {
            background: #ff7836;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

    <div class="container">
        <i class="fas fa-check-circle success-icon"></i>
        <h1>Order Successful!!</h1>
        <p>Thank you for your purchase. We have received your order and will start processing it right away.</p>

        <a href="index.php" class="btn-home">
            <i class="fas fa-arrow-left"></i>Back to the Shop
        </a>
    </div>

</body>

</html>