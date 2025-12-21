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

<div class="ttu-template-wrapper">
    <section class="ttu-hero-route-map-section">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Our Extensive Route Network', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Explore our comprehensive service areas and popular transfer routes.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-route-map-section ttu-section ttu-bg-light">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Interactive Route Map', 'taylon-transfer-ultimate'); ?></h2>
                <p><?php _e('Visualize our service coverage and discover new destinations.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-map-container">
                [ttu_route_map]
            </div>
            <div class="ttu-map-legend">
                <p><strong><?php _e('Legend:', 'taylon-transfer-ultimate'); ?></strong></p>
                <ul>
                    <li><span class="legend-icon-start"></span> <?php _e('Departure Hubs', 'taylon-transfer-ultimate'); ?></li>
                    <li><span class="legend-icon-destination"></span> <?php _e('Popular Destinations', 'taylon-transfer-ultimate'); ?></li>
                </ul>
            </div>
        </div>
    </section>

    <section class="ttu-info-section ttu-section">
        <div class="ttu-container ttu-grid-2">
            <div class="ttu-info-card">
                <h3><?php _e('Custom Routes', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Can\'t find your destination? Contact us for a custom transfer quote.', 'taylon-transfer-ultimate'); ?></p>
                <a href="/contact-us/" class="ttu-button ttu-button-secondary"><?php _e('Request Custom Quote', 'taylon-transfer-ultimate'); ?></a>
            </div>
            <div class="ttu-info-card">
                <h3><?php _e('Airport Transfers', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Reliable and comfortable transfers to and from all major airports.', 'taylon-transfer-ultimate'); ?></p>
                <a href="/services/airport-transfer/" class="ttu-button ttu-button-secondary"><?php _e('View Airport Services', 'taylon-transfer-ultimate'); ?></a>
            </div>
        </div>
    </section>

    <style>
        .ttu-template-wrapper {
            font-family: 'Roboto', sans-serif;
            color: #333;
            line-height: 1.6;
        }
        .ttu-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .ttu-section {
            padding: 80px 0;
            border-bottom: 1px solid #eee;
        }
        .ttu-section:last-child { border-bottom: none; }
        .ttu-bg-light { background-color: #f9f9f9; }
        .ttu-text-center {
            text-align: center;
        }

        .ttu-hero-route-map-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/007cba/ffffff?text=Route+Map+Background') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-route-map-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-route-map-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-route-map-section .ttu-section-header {
            margin-bottom: 40px;
        }
        .ttu-map-container {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            min-height: 500px; /* Placeholder for map */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2em;
            color: #ccc;
            margin-bottom: 20px;
        }
        .ttu-map-legend ul {
            list-style: none;
            padding: 0;
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }
        .ttu-map-legend li {
            display: flex;
            align-items: center;
        }
        .ttu-map-legend .legend-icon-start {
            width: 20px;
            height: 20px;
            background-color: #007cba;
            border-radius: 50%;
            margin-right: 10px;
        }
        .ttu-map-legend .legend-icon-destination {
            width: 20px;
            height: 20px;
            background-color: #ffc107;
            border-radius: 50%;
            margin-right: 10px;
        }

        .ttu-info-card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .ttu-info-card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #007cba;
        }
        .ttu-info-card p {
            color: #666;
            margin-bottom: 20px;
        }
        .ttu-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }
        .ttu-button {
            display: inline-block;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        .ttu-button-secondary {
            background-color: #6c757d;
            color: #fff;
            border: 2px solid #6c757d;
        }
        .ttu-button-secondary:hover {
            background-color: #5a6268;
            border-color: #5a6268;
        }

        @media (max-width: 768px) {
            .ttu-hero-route-map-section {
                padding: 80px 0;
            }
            .ttu-hero-route-map-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-route-map-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-section {
                padding: 40px 0;
            }
            .ttu-route-map-section .ttu-section-header h2 {
                font-size: 2em;
            }
            .ttu-map-container {
                min-height: 300px;
            }
            .ttu-map-legend ul {
                flex-direction: column;
            }
            .ttu-grid-2 {
                grid-template-columns: 1fr;
            }
            .ttu-info-card {
                margin-bottom: 20px;
            }
        }
    </style>
</div>