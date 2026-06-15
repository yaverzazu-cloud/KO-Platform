<?php
session_start();
if (!isset($_SESSION['ingelogd'])) {
    header('Location: login.php');
    exit;
}
require_once 'includes/database.php';

if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM vechters WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toevoegen'])) {
    $foto_naam = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto_naam = time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_naam);
    }

    $stmt = $pdo->prepare("INSERT INTO vechters (naam, lengte_en_gewicht, wedstrijdrecord, signature_move, afkomst, gym, foto) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['naam'], $_POST['lengte_en_gewicht'], $_POST['wedstrijdrecord'], $_POST['signature_move'], $_POST['afkomst'], $_POST['gym'], $foto_naam]);
    header('Location: admin.php');
    exit;
}

$filter_klasse = isset($_GET['filter_klasse']) ? $_GET['filter_klasse'] : 'Alle';

if ($filter_klasse !== 'Alle') {
    $stmt = $pdo->prepare("SELECT * FROM vechters WHERE lengte_en_gewicht = ? ORDER BY id ASC");
    $stmt->execute([$filter_klasse]);
} else {
    $stmt = $pdo->query("SELECT * FROM vechters ORDER BY lengte_en_gewicht, id ASC");
}
$alle_vechters = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Admin Paneel - KO Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo">KO Platform | ADMIN</div>
        <nav>
    <ul>
        <li><a href="admin.php">Vechters</a></li>
        <li><a href="admin_wedstrijden.php">Wedstrijden</a></li>
        <li><a href="index.php">Website</a></li>
        <li><a href="logout.php">Uitloggen</a></li>
    </ul>
</nav>
    </header>
    <main class="admin-page">
        <div class="admin-container">
            <h2>Nieuwe Vechter Toevoegen</h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group"><label>Naam:</label><input type="text" name="naam" required></div>
                <div class="form-group">
                    <label>Klasse:</label>
                    <select name="lengte_en_gewicht">
                        <option value="Featherweight">Featherweight</option>
                        <option value="Welterweight">Welterweight</option>
                        <option value="Heavyweight">Heavyweight</option>
                    </select>
                </div>
                <div class="form-group"><label>Record:</label><input type="text" name="wedstrijdrecord" required></div>
                <div class="form-group"><label>Move:</label><input type="text" name="signature_move" required></div>
                <div class="form-group"><label>Land:</label><input type="text" name="afkomst" required></div>
                <div class="form-group"><label>Gym:</label><input type="text" name="gym" required></div>
                <div class="form-group"><label>Foto uploaden:</label><input type="file" name="foto" accept="image/*"></div>
                <button type="submit" name="toevoegen" class="btn" style="width: 100%;">Toevoegen</button>
            </form>

            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 40px; margin-bottom: 10px;">
                <h2 style="margin: 0;">Beheer Vechters</h2>
                
                <form method="GET" action="admin.php" style="margin: 0;">
                    <select name="filter_klasse" onchange="this.form.submit()" style="padding: 8px; background: #222; color: #fff; border: 1px solid #444; border-radius: 4px; outline: none; cursor: pointer;">
                        <option value="Alle" <?php echo $filter_klasse == 'Alle' ? 'selected' : ''; ?>>Alle klasses tonen</option>
                        <option value="Featherweight" <?php echo $filter_klasse == 'Featherweight' ? 'selected' : ''; ?>>Featherweight</option>
                        <option value="Welterweight" <?php echo $filter_klasse == 'Welterweight' ? 'selected' : ''; ?>>Welterweight</option>
                        <option value="Heavyweight" <?php echo $filter_klasse == 'Heavyweight' ? 'selected' : ''; ?>>Heavyweight</option>
                    </select>
                </form>
            </div>

            <table class="admin-table">
                <thead><tr><th>Naam</th><th>Klasse</th><th>Acties</th></tr></thead>
                <tbody>
                    <?php foreach ($alle_vechters as $v): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($v['naam']); ?></td>
                        <td><?php echo htmlspecialchars($v['lengte_en_gewicht']); ?></td>
                        <td>
                            <a href="bewerk.php?id=<?php echo $v['id']; ?>" class="edit-btn">Bewerk</a>
                            <a href="admin.php?delete_id=<?php echo $v['id']; ?>" class="delete-btn" onclick="return confirm('Zeker weten?')">Verwijder</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html> 