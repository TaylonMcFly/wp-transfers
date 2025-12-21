<?php
/**
 * Шаблон страницы успешного бронирования
 */
get_header();
?>

<div class="ttu-template-wrapper">
    <section class="ttu-hero-section ttu-success-hero">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Booking Confirmed!', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Your transfer has been successfully booked.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-status-section ttu-section ttu-bg-light">
        <div class="ttu-container ttu-text-center">
            <div class="ttu-status-icon ttu-status-icon-success">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <p class="ttu-status-message">
                <?php _e('Thank you for your booking! Your transfer is confirmed.', 'taylon-transfer-ultimate'); ?><br>
                <?php _e('A confirmation email with all the details has been sent to your inbox.', 'taylon-transfer-ultimate'); ?>
            </p>
            <div class="ttu-action-buttons">
                <a href="/my-bookings/" class="ttu-button ttu-button-primary"><?php _e('View My Booking', 'taylon-transfer-ultimate'); ?></a>
                <a href="/services/" class="ttu-button ttu-button-secondary"><?php _e('Explore More Services', 'taylon-transfer-ultimate'); ?></a>
            </div>
        </div>
    </section>

    <section class="ttu-additional-info-section ttu-section">
        <div class="ttu-container ttu-grid-2">
            <div class="ttu-info-card">
                <h3><?php _e('What Happens Next?', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('You will receive a confirmation email shortly. Please check your spam folder if you do not see it.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-info-card">
                <h3><?php _e('Need to Make Changes?', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('If you need to modify or cancel your booking, please visit your account page or contact support.', 'taylon-transfer-ultimate'); ?></p>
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

        .ttu-hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/28a745/ffffff?text=Success+Background') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-status-section {
            padding: 60px 0;
        }
        .ttu-status-icon {
            font-size: 6em;
            margin-bottom: 30px;
        }
        .ttu-status-icon-success {
            color: #28a745; /* Bootstrap success color */
        }
        .ttu-status-message {
            font-size: 1.3em;
            margin-bottom: 40px;
            color: #555;
        }

        .ttu-action-buttons .ttu-button {
            display: inline-block;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            margin: 0 10px;
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;
        }
        .ttu-button-primary {
            background-color: #007cba;
            color: #fff;
            border: 2px solid #007cba;
        }
        .ttu-button-primary:hover {
            background-color: #0056b3;
            border-color: #0056b3;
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

        .ttu-additional-info-section .ttu-info-card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
        }
        .ttu-additional-info-section .ttu-info-card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #007cba;
        }
        .ttu-additional-info-section .ttu-info-card p {
            color: #666;
        }
        .ttu-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        @media (max-width: 768px) {
            .ttu-hero-section {
                padding: 80px 0;
            }
            .ttu-hero-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-status-icon {
                font-size: 4em;
            }
            .ttu-status-message {
                font-size: 1.1em;
            }
            .ttu-action-buttons .ttu-button {
                display: block;
                margin: 10px 0;
            }
            .ttu-grid-2 {
                grid-template-columns: 1fr;
            }
            .ttu-additional-info-section .ttu-info-card {
                margin-bottom: 20px;
            }
        }
    </style>
</div>

<?php
get_footer();