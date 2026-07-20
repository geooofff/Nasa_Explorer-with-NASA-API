<?php
/**
 * NASA API Handler
 * Core API integration with caching and error management
 * 
 * @author NASA Explorer Team
 */

require_once 'config.php';
require_once 'error_handler.php';

class NASAAPI {
    private array $cache = [];
    private ?string $lastError = null;
    private int $requestCount = 0;
    private string $cacheFile;
    
    public function __construct() {
        $this->cacheFile = CACHE_FILE;
        $this->loadCache();
    }
    
    /**
     * Load cache from file
     */
    private function loadCache(): void {
        if (file_exists($this->cacheFile)) {
            $content = file_get_contents($this->cacheFile);
            $this->cache = json_decode($content, true) ?? [];
        }
    }
    
    /**
     * Save cache to file
     */
    private function saveCache(): void {
        // Limit cache size
        if (count($this->cache) > 500) {
            $this->cache = array_slice($this->cache, -500);
        }
        file_put_contents($this->cacheFile, json_encode($this->cache));
    }
    
    /**
     * Perform API request with caching
     * @param string $url API URL
     * @param bool $useCache Enable/disable caching
     * @return array Response data
     */
    public function request(string $url, bool $useCache = true): array {
        $this->lastError = null;
        $cacheKey = md5($url);
        $this->requestCount++;
        
        // Rate limiting check
        if ($this->requestCount > 30) {
            sleep(1);
            $this->requestCount = 0;
        }
        
        // Check cache
        if ($useCache && isset($this->cache[$cacheKey])) {
            $cached = $this->cache[$cacheKey];
            if (time() - $cached['timestamp'] < CACHE_DURATION) {
                return ['success' => true, 'data' => $cached['data'], 'cached' => true];
            }
        }
        
        // Alternative: Use file_get_contents with stream context (No curl!)
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => [
                    'Accept: application/json',
                    'User-Agent: NASAExplorer/1.0'
                ],
                'timeout' => 30,
                'ignore_errors' => true
            ]
        ]);
        
        $response = @file_get_contents($url, false, $context);
        
        // Get HTTP status code
        $httpCode = 200;
        if (isset($http_response_header[0])) {
            preg_match('/HTTP\/\d\.\d\s+(\d+)/', $http_response_header[0], $matches);
            $httpCode = isset($matches[1]) ? (int)$matches[1] : 200;
        }
        
        // Check for errors
        if ($response === false) {
            $this->lastError = 'Network Error: Failed to fetch data';
            logAPIError($this->lastError, ['url' => $url]);
            return ['error' => $this->lastError, 'success' => false];
        }
        
        // Check HTTP status
        if ($httpCode !== 200) {
            $this->lastError = "API Error: HTTP $httpCode";
            logAPIError($this->lastError, ['url' => $url, 'http_code' => $httpCode]);
            return ['error' => $this->lastError, 'success' => false];
        }
        
        // Parse response
        $data = json_decode($response, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            $this->lastError = 'JSON Parse Error: ' . json_last_error_msg();
            logAPIError($this->lastError, ['url' => $url]);
            return ['error' => $this->lastError, 'success' => false];
        }
        
        // Cache successful response
        if ($useCache && !isset($data['error'])) {
            $this->cache[$cacheKey] = [
                'timestamp' => time(),
                'data' => $data
            ];
            $this->saveCache();
        }
        
        return ['success' => true, 'data' => $data];
    }
    
    /**
     * Get Astronomy Picture of the Day
     * @param string|null $date Date (YYYY-MM-DD)
     * @param bool $hd Use HD image
     * @return array APOD data
     */
    public function getAPOD(?string $date = null, bool $hd = true): array {
        $url = getApodUrl($date, $hd);
        return $this->request($url);
    }
    
    /**
     * Get APOD for a date range
     * @param string $startDate Start date (YYYY-MM-DD)
     * @param string $endDate End date (YYYY-MM-DD)
     * @return array Multiple APOD data
     */
    public function getAPODRange(string $startDate, string $endDate): array {
        $url = getNasaEndpoint('/planetary/apod', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'hd' => 'True'
        ]);
        return $this->request($url);
    }
    
    /**
     * Get Mars Rover Photos
     * @param string $rover Rover name
     * @param int $sol Martian sol
     * @param string|null $camera Camera type
     * @param int $page Page number
     * @return array Mars photos
     */
    public function getMarsPhotos(string $rover = 'curiosity', int $sol = 1000, ?string $camera = null, int $page = 1): array {
        $url = getMarsUrl($rover, $sol, $camera, $page);
        return $this->request($url);
    }
    
    /**
     * Get Mars Rover by Earth date
     * @param string $rover Rover name
     * @param string $date Earth date (YYYY-MM-DD)
     * @param string|null $camera Camera type
     * @return array Mars photos
     */
    public function getMarsPhotosByDate(string $rover = 'curiosity', string $date, ?string $camera = null): array {
        $params = [
            'earth_date' => $date,
            'api_key' => NASA_API_KEY
        ];
        if ($camera) {
            $params['camera'] = $camera;
        }
        $url = getNasaEndpoint("/mars-photos/api/v1/rovers/{$rover}/photos", $params);
        return $this->request($url);
    }
    
    /**
     * Get Near Earth Objects (Asteroids)
     * @param string $startDate Start date (YYYY-MM-DD)
     * @param string $endDate End date (YYYY-MM-DD)
     * @return array Asteroid data
     */
    public function getAsteroids(string $startDate, string $endDate): array {
        $url = getAsteroidsUrl($startDate, $endDate);
        return $this->request($url);
    }
    
    /**
     * Get Earth Imagery
     * @param float $lat Latitude
     * @param float $lon Longitude
     * @param string|null $date Date (YYYY-MM-DD)
     * @param float $dim Image dimension
     * @return array Earth imagery data
     */
    public function getEarthImage(float $lat, float $lon, ?string $date = null, float $dim = 0.15): array {
        $url = getEarthUrl($lat, $lon, $date, $dim);
        $result = $this->request($url);
        return $result;
    }
    
    /**
     * Get Earth assets (available dates)
     * @param float $lat Latitude
     * @param float $lon Longitude
     * @return array Available assets
     */
    public function getEarthAssets(float $lat, float $lon): array {
        $url = getNasaEndpoint('/planetary/earth/assets', [
            'lat' => $lat,
            'lon' => $lon
        ]);
        return $this->request($url);
    }
    
    /**
     * Get last error message
     * @return string|null Last error message
     */
    public function getLastError(): ?string {
        return $this->lastError;
    }
}
?>