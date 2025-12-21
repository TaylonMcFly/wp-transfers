<div class="ttu-template-wrapper">
    <section class="ttu-hero-vehicles-section">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Our Fleet of Premium Vehicles', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Discover the perfect vehicle for your comfortable and safe journey.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-vehicles-grid-section ttu-section ttu-bg-light">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Available Transfer Vehicles', 'taylon-transfer-ultimate'); ?></h2>
                <p><?php _e('Browse our selection of modern minivans and microbuses.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-vehicles-grid">
                [ttu_vehicles_grid]
            </div>
        </div>
    </section>

    <section class="ttu-booking-prompt-section ttu-section">
        <div class="ttu-container ttu-text-center">
            <h2><?php _e('Ready to Book Your Ride?', 'taylon-transfer-ultimate'); ?></h2>
            <p><?php _e('Choose your vehicle and book your transfer effortlessly.', 'taylon-transfer-ultimate'); ?></p>
            <a href="/book-online/" class="ttu-button ttu-button-primary"><?php _e('Book Now', 'taylon-transfer-ultimate'); ?></a>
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

        .ttu-hero-vehicles-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/007cba/ffffff?text=Vehicles+Background') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-vehicles-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-vehicles-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-vehicles-grid-section .ttu-section-header {
            margin-bottom: 40px;
        }
        .ttu-vehicles-grid {
            /* The ttu_vehicles_grid shortcode will render the actual grid content */
            min-height: 400px; /* Placeholder height */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.5em;
            color: #ccc;
            border: 1px dashed #ccc;
            border-radius: 8px;
            padding: 20px;
        }

        .ttu-booking-prompt-section {
            background-color: #007cba;
            color: #fff;
            padding: 80px 0;
        }
        .ttu-booking-prompt-section h2 {
            color: #fff;
            font-size: 3em;
            margin-bottom: 20px;
        }
        .ttu-booking-prompt-section p {
            font-size: 1.3em;
            margin-bottom: 30px;
        }
        .ttu-button {
            display: inline-block;
            background-color: #ffc107;
            color: #333;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .ttu-button:hover {
            background-color: #e0a800;
        }

        @media (max-width: 768px) {
            .ttu-hero-vehicles-section {
                padding: 80px 0;
            }
            .ttu-hero-vehicles-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-vehicles-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-section {
                padding: 40px 0;
            }
            .ttu-vehicles-grid-section .ttu-section-header h2 {
                font-size: 2em;
            }
            .ttu-booking-prompt-section h2 {
                font-size: 2.2em;
            }
        }
    </style>
</div>