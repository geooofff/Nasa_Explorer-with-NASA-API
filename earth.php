<?php
/**
 * NASA Earth Imagery Page
 * View satellite imagery of any location
 * 
 * @author NASA Explorer Team
 */
require_once 'api_handler.php';
require_once 'nasa_data.php';

$api = new NASAAPI();
$dataProcessor = new NASAData();

// Get parameters
$lat = $_GET['lat'] ?? 37.7749;
$lon = $_GET['lon'] ?? -122.4194;
$dim = $_GET['dim'] ?? 0.15;

$earthResult = $api->getEarthImage($lat, $lon, null, $dim);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NASA Explorer - Earth</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="header-left">
                <span class="logo">🚀</span>
                <div>
                    <h1>NASA Explorer</h1>
                    <span class="subtitle">Earth Imagery</span>
                </div>
            </div>
            <nav>
                <a href="index.php">🏠 Home</a>
                <a href="apod.php">📸 APOD</a>
                <a href="mars.php">🔴 Mars</a>
                <a href="asteroids.php">☄️ Asteroids</a>
                <a href="earth.php" class="active">🌍 Earth</a>
                <a href="favorites.php">⭐ Favorites</a>
            </nav>
        </header>

        <h2 style="color: white; margin-bottom: 20px;">🌍 Earth Satellite Imagery</h2>
        
        <!-- Location Selector -->
        <div class="card" style="margin-bottom: 20px;">
            <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px;">
                <div class="form-group">
                    <label for="lat">Latitude</label>
                    <input type="number" id="lat" name="lat" value="<?= htmlspecialchars($lat) ?>" step="0.001">
                </div>
                <div class="form-group">
                    <label for="lon">Longitude</label>
                    <input type="number" id="lon" name="lon" value="<?= htmlspecialchars($lon) ?>" step="0.001">
                </div>
                <div class="form-group">
                    <label for="dim">Zoom (dim)</label>
                    <select id="dim" name="dim">
                        <option value="0.05" <?= $dim == 0.05 ? 'selected' : '' ?>>0.05 (Close)</option>
                        <option value="0.10" <?= $dim == 0.10 ? 'selected' : '' ?>>0.10 (Medium)</option>
                        <option value="0.15" <?= $dim == 0.15 ? 'selected' : '' ?>>0.15 (Wide)</option>
                        <option value="0.25" <?= $dim == 0.25 ? 'selected' : '' ?>>0.25 (Very Wide)</option>
                    </select>
                </div>
                <div style="display: flex; align-items: end; gap: 10px;">
                    <button type="submit" class="btn btn-primary">View Image</button>
                    <a href="earth.php" class="btn btn-secondary">Reset</a>
                </div>
            </form>
        </div>

        <!-- Image Display -->
        <div class="card">
            <?php if ($earthResult['success'] && isset($earthResult['data']['url'])): ?>
                <img src="<?= htmlspecialchars($earthResult['data']['url']) ?>" 
                     alt="Earth Imagery at Lat: <?= $lat ?>, Lon: <?= $lon ?>" 
                     style="width: 100%; max-height: 600px; object-fit: contain; border-radius: 8px;">
                <div style="margin-top: 15px; color: #8892b0; text-align: center;">
                    📍 Location: <?= round($lat, 4) ?>, <?= round($lon, 4) ?> | 
                    📏 Dimension: <?= $dim ?>
                </div>
            <?php else: ?>
                <div class="error-message">
                    Could not retrieve satellite imagery for this location. 
                    Please try different coordinates.
                </div>
            <?php endif; ?>
        </div>

        <!-- Quick Location Buttons -->
        <div class="grid-4" style="margin-top: 20px;">
            <div class="card text-center" style="cursor: pointer;" onclick="setLocation(37.7749, -122.4194)">
                🌉 San Francisco
            </div>
            <div class="card text-center" style="cursor: pointer;" onclick="setLocation(40.7128, -74.0060)">
                🗽 New York
            </div>
            <div class="card text-center" style="cursor: pointer;" onclick="setLocation(51.5074, -0.1278)">
                🇬🇧 London
            </div>
            <div class="card text-center" style="cursor: pointer;" onclick="setLocation(-33.8688, 151.2093)">
                🇦🇺 Sydney
            </div>
        </div>
    </div>

    <script>
    function setLocation(lat, lon) {
        document.getElementById('lat').value = lat;
        document.getElementById('lon').value = lon;
        document.querySelector('form').submit();
    }
    </script>
</body>
</html>