<?php
session_start();
if (!isset($_SESSION['ingelogd'])) {
    header('Location: login.php');
    exit;
}
require_once 'includes/database.php';

if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM wedstrijden WHERE id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header('Location: admin_wedstrijden.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toevoegen'])) {
    $stmt = $pdo->prepare("INSERT INTO wedstrijden (evenement, datum, vechter_rood, vechter_blauw, klasse) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['evenement'], $_POST['datum'], $_POST['vechter_rood'], $_POST['vechter_blauw'], $_POST['klasse']]);
    header('Location: admin_wedstrijden.php');
    exit;
}

$stmt = $pdo->query("SELECT * FROM wedstrijden ORDER BY datum ASC");
$alle_wedstrijden = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Wedstrijden Beheer - KO Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo">KO Platform | ADMIN</div>
        <nav>
            <ul>
                <li><a href="admin.php">Vechters Beheer</a></li>
                <li><a href="index.php">Website</a></li>
                <li><a href="logout.php">Uitloggen</a></li>
            </ul>
        </nav>
    </header>
    <main class="admin-page">
        <div class="admin-container">
            <h2>Nieuwe Wedstrijd Toevoegen</h2>
            <form method="POST">
                <div class="form-group"><label>Evenement Naam:</label><input type="text" name="evenement" required></div>
                <div class="form-group"><label>Datum:</label><input type="date" name="datum" required></div>
                <div class="form-group"><label>Rode Hoek (Vechter 1):</label><input type="text" name="vechter_rood" required></div>
                <div class="form-group"><label>Blauwe Hoek (Vechter 2):</label><input type="text" name="vechter_blauw" required></div>
                <div class="form-group">
                    <label>Gewichtsklasse:</label>
                    <select name="klasse">
                        <option value="Featherweight">Featherweight</option>
                        <option value="Welterweight">Welterweight</option>
                        <option value="Heavyweight">Heavyweight</option>
                    </select>
                </div>
                <button type="submit" name="toevoegen" class="btn" style="width: 100%;">Toevoegen</button>
            </form>

            <h2 style="margin-top: 40px;">Beheer Wedstrijden</h2>
            <table class="admin-table">
                <thead><tr><th>Datum</th><th>Evenement</th><th>Gevecht</th><th>Acties</th></tr></thead>
                <tbody>
                    <?php foreach ($alle_wedstrijden as $w): ?>
                    <tr>
                        <td><?php echo date('d-m-Y', strtotime($w['datum'])); ?></td>
                        <td><?php echo htmlspecialchars($w['evenement']); ?></td>
                        <td><?php echo htmlspecialchars($w['vechter_rood']) . ' vs ' . htmlspecialchars($w['vechter_blauw']); ?></td>
                        <td>
                            <a href="admin_wedstrijden.php?delete_id=<?php echo $w['id']; ?>" class="delete-btn" onclick="return confirm('Zeker weten?')">Verwijder</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>