<?php
// Этот файл не вызывается напрямую, он служит шаблоном для генерации контента в class-ttu-importer.php
// Ниже идет HTML + CSS, который будет вставлен в post_content

/*
 * --- HTML СТРУКТУРА СТРАНИЦЫ ---
 * (Этот код будет сгенерирован в class-ttu-importer.php)
 */

?>
<!-- 
    ВАЖНО: Этот HTML будет сгенерирован плагином. 
    Ниже приведен пример структуры с встроенными стилями для демонстрации.
    В production рекомендуется подключать стили через wp_enqueue_style.
-->

<div class="ttu-page-wrapper">
    <!-- 1. Заголовок H1 -->
    <header class="ttu-page-header">
        <h1 class="ttu-page-title"><?php echo esc_html( $page['h1'] ); ?></h1>
    </header>
<?php
// templates/route-page-template.php
// Этот файл будет использоваться плагином ttu-site-importer для генерации контента страниц
?>
<div class="ttu-page-wrapper">
    <!-- 1. Заголовок H1 -->
    <header class="ttu-page-header">
        <div class="ttu-container">
            <h1 class="ttu-page-title"><?php echo esc_html($page['h1']); ?></h1>
        </div>
    </header>

    <!-- 2. Краткое вступление -->
    <section class="ttu-section ttu-intro">
        <div class="ttu-container">
            <div class="ttu-intro-text">
                <p data-i18n="intro_text_<?php echo esc_attr($slug); ?>">
                    <?php echo esc_html(__('Welcome to the page ', 'ttu-site-importer') . $page['h1'] . __(" page. Here you'll find all the necessary information about transfers for this route.", 'ttu-site-importer')); ?>
                </p>
            </div>
        </div>
    </section>

    <!-- 3. Форма калькулятора -->
    <section class="ttu-section ttu-quote-form-section">
        <div class="ttu-container">
            <div class="ttu-card">
                <div class="ttu-section-header">
                    <!-- Здесь SVG значок калькулятора -->
                    <h2 data-i18n="quick_quote_title"><?php _e('Quick Price Estimate', 'ttu-site-importer'); ?></h2>
                    <p data-i18n="quick_quote_subtitle"><?php _e('Get an instant quote for your transfer.', 'ttu-site-importer'); ?></p>
                </div>
                <?php echo do_shortcode('[ttu_quote_form]'); ?>
            </div>
        </div>
    </section>

    <!-- 4. Информационные блоки -->
    <section class="ttu-section ttu-info-sections">
        <div class="ttu-container">
            <div class="ttu-info-grid">
                <div class="ttu-info-card">
                    <div class="ttu-icon-placeholder">
                        <!-- Здесь SVG значок преимуществ -->
                    </div>
                    <h3 data-i18n="benefits_title"><?php _e('Why Choose Our Service', 'ttu-site-importer'); ?></h3>
                    <ul>
                        <li data-i18n="benefit_1"><?php _e('Fixed price with no hidden fees', 'ttu-site-importer'); ?></li>
                        <li data-i18n="benefit_2"><?php _e('Free flight monitoring', 'ttu-site-importer'); ?></li>
                        <li data-i18n="benefit_3"><?php _e('Professional drivers', 'ttu-site-importer'); ?></li>
                        <li data-i18n="benefit_4"><?php _e('24/7 customer support', 'ttu-site-importer'); ?></li>
                    </ul>
                </div>
                <div class="ttu-info-card">
                    <div class="ttu-icon-placeholder">
                        <!-- Здесь SVG значок автомобилей -->
                    </div>
                    <h3 data-i18n="fleet_title"><?php _e('Our Vehicle Fleet', 'ttu-site-importer'); ?></h3>
                    <p data-i18n="fleet_desc"><?php _e('We use modern minivans from Mercedes-Benz and Volkswagen, ensuring comfort and safety for all passengers.', 'ttu-site-importer'); ?></p>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Сетка автомобилей -->
    <section class="ttu-section ttu-vehicles-section">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2 class="ttu-section-title" data-i18n="vehicles_title"><?php _e('Our Vehicles', 'ttu-site-importer'); ?></h2>
            </div>
            <?php echo do_shortcode('[ttu_vehicles_grid]'); ?>
        </div>
    </section>

    <!-- 6. Преимущества нашего сервиса -->
    <section class="ttu-section ttu-features-section">
        <div class="ttu-container">
            <div class="ttu-features-grid">
                <div class="ttu-feature-item">
                    <div class="ttu-feature-icon">
                        <!-- Здесь SVG значок часов -->
                    </div>
                    <div class="ttu-feature-content">
                        <h3 data-i18n="feature_24h_title"><?php _e('24/7 Service', 'ttu-site-importer'); ?></h3>
                        <p data-i18n="feature_24h_desc"><?php _e('Our economical minivan service is available 24 hours a day, 365 days a year.', 'ttu-site-importer'); ?></p>
                    </div>
                </div>
                <div class="ttu-feature-item">
                    <div class="ttu-feature-icon">
                        <!-- Здесь SVG значок самолета -->
                    </div>
                    <div class="ttu-feature-content">
                        <h3 data-i18n="feature_flight_monitoring_title"><?php _e('Flight Monitoring', 'ttu-site-importer'); ?></h3>
                        <p data-i18n="feature_flight_monitoring_desc"><?php _e('We monitor your flight status to ensure timely pickup even if your flight is delayed.', 'ttu-site-importer'); ?></p>
                    </div>
                </div>
                <div class="ttu-feature-item">
                    <div class="ttu-feature-icon">
                        <!-- Здесь SVG значок замка -->
                    </div>
                    <div class="ttu-feature-content">
                        <h3 data-i18n="feature_licensed_title"><?php _e('Licensed Operator', 'ttu-site-importer'); ?></h3>
                        <p data-i18n="feature_licensed_desc"><?php _e('We are a fully licensed German operator for transportation services in Berlin.', 'ttu-site-importer'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Отзывы -->
    <section class="ttu-section ttu-testimonials-section">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2 class="ttu-section-title" data-i18n="testimonials_title"><?php _e('Customer Reviews', 'ttu-site-importer'); ?></h2>
            </div>
            <?php echo do_shortcode('[ttu_testimonials_block]'); ?>
        </div>
    </section>

    <!-- 8. FAQ -->
    <section class="ttu-section ttu-faq-section">
        <div class="ttu-container">
            <div class="ttu-section-header">
                <h2 class="ttu-section-title" data-i18n="faq_title"><?php _e('Frequently Asked Questions', 'ttu-site-importer'); ?></h2>
            </div>
            <?php echo do_shortcode('[ttu_faq_block]'); ?>
        </div>
    </section>

    <!-- 9. Призыв к действию -->
    <section class="ttu-section ttu-cta-section">
        <div class="ttu-container">
            <div class="ttu-cta-content">
                <h2 data-i18n="cta_title"><?php _e('Ready to Book?', 'ttu-site-importer'); ?></h2>
                <p data-i18n="cta_subtitle"><?php _e('Complete your booking online in just a few minutes.', 'ttu-site-importer'); ?></p>
                <a href="/book-online/" class="ttu-button ttu-button-primary" data-i18n="cta_button_text"><?php _e('Book Now', 'ttu-site-importer'); ?></a>
            </div>
        </div>
    </section>
</div>

<!-- Подключение CSS и JS -->
<link rel="stylesheet" href="<?php echo TTU_IMPORTER_PLUGIN_URL; ?>templates/route-page-template.css">
<script src="<?php echo TTU_IMPORTER_PLUGIN_URL; ?>templates/route-page-template.js"></script>
