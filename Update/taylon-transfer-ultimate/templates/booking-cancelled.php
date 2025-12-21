<?php
/**
 * Шаблон страницы отмены бронирования
 */
get_header();
?>

<div class="ttu-template-wrapper">
    <section class="ttu-hero-section ttu-cancelled-hero">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Booking Cancelled', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Your booking has been cancelled or could not be processed.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-status-section ttu-section ttu-bg-light">
        <div class="ttu-container ttu-text-center">
            <div class="ttu-status-icon ttu-status-icon-cancelled">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <p class="ttu-status-message ttu-error-message">
                <?php _e('We apologize, but there was an issue with your booking or it was intentionally cancelled.', 'taylon-transfer-ultimate'); ?><br>
                <?php _e('If you believe this is an error, please contact our support team.', 'taylon-transfer-ultimate'); ?>
            </p>
            <div class="ttu-action-buttons">
                <a href="/book-online/" class="ttu-button ttu-button-primary"><?php _e('Try Booking Again', 'taylon-transfer-ultimate'); ?></a>
                <a href="/contact-us/" class="ttu-button ttu-button-secondary"><?php _e('Contact Support', 'taylon-transfer-ultimate'); ?></a>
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
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/dc3545/ffffff?text=Cancelled+Background') no-repeat center center;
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
        .ttu-status-icon-cancelled {
            color: #dc3545; /* Bootstrap danger color */
        }
        .ttu-status-message {
            font-size: 1.3em;
            margin-bottom: 40px;
            color: #555;
        }
        .ttu-error-message {
            color: #dc3545;
            font-weight: bold;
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
        }
    </style>
</div>

<?php
get_footer();