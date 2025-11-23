<?php
// Load the import data
$import_data_file = TTU_PLUGIN_DIR . '../../ttu-site-importer/import-data.json';
$import_data = [];

if (file_exists($import_data_file)) {
    $json_content = file_get_contents($import_data_file);
    $import_data = json_decode($json_content, true);
}

$districts = isset($import_data['site']['pages_districts']) ? $import_data['site']['pages_districts'] : [];
?>

<div class="ttu-container">
    <div class="ttu-service-areas-map">
        <h2><?php _e('Service Areas & Districts', 'taylon-transfer-ultimate'); ?></h2>
        <p><?php _e('Explore our service coverage in Berlin districts and popular routes', 'taylon-transfer-ultimate'); ?></p>
        
        <div class="ttu-map-service-container">
            <div id="ttu-interactive-map" class="ttu-map">
                <!-- Map will be rendered here by JavaScript -->
                <div class="ttu-map-placeholder">
                    <div class="ttu-map-icon">
                        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                            <circle cx="12" cy="10" r="3"></circle>
                        </svg>
                    </div>
                    <h3><?php _e('Interactive Service Areas Map', 'taylon-transfer-ultimate'); ?></h3>
                    <p><?php _e('Berlin districts and our service coverage', 'taylon-transfer-ultimate'); ?></p>
                </div>
            </div>
            
            <div class="ttu-service-list">
                <h3><?php _e('Berlin Districts', 'taylon-transfer-ultimate'); ?></h3>
                <div class="ttu-service-search">
                    <input type="text" id="service-search" placeholder="<?php _e('Search districts...', 'taylon-transfer-ultimate'); ?>" />
                </div>
                <ul id="service-list-ul" class="ttu-service-areas-list">
                    <?php if (!empty($districts)): ?>
                        <?php foreach ($districts as $index => $district): ?>
                            <li class="service-item" data-index="<?php echo $index; ?>" data-name="<?php echo esc_attr(strtolower($district['h1'])); ?>">
                                <a href="<?php echo esc_url(home_url($district['url'])); ?>">
                                    <span class="service-name"><?php echo esc_html($district['h1']); ?></span>
                                    <span class="service-url"><?php echo esc_html($district['url']); ?></span>
                                    <svg class="arrow-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                        <polyline points="12 5 19 12 12 19"></polyline>
                                    </svg>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li class="no-results"><?php _e('No districts found.', 'taylon-transfer-ultimate'); ?></li>
                    <?php endif; ?>
                </ul>
                
                <h3 style="margin-top: 25px;"><?php _e('Other Services', 'taylon-transfer-ultimate'); ?></h3>
                <div class="ttu-other-services">
                    <?php 
                    $services = [
                        ['name' => __('Airport Transfers', 'taylon-transfer-ultimate'), 'url' => '/transfer-berlin-brandenburg/'],
                        ['name' => __('Group Transfers', 'taylon-transfer-ultimate'), 'url' => '/group-transfer/'],
                        ['name' => __('Private Transfers', 'taylon-transfer-ultimate'), 'url' => '/private-transfer/'],
                        ['name' => __('Intercity Transfers', 'taylon-transfer-ultimate'), 'url' => '/intercity-transfer/'],
                    ];
                    ?>
                    <?php foreach ($services as $service): ?>
                        <a href="<?php echo esc_url(home_url($service['url'])); ?>" class="ttu-service-link">
                            <?php echo esc_html($service['name']); ?>
                        </a>
                    <?php endforeach; ?>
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
                zoom: 11,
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
            
            // Add markers for Berlin districts (approximate coordinates)
            const districtMarkers = [
                { name: 'Mitte', position: { lat: 52.5170365, lng: 13.4082818 } },
                { name: 'Friedrichshain-Kreuzberg', position: { lat: 52.504913, lng: 13.429228 } },
                { name: 'Pankow', position: { lat: 52.566469, lng: 13.404954 } },
                { name: 'Charlottenburg-Wilmersdorf', position: { lat: 52.504284, lng: 13.303383 } },
                { name: 'Spandau', position: { lat: 52.535278, lng: 13.198889 } },
                { name: 'Steglitz-Zehlendorf', position: { lat: 52.442275, lng: 13.267475 } },
                { name: 'Tempelhof-Schöneberg', position: { lat: 52.475402, lng: 13.358154 } },
                { name: 'Neukölln', position: { lat: 52.446003, lng: 13.419574 } },
                { name: 'Treptow-Köpenick', position: { lat: 52.439876, lng: 13.566847 } },
                { name: 'Marzahn-Hellersdorf', position: { lat: 52.530631, lng: 13.605108 } },
                { name: 'Lichtenberg', position: { lat: 52.493543, lng: 13.484714 } },
                { name: 'Reinickendorf', position: { lat: 52.596982, lng: 13.328475 } }
            ];
            
            districtMarkers.forEach(district => {
                const marker = new google.maps.Marker({
                    position: district.position,
                    map: map,
                    title: district.name
                });
                
                // Create info window for each marker
                const infoWindow = new google.maps.InfoWindow({
                    content: `<div class="map-info-window"><h3>${district.name}</h3><p>Service Area</p></div>`
                });
                
                marker.addListener('click', () => {
                    infoWindow.open(map, marker);
                });
            });
            
            // Add a polygon to highlight Berlin area
            const berlinBounds = [
                { lat: 52.3423, lng: 13.0911 },
                { lat: 52.6687, lng: 13.0911 },
                { lat: 52.6687, lng: 13.7445 },
                { lat: 52.3423, lng: 13.7445 }
            ];
            
            const berlinPolygon = new google.maps.Polygon({
                paths: berlinBounds,
                strokeColor: '#3498db',
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: '#3498db',
                fillOpacity: 0.1
            });
            berlinPolygon.setMap(map);
        }
    }
    
    // Search functionality for service list
    const searchInput = document.getElementById('service-search');
    const serviceItems = document.querySelectorAll('.service-item');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            serviceItems.forEach(item => {
                const serviceName = item.getAttribute('data-name');
                if (serviceName.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide "no results" message
            const visibleItems = document.querySelectorAll('.service-item:not([style*="display: none"])');
            const noResults = document.querySelector('.no-results');
            if (noResults) {
                noResults.style.display = visibleItems.length === 0 ? 'block' : 'none';
            }
        });
    }
    
    // Add click event to service items to highlight on map (if possible)
    serviceItems.forEach(item => {
        item.addEventListener('click', function() {
            // Remove active class from all items
            serviceItems.forEach(i => i.classList.remove('active'));
            // Add active class to clicked item
            this.classList.add('active');
        });
    });
});
</script>

<style>
.ttu-service-areas-map {
    padding: 40px 20px;
}

.ttu-service-areas-map h2 {
    text-align: center;
    font-size: 32px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.ttu-service-areas-map p {
    text-align: center;
    color: #7f8c8d;
    margin-bottom: 40px;
    font-size: 18px;
}

.ttu-map-service-container {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 30px;
    max-width: 1400px;
    margin: 0 auto;
}

.ttu-map {
    height: 600px;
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

.ttu-service-list {
    background: white;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    height: fit-content;
    max-height: 600px;
    display: flex;
    flex-direction: column;
}

.ttu-service-list h3 {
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

.ttu-service-areas-list {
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

.ttu-service-areas-list::-webkit-scrollbar {
    width: 8px;
}

.ttu-service-areas-list::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.ttu-service-areas-list::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

.ttu-service-areas-list::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

.service-item {
    border-bottom: 1px solid #eee;
    padding: 0;
}

.service-item:last-child {
    border-bottom: none;
}

.service-item a {
    display: flex;
    flex-direction: column;
    padding: 12px 15px;
    text-decoration: none;
    color: #2c3e50;
    transition: background-color 0.3s ease;
    border-left: 3px solid transparent;
}

.service-item a:hover {
    background-color: #f8f9fa;
    border-left: 3px solid #3498db;
}

.service-item.active a {
    background-color: #e3f2fd;
    border-left: 3px solid #3498db;
}

.service-name {
    font-weight: 500;
    margin-bottom: 5px;
    font-size: 15px;
}

.service-url {
    color: #7f8c8d;
    font-size: 13px;
    font-style: italic;
}

.arrow-icon {
    margin-left: auto;
    margin-top: 2px;
    opacity: 0.6;
}

.ttu-other-services {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.ttu-service-link {
    display: block;
    padding: 10px 15px;
    background: #f8f9fa;
    border-radius: 8px;
    text-decoration: none;
    color: #2c3e50;
    font-weight: 500;
    transition: all 0.3s ease;
}

.ttu-service-link:hover {
    background: #e3f2fd;
    color: #3498db;
    transform: translateX(5px);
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

.no-results {
    padding: 20px;
    text-align: center;
    color: #7f8c8d;
    font-style: italic;
}

@media (max-width: 768px) {
    .ttu-map-service-container {
        grid-template-columns: 1fr;
    }
    
    .ttu-map {
        height: 400px;
    }
    
    .ttu-service-list {
        max-height: none;
    }
    
    .ttu-service-areas-list {
        max-height: 300px;
    }
}
</style>