<?php
/**
 * NASA APOD Page
 * Astronomy Picture of the Day with date selector
 * 
 * @author NASA Explorer Team
 */
require_once 'api_handler.php';
require_once 'nasa_data.php';

$api = new NASAAPI();
$dataProcessor = new NASAData();

// Get date from URL or use today
$date = $_GET['date'] ?? date('Y-m-d');
$apodResult = $api->getAPOD($date);
$apod = $dataProcessor->formatAPOD($apodResult);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NASA Explorer - APOD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-left">
                <span class="logo">🚀</span>
                <div>
                    <h1>NASA Explorer</h1>
                    <span class="subtitle">Astronomy Picture of the Day</span>
                </div>
            </div>
            <nav>
                <a href="index.php">🏠 Home</a>
                <a href="apod.php" class="active">📸 APOD</a>
                <a href="mars.php">🔴 Mars</a>
                <a href="asteroids.php">☄️ Asteroids</a>
                <a href="earth.php">🌍 Earth</a>
                <a href="favorites.php">⭐ Favorites</a>
            </nav>
        </header>

        <h2 style="color: white; margin-bottom: 20px;">📸 Astronomy Picture of the Day</h2>
        
        <!-- Date Selector -->
        <div class="card" style="margin-bottom: 20px;">
            <form method="GET" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <div class="form-group" style="flex: 1; min-width: 200px;">
                    <label for="date">Select Date</label>
                    <input type="date" id="date" name="date" value="<?= htmlspecialchars($date) ?>" max="<?= date('Y-m-d') ?>">
                </div>
                <button type="submit" class="btn btn-primary">View APOD</button>
                <a href="apod.php" class="btn btn-secondary">Today</a>
            </form>
        </div>

        <!-- APOD Display -->
        <div class="card">
            <?php if (isset($apod['error'])): ?>
                <div class="error-message"><?= htmlspecialchars($apod['error']) ?></div>
            <?php else: ?>
                <div class="apod-container">
                    <?php if ($apod['media_type'] === 'image'): ?>
                        <img src="<?= htmlspecialchars($apod['image_url']) ?>" 
                             alt="<?= htmlspecialchars($apod['title']) ?>" 
                             class="apod-image">
                    <?php else: ?>
                        <iframe src="<?= htmlspecialchars($apod['image_url']) ?>" 
                                class="apod-video" 
                                allowfullscreen></iframe>
                    <?php endif; ?>
                    <div class="apod-info">
                        <h3 class="apod-title"><?= htmlspecialchars($apod['title']) ?></h3>
                        <p class="apod-date">📅 <?= htmlspecialchars($apod['date']) ?></p>
                        <p class="apod-explanation"><?= htmlspecialchars($apod['explanation']) ?></p>
                        <p class="apod-copyright">© <?= htmlspecialchars($apod['copyright']) ?></p>
                        <button class="btn btn-favorite" onclick="saveFavorite('apod', '<?= htmlspecialchars($apod['title']) ?>')">
                            ⭐ Add to Favorites
                        </button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function saveFavorite(type, title) {
        alert('⭐ "' + title + '" saved to favorites!');
        // In a full implementation, this would call an AJAX endpoint
    }
    </script>
</body>
</html>