<?php
require_once 'includes/database.php';

$stmt = $pdo->query("
    SELECT 
        w.*,
        v1.id as id_rood,
        v1.foto as foto_rood,
        v2.id as id_blauw,
        v2.foto as foto_blauw
    FROM wedstrijden w
    LEFT JOIN vechters v1 ON w.vechter_rood = v1.naam
    LEFT JOIN vechters v2 ON w.vechter_blauw = v2.naam
    ORDER BY w.datum ASC
");
$wedstrijden = $stmt->fetchAll(PDO::FETCH_ASSOC);

function getAvatarUrl($foto, $naam) {
    if (!empty($foto) && file_exists('uploads/' . $foto)) {
        return 'uploads/' . $foto;
    }
    return "https://ui-avatars.com/api/?name=" . urlencode($naam) . "&background=333&color=fff&size=200";
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wedstrijden - KO Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .match-card {
            background-color: #151515;
            border-top: 3px solid #d4af37;
            margin-bottom: 20px;
            padding: 30px;
            text-align: center;
        }
        .match-event {
            color: #d4af37;
            font-family: 'Bebas Neue', sans-serif;
            font-size: 24px;
            letter-spacing: 2px;
        }
        .match-date {
            color: #888;
            font-size: 14px;
            margin-bottom: 25px;
        }
        .match-fighters-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
            margin-bottom: 20px;
        }
        .fighter {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
            width: 200px;
            text-decoration: none;
            transition: transform 0.2s;
        }
        .fighter:hover {
            transform: scale(1.05);
        }
        .fighter-img {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #333;
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        .red-corner .fighter-img { border-color: #e50914; }
        .blue-corner .fighter-img { border-color: #007bff; }
        .fighter-name {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 32px;
            color: #fff;
            letter-spacing: 1px;
            line-height: 1;
        }
        .vs-badge {
            color: #e50914;
            font-size: 30px;
            font-family: 'Bebas Neue', sans-serif;
        }
        .match-class {
            margin-top: 15px;
            color: #aaa;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        @media (max-width: 600px) {
            .match-fighters-container { gap: 15px; }
            .fighter-img { width: 90px; height: 90px; }
            .fighter-name { font-size: 22px; }
            .fighter { width: 120px; }
        }
    </style>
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

    <main class="rankings-page">
        <div class="ranking-board">
            <div class="ranking-header"><h2>UPCOMING FIGHTS</h2></div>
            <div style="padding: 20px 0;">
                <?php foreach ($wedstrijden as $w): ?>
                <div class="match-card">
                    <div class="match-event"><?php echo htmlspecialchars($w['evenement']); ?></div>
                    <div class="match-date"><?php echo date('d-m-Y', strtotime($w['datum'])); ?></div>
                    <div class="match-fighters-container">
                        <a href="<?php echo $w['id_rood'] ? 'profiel.php?id=' . $w['id_rood'] : '#'; ?>" class="fighter red-corner">
                            <img src="<?php echo getAvatarUrl($w['foto_rood'], $w['vechter_rood']); ?>" alt="<?php echo htmlspecialchars($w['vechter_rood']); ?>" class="fighter-img">
                            <span class="fighter-name"><?php echo htmlspecialchars($w['vechter_rood']); ?></span>
                        </a>
                        <div class="vs-badge">VS</div>
                        <a href="<?php echo $w['id_blauw'] ? 'profiel.php?id=' . $w['id_blauw'] : '#'; ?>" class="fighter blue-corner">
                            <img src="<?php echo getAvatarUrl($w['foto_blauw'], $w['vechter_blauw']); ?>" alt="<?php echo htmlspecialchars($w['vechter_blauw']); ?>" class="fighter-img">
                            <span class="fighter-name"><?php echo htmlspecialchars($w['vechter_blauw']); ?></span>
                        </a>
                    </div>
                    <div class="match-class"><?php echo htmlspecialchars($w['klasse']); ?> BOUT</div>
                </div>
                <?php endforeach; ?>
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