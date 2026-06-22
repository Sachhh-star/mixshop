<?php
$path_to_mailer = file_exists('phpmailer/mail.php') ? 'phpmailer/mail.php' : '../phpmailer/mail.php';
if (!file_exists($path_to_mailer)) {
    $path_to_mailer = file_exists('phpmaiker/mail.php') ? 'phpmaiker/mail.php' : '../phpmaiker/mail.php';
}

$newsletter_msg = "";

if (isset($_POST['newsletter_submit'])) {
    
    if (file_exists($path_to_mailer)) {
        require_once $path_to_mailer;
    }

    $email = $_POST['newsletter_email'];

    if (isset($mail)) {
        try {
            $mail->setFrom('info.mixshop@gmail.com', 'MixShop');
            $mail->addAddress($email);

            $mail->Subject = 'Welcome to the MixShop Squad! 🎮';
            $mail->isHTML(true);
           $mail->Body = "
                <div style='font-family: Arial, sans-serif; color: #333; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                    <h2 style='color: #3b82f6;'>Welcome to MixShop!</h2>
                    <p>Hi there,</p>
                    <p>Thank you for subscribing to our newsletter! You are now part of our exclusive gaming community.</p>
                    <p>Get ready for:</p>
                    <ul>
                        <li>🔥 Exclusive deals & drops</li>
                        <li>🚀 Updates on new gear</li>
                        <li>🎁 Special member discounts</li>
                    </ul>
                    <p>Stay tuned and game on!</p>
                    <br>
                    <p style='color:#888; font-size:12px;'>You can unsubscribe at any time.</p>
                </div>
            ";

            $mail->send();
            
          
            $newsletter_msg = "<div class='msg-success'>✅ Thanks for subscribing! Check your email.</div>";
            
        } catch (Exception $e) {
          
            $newsletter_msg = "<div class='msg-error'>❌ Error: Could not subscribe. Try again later.</div>";
        }
    }
}
?>

<style>
    .msg-success {
        color: #4ade80; 
        background: rgba(74, 222, 128, 0.1);
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
        font-size: 13px;
        border: 1px solid #4ade80;
    }
    .msg-error {
        color: #ef4444; 
        background: rgba(239, 68, 68, 0.1);
        padding: 10px;
        border-radius: 5px;
        margin-bottom: 10px;
        font-size: 13px;
        border: 1px solid #ef4444;
    }
</style>

<footer class="footer">
    <nav class="main-footer">
        <div class="sec-footer">
            
            <div class="footer-left">
                <h3><a href="index.php">MIX<span>SHOP</span></a></h3>
                <p>
                    Your ultimate destination for the latest games,<br />
                    high-performance gear, and digital accessories.
                    <br />Level up with Mix Shop.
                </p>
            </div>
            
            <div class="footermiddle">
                <h4>Quick Links</h4>
                <ul class="footer-left-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="product.php">Shop</a></li>
                    <li><a href="about_us.php">About us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </div>
            
            <div class="footer-right">
                <h4>Newsletter</h4>
                <p>Subscribe for exclusive deals and drops.</p>
                
                <?= $newsletter_msg; ?>

                <form method="POST" class="email-box">
                    <input type="email" name="newsletter_email" placeholder="Your email" class="email" required />
                    <button type="submit" name="newsletter_submit" class="email-btn">
                        <i class="bx bx-send"></i>
                    </button>
                </form>
                
            </div>
        </div>
        
        <div class="last_footer">
            <p>© 2025 Mix Shop. All rights reserved. Designed for gamers.</p>
        </div>
    </nav>
</footer>
</body>
</html>