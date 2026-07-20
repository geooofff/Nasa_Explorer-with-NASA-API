<?php
/**
 * NASA Mars Rover Page
 * Display photos from Mars rovers
 * 
 * @author NASA Explorer Team
 */
require_once 'api_handler.php';
require_once 'nasa_data.php';

$api = new NASAAPI();
$dataProcessor = new NASAData();

// Get parameters
$rover = $_GET['rover'] ?? 'curiosity';
$sol = $_GET['sol'] ?? 1000;
$camera = $_GET['camera'] ?? null;

$marsResult = $api->getMarsPhotos($rover, $sol, $camera);
$photos = $dataProcessor->formatMarsPhotos($marsResult);

// Rover info
$rovers = [
    'curiosity' => ['name' => 'Curiosity', 'emoji' => '🔴', 'launch' => '2011'],
    'opportunity' => ['name' => 'Opportunity', 'emoji' => '🟠', 'launch' => '2003'],
    'spirit' => ['name' => 'Spirit', 'emoji' => '🔵', 'launch' => '2003']
];

$cameras = [
    'FHAZ' => 'Front Hazard Camera',
    'RHAZ' => 'Rear Hazard Camera',
    'MAST' => 'Mast Camera',
    'CHEMCAM' => 'Chemistry Camera',
    'MAHLI' => 'Mars Hand Lens Imager',
    'MARDI' => 'Mars Descent Imager',
    'NAVCAM' => 'Navigation Camera'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NASA Explorer - Mars Rovers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-left">
                <span class="logo">🚀</span>
                <div>
                    <h1>NASA Explorer</h1>
                    <span class="subtitle">Mars Rover Photos</span>
                </div>
            </div>
            <nav>
                <a href="index.php">🏠 Home</a>
                <a href="apod.php">📸 APOD</a>
                <a href="mars.php" class="active">🔴 Mars</a>
                <a href="asteroids.php">☄️ Asteroids</a>
                <a href="earth.php">🌍 Earth</a>
                <a href="favorites.php">⭐ Favorites</a>
            </nav>
        </header>

        <h2 style="color: white; margin-bottom: 20px;">🔴 Mars Rover Photos</h2>
        
        <!-- Filters -->
        <div class="card" style="margin-bottom: 20px;">
            <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
                <div class="form-group">
                    <label for="rover">Rover</label>
                    <select id="rover" name="rover">
                        <?php foreach ($rovers as $key => $info): ?>
                            <option value="<?= $key ?>" <?= $rover === $key ? 'selected' : '' ?>>
                                <?= $info['emoji'] ?> <?= $info['name'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="sol">Martian Sol</label>
                    <input type="number" id="sol" name="sol" value="<?= htmlspecialchars($sol) ?>" min="1" max="4000">
                </div>
                <div class="form-group">
                    <label for="camera">Camera</label>
                    <select id="camera" name="camera">
                        <option value="">All Cameras</option>
                        <?php foreach ($cameras as $key => $name): ?>
                            <option value="<?= $key ?>" <?= $camera === $key ? 'selected' : '' ?>>
                                <?= $name ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="display: flex; align-items: end; gap: 10px;">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <a href="mars.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Results -->
        <?php if (isset($photos['error'])): ?>
            <div class="error-message"><?= htmlspecialchars($photos['error']) ?></div>
        <?php elseif (empty($photos)): ?>
            <div class="info-message">No photos found for these parameters. Try different settings.</div>
        <?php else: ?>
            <div class="mars-grid">
                <?php foreach ($photos as $photo): ?>
                    <div class="mars-photo">
                        <img src="<?= htmlspecialchars($photo['img_src']) ?>" 
                             alt="Mars Rover Photo" 
                             loading="lazy">
                        <div class="mars-photo-info">
                            <div class="camera">📷 <?= htmlspecialchars($photo['camera']) ?></div>
                            <div class="date">📅 <?= htmlspecialchars($photo['earth_date']) ?></div>
                            <div class="date">🪐 Sol <?= htmlspecialchars($photo['sol']) ?></div>
                            <button class="btn btn-favorite btn-sm" style="margin-top: 8px; padding: 4px 12px; font-size: 0.8rem;">
                                ⭐ Save
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <p style="color: #8892b0; text-align: center; margin-top: 20px;">
                Showing <?= count($photos) ?> photos from <?= $rovers[$rover]['name'] ?>
            </p>
        <?php endif; ?>
    </div>
</body>
</html>