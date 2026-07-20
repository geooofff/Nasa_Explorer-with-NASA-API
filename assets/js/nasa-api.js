/**
 * NASA API JavaScript integration
 * For client-side API calls and dynamic content
 * @author NASA Explorer Team
 */

class NASAAPI {
    constructor() {
        this.baseUrl = 'https://api.nasa.gov';
        this.apiKey = 'gYm47kFH2Daai3VqdhrA6mqW3XPIpX77rSIxUZ4O';
    }

    /**
     * Fetch APOD
     * @param {string} date - Date (YYYY-MM-DD)
     * @param {boolean} hd - Use HD image
     * @returns {Promise} APOD data
     */
    async getAPOD(date = null, hd = true) {
        let url = `${this.baseUrl}/planetary/apod?api_key=${this.apiKey}`;
        if (date) url += `&date=${date}`;
        if (hd) url += `&hd=True`;
        
        try {
            const response = await fetch(url);
            return await response.json();
        } catch (error) {
            console.error('Error fetching APOD:', error);
            return null;
        }
    }

    /**
     * Fetch Mars Rover photos
     * @param {string} rover - Rover name
     * @param {number} sol - Martian sol
     * @param {string} camera - Camera type
     * @returns {Promise} Mars photos
     */
    async getMarsPhotos(rover = 'curiosity', sol = 1000, camera = null) {
        let url = `${this.baseUrl}/mars-photos/api/v1/rovers/${rover}/photos?api_key=${this.apiKey}&sol=${sol}`;
        if (camera) url += `&camera=${camera}`;
        
        try {
            const response = await fetch(url);
            return await response.json();
        } catch (error) {
            console.error('Error fetching Mars photos:', error);
            return null;
        }
    }

    /**
     * Fetch Asteroids
     * @param {string} startDate - Start date (YYYY-MM-DD)
     * @param {string} endDate - End date (YYYY-MM-DD)
     * @returns {Promise} Asteroid data
     */
    async getAsteroids(startDate, endDate) {
        const url = `${this.baseUrl}/neo/rest/v1/feed?api_key=${this.apiKey}&start_date=${startDate}&end_date=${endDate}`;
        
        try {
            const response = await fetch(url);
            return await response.json();
        } catch (error) {
            console.error('Error fetching asteroids:', error);
            return null;
        }
    }

    /**
     * Fetch Earth imagery
     * @param {number} lat - Latitude
     * @param {number} lon - Longitude
     * @param {number} dim - Dimension
     * @returns {Promise} Earth imagery URL
     */
    async getEarthImage(lat, lon, dim = 0.15) {
        const url = `${this.baseUrl}/planetary/earth/imagery?api_key=${this.apiKey}&lat=${lat}&lon=${lon}&dim=${dim}`;
        return url; // Returns URL directly
    }

    /**
     * Fetch Earth assets
     * @param {number} lat - Latitude
     * @param {number} lon - Longitude
     * @returns {Promise} Available dates
     */
    async getEarthAssets(lat, lon) {
        const url = `${this.baseUrl}/planetary/earth/assets?api_key=${this.apiKey}&lat=${lat}&lon=${lon}`;
        
        try {
            const response = await fetch(url);
            return await response.json();
        } catch (error) {
            console.error('Error fetching Earth assets:', error);
            return null;
        }
    }
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = NASAAPI;
}