<?php
require_once 'includes/database.php';

$stmt = $pdo->query("SELECT evenement, datum FROM wedstrijden GROUP BY evenement, datum ORDER BY datum ASC");
$evenementen = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tickets - KO Platform</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .ticket-page {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .ticket-header {
            text-align: center;
            margin-bottom: 50px;
        }

        .ticket-header h1 {
            font-family: 'Bebas Neue', sans-serif;
            color: #f5e0b5;
            font-size: 60px;
            letter-spacing: 2px;
            margin: 0;
        }

        .ticket-header p {
            color: #888;
            font-size: 16px;
        }

        .ticket-card {
            background-color: #151515;
            border-left: 5px solid #d4af37;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 30px;
            margin-bottom: 20px;
            transition: transform 0.2s;
        }

        .ticket-card:hover {
            transform: scale(1.02);
            background-color: #1a1a1a;
        }

        .ticket-info {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .ticket-date {
            color: #e50914;
            font-weight: bold;
            font-size: 18px;
            text-transform: uppercase;
        }

        .ticket-event {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 36px;
            color: #fff;
            letter-spacing: 1px;
            margin: 0;
            line-height: 1;
        }

        .ticket-location {
            color: #aaa;
            font-size: 14px;
        }

        .ticket-action {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 15px;
        }

        .ticket-price {
            color: #fff;
            font-size: 24px;
            font-weight: bold;
        }

        .btn-buy {
            background-color: #e50914;
            color: #fff;
            text-decoration: none;
            padding: 12px 30px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            transition: background-color 0.3s;
        }

        .btn-buy:hover {
            background-color: #b20710;
        }

        .sold-out {
            background-color: #333;
            color: #888;
            cursor: not-allowed;
        }
        
        .sold-out:hover {
            background-color: #333;
        }

        @media (max-width: 700px) {
            .ticket-card {
                flex-direction: column;
                align-items: flex-start;
                gap: 20px;
            }
            .ticket-action {
                align-items: flex-start;
                width: 100%;
            }
            .btn-buy {
                width: 100%;
                text-align: center;
            }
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

    <main class="ticket-page">
        <div class="ticket-header">
            <h1>OFFICIËLE TICKETS</h1>
            <p>Zorg dat je erbij bent. Bestel je tickets voor de aankomende evenementen.</p>
        </div>

        <?php if (empty($evenementen)): ?>
            <p style="text-align: center; color: #888;">Er zijn momenteel geen evenementen gepland.</p>
        <?php else: ?>
            <?php foreach ($evenementen as $e): ?>
            <div class="ticket-card">
                <div class="ticket-info">
                    <span class="ticket-date"><?php echo date('d F Y', strtotime($e['datum'])); ?></span>
                    <h2 class="ticket-event"><?php echo htmlspecialchars($e['evenement']); ?></h2>
                    <span class="ticket-location">📍 Ahoy Arena, Rotterdam</span>
                </div>
                <div class="ticket-action">
                    <span class="ticket-price">Vanaf € 65,-</span>
                    <a href="#" class="btn-buy" onclick="alert('Ticket systeem wordt geladen...'); return false;">Bestel Nu</a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>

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