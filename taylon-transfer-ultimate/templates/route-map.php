<div class="ttu-container">
    <div class="ttu-route-map">
        <h2><?php _e('Service Areas & Routes', 'taylon-transfer-ultimate'); ?></h2>
        <p><?php _e('Explore our coverage areas and popular routes', 'taylon-transfer-ultimate'); ?></p>
        
        <div class="ttu-map-container">
            <div id="ttu-interactive-map" class="ttu-map">
                <!-- Map will be rendered here by JavaScript -->
                <div class="ttu-map-placeholder">
                    <div class="ttu-map-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <h3><?php _e('Interactive Route Map', 'taylon-transfer-ultimate'); ?></h3>
                    <p><?php _e('Our service coverage areas and popular routes', 'taylon-transfer-ultimate'); ?></p>
                </div>
            </div>
            
            <div class="ttu-route-list">
                <h3><?php _e('Popular Routes', 'taylon-transfer-ultimate'); ?></h3>
                <ul>
                    <li>
                        <a href="<?php echo esc_url(home_url('/transfer/berlin-potsdam/')); ?>">
                            <span class="route-name"><?php _e('Berlin to Potsdam', 'taylon-transfer-ultimate'); ?></span>
                            <span class="route-price">€35+</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/transfer/berlin-dresden/')); ?>">
                            <span class="route-name"><?php _e('Berlin to Dresden', 'taylon-transfer-ultimate'); ?></span>
                            <span class="route-price">€95+</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/transfer/berlin-hamburg/')); ?>">
                            <span class="route-name"><?php _e('Berlin to Hamburg', 'taylon-transfer-ultimate'); ?></span>
                            <span class="route-price">€120+</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/transfer/berlin-munich/')); ?>">
                            <span class="route-name"><?php _e('Berlin to Munich', 'taylon-transfer-ultimate'); ?></span>
                            <span class="route-price">€180+</span>
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/transfer/berlin-cologne/')); ?>">
                            <span class="route-name"><?php _e('Berlin to Cologne', 'taylon-transfer-ultimate'); ?></span>
                            <span class="route-price">€110+</span>
                        </a>
                    </li>
                </ul>
                
                <h3 style="margin-top: 25px;"><?php _e('Coverage Areas', 'taylon-transfer-ultimate'); ?></h3>
                <div class="ttu-coverage-areas">
                    <span class="ttu-coverage-area"><?php _e('Berlin City', 'taylon-transfer-ultimate'); ?></span>
                    <span class="ttu-coverage-area"><?php _e('Brandenburg', 'taylon-transfer-ultimate'); ?></span>
                    <span class="ttu-coverage-area"><?php _e('Potsdam', 'taylon-transfer-ultimate'); ?></span>
                    <span class="ttu-coverage-area"><?php _e('Dresden', 'taylon-transfer-ultimate'); ?></span>
                    <span class="ttu-coverage-area"><?php _e('Hamburg', 'taylon-transfer-ultimate'); ?></span>
                    <span class="ttu-coverage-area"><?php _e('Munich', 'taylon-transfer-ultimate'); ?></span>
                    <span class="ttu-coverage-area"><?php _e('Cologne', 'taylon-transfer-ultimate'); ?></span>
                    <span class="ttu-coverage-area"><?php _e('Leipzig', 'taylon-transfer-ultimate'); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the map when Google Maps API is loaded
    if (typeof google !== 'undefined' && google.maps) {
        initMap();
    } else {
        // Wait for the custom event if Google Maps is still loading
        document.addEventListener('google-maps-loaded', initMap);
    }
    
    function initMap() {
        const mapDiv = document.getElementById('ttu-interactive-map');
        if (mapDiv) {
            // Replace the placeholder with an actual Google Map
            const map = new google.maps.Map(mapDiv, {
                zoom: 8,
                center: { lat: 52.52, lng: 13.405 },
                mapTypeId: 'roadmap',
                styles: [
                    {
                        featureType: "poi",
                        elementType: "labels",
                        stylers: [{ visibility: "off" }]
                    }
                ]
            });
            
            // Add markers for popular destinations
            const locations = [
                { name: 'Berlin', position: { lat: 52.52, lng: 13.405 } },
                { name: 'Potsdam', position: { lat: 52.3906, lng: 13.0645 } },
                { name: 'Dresden', position: { lat: 51.05, lng: 13.7372 } },
                { name: 'Hamburg', position: { lat: 53.5511, lng: 9.9937 } },
                { name: 'Munich', position: { lat: 48.1351, lng: 11.5820 } },
                { name: 'Cologne', position: { lat: 50.9375, lng: 6.9603 } }
            ];
            
            locations.forEach(location => {
                new google.maps.Marker({
                    position: location.position,
                    map: map,
                    title: location.name
                });
            });
            
            // Add polylines for popular routes
            const routes = [
                [
                    { lat: 52.52, lng: 13.405 }, // Berlin
                    { lat: 52.3906, lng: 13.0645 } // Potsdam
                ],
                [
                    { lat: 52.52, lng: 13.405 }, // Berlin
                    { lat: 51.05, lng: 13.7372 } // Dresden
                ],
                [
                    { lat: 52.52, lng: 13.405 }, // Berlin
                    { lat: 53.5511, lng: 9.9937 } // Hamburg
                ]
            ];
            
            routes.forEach(route => {
                new google.maps.Polyline({
                    path: route,
                    geodesic: true,
                    strokeColor: '#3498db',
                    strokeOpacity: 0.8,
                    strokeWeight: 3,
                    map: map
                });
            });
        }
    }
});
</script>

<style>
.ttu-route-map {
    padding: 40px 20px;
}

.ttu-route-map h2 {
    text-align: center;
    font-size: 32px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.ttu-route-map p {
    text-align: center;
    color: #7f8c8d;
    margin-bottom: 40px;
    font-size: 18px;
}

.ttu-map-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.ttu-map {
    height: 500px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    position: relative;
}

.ttu-map-placeholder {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100%;
    background: #f8f9fa;
    text-align: center;
    padding: 40px;
}

.ttu-map-icon {
    margin-bottom: 20px;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #3498db, #2c3e50);
    border-radius: 50%;
    color: white;
}

.ttu-map-placeholder h3 {
    font-size: 24px;
    color: #2c3e50;
    margin-bottom: 10px;
}

.ttu-map-placeholder p {
    color: #7f8c8d;
    font-size: 16px;
}

.ttu-route-list h3 {
    font-size: 20px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.ttu-route-list ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.ttu-route-list li {
    border-bottom: 1px solid #eee;
    padding: 10px 0;
}

.ttu-route-list li:last-child {
    border-bottom: none;
}

.ttu-route-list a {
    display: flex;
    justify-content: space-between;
    text-decoration: none;
    color: #2c3e50;
    transition: color 0.3s ease;
}

.ttu-route-list a:hover {
    color: #3498db;
}

.route-name {
    font-weight: 500;
}

.route-price {
    font-weight: 700;
    color: #3498db;
}

.ttu-coverage-areas {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.ttu-coverage-area {
    background: #e3f2fd;
    color: #1976d2;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
}

@media (max-width: 768px) {
    .ttu-map-container {
        grid-template-columns: 1fr;
    }
    
    .ttu-map {
        height: 300px;
    }
}
</style>