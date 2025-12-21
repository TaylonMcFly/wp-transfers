<div class="ttu-template-wrapper">
    <section class="ttu-hero-service-section">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Our Comprehensive Services', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Discover a wide range of premium transfer solutions tailored to your needs.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-service-list-section ttu-section ttu-bg-light">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Explore Our Offerings', 'taylon-transfer-ultimate'); ?></h2>
                <p><?php _e('From airport transfers to intercity journeys, we cover all your transportation needs.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-service-grid">
                [ttu_service_list]
            </div>
        </div>
    </section>

    <section class="ttu-call-to-action-section ttu-section">
        <div class="ttu-container ttu-text-center">
            <h2><?php _e('Ready for a Smooth Journey?', 'taylon-transfer-ultimate'); ?></h2>
            <p><?php _e('Book your reliable and comfortable transfer today.', 'taylon-transfer-ultimate'); ?></p>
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

        .ttu-hero-service-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/007cba/ffffff?text=Services+Background') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-service-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-service-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-service-list-section .ttu-section-header {
            margin-bottom: 40px;
        }
        .ttu-service-grid {
            /* The ttu_service_list shortcode will render the actual grid content */
            min-height: 300px; /* Placeholder height */
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.5em;
            color: #ccc;
            border: 1px dashed #ccc;
            border-radius: 8px;
            padding: 20px;
        }

        .ttu-call-to-action-section {
            background-color: #007cba;
            color: #fff;
            padding: 80px 0;
        }
        .ttu-call-to-action-section h2 {
            color: #fff;
            font-size: 3em;
            margin-bottom: 20px;
        }
        .ttu-call-to-action-section p {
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
            .ttu-hero-service-section {
                padding: 80px 0;
            }
            .ttu-hero-service-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-service-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-section {
                padding: 40px 0;
            }
            .ttu-service-list-section .ttu-section-header h2 {
                font-size: 2em;
            }
            .ttu-call-to-action-section h2 {
                font-size: 2.2em;
            }
        }
    </style>
</div>