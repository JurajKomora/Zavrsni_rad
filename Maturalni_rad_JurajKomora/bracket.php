<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Knockout Bracket - Futsal Turnir</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Dodatni stilovi za bracket */
        .bracket-container {
            overflow-x: auto;
            padding: 20px 0;
        }
        
        .tournament-bracket {
            display: flex;
            min-width: 1000px;
            justify-content: space-around;
            position: relative;
            padding: 40px 0;
        }
        
        .round {
            display: flex;
            flex-direction: column;
            justify-content: space-around;
            width: 22%;
            min-height: 500px;
        }
        
        .round-header {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            background: #2c3e50;
            color: white;
            border-radius: 5px;
        }
        
        .matchup {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            margin: 10px 0;
            padding: 15px;
            position: relative;
            min-height: 80px;
            border-left: 4px solid;
        }
        
        .matchup::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -20px;
            width: 20px;
            height: 2px;
            background: #ddd;
        }
        
        .matchup::before {
            content: '';
            position: absolute;
            top: 50%;
            right: -20px;
            width: 2px;
            height: 100%;
            background: #ddd;
        }
        
        .matchup.winner {
            border-left-color: #27ae60;
        }
        
        .matchup.loser {
            border-left-color: #e74c3c;
            opacity: 0.7;
        }
        
        .matchup.upcoming {
            border-left-color: #f39c12;
        }
        
        .team {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 5px;
            border-radius: 4px;
            margin: 3px 0;
        }
        
        .team.winning-team {
            background: #d5f4e6;
            font-weight: bold;
        }
        
        .team-name {
            flex-grow: 1;
        }
        
        .team-score {
            background: #34495e;
            color: white;
            padding: 2px 8px;
            border-radius: 3px;
            min-width: 25px;
            text-align: center;
        }
        
        .team.winning-team .team-score {
            background: #27ae60;
        }
        
        .matchup-info {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 5px;
            border-top: 1px solid #eee;
            padding-top: 5px;
        }
        
        /* Linije između rundi */
        .round:not(:last-child) .matchup {
            position: relative;
        }
        
        .round:last-child {
            width: 30%;
        }
        
        .round:last-child .matchup {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            color: white;
            border: none;
        }
        
        .round:last-child .matchup::after,
        .round:last-child .matchup::before {
            display: none;
        }
        
        .round:last-child .team {
            background: rgba(255,255,255,0.1);
        }
        
        .round:last-child .team.winning-team {
            background: rgba(255,255,255,0.3);
        }
        
        .round:last-child .team-score {
            background: rgba(255,255,255,0.2);
        }
        
        .round:last-child .team.winning-team .team-score {
            background: rgba(255,255,255,0.4);
        }
        
        .champion-container {
            text-align: center;
            margin-top: 30px;
            padding: 20px;
        }
        
        .champion-card {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
            padding: 30px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            margin: 20px auto;
        }
        
        .champion-card h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .champion-card p {
            font-size: 18px;
            opacity: 0.9;
        }
        
        .champion-trophy {
            font-size: 48px;
            color: gold;
            margin-bottom: 15px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        .empty-matchup {
            background: #ecf0f1;
            color: #7f8c8d;
            text-align: center;
            padding: 20px;
            border-radius: 8px;
            font-style: italic;
        }
        
        .bracket-controls {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .bracket-btn {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 16px;
        }
        
        .bracket-btn:hover {
            background: #2980b9;
        }
        
        .bracket-btn.active {
            background: #2c3e50;
        }
        
        @media (max-width: 1200px) {
            .tournament-bracket {
                min-width: 800px;
            }
            
            .round {
                width: 18%;
            }
            
            .round:last-child {
                width: 28%;
            }
        }
        
        @media (max-width: 768px) {
            .tournament-bracket {
                flex-direction: column;
                min-width: 100%;
            }
            
            .round {
                width: 100%;
                min-height: auto;
                margin-bottom: 30px;
            }
            
            .matchup::after,
            .matchup::before {
                display: none;
            }
            
            .bracket-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .bracket-btn {
                width: 100%;
                max-width: 300px;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-sitemap"></i> Knockout Bracket</h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i> Početna</a>
                <a href="timovi.php"><i class="fas fa-users"></i> Timovi</a>
                
                <a href="utakmice.php"><i class="fas fa-calendar-alt"></i> Utakmice</a>
                <a href="statistika.php"><i class="fas fa-chart-bar"></i> Statistika</a>
                <a href="bracket.php"><i class="fas fa-user-friends"></i> bracket</a>
                
                <a href="igraci.php"><i class="fas fa-sitemap"></i> Lista igrača</a>

                <?php if (isset($_SESSION['uloga']) && $_SESSION['uloga'] == 'admin'): ?>
        <a href="dodaj_tim.php" style="background: #27ae60;">
            <i class="fas fa-plus"></i> Dodaj Tim
        </a>
        <a href="unos_utakmice.php" style="background: #e67e22;">
            <i class="fas fa-futbol"></i> Unesi utakmicu
        </a>
    <?php endif; ?>

     <?php if (isset($_SESSION['korisnik_id'])): ?>
        <span style="color: white; margin-left: auto; padding: 8px 15px; background: #34495e; border-radius: 5px;">
            <i class="fas fa-user"></i> <?php echo $_SESSION['ime']; ?>
            <?php if ($_SESSION['uloga'] == 'admin'): ?>
                <span style="color: #f1c40f;"> (Admin)</span>
            <?php endif; ?>
        </span>
        <a href="logout.php" style="background: #e74c3c;">
            <i class="fas fa-sign-out-alt"></i> Odjava
        </a>
    <?php else: ?>
        <a href="login.php" style="margin-left: auto; background: #27ae60;">
            <i class="fas fa-sign-in-alt"></i> Prijava
        </a>
        <a href="registracija.php" style="background: #3498db;">
            <i class="fas fa-user-plus"></i> Registracija
        </a>
    <?php endif; ?>
            </nav>
        </header>

        <main>
            <div class="bracket-controls">
                <button class="bracket-btn active" onclick="showBracket('full')">
                    <i class="fas fa-eye"></i> Puni prikaz
                </button>
                <button class="bracket-btn" onclick="showBracket('live')">
                    <i class="fas fa-play-circle"></i> Live događaji
                </button>
                <button class="bracket-btn" onclick="showBracket('results')">
                    <i class="fas fa-trophy"></i> Rezultati
                </button>
            </div>
            
            <div class="bracket-container">
                <?php
                // Funkcija za dobivanje utakmica po fazi
                function getMatchesByPhase($conn, $faza) {
                    $stmt = $conn->prepare("
                        SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv 
                        FROM Utakmica u 
                        JOIN Tim t1 ON u.tim1_id = t1.id 
                        JOIN Tim t2 ON u.tim2_id = t2.id 
                        WHERE u.faza = ? 
                        ORDER BY u.datum ASC
                    ");
                    $stmt->execute([$faza]);
                    return $stmt->fetchAll();
                }
                
                // Funkcija za određivanje pobjednika
                function determineWinner($match) {
                    if (!$match['zavrsena']) return null;
                    if ($match['golovi_tim1'] > $match['golovi_tim2']) return 'tim1';
                    if ($match['golovi_tim2'] > $match['golovi_tim1']) return 'tim2';
                    return 'draw';
                }
                
                // Dohvati pobjednika finala
                $finale_matches = getMatchesByPhase($conn, 'Finale');
                $champion = null;
                
                foreach ($finale_matches as $match) {
                    if ($match['zavrsena']) {
                        $winner = determineWinner($match);
                        if ($winner == 'tim1') {
                            $champion = $match['tim1_naziv'];
                        } elseif ($winner == 'tim2') {
                            $champion = $match['tim2_naziv'];
                        }
                    }
                }
                ?>
                
                <div class="tournament-bracket">
                    <!-- Šesnaestina finala -->
                    <div class="round">
                        <div class="round-header">
                            <h3>Šesnaestina finala</h3>
                            <small><?php 
                                $count = $conn->query("SELECT COUNT(*) as total FROM Utakmica WHERE faza = 'Šesnaestina'")->fetch();
                                echo $count['total'] . " utakmica";
                            ?></small>
                        </div>
                        <?php
                        $matches = getMatchesByPhase($conn, 'Šesnaestina');
                        if (count($matches) > 0) {
                            foreach ($matches as $match) {
                                $winner = determineWinner($match);
                                $match_class = $match['zavrsena'] ? ($winner ? 'winner' : 'draw') : 'upcoming';
                        ?>
                        <div class="matchup <?php echo $match_class; ?>" onclick="window.location='utakmica_detail.php?id=<?php echo $match['id']; ?>'" style="cursor: pointer;">
                            <div class="team <?php echo $winner == 'tim1' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim1_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim1']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="team <?php echo $winner == 'tim2' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim2_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim2']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="matchup-info">
                                <i class="far fa-calendar"></i> <?php echo date('d.m.Y.', strtotime($match['datum'])); ?>
                                <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($match['datum'])); ?>
                            </div>
                        </div>
                        <?php
                            }
                        } else {
                            echo '<div class="empty-matchup">Nema utakmica u ovoj fazi</div>';
                        }
                        ?>
                    </div>
                    
                    <!-- Osmina finala -->
                    <div class="round">
                        <div class="round-header">
                            <h3>Osmina finala</h3>
                            <small><?php 
                                $count = $conn->query("SELECT COUNT(*) as total FROM Utakmica WHERE faza = 'Osmina'")->fetch();
                                echo $count['total'] . " utakmica";
                            ?></small>
                        </div>
                        <?php
                        $matches = getMatchesByPhase($conn, 'Osmina');
                        if (count($matches) > 0) {
                            foreach ($matches as $match) {
                                $winner = determineWinner($match);
                                $match_class = $match['zavrsena'] ? ($winner ? 'winner' : 'draw') : 'upcoming';
                        ?>
                        <div class="matchup <?php echo $match_class; ?>" onclick="window.location='utakmica_detail.php?id=<?php echo $match['id']; ?>'" style="cursor: pointer;">
                            <div class="team <?php echo $winner == 'tim1' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim1_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim1']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="team <?php echo $winner == 'tim2' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim2_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim2']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="matchup-info">
                                <i class="far fa-calendar"></i> <?php echo date('d.m.Y.', strtotime($match['datum'])); ?>
                                <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($match['datum'])); ?>
                            </div>
                        </div>
                        <?php
                            }
                        } else {
                            echo '<div class="empty-matchup">Nema utakmica u ovoj fazi</div>';
                        }
                        ?>
                    </div>
                    
                    <!-- Četvrtfinale -->
                    <div class="round">
                        <div class="round-header">
                            <h3>Četvrtfinale</h3>
                            <small><?php 
                                $count = $conn->query("SELECT COUNT(*) as total FROM Utakmica WHERE faza = 'Četvrtfinale'")->fetch();
                                echo $count['total'] . " utakmica";
                            ?></small>
                        </div>
                        <?php
                        $matches = getMatchesByPhase($conn, 'Četvrtfinale');
                        if (count($matches) > 0) {
                            foreach ($matches as $match) {
                                $winner = determineWinner($match);
                                $match_class = $match['zavrsena'] ? ($winner ? 'winner' : 'draw') : 'upcoming';
                        ?>
                       <div class="matchup <?php echo $match_class; ?>" onclick="window.location='utakmica_detail.php?id=<?php echo $match['id']; ?>'" style="cursor: pointer;">
                            <div class="team <?php echo $winner == 'tim1' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim1_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim1']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="team <?php echo $winner == 'tim2' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim2_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim2']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="matchup-info">
                                <i class="far fa-calendar"></i> <?php echo date('d.m.Y.', strtotime($match['datum'])); ?>
                                <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($match['datum'])); ?>
                            </div>
                        </div>
                        <?php
                            }
                        } else {
                            echo '<div class="empty-matchup">Nema utakmica u ovoj fazi</div>';
                        }
                        ?>
                    </div>
                    
                    <!-- Polufinale -->
                    <div class="round">
                        <div class="round-header">
                            <h3>Polufinale</h3>
                            <small><?php 
                                $count = $conn->query("SELECT COUNT(*) as total FROM Utakmica WHERE faza = 'Polufinale'")->fetch();
                                echo $count['total'] . " utakmica";
                            ?></small>
                        </div>
                        <?php
                        $matches = getMatchesByPhase($conn, 'Polufinale');
                        if (count($matches) > 0) {
                            foreach ($matches as $match) {
                                $winner = determineWinner($match);
                                $match_class = $match['zavrsena'] ? ($winner ? 'winner' : 'draw') : 'upcoming';
                        ?>
                        <div class="matchup <?php echo $match_class; ?>" onclick="window.location='utakmica_detail.php?id=<?php echo $match['id']; ?>'" style="cursor: pointer;">
                            <div class="team <?php echo $winner == 'tim1' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim1_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim1']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="team <?php echo $winner == 'tim2' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim2_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim2']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="matchup-info">
                                <i class="far fa-calendar"></i> <?php echo date('d.m.Y.', strtotime($match['datum'])); ?>
                                <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($match['datum'])); ?>
                            </div>
                        </div>
                        <?php
                            }
                        } else {
                            echo '<div class="empty-matchup">Nema utakmica u ovoj fazi</div>';
                        }
                        ?>
                    </div>
                    
                    <!-- Finale -->
                    <div class="round">
                        <div class="round-header">
                            <h3>Finale</h3>
                            <small>Odlučujuća utakmica</small>
                        </div>
                        <?php
                        $matches = getMatchesByPhase($conn, 'Finale');
                        if (count($matches) > 0) {
                            foreach ($matches as $match) {
                                $winner = determineWinner($match);
                                $match_class = $match['zavrsena'] ? ($winner ? 'winner' : 'draw') : 'upcoming';
                        ?>
                        <div class="matchup <?php echo $match_class; ?>" onclick="window.location='utakmica_detail.php?id=<?php echo $match['id']; ?>'" style="cursor: pointer;">
                            <div class="team <?php echo $winner == 'tim1' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim1_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim1']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="team <?php echo $winner == 'tim2' ? 'winning-team' : ''; ?>">
                                <span class="team-name"><?php echo $match['tim2_naziv']; ?></span>
                                <?php if ($match['zavrsena']): ?>
                                <span class="team-score"><?php echo $match['golovi_tim2']; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="matchup-info">
                                <i class="far fa-calendar"></i> <?php echo date('d.m.Y.', strtotime($match['datum'])); ?>
                                <i class="far fa-clock"></i> <?php echo date('H:i', strtotime($match['datum'])); ?>
                            </div>
                        </div>
                        <?php
                            }
                        } else {
                            echo '<div class="empty-matchup">Finale još nije zakazano</div>';
                        }
                        ?>
                    </div>
                </div>
                
                <?php if ($champion): ?>
                <div class="champion-container">
                    <div class="champion-card">
                        <div class="champion-trophy">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h3>Pobjednik turnira 2023</h3>
                        <p><?php echo $champion; ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="live-events" style="display: none; margin-top: 30px;">
                <h3><i class="fas fa-play-circle"></i> Live događaji</h3>
                <div class="match-card">
                    <?php
                    // Dohvati trenutne utakmice (danasnje)
                    $today = date('Y-m-d');
                    $stmt = $conn->prepare("
                        SELECT u.*, t1.naziv as tim1_naziv, t2.naziv as tim2_naziv 
                        FROM Utakmica u 
                        JOIN Tim t1 ON u.tim1_id = t1.id 
                        JOIN Tim t2 ON u.tim2_id = t2.id 
                        WHERE DATE(u.datum) = ? AND u.zavrsena = 0
                        ORDER BY u.datum ASC
                    ");
                    $stmt->execute([$today]);
                    
                    if ($stmt->rowCount() > 0) {
                        while($utakmica = $stmt->fetch()) {
                            echo "<div class='match-teams'>
                                <span>" . $utakmica['tim1_naziv'] . "</span>
                                <span class='vs'>VS</span>
                                <span>" . $utakmica['tim2_naziv'] . "</span>
                            </div>
                            <div class='match-info'>
                                <span><i class='far fa-clock'></i> Danas u " . date('H:i', strtotime($utakmica['datum'])) . "</span>
                                <span class='phase'>" . $utakmica['faza'] . "</span>
                                <span class='status live'><i class='fas fa-circle'></i> U tijeku</span>
                            </div>";
                        }
                    } else {
                        echo "<p class='no-matches'>Trenutno nema live utakmica</p>";
                    }
                    ?>
                </div>
            </div>
            
            <div class="bracket-info" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-top: 30px;">
                <h3><i class="fas fa-info-circle"></i> Legenda</h3>
                <div style="display: flex; gap: 20px; flex-wrap: wrap; margin-top: 15px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 15px; height: 15px; background: #27ae60; border-radius: 3px;"></div>
                        <span>Pobjednik utakmice</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 15px; height: 15px; background: #e74c3c; border-radius: 3px;"></div>
                        <span>Gubitnik utakmice</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 15px; height: 15px; background: #f39c12; border-radius: 3px;"></div>
                        <span>Nadolazeća utakmica</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <div style="width: 15px; height: 15px; background: #3498db; border-radius: 3px;"></div>
                        <span>Utakmica u tijeku</span>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2023 Tehnička škola Daruvar - Malonogometni turnir</p>
        </footer>
    </div>
    
    <script>
        function showBracket(type) {
            // Ukloni aktivnu klasu sa svih dugmadi
            document.querySelectorAll('.bracket-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Dodaj aktivnu klasu na kliknuto dugme
            event.target.classList.add('active');
            
            const bracketContainer = document.querySelector('.bracket-container');
            const liveEvents = document.querySelector('.live-events');
            const championContainer = document.querySelector('.champion-container');
            
            switch(type) {
                case 'full':
                    bracketContainer.style.display = 'block';
                    liveEvents.style.display = 'none';
                    if (championContainer) championContainer.style.display = 'block';
                    break;
                case 'live':
                    bracketContainer.style.display = 'none';
                    liveEvents.style.display = 'block';
                    if (championContainer) championContainer.style.display = 'none';
                    break;
                case 'results':
                    bracketContainer.style.display = 'block';
                    liveEvents.style.display = 'none';
                    if (championContainer) championContainer.style.display = 'block';
                    // Filtriranje samo završenih utakmica
                    document.querySelectorAll('.matchup').forEach(matchup => {
                        if (!matchup.classList.contains('winner') && !matchup.classList.contains('loser')) {
                            matchup.style.display = 'none';
                        } else {
                            matchup.style.display = 'block';
                        }
                    });
                    break;
            }
        }
        
        // Automatsko osvježavanje svakih 30 sekundi za live događaje
        setInterval(() => {
            const activeTab = document.querySelector('.bracket-btn.active').textContent;
            if (activeTab.includes('Live')) {
                location.reload();
            }
        }, 30000);
    </script>
</body>
</html>