<?php
/**
 * NASA Favorites Page
 * Display saved favorites
 * 
 * @author NASA Explorer Team
 */
require_once 'nasa_data.php';

$dataProcessor = new NASAData();
$favorites = $dataProcessor->getFavorites();

// Handle remove action
if (isset($_GET['remove']) && isset($_GET['id'])) {
    $dataProcessor->removeFavorite($_GET['id']);
    header('Location: favorites.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NASA Explorer - Favorites</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-left">
                <span class="logo">🚀</span>
                <div>
                    <h1>NASA Explorer</h1>
                    <span class="subtitle">Your Favorites</span>
                </div>
            </div>
            <nav>
                <a href="index.php">🏠 Home</a>
                <a href="apod.php">📸 APOD</a>
                <a href="mars.php">🔴 Mars</a>
                <a href="asteroids.php">☄️ Asteroids</a>
                <a href="earth.php">🌍 Earth</a>
                <a href="favorites.php" class="active">⭐ Favorites</a>
            </nav>
        </header>

        <h2 style="color: white; margin-bottom: 20px;">⭐ Your Favorites</h2>

        <?php if (empty($favorites)): ?>
            <div class="card" style="text-align: center; padding: 40px;">
                <h3 style="font-size: 3rem;">⭐</h3>
                <h3 style="color: white;">No favorites yet</h3>
                <p style="color: #8892b0;">Start exploring and save your favorite NASA discoveries!</p>
                <a href="apod.php" class="btn btn-primary" style="margin-top: 15px;">Explore APOD</a>
            </div>
        <?php else: ?>
            <div style="margin-bottom: 15px; color: #8892b0;">
                You have <?= count($favorites) ?> saved items
            </div>
            <div class="grid-2">
                <?php foreach ($favorites as $favorite): ?>
                    <div class="card">
                        <div class="card-header">
                            <span class="card-title">
                                <?php if ($favorite['type'] === 'apod'): ?>
                                    📸 APOD
                                <?php elseif ($favorite['type'] === 'mars'): ?>
                                    🔴 Mars
                                <?php elseif ($favorite['type'] === 'asteroid'): ?>
                                    ☄️ Asteroid
                                <?php endif; ?>
                            </span>
                            <a href="favorites.php?remove=1&id=<?= $favorite['id'] ?>" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Remove this favorite?')">
                                ✕
                            </a>
                        </div>
                        <div class="favorite-item">
                            <?php if (isset($favorite['data']['img_src'])): ?>
                                <img src="<?= htmlspecialchars($favorite['data']['img_src']) ?>" 
                                     alt="Favorite" 
                                     style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px;">
                            <?php else: ?>
                                <div style="width: 100px; height: 100px; background: rgba(255,255,255,0.05); border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 2rem;">
                                    <?php if ($favorite['type'] === 'apod'): ?>📸<?php elseif ($favorite['type'] === 'mars'): ?>🔴<?php else: ?>☄️<?php endif; ?>
                                </div>
                            <?php endif; ?>
                            <div class="favorite-info">
                                <div class="title"><?= htmlspecialchars($favorite['data']['title'] ?? $favorite['data']['name'] ?? 'Untitled') ?></div>
                                <div class="type">Type: <?= $favorite['type'] ?></div>
                                <div class="date">⭐ Saved: <?= htmlspecialchars($favorite['timestamp']) ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>