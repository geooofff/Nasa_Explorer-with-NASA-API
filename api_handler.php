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
    private $cache = [];
    private $lastError = null;
    private $requestCount = 0;
    private $cacheFile;
    
    public function __construct() {
        $this->cacheFile = CACHE_FILE;
        $this->loadCache();
    }
    
    /**
     * Load cache from file
     */
    private function loadCache() {
        if (file_exists($this->cacheFile)) {
            $content = file_get_contents($this->cacheFile);
            $this->cache = json_decode($content, true) ?? [];
        }
    }
    
    /**
     * Save cache to file
     */
    private function saveCache() {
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
    public function request($url, $useCache = true) {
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
        
        // Initialize cURL
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: NASAExplorer/1.0'
            ]
        ]);
        
        // Execute request
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        // Check for cURL errors
        if (curl_error($ch)) {
            $this->lastError = 'Network Error: ' . curl_error($ch);
            logAPIError($this->lastError, ['url' => $url]);
            curl_close($ch);
            return ['error' => $this->lastError, 'success' => false];
        }
        
        curl_close($ch);
        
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
     */
    public function getAPOD($date = null, $hd = true) {
        $url = getApodUrl($date, $hd);
        return $this->request($url);
    }
    
    /**
     * Get APOD for a date range
     */
    public function getAPODRange($startDate, $endDate) {
        $url = getNasaEndpoint('/planetary/apod', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'hd' => 'True'
        ]);
        return $this->request($url);
    }
    
    /**
     * Get Mars Rover Photos
     */
    public function getMarsPhotos($rover = 'curiosity', $sol = 1000, $camera = null, $page = 1) {
        $url = getMarsUrl($rover, $sol, $camera, $page);
        return $this->request($url);
    }
    
    /**
     * Get Mars Rover by Earth date
     */
    public function getMarsPhotosByDate($rover = 'curiosity', $date, $camera = null) {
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
     */
    public function getAsteroids($startDate, $endDate) {
        $url = getAsteroidsUrl($startDate, $endDate);
        return $this->request($url);
    }
    
    /**
     * Get Earth Imagery
     */
    public function getEarthImage($lat, $lon, $date = null, $dim = 0.15) {
        $url = getEarthUrl($lat, $lon, $date, $dim);
        $result = $this->request($url);
        return $result;
    }
    
    /**
     * Get Earth assets (available dates)
     */
    public function getEarthAssets($lat, $lon) {
        $url = getNasaEndpoint('/planetary/earth/assets', [
            'lat' => $lat,
            'lon' => $lon
        ]);
        return $this->request($url);
    }
    
    /**
     * Get last error message
     */
    public function getLastError() {
        return $this->lastError;
    }
}
?>