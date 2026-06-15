<?php
require_once 'includes/database.php';

$ip_adres = $_SERVER['REMOTE_ADDR'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax'])) {
    header('Content-Type: application/json');
    $wedstrijd_id = $_POST['wedstrijd_id'];
    $gekozen_vechter = $_POST['gekozen_vechter'];

    $checkStmt = $pdo->prepare("SELECT id FROM stemmen WHERE wedstrijd_id = ? AND ip_adres = ?");
    $checkStmt->execute([$wedstrijd_id, $ip_adres]);
    
    if ($checkStmt->rowCount() == 0) {
        $insertStmt = $pdo->prepare("INSERT INTO stemmen (wedstrijd_id, gekozen_vechter, ip_adres) VALUES (?, ?, ?)");
        $insertStmt->execute([$wedstrijd_id, $gekozen_vechter, $ip_adres]);
    }

    $stemmenStmt = $pdo->prepare("SELECT gekozen_vechter, COUNT(*) as aantal FROM stemmen WHERE wedstrijd_id = ? GROUP BY gekozen_vechter");
    $stemmenStmt->execute([$wedstrijd_id]);
    $matchStemmen = $stemmenStmt->fetchAll(PDO::FETCH_ASSOC);
    
    $stemData = [];
    foreach ($matchStemmen as $stem) {
        $stemData[$stem['gekozen_vechter']] = $stem['aantal'];
    }

    $wStmt = $pdo->prepare("SELECT vechter_rood, vechter_blauw FROM wedstrijden WHERE id = ?");
    $wStmt->execute([$wedstrijd_id]);
    $w = $wStmt->fetch(PDO::FETCH_ASSOC);

    $rood = $w['vechter_rood'];
    $blauw = $w['vechter_blauw'];

    $stemmenRood = isset($stemData[$rood]) ? $stemData[$rood] : 0;
    $stemmenBlauw = isset($stemData[$blauw]) ? $stemData[$blauw] : 0;
    $totaalStemmen = $stemmenRood + $stemmenBlauw;
    
    $percRood = $totaalStemmen > 0 ? round(($stemmenRood / $totaalStemmen) * 100) : 50;
    $percBlauw = $totaalStemmen > 0 ? round(($stemmenBlauw / $totaalStemmen) * 100) : 50;

    echo json_encode([
        'success' => true,
        'rood' => $rood,
        'blauw' => $blauw,
        'percRood' => $percRood,
        'percBlauw' => $percBlauw,
        'totaal' => $totaalStemmen,
        'keuze' => $gekozen_vechter
    ]);
    exit;
}

$stmt = $pdo->query("
    SELECT w.*, v1.foto as foto_rood, v2.foto as foto_blauw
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

$stemmenStmt = $pdo->query("SELECT wedstrijd_id, gekozen_vechter, COUNT(*) as aantal FROM stemmen GROUP BY wedstrijd_id, gekozen_vechter");
$alleStemmen = $stemmenStmt->fetchAll(PDO::FETCH_ASSOC);

$stemData = [];
foreach ($alleStemmen as $stem) {
    $stemData[$stem['wedstrijd_id']][$stem['gekozen_vechter']] = $stem['aantal'];
}

$gestemdStmt = $pdo->prepare("SELECT wedstrijd_id, gekozen_vechter FROM stemmen WHERE ip_adres = ?");
$gestemdStmt->execute([$ip_adres]);
$gebruikerStemmen = [];
while ($row = $gestemdStmt->fetch(PDO::FETCH_ASSOC)) {
    $gebruikerStemmen[$row['wedstrijd_id']] = $row['gekozen_vechter'];
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voorspellingen - KO Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .vote-card { background-color: #151515; border-top: 3px solid #d4af37; margin-bottom: 30px; padding: 30px; text-align: center; }
        .vote-event { color: #d4af37; font-family: 'Bebas Neue', sans-serif; font-size: 24px; letter-spacing: 2px; }
        .vote-fighters-container { display: flex; justify-content: space-around; align-items: center; margin-top: 20px; }
        .vote-fighter { display: flex; flex-direction: column; align-items: center; gap: 10px; width: 40%; }
        .fighter-img { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #333; }
        .red-corner .fighter-img { border-color: #e50914; }
        .blue-corner .fighter-img { border-color: #007bff; }
        .fighter-name { font-family: 'Bebas Neue', sans-serif; font-size: 28px; color: #fff; }
        
        .btn-vote { background: #333; color: #fff; border: none; padding: 10px 20px; font-family: 'Bebas Neue', sans-serif; font-size: 20px; cursor: pointer; transition: 0.3s; width: 100%; border-radius: 3px; }
        .btn-vote.red:hover { background: #e50914; }
        .btn-vote.blue:hover { background: #007bff; }

        .progress-bar { width: 100%; background: #333; height: 30px; margin-top: 30px; position: relative; display: flex; border-radius: 3px; overflow: hidden; }
        .progress-red { background: #e50914; height: 100%; display: flex; align-items: center; padding-left: 10px; font-weight: bold; color: #fff; white-space: nowrap; transition: width 0.5s ease-in-out; }
        .progress-blue { background: #007bff; height: 100%; display: flex; align-items: center; justify-content: flex-end; padding-right: 10px; font-weight: bold; color: #fff; white-space: nowrap; transition: width 0.5s ease-in-out; }
        
        .voted-badge { background: #d4af37; color: #000; font-family: 'Bebas Neue', sans-serif; padding: 5px 15px; border-radius: 15px; margin-top: 10px; display: inline-block; }
    </style>
</head>
<body>

    <header>
        <div class="logo">KO PLATFORM</div>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="wedstrijden.php">Wedstrijden</a></li>
                <li><a href="vechters.php">Rankings</a></li>
                <li><a href="tickets.php">Tickets</a></li>
                <li><a href="stemmen.php" class="active">Voorspel</a></li>
            </ul>
        </nav>
    </header>

    <main class="rankings-page">
        <div class="ranking-board">
            <div class="ranking-header">
                <h2>WIE WINT ER? VOORSPEL NU</h2>
            </div>
            
            <div style="padding: 20px 0;">
                <?php foreach ($wedstrijden as $w): 
                    $w_id = $w['id'];
                    $rood = $w['vechter_rood'];
                    $blauw = $w['vechter_blauw'];
                    
                    $stemmenRood = isset($stemData[$w_id][$rood]) ? $stemData[$w_id][$rood] : 0;
                    $stemmenBlauw = isset($stemData[$w_id][$blauw]) ? $stemData[$w_id][$blauw] : 0;
                    $totaalStemmen = $stemmenRood + $stemmenBlauw;
                    
                    $percRood = $totaalStemmen > 0 ? round(($stemmenRood / $totaalStemmen) * 100) : 50;
                    $percBlauw = $totaalStemmen > 0 ? round(($stemmenBlauw / $totaalStemmen) * 100) : 50;

                    $heeftGestemd = isset($gebruikerStemmen[$w_id]);
                    $mijnKeuze = $heeftGestemd ? $gebruikerStemmen[$w_id] : null;
                ?>
                <div class="vote-card" id="card-<?php echo $w_id; ?>">
                    <div class="vote-event"><?php echo htmlspecialchars($w['evenement']); ?> - <?php echo htmlspecialchars($w['klasse']); ?></div>
                    
                    <div class="vote-fighters-container">
                        <div class="vote-fighter red-corner">
                            <img src="<?php echo getAvatarUrl($w['foto_rood'], $rood); ?>" class="fighter-img">
                            <span class="fighter-name"><?php echo htmlspecialchars($rood); ?></span>
                            <div class="action-area" style="width: 100%;">
                                <?php if (!$heeftGestemd): ?>
                                    <form class="ajax-vote-form">
                                        <input type="hidden" name="wedstrijd_id" value="<?php echo $w_id; ?>">
                                        <input type="hidden" name="gekozen_vechter" value="<?php echo htmlspecialchars($rood); ?>">
                                        <button type="submit" class="btn-vote red">STEM OP <?php echo strtoupper($rood); ?></button>
                                    </form>
                                <?php elseif ($mijnKeuze == $rood): ?>
                                    <div class="voted-badge">JOUW KEUZE</div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div style="font-family: 'Bebas Neue', sans-serif; font-size: 30px; color: #888;">VS</div>

                        <div class="vote-fighter blue-corner">
                            <img src="<?php echo getAvatarUrl($w['foto_blauw'], $blauw); ?>" class="fighter-img">
                            <span class="fighter-name"><?php echo htmlspecialchars($blauw); ?></span>
                            <div class="action-area" style="width: 100%;">
                                <?php if (!$heeftGestemd): ?>
                                    <form class="ajax-vote-form">
                                        <input type="hidden" name="wedstrijd_id" value="<?php echo $w_id; ?>">
                                        <input type="hidden" name="gekozen_vechter" value="<?php echo htmlspecialchars($blauw); ?>">
                                        <button type="submit" class="btn-vote blue">STEM OP <?php echo strtoupper($blauw); ?></button>
                                    </form>
                                <?php elseif ($mijnKeuze == $blauw): ?>
                                    <div class="voted-badge">JOUW KEUZE</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="results-container">
                        <?php if ($heeftGestemd): ?>
                            <div class="progress-bar">
                                <div class="progress-red" style="width: <?php echo $percRood; ?>%;">
                                    <?php echo $percRood; ?>%
                                </div>
                                <div class="progress-blue" style="width: <?php echo $percBlauw; ?>%;">
                                    <?php echo $percBlauw; ?>%
                                </div>
                            </div>
                            <p style="color: #888; font-size: 12px; margin-top: 10px;">Totaal aantal stemmen: <?php echo $totaalStemmen; ?></p>
                        <?php endif; ?>
                    </div>

                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <script>
    document.querySelectorAll('.ajax-vote-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            let formData = new FormData(this);
            formData.append('ajax', '1');
            
            let card = this.closest('.vote-card');
            
            fetch('stemmen.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    card.querySelectorAll('.ajax-vote-form').forEach(f => f.style.display = 'none');
                    
                    let redCorner = card.querySelector('.red-corner .action-area');
                    let blueCorner = card.querySelector('.blue-corner .action-area');
                    
                    if(data.keuze === data.rood) {
                        redCorner.innerHTML = '<div class="voted-badge">JOUW KEUZE</div>';
                    } else if(data.keuze === data.blauw) {
                        blueCorner.innerHTML = '<div class="voted-badge">JOUW KEUZE</div>';
                    }
                    
                    let resultsDiv = card.querySelector('.results-container');
                    resultsDiv.innerHTML = `
                        <div class="progress-bar">
                            <div class="progress-red" style="width: ${data.percRood}%;">${data.percRood}%</div>
                            <div class="progress-blue" style="width: ${data.percBlauw}%;">${data.percBlauw}%</div>
                        </div>
                        <p style="color: #888; font-size: 12px; margin-top: 10px;">Totaal aantal stemmen: ${data.totaal}</p>
                    `;
                }
            });
        });
    });
    </script>
</body>
</html>