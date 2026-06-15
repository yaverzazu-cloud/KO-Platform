<?php
require_once 'includes/database.php';

if (!isset($_GET['id'])) {
    header('Location: vechters.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM vechters WHERE id = :id");
$stmt->execute(['id' => $_GET['id']]);
$vechter = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$vechter) {
    echo "Vechter niet gevonden.";
    exit;
}

if (!empty($vechter['foto']) && file_exists('uploads/' . $vechter['foto'])) {
    $avatar_url = 'uploads/' . $vechter['foto'];
} else {
    $avatar_naam = urlencode($vechter['naam']);
    $avatar_url = "https://ui-avatars.com/api/?name={$avatar_naam}&background=333&color=fff&size=500";
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($vechter['naam']); ?> - KO Platform</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <header>
        <div class="logo">KO Platform</div>
       <nav>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="wedstrijden.php">Wedstrijden</a></li>
        <li><a href="vechters.php">Rankings</a></li>
        <li><a href="tickets.php">Tickets</a></li>
        <li><a href="stemmen.php">Voorspel</a></li>
    </ul>
</nav>
    </header>

    <main class="profile-page">
        <div class="profile-hero">
            <div class="profile-image-container">
                <img src="<?php echo htmlspecialchars($avatar_url); ?>" alt="<?php echo htmlspecialchars($vechter['naam']); ?>">
            </div>
            <div class="profile-header-info">
                <span class="profile-division"><?php echo strtoupper($vechter['lengte_en_gewicht']); ?> DIVISION</span>
                <h1 class="profile-name"><?php echo strtoupper($vechter['naam']); ?></h1>
                <div class="profile-record-bar">
                    <span class="record-item">RECORD: <strong><?php echo htmlspecialchars($vechter['wedstrijdrecord']); ?></strong></span>
                    <span class="record-divider">|</span>
                    <span class="record-item">GYM: <strong><?php echo strtoupper($vechter['gym']); ?></strong></span>
                </div>
            </div>
        </div>

        <div class="profile-stats-container">
            <h3 class="section-title">FIGHTER DETAILS</h3>
            
            <div class="stats-grid">
                <div class="stat-box">
                    <span class="stat-label">Nationality</span>
                    <span class="stat-value"><?php echo htmlspecialchars($vechter['afkomst']); ?></span>
                </div>
                
                <div class="stat-box">
                    <span class="stat-label">Weight Class</span>
                    <span class="stat-value"><?php echo htmlspecialchars($vechter['lengte_en_gewicht']); ?></span>
                </div>

                <div class="stat-box">
                    <span class="stat-label">Signature Move</span>
                    <span class="stat-value" style="color: #e50914;"><?php echo htmlspecialchars($vechter['signature_move']); ?></span>
                </div>

                <div class="stat-box empty-stat">
                    <span class="stat-label">Knockdown Ratio</span>
                    <span class="stat-value">-</span>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2026 KO Platform. Alle rechten voorbehouden.</p>
            <nav class="footer-nav">
                <a href="index.php">Home</a>
                <a href="vechters.php">Rankings</a>
                <span class="admin-link">|</span>
                <a href="login.php" class="admin-btn">Admin Login</a>
            </nav>
        </div>
    </footer>

</body>
</html>