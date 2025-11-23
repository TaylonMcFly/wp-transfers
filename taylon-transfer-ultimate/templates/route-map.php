<?php
// Load the import data
$import_data_file = TTU_PLUGIN_DIR . '../../ttu-site-importer/import-data.json';
$import_data = [];

if (file_exists($import_data_file)) {
    $json_content = file_get_contents($import_data_file);
    $import_data = json_decode($json_content, true);
}

// Combine all page types from import data
$all_pages = [];
if (isset($import_data['site']['pages_districts'])) {
    $all_pages = array_merge($all_pages, $import_data['site']['pages_districts']);
}
if (isset($import_data['site']['pages_services'])) {
    $all_pages = array_merge($all_pages, $import_data['site']['pages_services']);
}
if (isset($import_data['site']['pages_hubs'])) {
    $all_pages = array_merge($all_pages, $import_data['site']['pages_hubs']);
}
if (isset($import_data['site']['routes']['within_germany'])) {
    $all_pages = array_merge($all_pages, $import_data['site']['routes']['within_germany']);
}
if (isset($import_data['site']['routes']['international'])) {
    $all_pages = array_merge($all_pages, $import_data['site']['routes']['international']);
}
?>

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
                <h3><?php _e('All Routes & Services', 'taylon-transfer-ultimate'); ?></h3>
                <div class="ttu-service-search">
                    <input type="text" id="route-search" placeholder="<?php _e('Search routes...', 'taylon-transfer-ultimate'); ?>" />
                </div>
                <ul id="route-list-ul" class="ttu-route-list-ul">
                    <?php if (!empty($all_pages)): ?>
                        <?php foreach ($all_pages as $index => $page): ?>
                            <li class="route-item" data-index="<?php echo $index; ?>" data-name="<?php echo esc_attr(strtolower($page['h1'])); ?>">
                                <a href="<?php echo esc_url(home_url($page['url'])); ?>">
                                    <span class="route-name"><?php echo esc_html($page['h1']); ?></span>
                                    <span class="route-url"><?php echo esc_html($page['url']); ?></span>
                                    <svg class="arrow-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="no-results"><?php _e('No routes found.', 'taylon-transfer-ultimate'); ?></li>
                    <?php endif; ?>
                </ul>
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
                zoom: 7,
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
            
            // Add markers for popular destinations in Germany
            const locations = [
                { name: 'Berlin', position: { lat: 52.52, lng: 13.405 } },
                { name: 'Potsdam', position: { lat: 52.3906, lng: 13.0645 } },
                { name: 'Dresden', position: { lat: 51.05, lng: 13.7372 } },
                { name: 'Hamburg', position: { lat: 53.5511, lng: 9.9937 } },
                { name: 'Munich', position: { lat: 48.1351, lng: 11.5820 } },
                { name: 'Cologne', position: { lat: 50.9375, lng: 6.9603 } },
                { name: 'Leipzig', position: { lat: 51.3385, lng: 12.3779 } },
                { name: 'Frankfurt', position: { lat: 50.1109, lng: 8.6821 } }
            ];
            
            locations.forEach(location => {
                const marker = new google.maps.Marker({
                    position: location.position,
                    map: map,
                    title: location.name
                });
                
                // Create info window for each marker
                const infoWindow = new google.maps.InfoWindow({
                    content: `<div class="map-info-window"><h3>${location.name}</h3><p>Service Area</p></div>`
                });
                
                marker.addListener('click', () => {
                    infoWindow.open(map, marker);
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
                ],
                [
                    { lat: 52.52, lng: 13.405 }, // Berlin
                    { lat: 48.1351, lng: 11.5820 } // Munich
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
    
    // Search functionality for route list
    const searchInput = document.getElementById('route-search');
    const routeItems = document.querySelectorAll('.route-item');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            routeItems.forEach(item => {
                const routeName = item.getAttribute('data-name');
                if (routeName.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide "no results" message
            const visibleItems = document.querySelectorAll('.route-item:not([style*="display: none"])');
            const noResults = document.querySelector('.no-results');
            if (noResults) {
                noResults.style.display = visibleItems.length === 0 ? 'block' : 'none';
            }
        });
    }
    
    // Add click event to route items to highlight on map (if possible)
    routeItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove active class from all items
            routeItems.forEach(i => i.classList.remove('active'));
            // Add active class to clicked item
            this.classList.add('active');
        });
    });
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

.ttu-route-list {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    height: fit-content;
    max-height: 500px;
    display: flex;
    flex-direction: column;
}

.ttu-route-list h3 {
    font-size: 20px;
    color: #2c3e50;
    margin-bottom: 15px;
    margin-top: 0;
}

.ttu-service-search {
    margin-bottom: 15px;
}

.ttu-service-search input {
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.3s ease;
}

.ttu-service-search input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
}

.ttu-route-list-ul {
    list-style: none;
    padding: 0;
    margin: 0;
    flex-grow: 1;
    overflow-y: auto;
    max-height: 350px;
    margin-bottom: 20px;
    border: 1px solid #eee;
    border-radius: 8px;
}

.ttu-route-list-ul::-webkit-scrollbar {
    width: 8px;
}

.ttu-route-list-ul::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.ttu-route-list-ul::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.ttu-route-list-ul::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.route-item {
    border-bottom: 1px solid #eee;
    padding: 0;
}

.route-item:last-child {
    border-bottom: none;
}

.route-item a {
    display: flex;
    flex-direction: column;
    padding: 12px 15px;
    text-decoration: none;
    color: #2c3e50;
    transition: background-color 0.3s ease;
    border-left: 3px solid transparent;
}

.route-item a:hover {
    background-color: #f8f9fa;
    border-left: 3px solid #3498db;
}

.route-item.active a {
    background-color: #e3f2fd;
    border-left: 3px solid #3498db;
}

.route-name {
    font-weight: 500;
    margin-bottom: 5px;
    font-size: 15px;
}

.route-url {
    color: #7f8c8d;
    font-size: 13px;
    font-style: italic;
}

.arrow-icon {
    margin-left: auto;
    margin-top: 2px;
    opacity: 0.6;
}

.no-results {
    padding: 20px;
    text-align: center;
    color: #7f8c8d;
    font-style: italic;
}

.map-info-window h3 {
    margin: 0 0 5px 0;
    font-size: 16px;
    color: #2c3e50;
}

.map-info-window p {
    margin: 0;
    color: #7f8c8d;
    font-size: 14px;
}

@media (max-width: 768px) {
    .ttu-map-container {
        grid-template-columns: 1fr;
    }
    
    .ttu-map {
        height: 400px;
    }
    
    .ttu-route-list {
        max-height: none;
    }
    
    .ttu-route-list-ul {
        max-height: 300px;
    }
}
</style>