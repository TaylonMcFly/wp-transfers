<div class="ttu-template-wrapper">
    <section class="ttu-hero-contact-section">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Contact Us', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('We are here to help you with any questions or inquiries.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-contact-form-section ttu-section ttu-bg-light">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Send Us a Message', 'taylon-transfer-ultimate'); ?></h2>
                <p><?php _e('Use the form below to get in touch with our team.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-form-container">
                [ttu_contact_form]
            </div>
        </div>
    </section>

    <section class="ttu-contact-info-section ttu-section">
        <div class="ttu-container ttu-grid-3">
            <div class="ttu-info-card">
                <div class="ttu-info-icon"><i class="fa-solid fa-phone"></i></div>
                <h3><?php _e('Call Us', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('+49 123 456789', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-info-card">
                <div class="ttu-info-icon"><i class="fa-solid fa-envelope"></i></div>
                <h3><?php _e('Email Us', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('info@example.com', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-info-card">
                <div class="ttu-info-icon"><i class="fa-solid fa-location-dot"></i></div>
                <h3><?php _e('Our Office', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('123 Main Street, Berlin, Germany', 'taylon-transfer-ultimate'); ?></p>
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

        .ttu-hero-contact-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/007cba/ffffff?text=Contact+Us+Background') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-contact-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-contact-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-contact-form-section .ttu-section-header {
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

        .ttu-contact-info-section .ttu-info-card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .ttu-contact-info-section .ttu-info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .ttu-info-icon {
            font-size: 3.5em;
            color: #007cba;
            margin-bottom: 20px;
        }
        .ttu-contact-info-section .ttu-info-card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #333;
        }
        .ttu-contact-info-section .ttu-info-card p {
            color: #666;
        }
        .ttu-grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        @media (max-width: 768px) {
            .ttu-hero-contact-section {
                padding: 80px 0;
            }
            .ttu-hero-contact-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-contact-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-section {
                padding: 40px 0;
            }
            .ttu-contact-form-section .ttu-section-header h2 {
                font-size: 2em;
            }
            .ttu-form-container {
                padding: 20px;
            }
            .ttu-grid-3 {
                grid-template-columns: 1fr;
            }
            .ttu-contact-info-section .ttu-info-card {
                margin-bottom: 20px;
            }
        }
    </style>
</div>