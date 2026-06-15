<?php
session_start();
require_once 'includes/database.php';

if (isset($_SESSION['ingelogd'])) {
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gebruikersnaam = $_POST['gebruikersnaam'];
    $wachtwoord = $_POST['wachtwoord'];

    if ($gebruikersnaam == 'admin' && $wachtwoord == 'ko2026') {
        $_SESSION['ingelogd'] = true;
        header('Location: admin.php');
        exit;
    } else {
        $fout = "Onjuiste gegevens!";
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Login - KO Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <main class="admin-page">
        <div class="admin-container" style="margin-top: 100px;">
            <h2>Admin Login</h2>
            <?php if(isset($fout)): ?>
                <div style="color: #e50914; margin-bottom: 20px; font-weight: bold;"><?php echo $fout; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Gebruikersnaam:</label>
                    <input type="text" name="gebruikersnaam" required>
                </div>
                <div class="form-group">
                    <label>Wachtwoord:</label>
                    <input type="password" name="wachtwoord" required>
                </div>
                <button type="submit" class="btn" style="width: 100%;">Inloggen</button>
            </form>
        </div>
    </main>
</body>
</html>