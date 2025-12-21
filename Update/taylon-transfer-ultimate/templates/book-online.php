<div class="ttu-template-wrapper">
    <section class="ttu-hero-booking-section">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Book Your Transfer Online', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Experience seamless booking and comfortable journeys.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-booking-form-section ttu-section ttu-bg-light">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Secure Your Ride in Minutes', 'taylon-transfer-ultimate'); ?></h2>
                <p><?php _e('Fill in your details below to get an instant quote and book your transfer.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-form-container">
                [ttu_booking_form]
            </div>
        </div>
    </section>

    <section class="ttu-features-section ttu-section">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Why Choose Our Service?', 'taylon-transfer-ultimate'); ?></h2>
            </div>
            <div class="ttu-grid-3">
                <div class="ttu-feature-card">
                    <div class="ttu-feature-icon"><i class="fa-solid fa-car"></i></div>
                    <h3><?php _e('Modern Fleet', 'taylon-transfer-ultimate'); ?></h3>
                    <p><?php _e('Travel in comfort with our diverse range of modern vehicles.', 'taylon-transfer-ultimate'); ?></p>
                </div>
                <div class="ttu-feature-card">
                    <div class="ttu-feature-icon"><i class="fa-solid fa-clock"></i></div>
                    <h3><?php _e('Punctual Service', 'taylon-transfer-ultimate'); ?></h3>
                    <p><?php _e('We guarantee on-time arrivals and departures for every trip.', 'taylon-transfer-ultimate'); ?></p>
                </div>
                <div class="ttu-feature-card">
                    <div class="ttu-feature-icon"><i class="fa-solid fa-money-bill-wave"></i></div>
                    <h3><?php _e('Transparent Pricing', 'taylon-transfer-ultimate'); ?></h3>
                    <p><?php _e('No hidden fees, just clear, fixed rates for your peace of mind.', 'taylon-transfer-ultimate'); ?></p>
                </div>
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
        .ttu-section-header {
            text-align: center;
            margin-bottom: 60px;
        }
        .ttu-section-header h2 {
            font-size: 2.8em;
            color: #007cba;
            margin-bottom: 15px;
        }
        .ttu-section-header p {
            font-size: 1.2em;
            color: #666;
            max-width: 700px;
            margin: 0 auto;
        }

        .ttu-hero-booking-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/007cba/ffffff?text=Background+Image') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-booking-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-booking-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-form-container {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .ttu-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .ttu-feature-card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .ttu-feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .ttu-feature-icon {
            font-size: 3.5em;
            color: #007cba;
            margin-bottom: 20px;
        }
        .ttu-feature-card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #333;
        }
        .ttu-feature-card p {
            color: #666;
        }

        @media (max-width: 768px) {
            .ttu-hero-booking-section {
                padding: 80px 0;
            }
            .ttu-hero-booking-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-booking-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-section {
                padding: 40px 0;
            }
            .ttu-section-header h2 {
                font-size: 2em;
            }
            .ttu-section-header p {
                font-size: 1em;
            }
            .ttu-form-container {
                padding: 20px;
            }
        }
    </style>
</div>