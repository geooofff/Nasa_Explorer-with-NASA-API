<?php
/**
 * NASA Asteroids Page
 * Display Near Earth Objects
 * 
 * @author NASA Explorer Team
 */
require_once 'api_handler.php';
require_once 'nasa_data.php';

$api = new NASAAPI();
$dataProcessor = new NASAData();

// Get date range
$startDate = $_GET['start_date'] ?? date('Y-m-d');
$endDate = $_GET['end_date'] ?? date('Y-m-d', strtotime('+7 days'));

$asteroidResult = $api->getAsteroids($startDate, $endDate);
$asteroids = $dataProcessor->formatAsteroids($asteroidResult);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NASA Explorer - Asteroids</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-left">
                <span class="logo">🚀</span>
                <div>
                    <h1>NASA Explorer</h1>
                    <span class="subtitle">Near Earth Objects</span>
                </div>
            </div>
            <nav>
                <a href="index.php">🏠 Home</a>
                <a href="apod.php">📸 APOD</a>
                <a href="mars.php">🔴 Mars</a>
                <a href="asteroids.php" class="active">☄️ Asteroids</a>
                <a href="earth.php">🌍 Earth</a>
                <a href="favorites.php">⭐ Favorites</a>
            </nav>
        </header>

        <h2 style="color: white; margin-bottom: 20px;">☄️ Near Earth Objects</h2>
        
        <!-- Date Range Selector -->
        <div class="card" style="margin-bottom: 20px;">
            <form method="GET" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label for="start_date">Start Date</label>
                    <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>">
                </div>
                <div class="form-group" style="flex: 1; min-width: 150px;">
                    <label for="end_date">End Date</label>
                    <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>">
                </div>
                <button type="submit" class="btn btn-primary">Track Asteroids</button>
            </form>
        </div>

        <!-- Results -->
        <?php if (isset($asteroids['error'])): ?>
            <div class="error-message"><?= htmlspecialchars($asteroids['error']) ?></div>
        <?php elseif (empty($asteroids)): ?>
            <div class="info-message">No asteroids found for this date range.</div>
        <?php else: ?>
            <div style="margin-bottom: 15px; color: #8892b0;">
                Found <?= count($asteroids) ?> near earth objects
            </div>
            <div class="grid-2">
                <?php foreach ($asteroids as $asteroid): ?>
                    <div class="asteroid-card <?= $asteroid['is_potentially_hazardous'] ? 'hazardous' : '' ?>">
                        <div class="asteroid-name">☄️ <?= htmlspecialchars($asteroid['name']) ?></div>
                        <div class="asteroid-detail">📅 <?= htmlspecialchars($asteroid['date']) ?></div>
                        <div class="asteroid-detail">📏 Diameter: <?= round($asteroid['estimated_diameter'], 2) ?> meters</div>
                        <div class="asteroid-detail">💫 Magnitude: <?= htmlspecialchars($asteroid['absolute_magnitude']) ?></div>
                        <?php if ($asteroid['is_potentially_hazardous']): ?>
                            <span class="hazard-badge">⚠️ POTENTIALLY HAZARDOUS</span>
                        <?php else: ?>
                            <span class="safe-badge">✅ Safe</span>
                        <?php endif; ?>
                        <br>
                        <button class="btn btn-favorite btn-sm" style="margin-top: 10px; padding: 4px 12px; font-size: 0.8rem;">
                            ⭐ Save
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>