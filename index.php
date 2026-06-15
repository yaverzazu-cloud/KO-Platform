<?php
require_once 'includes/database.php';

$stmtRank = $pdo->query("SELECT * FROM vechters ORDER BY id ASC LIMIT 3");
$topVechters = $stmtRank->fetchAll(PDO::FETCH_ASSOC);

$stmtMatch = $pdo->query("SELECT * FROM wedstrijden ORDER BY datum ASC LIMIT 1");
$nextMatch = $stmtMatch->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KO Platform - Home</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css?v=<?php echo time(); ?>">
</head>
<body>

    <header>
        <div class="logo">KO PLATFORM</div>
        <nav>
            <ul>
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="wedstrijden.php">Wedstrijden</a></li>
                <li><a href="vechters.php">Rankings</a></li>
                <li><a href="tickets.php">Tickets</a></li>
                <li><a href="stemmen.php">Voorspel</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <video autoplay loop muted playsinline class="hero-video">
            <source src="uploads/ko-platform1.mp4" type="video/mp4">
        </video>
        
        <div class="hero-content">
            <p>Next Event: May 15, 2026</p>
            <h1>DE HARDSTE GEVECHTEN LIVE</h1>
            <div style="margin-top: 20px;">
                <a href="wedstrijden.php" class="btn-red">BEKIJK FIGHT CARD</a>
            </div>
        </div>
    </section>

    <div class="section-container main-grid">
        <div class="featured-section">
            <h2 class="section-title">FEATURED FIGHT</h2>
            <div class="featured-box">
                <img src="uploads/petch_vs_trindade.jpg" alt="Featured Fight" style="width: 100%; max-height: 200px; object-fit: cover; border-radius: 4px; margin-bottom: 15px; border: 1px solid #333;">

                <?php if($nextMatch): ?>
                    <h4 class="event-title"><?php echo htmlspecialchars($nextMatch['evenement']); ?></h4>
                    <div class="match-up">
                        <span class="fighter-name"><?php echo htmlspecialchars($nextMatch['vechter_rood']); ?></span>
                        <span class="vs-text">VS</span>
                        <span class="fighter-name"><?php echo htmlspecialchars($nextMatch['vechter_blauw']); ?></span>
                    </div>
                    <a href="tickets.php" class="buy-link">Koop nu tickets &rarr;</a>
                <?php endif; ?>
            </div>
        </div>

        <div class="rankings-section">
            <h2 class="section-title">TOP RANKED</h2>
            <div class="rank-preview-list">
                <?php foreach($topVechters as $index => $v): ?>
                <a href="profiel.php?id=<?php echo $v['id']; ?>" class="rank-item">
                    <span class="rank-num"><?php echo $index + 1; ?></span>
                    <div class="rank-info">
                        <span class="name"><?php echo htmlspecialchars($v['naam']); ?></span>
                        <span class="meta"><?php echo htmlspecialchars($v['lengte_en_gewicht']); ?></span>
                    </div>
                </a>
                <?php endforeach; ?>
                <a href="vechters.php" class="full-rank-link">FULL RANKINGS</a>
            </div>
        </div>
    </div>

    <div class="section-container">
        <h2 class="section-title">LATEST NEWS</h2>
        <div class="news-grid">
            <div class="news-card">
                <div class="news-content">
                    <h3>GLORY 97: Petch verdedigt Featherweight titel</h3>
                    <p>De Thaise grootmeester Petch neemt het op tegen de Portugese sensatie Miguel Trindade in een titanenstrijd om de wereldtitel.</p>
                </div>
            </div>
            <div class="news-card">
                <div class="news-content">
                    <h3>Zwaargewicht Grand Prix: De weg naar 500.000 dollar</h3>
                    <p>Acht van de beste zwaargewichten ter wereld strijden in één nacht om de ultieme prijs.</p>
                </div>
            </div>
            <div class="news-card">
                <div class="news-content">
                    <h3>Donegi Abena tekent contract bij GLORY</h3>
                    <p>De voormalig kampioen lichtzwaargewicht jaagt op een herkansing tegen Tarik Khbabez na het tekenen van een nieuwe deal.</p>
                </div>
            </div>
        </div>
    </div>

  <footer>
        <div class="footer-content">
            <div class="footer-main">
                <p>&copy; 2026 KO Platform. Alle rechten voorbehouden.</p>
                <nav class="footer-nav">
                    <a href="index.php">Home</a>
                    <a href="login.php" class="admin-btn">Admin Login</a>
                </nav>
            </div>
            
            <div class="footer-socials">
                <a href="https://instagram.com/sercan.0030" target="_blank" class="social-btn instagram">INSTAGRAM</a>
                <a href="https://tiktok.com/@sercan.030" target="_blank" class="social-btn tiktok">TIKTOK</a>
            </div>
        </div>
    </footer>

</body>
</html>

