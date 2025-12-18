<?php
/**
 * Clean route-map template.
 * Loads data from the shared import-data.json and builds the districts list,
 * popular routes list and a coverage area tag cloud.
 * It relies on the main plugin to enqueue the Google Maps API.
 */

// Load import data (relative to this plugin directory)
$import_data_file = TTU_PLUGIN_DIR . '../../ttu-site-importer/import-data.json';
$import_data = [];
if (file_exists($import_data_file)) {
    $json = file_get_contents($import_data_file);
    $import_data = json_decode($json, true);
} else {
    // You might want to log an error or show a message if the file is missing
    echo 'Error: import-data.json not found.';
}

// Districts (service areas)
$districts = $import_data['site']['pages_districts'] ?? [];

// Popular routes (within Germany)
$popular_routes = $import_data['site']['routes']['within_germany'] ?? [];

// Build a unique list of coverage area names from districts and routes
$coverage = [];
foreach ($districts as $d) {
    $coverage[] = str_replace(['BER to ', ' Transfer'], '', $d['h1']);
}
foreach ($popular_routes as $r) {
    $coverage[] = str_replace(['Berlin Airport (BER) to ', ' Transfer'], '', $r['h1']);
}
$coverage = array_unique($coverage);

// Prepare districts data for JavaScript
$districts_for_js = [];
foreach ($districts as $district) {
    $districts_for_js[] = [
        'h1' => $district['h1'],
        'clean_name' => str_replace(['BER to ', ' Transfer'], '', $district['h1'])
    ];
}
?>

<div class="ttu-container">
    <!-- Service Areas (Districts) -->
    <div class="ttu-service-areas-map">
        <h2><?php _e('Service Areas & Districts', 'taylon-transfer-ultimate'); ?></h2>
        <p><?php _e('Explore our service coverage in Berlin districts and popular routes', 'taylon-transfer-ultimate'); ?></p>
        <div class="ttu-map-service-container">
            <div id="ttu-interactive-map" class="ttu-map"></div>
            <div class="ttu-service-list">
                <h3><?php _e('Berlin Districts', 'taylon-transfer-ultimate'); ?></h3>
                <div class="ttu-service-search">
                    <input type="text" id="service-search" placeholder="<?php _e('Search districts...', 'taylon-transfer-ultimate'); ?>" />
                </div>
                <ul id="service-list-ul" class="ttu-service-areas-list">
                    <?php if (!empty($districts)): ?>
                        <?php foreach ($districts as $index => $district): ?>
                            <li class="service-item" 
                                data-index="<?php echo $index; ?>" 
                                data-name="<?php echo esc_attr(strtolower($district['h1'])); ?>">
                                <a href="<?php echo esc_url(home_url($district['url'])); ?>">
                                    <span class="service-name"><?php echo esc_html($district['h1']); ?></span>
                                    <span class="service-url"><?php echo esc_html($district['url']); ?></span>
                                </a>
                            </li>
                        <?php endforeach; ?>
                         <li class="no-results" style="display: none; padding: 15px; text-align: center; color: #7f8c8d;"><?php _e('No districts found.', 'taylon-transfer-ultimate'); ?></li>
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
                    foreach ($services as $svc): ?>
                        <a href="<?php echo esc_url(home_url($svc['url'])); ?>" class="ttu-service-link"><?php echo esc_html($svc['name']); ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Popular Routes -->
    <div class="ttu-route-map">
        <h2><?php _e('Popular Routes', 'taylon-transfer-ultimate'); ?></h2>
        <p><?php _e('Explore our coverage areas and popular routes', 'taylon-transfer-ultimate'); ?></p>
        <div class="ttu-route-list">
            <ul class="ttu-route-list-ul">
                <?php foreach ($popular_routes as $route): ?>
                    <li class="route-item">
                        <a href="<?php echo esc_url(home_url($route['url'])); ?>">
                            <span class="route-name"><?php echo esc_html($route['h1']); ?></span>
                            <?php if (!empty($route['price'])): ?>
                                <span class="route-price"><?php echo esc_html($route['price']); ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <h3 style="margin-top: 25px;"><?php _e('Coverage Areas', 'taylon-transfer-ultimate'); ?></h3>
            <div class="ttu-coverage-areas">
                <?php foreach ($coverage as $area): ?>
                    <span class="ttu-coverage-area"><?php echo esc_html($area); ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pass PHP data to JavaScript
    const districtsData = <?php echo json_encode($districts_for_js); ?>;

    function initMap() {
        const mapDiv = document.getElementById('ttu-interactive-map');
        if (!mapDiv) {
            console.error('Map container #ttu-interactive-map not found.');
            return;
        }
        if (typeof google === 'undefined' || !google.maps) {
            console.error('Google Maps API is not loaded. Ensure it is enqueued by the main plugin.');
            mapDiv.innerHTML = '<p style="text-align:center; padding: 20px;">Could not load map. Google Maps API is missing.</p>';
            return;
        }

        const map = new google.maps.Map(mapDiv, {
            zoom: 10,
            center: { lat: 52.52, lng: 13.405 }, // Berlin centre
            mapTypeId: 'roadmap',
            styles: [{ featureType: 'poi', elementType: 'labels', stylers: [{ visibility: 'off' }] }]
        });
        const geocoder = new google.maps.Geocoder();
        
        // Geocode each district with a delay to avoid hitting query limits
        districtsData.forEach((district, index) => {
            setTimeout(() => {
                geocoder.geocode({ address: district.clean_name + ', Berlin, Germany' }, (results, status) => {
                    if (status === 'OK' && results[0]) {
                        const marker = new google.maps.Marker({
                            position: results[0].geometry.location,
                            map: map,
                            title: district.clean_name
                        });
                        const info = new google.maps.InfoWindow({
                            content: `<div class="map-info-window"><h3>${district.h1}</h3><p>Service Area</p></div>`
                        });
                        marker.addListener('click', () => info.open(map, marker));
                    } else {
                        console.error('Geocode failed for "' + district.clean_name + '" with status: ' + status);
                    }
                });
            }, index * 100); // Stagger requests by 100ms
        });

        // Search handling
        const searchInput = document.getElementById('service-search');
        const districtItems = document.querySelectorAll('.service-item');
        const noResults = document.querySelector('.no-results');

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const term = this.value.toLowerCase();
                let anyVisible = false;

                districtItems.forEach(item => {
                    const name = item.getAttribute('data-name');
                    const isMatch = name.includes(term);
                    item.style.display = isMatch ? '' : 'none';
                    if (isMatch) anyVisible = true;
                });

                if (noResults) {
                    noResults.style.display = anyVisible ? 'none' : 'block';
                }
            });
        }
    }

    // This event is dispatched by the main plugin file when the Google Maps API is ready
    document.addEventListener('google-maps-loaded', initMap);

    // As a fallback, if the event has already fired before this script runs
    if (typeof google !== 'undefined' && google.maps) {
        initMap();
    }
});
</script>

<style>
/* Basic Styles - can be moved to a separate CSS file */
.ttu-container {
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
}
.ttu-service-areas-map, .ttu-route-map { 
    padding: 40px 20px; 
}
.ttu-service-areas-map h2, .ttu-route-map h2 { 
    text-align: center; 
    font-size: 32px; 
    color: #2c3e50; 
    margin-bottom: 15px; 
}
.ttu-service-areas-map p, .ttu-route-map p { 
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
#ttu-interactive-map { 
    height: 600px; 
    border-radius: 12px; 
    overflow: hidden; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.1); 
    background: #f8f9fa;
}
.ttu-service-list { 
    background: #fff; 
    border-radius: 12px; 
    padding: 25px; 
    box-shadow: 0 5px 15px rgba(0,0,0,0.05); 
    max-height: 600px; 
    display: flex; 
    flex-direction: column; 
}
.ttu-service-list h3 { 
    font-size: 20px; 
    color: #2c3e50; 
    margin-bottom: 15px; 
}
.ttu-service-search input { 
    width: 100%; 
    padding: 10px 15px; 
    border: 1px solid #ddd; 
    border-radius: 8px; 
    font-size: 14px; 
    box-sizing: border-box;
}
.ttu-service-areas-list { 
    list-style: none; 
    padding: 0; 
    margin: 15px 0 0 0;
    flex-grow: 1; 
    overflow-y: auto; 
    border: 1px solid #eee; 
    border-radius: 8px; 
}
.service-item a { 
    display: flex; 
    flex-direction: column; 
    padding: 12px 15px; 
    text-decoration: none; 
    color: #2c3e50; 
    border-bottom: 1px solid #eee;
}
.service-item:last-child a {
    border-bottom: none;
}
.service-item a:hover { 
    background: #f8f9fa; 
}
.service-name { 
    font-weight: 500; 
    margin-bottom: 5px; 
}
.service-url { 
    color: #7f8c8d; 
    font-size: 13px; 
    font-style: italic; 
}
.ttu-other-services { 
    margin-top: 20px; 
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
}
.ttu-service-link:hover {
    background: #e9ecef;
}
.ttu-route-list {
    max-width: 800px;
    margin: 0 auto;
}
.ttu-route-list ul { 
    list-style: none; 
    padding: 0; 
    margin: 0; 
    border: 1px solid #eee;
    border-radius: 8px;
    overflow: hidden;
}
.route-item a { 
    display: flex; 
    justify-content: space-between; 
    text-decoration: none; 
    color: #2c3e50; 
    padding: 12px 15px; 
    border-bottom: 1px solid #eee;
}
.route-item:last-child a {
    border-bottom: none;
}
.route-item a:hover { 
    background: #f8f9fa;
    color: #3498db; 
}
.route-price { 
    font-weight: 700; 
    color: #3498db; 
}
.ttu-coverage-areas { 
    margin-top: 25px; 
    display: flex; 
    flex-wrap: wrap; 
    gap: 10px; 
    justify-content: center;
}
.ttu-coverage-area { 
    background: #e3f2fd; 
    color: #1976d2; 
    padding: 6px 12px; 
    border-radius: 20px; 
    font-size: 14px; 
}
.map-info-window h3 {
    margin: 0;
    font-size: 16px;
}
.map-info-window p {
    margin: 5px 0 0 0;
    color: #7f8c8d;
}
@media (max-width: 992px) {
    .ttu-map-service-container { 
        grid-template-columns: 1fr; 
    }
    #ttu-interactive-map { 
        height: 400px; 
    }
}
</style>