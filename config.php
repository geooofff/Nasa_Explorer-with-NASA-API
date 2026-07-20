<?php
/**
 * NASA API Configuration
 * Contains all API endpoints and application settings
 * 
 * @author NASA Explorer Team
 */

// NASA API Base URLs
define('NASA_API_BASE', 'https://api.nasa.gov');
define('NASA_APOD_URL', NASA_API_BASE . '/planetary/apod');
define('NASA_MARS_URL', NASA_API_BASE . '/mars-photos/api/v1/rovers');
define('NASA_NEOWS_URL', NASA_API_BASE . '/neo/rest/v1');
define('NASA_EARTH_URL', NASA_API_BASE . '/planetary/earth');
define('NASA_EPIC_URL', NASA_API_BASE . '/EPIC/api/natural');

// Your NASA API Key
define('NASA_API_KEY', 'gYm47kFH2Daai3VqdhrA6mqW3XPIpX77rSIxUZ4O');

// Cache settings
define('CACHE_FILE', __DIR__ . '/nasa_cache.json');
define('CACHE_DURATION', 3600); // 1 hour cache

// Application settings
define('MAX_FAVORITES', 50);
define('FAVORITES_FILE', __DIR__ . '/favorites.json');

/**
 * Get NASA API endpoint with parameters
 * @param string $endpoint API endpoint
 * @param array $params Query parameters
 * @return string Full URL with parameters
 */
function getNasaEndpoint(string $endpoint, array $params = []): string {
    $baseUrl = NASA_API_BASE . $endpoint;
    $params['api_key'] = NASA_API_KEY;
    return $baseUrl . '?' . http_build_query($params);
}

/**
 * Get APOD URL
 * @param string|null $date Date (YYYY-MM-DD)
 * @param bool $hd Use HD image
 * @return string APOD URL
 */
function getApodUrl(?string $date = null, bool $hd = true): string {
    $params = [
        'hd' => $hd ? 'True' : 'False'
    ];
    if ($date) {
        $params['date'] = $date;
    }
    return getNasaEndpoint('/planetary/apod', $params);
}

/**
 * Get Mars Rover URL
 * @param string $rover Rover name (curiosity, opportunity, spirit)
 * @param int $sol Martian sol
 * @param string|null $camera Camera type
 * @param int $page Page number
 * @return string Mars Rover URL
 */
function getMarsUrl(string $rover = 'curiosity', int $sol = 1000, ?string $camera = null, int $page = 1): string {
    $params = [
        'sol' => $sol,
        'page' => $page
    ];
    if ($camera) {
        $params['camera'] = $camera;
    }
    return getNasaEndpoint("/mars-photos/api/v1/rovers/{$rover}/photos", $params);
}

/**
 * Get Asteroids URL
 * @param string $startDate Start date (YYYY-MM-DD)
 * @param string $endDate End date (YYYY-MM-DD)
 * @return string Asteroids URL
 */
function getAsteroidsUrl(string $startDate, string $endDate): string {
    $params = [
        'start_date' => $startDate,
        'end_date' => $endDate
    ];
    return getNasaEndpoint('/neo/rest/v1/feed', $params);
}

/**
 * Get Earth Imagery URL
 * @param float $lat Latitude
 * @param float $lon Longitude
 * @param string|null $date Date (YYYY-MM-DD)
 * @param float $dim Image dimension
 * @return string Earth imagery URL
 */
function getEarthUrl(float $lat, float $lon, ?string $date = null, float $dim = 0.15): string {
    $params = [
        'lat' => $lat,
        'lon' => $lon,
        'dim' => $dim
    ];
    if ($date) {
        $params['date'] = $date;
    }
    return getNasaEndpoint('/planetary/earth/imagery', $params);
}
?>