<?php
include 'header.php';

$id = $_SESSION['users']->id;

$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute(['id' => $id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$user) {
    echo "Fout: Gebruiker niet gevonden.";
    exit();
}
if (isset($_POST['orders'])) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
}

?>
<style>
    body {
        background-color: #0f172a;
        font-family: 'Poppins', sans-serif;
        color: white;
    }

    .profile-wrapper {
        display: flex;
        justify-content: center;
        padding-top: 50px;
    }

    .profile-card {
        background: rgba(30, 41, 59, 0.7);
        width: 100%;
        max-width: 500px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 40px;

        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5);
        backdrop-filter: blur(10px);
        text-align: center;
    }

    .avatar-circle {
        width: 100px;
        height: 100px;
        text-transform: uppercase;

        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 50%;
        margin: 0 auto 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
        font-weight: bold;
        color: white;
        box-shadow: 0 0 20px rgba(59, 130, 246, 0.5);
        border: 4px solid rgba(255, 255, 255, 0.1);
    }

    h1 {
        margin: 0;
        font-size: 28px;
    }

    .role-badge {
        background: rgba(255, 255, 255, 0.1);
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        color: #94a3b8;
        display: inline-block;
        margin-bottom: 30px;
        margin-top: 5px;
    }

    .info-row {
        background: rgba(0, 0, 0, 0.2);
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 15px;
        text-align: left;
    }

    .info-row i {
        font-size: 20px;
        color: #3b82f6;
        width: 25px;
        text-align: center;
    }

    .info-label {
        display: block;
        font-size: 12px;
        color: #94a3b8;
    }

    .info-value {
        font-weight: 500;
        font-size: 15px;
    }

    /* Knoppen */
    .btn-logout {
        display: block;
        width: 100%;
        padding: 15px;
        margin-top: 30px;
        background: transparent;
        border: 1px solid #ff4757;
        color: #ff4757;
        border-radius: 10px;
        font-weight: bold;
        text-decoration: none;
        transition: 0.3s;
    }

    .btn-logout:hover {
        background: #ff4757;
        color: white;
    }

    .btn {

        width: 40%;
        padding: 15px;

        background: transparent;
        border: 1px solid #0004ffff;
        color: #ffffffff;
        border-radius: 10px;
        cursor: pointer;
        font-weight: bold;
        text-decoration: none;

        transition: 0.3s;
    }

    .btn:hover {
        background: #0004ffff;
    }
</style>

<div class="profile-wrapper">
    <div class="profile-card">

        <div class="avatar-circle">
            <?php echo mb_substr($userName, 0, 1, "UTF-8"); ?>
        </div>

        <h1><?= htmlspecialchars($user['username']); ?></h1>
        <span class="role-badge"><?= strtoupper($user['role']); ?></span>

        <div class="info-row">
            <i class="fas fa-envelope"></i>
            <div>
                <span class="info-label">E-mailadres</span>
                <span class="info-value"><?= htmlspecialchars($user['email']); ?></span>
            </div>
        </div>

        <div class="info-row">
            <i class="fas fa-calendar-alt"></i>
            <div>
                <span class="info-label">Lid sinds</span>
                <span class="info-value">2025</span>
            </div>
        </div>

        <div class="info-row">
            <i class="fas fa-shopping-bag"></i>
            <div>
                <span class="info-label">Status</span>
                <span class="info-value">Actief Account</span>
            </div>
        </div>

        <form action="details.php">
            <button class='btn' name="orders">Bekijk orders</button>

        </form>
        <a href="logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Uitloggen
        </a>

    </div>
</div>

<?php include 'footer.php'; ?>