<?php
session_start();
if (!isset($_SESSION['ingelogd'])) {
    header('Location: login.php');
    exit;
}
require_once 'includes/database.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM vechters WHERE id = ?");
$stmt->execute([$id]);
$vechter = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $query = "UPDATE vechters SET naam=?, lengte_en_gewicht=?, wedstrijdrecord=?, signature_move=?, afkomst=?, gym=?";
    $params = [$_POST['naam'], $_POST['lengte_en_gewicht'], $_POST['wedstrijdrecord'], $_POST['signature_move'], $_POST['afkomst'], $_POST['gym']];

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $foto_naam = time() . '_' . basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $foto_naam);
        $query .= ", foto=?";
        $params[] = $foto_naam;
    }

    $query .= " WHERE id=?";
    $params[] = $id;

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    header('Location: admin.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Vechter Bewerken - KO Platform</title>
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
            <h2>Vechter Bewerken: <?php echo htmlspecialchars($vechter['naam']); ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group"><label>Naam:</label><input type="text" name="naam" value="<?php echo htmlspecialchars($vechter['naam']); ?>" required></div>
                <div class="form-group">
                    <label>Gewichtsklasse:</label>
                    <select name="lengte_en_gewicht">
                        <option value="Featherweight" <?php echo ($vechter['lengte_en_gewicht'] == 'Featherweight') ? 'selected' : ''; ?>>Featherweight</option>
                        <option value="Welterweight" <?php echo ($vechter['lengte_en_gewicht'] == 'Welterweight') ? 'selected' : ''; ?>>Welterweight</option>
                        <option value="Heavyweight" <?php echo ($vechter['lengte_en_gewicht'] == 'Heavyweight') ? 'selected' : ''; ?>>Heavyweight</option>
                    </select>
                </div>
                <div class="form-group"><label>Record:</label><input type="text" name="wedstrijdrecord" value="<?php echo htmlspecialchars($vechter['wedstrijdrecord']); ?>" required></div>
                <div class="form-group"><label>Signature Move:</label><input type="text" name="signature_move" value="<?php echo htmlspecialchars($vechter['signature_move']); ?>" required></div>
                <div class="form-group"><label>Land:</label><input type="text" name="afkomst" value="<?php echo htmlspecialchars($vechter['afkomst']); ?>" required></div>
                <div class="form-group"><label>Gym:</label><input type="text" name="gym" value="<?php echo htmlspecialchars($vechter['gym']); ?>" required></div>
                
                <div class="form-group">
                    <label>Nieuwe foto uploaden (laat leeg om huidige foto te behouden):</label>
                    <?php if(!empty($vechter['foto'])): ?>
                        <div style="margin-bottom: 10px; font-size: 12px; color: #888;">
                            Huidige foto: <?php echo htmlspecialchars($vechter['foto']); ?>
                        </div>
                    <?php endif; ?>
                    <input type="file" name="foto" accept="image/*">
                </div>

                <button type="submit" class="btn" style="width: 100%;">Wijzigingen Opslaan</button>
            </form>
        </div>
    </main>
</body>
</html>