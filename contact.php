<?php
include 'header.php';

?>

<style>
    .contact-container {
        margin-top: 100px;
        max-width: 800px;
        margin: 50px auto;
        padding: 0 20px;
    }

    .contact-card {
        background: #e7e9eb2d;
        padding: 40px;
        border-radius: 16px;
        border: 1px solid rgba(255, 255, 255, 0.05);
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
    }

    .contact-card h2 {
        color: #fff;
        text-align: center;
        margin-bottom: 30px;
        font-size: 28px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        color: #94a3b8;
        font-size: 14px;
    }

    input,
    textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        background: #23262e;
        border: 1px solid #2f343d;
        border-radius: 8px;
        color: #fff;
        font-family: 'Poppins', sans-serif;
        box-sizing: border-box;
    }

    input:focus,
    textarea:focus {
        outline: none;
        background: #2a2e37ff;

        border-color: #3b82f6;
    }

    .contact-submit {
        width: 100%;
        padding: 15px;
        background: linear-gradient(90deg, #3b82f6, #8b5cf6);
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: bold;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .contact-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(59, 130, 246, 0.4);
    }

    .contact-bottom {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 40px;
        flex-wrap: wrap;
    }

    .contact-chip {
        background: rgba(255, 255, 255, 0.05);
        padding: 12px 25px;
        border-radius: 30px;
        color: #fff;
        text-decoration: none;
        font-size: 14px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .contact-chip:hover {
        background: #3b82f6;
        border-color: #3b82f6;
        transform: translateY(-3px);
    }
</style>

<div class="contact-container">

    <div class="contact-card">
        <h2>Get in Touch</h2>

        <form method="POST" action="good_contact.php">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" placeholder="Your name" required />

            <label for="email">Email *</label>
            <input type="email" id="email" name="email" placeholder="your@email.com" required />

            <label for="number">Phone number</label>
            <input type="tel" id="number" name="number" placeholder="6 12345678" />

            <label for="message">Message *</label>
            <textarea id="message" name="message" rows="5" placeholder="How can we help you?" required></textarea>

            <button type="submit" name="submit" class="contact-submit">Send Message</button>
        </form>
    </div>

    <section class="contact-bottom">
        <a href="tel:06123456789" class="contact-chip">
            <i class="fas fa-phone"></i> 06 1234 5678
        </a>
        <a href="mailto:info.mixshop@gmail.com" class="contact-chip">
            <i class="fas fa-envelope"></i> info@mixshop.com
        </a>
        <a href="#" class="contact-chip">
            <i class="fab fa-whatsapp"></i> Chat / WhatsApp
        </a>
    </section>

</div>

<?php include 'footer.php'; ?>