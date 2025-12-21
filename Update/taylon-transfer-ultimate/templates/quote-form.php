<?php
/**
 * Standalone Quote Form Template.
 * Includes HTML, CSS, and vanilla JavaScript for functionality.
 */
?>

<div class="ttu-template-wrapper">
    <section class="ttu-hero-quote-section">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php _e('Get an Instant Quote', 'taylon-transfer-ultimate'); ?></h1>
            <p class="ttu-hero-subtitle"><?php _e('Receive a precise price estimate for your transfer in seconds.', 'taylon-transfer-ultimate'); ?></p>
        </div>
    </section>

    <section class="ttu-quote-form-section ttu-section ttu-bg-light">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2><?php _e('Your Quick Quote Awaits', 'taylon-transfer-ultimate'); ?></h2>
                <p><?php _e('Provide your trip details to see the cost of your transfer.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-form-container">
                [ttu_quote_form]
            </div>
        </div>
    </section>

    <section class="ttu-benefits-section ttu-section">
        <div class="ttu-container ttu-grid-2">
            <div class="ttu-benefit-card">
                <h3><?php _e('Transparent Pricing', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('No surprises, just clear and honest pricing for all our services.', 'taylon-transfer-ultimate'); ?></p>
            </div>
            <div class="ttu-benefit-card">
                <h3><?php _e('Easy to Use', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Our form is designed for simplicity, making your quote process effortless.', 'taylon-transfer-ultimate'); ?></p>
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

        .ttu-hero-quote-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://via.placeholder.com/1920x600/007cba/ffffff?text=Quote+Background') no-repeat center center;
            background-size: cover;
            color: #fff;
            text-align: center;
            padding: 120px 0;
        }
        .ttu-hero-quote-section .ttu-page-title {
            font-size: 4em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
        }
        .ttu-hero-quote-section .ttu-hero-subtitle {
            font-size: 1.8em;
            max-width: 900px;
            margin: 0 auto;
        }

        .ttu-quote-form-section .ttu-section-header {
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

        .ttu-benefit-card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .ttu-benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        .ttu-benefit-card h3 {
            font-size: 1.5em;
            margin-bottom: 10px;
            color: #007cba;
        }
        .ttu-benefit-card p {
            color: #666;
        }
        .ttu-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        @media (max-width: 768px) {
            .ttu-hero-quote-section {
                padding: 80px 0;
            }
            .ttu-hero-quote-section .ttu-page-title {
                font-size: 2.8em;
            }
            .ttu-hero-quote-section .ttu-hero-subtitle {
                font-size: 1.2em;
            }
            .ttu-section {
                padding: 40px 0;
            }
            .ttu-quote-form-section .ttu-section-header h2 {
                font-size: 2em;
            }
            .ttu-form-container {
                padding: 20px;
            }
            .ttu-grid-2 {
                grid-template-columns: 1fr;
            }
            .ttu-benefit-card {
                margin-bottom: 20px;
            }
        }
    </style>
</div>
