<div class="ttu-template-wrapper">
    <section class="ttu-hero-booking-form-section">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Your Transfer Booking Form', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Fill out the details below to secure your comfortable ride.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-booking-form-section ttu-section ttu-bg-light">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Enter Your Trip Details', 'taylon-transfer-ultimate'); ?></h2>
                <p><?php _e('Provide us with the necessary information for an accurate quote and booking.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-form-container">
                [ttu_booking_form]
            </div>
        </div>
    </section>

    <section class="ttu-info-section ttu-section">
        <div class="ttu-container ttu-grid-2">
            <div class="ttu-info-card">
                <h3><?php _e('Need Assistance?', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Our support team is available 24/7 to help you with your booking.', 'taylon-transfer-ultimate'); ?></p>
                <a href="/contact-us/" class="ttu-button ttu-button-secondary"><?php _e('Contact Us', 'taylon-transfer-ultimate'); ?></a>
            </div>
            <div class="ttu-info-card">
                <h3><?php _e('Frequently Asked Questions', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Find answers to common questions about our services.', 'taylon-transfer-ultimate'); ?></p>
                <a href="/faq/" class="ttu-button ttu-button-secondary"><?php _e('View FAQ', 'taylon-transfer-ultimate'); ?></a>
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

        .ttu-hero-booking-form-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/007cba/ffffff?text=Booking+Form+Background') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-booking-form-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-booking-form-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-booking-form-section .ttu-section-header {
            margin-bottom: 40px;
        }
        .ttu-form-container {
            background: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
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
            .ttu-hero-booking-form-section {
                padding: 80px 0;
            }
            .ttu-hero-booking-form-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-booking-form-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-section {
                padding: 40px 0;
            }
            .ttu-booking-form-section .ttu-section-header h2 {
                font-size: 2em;
            }
            .ttu-form-container {
                padding: 20px;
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