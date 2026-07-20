<?php
/**
 * NASA Data Processing
 * Process and format NASA data for display
 * 
 * @author NASA Explorer Team
 */

require_once 'api_handler.php';

class NASAData {
    private $api;
    
    public function __construct() {
        $this->api = new NASAAPI();
    }
    
    /**
     * Format APOD data for display
     */
    public function formatAPOD($apodData) {
        if (!$apodData['success']) {
            return ['error' => $apodData['error'] ?? 'Failed to fetch APOD'];
        }
        
        $data = $apodData['data'];
        return [
            'title' => $data['title'] ?? 'No Title',
            'date' => $data['date'] ?? date('Y-m-d'),
            'explanation' => $data['explanation'] ?? 'No explanation available',
            'image_url' => $data['hdurl'] ?? $data['url'] ?? '',
            'thumbnail_url' => $data['url'] ?? '',
            'media_type' => $data['media_type'] ?? 'image',
            'copyright' => $data['copyright'] ?? 'Public Domain'
        ];
    }
    
    /**
     * Format Mars Rover photos
     */
    public function formatMarsPhotos($marsData) {
        if (!$marsData['success']) {
            return ['error' => $marsData['error'] ?? 'Failed to fetch Mars photos'];
        }
        
        $photos = $marsData['data']['photos'] ?? [];
        $formatted = [];
        
        foreach ($photos as $photo) {
            $formatted[] = [
                'id' => $photo['id'] ?? 0,
                'img_src' => $photo['img_src'] ?? '',
                'earth_date' => $photo['earth_date'] ?? '',
                'sol' => $photo['sol'] ?? 0,
                'camera' => $photo['camera']['full_name'] ?? 'Unknown',
                'rover' => $photo['rover']['name'] ?? 'Unknown'
            ];
        }
        
        return $formatted;
    }
    
    /**
     * Format Asteroid data
     */
    public function formatAsteroids($asteroidData) {
        if (!$asteroidData['success']) {
            return ['error' => $asteroidData['error'] ?? 'Failed to fetch asteroids'];
        }
        
        $data = $asteroidData['data'];
        $nearEarthObjects = $data['near_earth_objects'] ?? [];
        $formatted = [];
        
        foreach ($nearEarthObjects as $date => $asteroids) {
            foreach ($asteroids as $asteroid) {
                $formatted[] = [
                    'id' => $asteroid['id'] ?? '',
                    'name' => $asteroid['name'] ?? 'Unknown',
                    'date' => $date,
                    'absolute_magnitude' => $asteroid['absolute_magnitude_h'] ?? 0,
                    'estimated_diameter' => $asteroid['estimated_diameter']['meters']['estimated_diameter_max'] ?? 0,
                    'is_potentially_hazardous' => $asteroid['is_potentially_hazardous_asteroid'] ?? false,
                    'close_approach' => $asteroid['close_approach_data'][0] ?? []
                ];
            }
        }
        
        return $formatted;
    }
    
    /**
     * Save favorite item
     */
    public function saveFavorite($type, $data) {
        $favorites = $this->getFavorites();
        
        // Check if already exists
        foreach ($favorites as $fav) {
            if ($fav['type'] === $type && $fav['id'] === ($data['id'] ?? '')) {
                return false;
            }
        }
        
        $favorites[] = [
            'id' => uniqid(),
            'type' => $type,
            'data' => $data,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        // Limit favorites
        if (count($favorites) > MAX_FAVORITES) {
            $favorites = array_slice($favorites, -MAX_FAVORITES);
        }
        
        return file_put_contents(FAVORITES_FILE, json_encode($favorites, JSON_PRETTY_PRINT));
    }
    
    /**
     * Get all favorites
     */
    public function getFavorites() {
        if (!file_exists(FAVORITES_FILE)) {
            return [];
        }
        $content = file_get_contents(FAVORITES_FILE);
        return json_decode($content, true) ?? [];
    }
    
    /**
     * Remove favorite
     */
    public function removeFavorite($id) {
        $favorites = $this->getFavorites();
        $favorites = array_filter($favorites, function($fav) use ($id) {
            return $fav['id'] !== $id;
        });
        return file_put_contents(FAVORITES_FILE, json_encode(array_values($favorites), JSON_PRETTY_PRINT));
    }
}
?>