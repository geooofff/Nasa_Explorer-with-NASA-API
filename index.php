<?php
/**
 * NASA Explorer - Home Page
 * Shows APOD and quick access to features
 * 
 * @author NASA Explorer Team
 */
require_once 'api_handler.php';
require_once 'nasa_data.php';

$api = new NASAAPI();
$dataProcessor = new NASAData();

// Get today's APOD
$apodResult = $api->getAPOD();
$apod = $dataProcessor->formatAPOD($apodResult);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NASA Explorer - Home</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-left">
                <span class="logo">🚀</span>
                <div>
                    <h1>NASA Explorer</h1>
                    <span class="subtitle">Explore the universe with NASA APIs</span>
                </div>
            </div>
            <nav>
                <a href="index.php" class="active">🏠 Home</a>
                <a href="apod.php">📸 APOD</a>
                <a href="mars.php">🔴 Mars</a>
                <a href="asteroids.php">☄️ Asteroids</a>
                <a href="earth.php">🌍 Earth</a>
                <a href="favorites.php">⭐ Favorites</a>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="hero-section">
            <h2>🌌 Explore the Cosmos</h2>
            <p>Discover stunning space imagery, Mars rover photos, asteroids, and Earth views from NASA's open APIs</p>
        </section>

        <!-- Today's APOD -->
        <h2 style="color: white; margin-bottom: 20px;">📸 Astronomy Picture of the Day</h2>
        <div class="card" style="margin-bottom: 30px;">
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
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Links -->
        <div class="grid-3">
            <div class="card text-center">
                <h3 style="font-size: 2rem;">🔴</h3>
                <h3>Mars Rovers</h3>
                <p style="color: #8892b0;">Explore photos from Curiosity, Opportunity, and Spirit</p>
                <a href="mars.php" class="btn btn-primary" style="margin-top: 15px;">View Mars Photos</a>
            </div>
            <div class="card text-center">
                <h3 style="font-size: 2rem;">☄️</h3>
                <h3>Near Earth Objects</h3>
                <p style="color: #8892b0;">Track asteroids and potentially hazardous objects</p>
                <a href="asteroids.php" class="btn btn-primary" style="margin-top: 15px;">Track Asteroids</a>
            </div>
            <div class="card text-center">
                <h3 style="font-size: 2rem;">🌍</h3>
                <h3>Earth Imagery</h3>
                <p style="color: #8892b0;">View satellite imagery of any location on Earth</p>
                <a href="earth.php" class="btn btn-primary" style="margin-top: 15px;">View Earth</a>
            </div>
        </div>
    </div>
</body>
</html>