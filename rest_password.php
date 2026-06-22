<?php
include 'header.php';

$message = "";

if (isset($_POST['submit'])) {
    $email = $_POST['email'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {

        if (file_exists('phpmaiker/mail.php')) {
            require_once 'phpmaiker/mail.php';
        } elseif (file_exists('phpmailer/mail.php')) {
            require_once 'phpmailer/mail.php';
        } else {
            $message = "<div class='alert error'>❌ PHPMailer bestand niet gevonden.</div>";
        }

        if (isset($mail)) {
            try {

                $mail->setFrom('info.mixshop@gmail.com', 'MixShop Support');
                $mail->addAddress($email, $user['username']);


                $mail->Subject = 'Reset your MixShop Password';


                $resetLink = "http://localhost/mixshop/new_password1.php?email=" . urlencode($email);

                $mail->isHTML(true);
                $mail->Body = "
                    <div style='font-family: Arial, sans-serif; color: #333;'>
                        <h2 style='color: #3b82f6;'>Password Reset Request</h2>
                        <p>Dear " . htmlspecialchars($user['username']) . ",</p>
                        <p>We have received a request to reset the password for you <b>MixShop</b> account.</p>
                        <p>Click the button below to set a new password: </p>
                        <p>
                            <a href='$resetLink' style='background-color: #3b82f6; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block;'>Reset Password</a>
                        </p>
                        <p>If you have not requested this, you can ignore this email.</p>
                        <br>
                        <p>Sincerely,,<br>The MixShop Team</p>
                    </div>
                ";

                $mail->send();
                $message = "<div class='alert success'>✅ Er is een reset-link verstuurd naar je e-mail!</div>";
                exit();

            } catch (Exception $e) {
                $message = "<div class='alert error'>❌ Kon mail niet versturen: {$mail->ErrorInfo}</div>";
            }
        }
    } else {

        $message = "<div class='alert error'>❌ Dit e-mailadres is niet bij ons bekend.</div>";
    }
}
?>

<style>
    .reset-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .reset-box {
        background: transparent;
        -webkit-backdrop-filter: blur(20px);
        padding: 40px;
        width: 100%;
        max-width: 450px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        text-align: center;
    }

    .reset-box h2 {
        text-shadow: 0 0 15px #9d4edd;
        color: white;
        margin-bottom: 10px;
        font-size: 29px;
    }

    .reset-box p {
        color: #ffffffa5;
        font-weight: 660;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .input-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .input-group label {
        display: block;
        color: #cbd5e1;
        font-weight: 660;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .input-group input {
        width: 100%;
        padding: 12px;
        font-weight: 660;
        background: #23262e;
        border: 1px solid #2f343d;
        border-radius: 8px;
        color: white;
        outline: none;
        box-sizing: border-box;
        transition: 0.3s;
    }

    .input-group input:focus {
        background-color: #18003aff;
        border-color: #0062ffff;
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        border: none;
        border-radius: 8px;
        color: white;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }
    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(59, 130, 246, 0.4);
    }
    .alert {
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        font-size: 14px;
    }
    .success {
        background: rgba(46, 204, 113, 0.2);
        color: #2ecc71;
        border: 1px solid #2ecc71;
    }
    .error {
        background: rgba(231, 76, 60, 0.2);
        color: #e74c3c;
        border: 1px solid #e74c3c;
    }
    .back-link {
        display: block;
        margin-top: 20px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
    }
    .back-link:hover {
        color: white;
        text-decoration: underline;
    }
</style>

<div class="reset-container">
    <div class="reset-box">
        <h2>Wachtwoord Vergeten?</h2>
        <p>Vul je e-mailadres in en we sturen je een link om je wachtwoord te resetten.</p>

        <?= $message; ?>

        <form method="POST">
            <div class="input-group">
                <label>E-mailadres</label>
                <input type="email" name="email" required placeholder="bijv. naam@gmail.com">
            </div>

            <button type="submit" name="submit" class="btn-submit">
                Verstuur Reset Link
            </button>
        </form>

        <a href="login.php" class="back-link">
            <i class="fas fa-arrow-left"></i> Terug naar Login
        </a>
    </div>
</div>

<?php include 'footer.php'; ?>