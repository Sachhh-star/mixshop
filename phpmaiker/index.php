<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget password</title>
    <style>
        body {
            background-color: #dceff7;
        }
        h2{
            text-align: center;
        }
        

        form {
            width: 30%;
            background-color: #8d9999;
            box-shadow: 2px 2px #000;

            margin: auto;
            padding: 20px 0;
            border-radius: 20px;
            margin-top: 250px;
            text-align: center;
        }
        form>*+* {
            margin-top: 30px;
        }
        input {
            border: none;
            border-radius: 10px;
            padding: 3px 10px;
        }
        button {
            padding: 5px 40px;
            cursor: pointer;
            color: black;
            background-color: #ffff;
            border-radius: 10px;
            border: none;
            transition: background 0.5s;
        }
        button:hover {
            background-color: #787777ff;
        }
    </style>
</head>
<body>
    <form method="POST">
        Email: <input type="email" name="email" required>
        <br>
        Username : <input type="text" name="name" required>
        <br>
        <button type="submit" name="submit">send</button>
    </form>
<?php
require_once 'mail.php';
$name = $_POST['name'];
if (isset($_POST['submit'])) {
    $mail->setFrom('masrimarouf856@gmail.com', 'Marouf');
    $mail->addAddress($_POST['email'], $name);
    $mail->Subject = $name . ' Information about the new project';
    $mail->Body =  ' <p>Dear '.$name .'<br>As requested, please find below the link to reset your password along with all relevant instructions:
    <br>
    [Insert Password Reset Link]
    <br>
    Please follow the steps provided in the email to complete the password reset process.
     If you encounter any issues or have any questions, do not hesitate to contact us—we’re happy to assist.
    <br>
    Thank you for your attention,
     and we appreciate your prompt action on this matter.
    
    Best regards,<br>
    Marouf Masri<br>
    Software developer student
    </p>';

    if ($mail->send()) {
        echo '<h1>' . $name . "Your rest pasworrd link come to you in 1m  </h1>";
    } else {
        echo '<h2>probeer nog een keer</h2>';
    }


}
?>
</body>
</html>