<?php
require_once 'includes/database.php';

$huidige_klasse = isset($_GET['klasse']) ? $_GET['klasse'] : 'Featherweight';

if ($huidige_klasse === 'Heavyweight') {
    $volgende_klasse = 'Welterweight';
} else if ($huidige_klasse === 'Welterweight') {
    $volgende_klasse = 'Featherweight';
} else {
    $huidige_klasse = 'Featherweight';
    $volgende_klasse = 'Heavyweight';
}

$stmt = $pdo->prepare("SELECT * FROM vechters WHERE lengte_en_gewicht = :klasse ORDER BY id ASC");
$stmt->execute(['klasse' => $huidige_klasse]);
$vechters = $stmt->fetchAll(PDO::FETCH_ASSOC);

$vlaggen_codes = [
    'Nederland' => 'nl',
    'Marokko' => 'ma',
    'Suriname' => 'sr',
    'Bulgarije' => 'bg',
    'Kroatië' => 'hr',
    'Nigeria' => 'ng',
    'Guinee' => 'gn',
    'Servië' => 'rs',
    'Frankrijk' => 'fr',
    'Thailand' => 'th',
    'Portugal' => 'pt',
    'Mexico' => 'mx',
    'Albanië' => 'al',
    'Turkije' => 'tr',
    'Japan' => 'jp',
    'Zuid-Korea' => 'kr'   
];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rankings - KO Platform</title>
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
                <li><a href="index.php">Home</a></li>
                <li><a href="wedstrijden.php">Wedstrijden</a></li>
                <li><a href="vechters.php" class="active">Rankings</a></li>
                <li><a href="tickets.php">Tickets</a></li>
                <li><a href="stemmen.php">Voorspel</a></li>
            </ul>
        </nav>
    </header>

    <main class="rankings-page">
        <div class="prestige-ranking-board">
            
            <div class="board-header">
                <a href="vechters.php?klasse=<?php echo $volgende_klasse; ?>" class="nav-arrow-btn">&lt;</a>
                <div style="text-align: center;">
                    <h2 class="weight-class"><?php echo strtoupper($huidige_klasse); ?></h2>
                    <span class="division-status">WORLD RANKINGS</span>
                </div>
                <a href="vechters.php?klasse=<?php echo $volgende_klasse; ?>" class="nav-arrow-btn">&gt;</a>
            </div>

            <div class="ranking-list">
                <?php
                $rank = 0;
                foreach ($vechters as $vechter):
                    $rank++;
                    $is_champion = ($rank == 1);
                ?>
                
                <a href="profiel.php?id=<?php echo $vechter['id']; ?>" class="prestige-row <?php echo $is_champion ? 'champion-row' : ''; ?>">
                    <div class="rank-col">
                        <?php if($is_champion): ?>
                            <span class="crown">👑</span> C
                        <?php else: ?>
                            <?php echo $rank - 1; ?>
                        <?php endif; ?>
                    </div>
                    
                    <div class="name-col">
                        <?php echo htmlspecialchars($vechter['naam']); ?>
                    </div>
                    
                    <div class="country-col">
                        <?php 
                        $landen = explode(',', $vechter['afkomst']);
                        foreach($landen as $land):
                            $land = trim($land);
                            if(array_key_exists($land, $vlaggen_codes)):
                                $code = $vlaggen_codes[$land];
                        ?>
                            <img src="https://flagcdn.com/24x18/<?php echo $code; ?>.png" alt="<?php echo htmlspecialchars($land); ?>" title="<?php echo htmlspecialchars($land); ?>" style="border-radius: 2px; box-shadow: 0 0 3px rgba(0,0,0,0.8); margin-left: 5px;">
                        <?php
                            else:
                                echo htmlspecialchars($land) . ' ';
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </a>
                
                <?php endforeach; ?>
            </div>

        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-main">
                <p>&copy; 2026 KO Platform. Alle rechten voorbehouden.</p>
                <nav class="footer-nav">
                    <a href="index.php">Home</a>
                    <a href="vechters.php">Rankings</a> | 
                    <a href="login.php" class="admin-btn">Admin Login</a>
                </nav>
            </div>
            
            <div class="footer-socials">
                <a href="https://instagram.com/jouwaccount" target="_blank" class="social-btn instagram">INSTAGRAM</a>
                <a href="https://tiktok.com/@jouwaccount" target="_blank" class="social-btn tiktok">TIKTOK</a>
            </div>
        </div>
    </footer>

</body>
</html>