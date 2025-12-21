<?php
class TTU_Importer {

    private $json_data;
    private $created_pages = array(); // slug => post_ID
    private $batch_size = 1; // Лимит страниц на одну итерацию

    public function run() {
        $this->load_json();
        $this->create_pages();
        // Дополнительные действия при необходимости
    }

    private function load_json() {
        $json_file = TTU_IMPORTER_PLUGIN_DIR . 'import-data.json';
        if ( ! file_exists( $json_file ) ) {
            wp_die( __( 'Файл import-data.json не найден в папке плагина.', 'ttu-site-importer' ) );
        }
        $content = file_get_contents( $json_file );
        $this->json_data = json_decode( $content, true );

        if ( json_last_error() !== JSON_ERROR_NONE ) {
            wp_die( __( 'Ошибка парсинга JSON-файла: ' . json_last_error_msg(), 'ttu-site-importer' ) );
        }
    }

    private function create_pages() {
        $sections = array(
            'pages_main'    => 'Main',
            'pages_services'=> 'Services',
            'pages_hubs'    => 'Hubs',
            'pages_districts'=> 'Districts',
        );

        // Process main sections
        foreach ( $sections as $key => $menu_name ) {
            if ( empty( $this->json_data['site'][ $key ] ) ) {
                continue;
            }
            $this->create_page_batch( $this->json_data['site'][ $key ], $key, false );
        }
        
        // Process routes - handle both within_germany and international
        if ( ! empty( $this->json_data['site']['routes'] ) ) {
            foreach ( $this->json_data['site']['routes'] as $group => $items ) {
                $this->create_page_batch( $items, 'routes_' . $group, false );
            }
        }
    }
    


    private function create_page_batch( array $pages, $group_slug, $create_parent = false ) {
        $parent_id = 0;

        // Process pages while checking for duplicates
        $processed_slugs = array();
        $chunks = array_chunk( $pages, $this->batch_size );
        
        foreach ( $chunks as $chunk ) {
            foreach ( $chunk as $p ) {
                $clean_slug = trim( $p['url'], '/' );
                
                // Skip if this slug was already processed (duplicate prevention)
                if ( in_array( $clean_slug, $processed_slugs ) ) {
                    error_log( 'TTU Importer: Skipping duplicate page with slug: ' . $clean_slug );
                    continue;
                }
                
                // Add to processed list to prevent duplicates
                $processed_slugs[] = $clean_slug;
                
                $content = $this->get_content_for_page( $p, $group_slug );
                $post_id = $this->maybe_create_page( array(
                    'post_title'   => $p['h1'],
                    'post_name'    => $clean_slug,
                    'post_content' => $content,
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                    'post_parent'  => $parent_id,
                ) );
                
                // Only store in created pages if successfully created
                if ( $post_id && $post_id != 0 ) {
                    $this->created_pages[ $clean_slug ] = $post_id;
                }
            }

            // Log the actual number of pages created (not just attempted)
            error_log( sprintf( 'TTU Importer: Created %d unique pages for group %s', count( array_filter( $chunk, function($item) use ($processed_slugs) { 
                return in_array( trim( $item['url'], '/' ), $processed_slugs ); 
            })), $group_slug ) );
        }
    }

    private function maybe_create_page( $args ) {
        // Check if a page with this slug already exists
        $existing = get_page_by_path( $args['post_name'], OBJECT, 'page' );
        if ( $existing ) {
            // If page already exists, decide whether to update it or return the existing ID
            // For now, we'll just return the existing ID to prevent duplication
            error_log( 'TTU Importer: Page with slug "' . $args['post_name'] . '" already exists. Returning existing ID: ' . $existing->ID );
            return $existing->ID;
        }
        
        // Also check if a page with the same title exists to prevent duplicate content
        $existing_by_title = get_page_by_title( $args['post_title'], OBJECT, 'page' );
        if ( $existing_by_title && $existing_by_title->post_name !== $args['post_name'] ) {
            // A page with the same title but different slug exists
            error_log( 'TTU Importer: Page with title "' . $args['post_title'] . '" already exists with different slug. Returning existing ID: ' . $existing_by_title->ID );
            return $existing_by_title->ID;
        }
        
        $post_id = wp_insert_post( $args, true );
        if ( is_wp_error( $post_id ) ) {
            error_log( 'TTU Importer Error: ' . $post_id->get_error_message() );
            return 0;
        }
        error_log( 'TTU Importer: Successfully created page with ID: ' . $post_id . ' and slug: ' . $args['post_name'] );
        return $post_id;
    }

    private function get_content_for_page( $page, $group_slug ) {
        $slug = trim( $page['url'], '/' );
        $h1_title = esc_html( $page['h1'] );

        $content = '';

        // Add a hero section with the H1 title
        $content .= '<section class="ttu-hero-section">';
        $content .= '    <div class="ttu-container">';
        $content .= '        <h1 class="ttu-page-title">' . $h1_title . '</h1>';
        $content .= '        <p class="ttu-hero-subtitle" data-i18n="hero_subtitle_' . $slug . '">' . __( 'Ваш комфортный трансфер в Берлине и за его пределами.', 'ttu-site-importer' ) . '</p>';
        $content .= '    </div>';
        $content .= '</section>';

        $content .= '<div class="ttu-page-content ttu-container">';

        // Add an introduction section
        $content .= '    <section class="ttu-section ttu-intro-section">';
        $content .= '        <div class="ttu-section-header">';
        $content .= '            <h2>' . __( 'Наши преимущества', 'ttu-site-importer' ) . '</h2>';
        $content .= '        </div>';
        $content .= '        <div class="ttu-grid-2">';
        $content .= '            <div class="ttu-feature-card">';
        $content .= '                <h3>' . __( 'Комфорт и безопасность', 'ttu-site-importer' ) . '</h3>';
        $content .= '                <p data-i18n="feature_comfort_' . $slug . '">' . __( 'Путешествуйте на современных автомобилях с опытными водителями.', 'ttu-site-importer' ) . '</p>';
        $content .= '            </div>';
        $content .= '            <div class="ttu-feature-card">';
        $content .= '                <h3>' . __( 'Фиксированные цены', 'ttu-site-importer' ) . '</h3>';
        $content .= '                <p data-i18n="feature_price_' . $slug . '">' . __( 'Никаких скрытых платежей. Вы знаете стоимость заранее.', 'ttu-site-importer' ) . '</p>';
        $content .= '            </div>';
        $content .= '        </div>';
        $content .= '    </section>';

        // Determine if the page is a transfer-related page
        $is_transfer_page = (strpos($slug, 'transfer') !== false || strpos($slug, 'route') !== false || strpos($slug, 'district') !== false);

        switch ( $group_slug ) {
            case 'pages_main':
                if ($slug === '') { // Home page
                    $content .= '    <section class="ttu-section">';
                    $content .= '        <h2 class="ttu-section-title">' . __( 'Быстрое бронирование', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        [ttu_booking_form]';
                    $content .= '    </section>';
                    $content .= '    <section class="ttu-section ttu-bg-light">';
                    $content .= '        <h2 class="ttu-section-title">' . __( 'Наши автомобили', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        [ttu_vehicles_grid]';
                    $content .= '    </section>';
                    $content .= '    <section class="ttu-section">';
                    $content .= '        <h2 class="ttu-section-title">' . __( 'Отзывы клиентов', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        [ttu_testimonials_block]';
                    $content .= '    </section>';
                    $content .= '    <section class="ttu-section ttu-call-to-action">';
                    $content .= '        <h2>' . __( 'Забронируйте ваш трансфер сейчас!', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        <p data-i18n="cta_text_' . $slug . '">' . __( 'Надежные и комфортные перевозки по лучшим ценам.', 'ttu-site-importer' ) . '</p>';
                    $content .= '        <a href="/booking/" class="ttu-button ttu-button-primary">' . __( 'Забронировать онлайн', 'ttu-site-importer' ) . '</a>';
                    $content .= '    </section>';
                } elseif ($slug === 'services') {
                    $content .= '    <section class="ttu-section">';
                    $content .= '        <h2 class="ttu-section-title">' . __( 'Наши услуги', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        [ttu_service_list]';
                    $content .= '    </section>';
                    $content .= '    <section class="ttu-section ttu-bg-light">';
                    $content .= '        <h2 class="ttu-section-title">' . __( 'Получите мгновенную цитату', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        [ttu_quote_form]';
                    $content .= '    </section>';
                } elseif ($slug === 'faq') {
                    $content .= '    <section class="ttu-section">';
                    $content .= '        <h2 class="ttu-section-title">' . __( 'Часто задаваемые вопросы', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        [ttu_faq_block]';
                    $content .= '    </section>';
                } elseif ($slug === 'contacts') {
                    $content .= '    <section class="ttu-section">';
                    $content .= '        <h2 class="ttu-section-title">' . __( 'Свяжитесь с нами', 'ttu-site-importer' ) . '</h2>';
                    $content .= '        [ttu_contact_form]';
                    $content .= '    </section>';
                } else {
                    $content .= '    <section class="ttu-section">';
                    $content .= '        <p data-i18n="generic_content_' . $slug . '">' . __( 'Это страница ', 'ttu-site-importer' ) . $h1_title . __( '. Здесь будет располагаться уникальный контент для данной страницы.', 'ttu-site-importer' ) . '</p>';
                    $content .= '        [ttu_quote_form]';
                    $content .= '    </section>';
                }
                break;

            case 'pages_services':
            case 'pages_hubs':
            case 'pages_districts':
            case 'routes_within_germany':
            case 'routes_international':
                $content .= '    <section class="ttu-section">';
                $content .= '        <p data-i18n="transfer_page_content_' . $slug . '">' . __( 'Закажите комфортный трансфер ', 'ttu-site-importer' ) . $h1_title . __( ' по фиксированной цене. Надежность и пунктуальность гарантированы.', 'ttu-site-importer' ) . '</p>';
                $content .= '        [ttu_booking_form]';
                $content .= '    </section>';
                $content .= '    <section class="ttu-section ttu-bg-light">';
                $content .= '        <h2 class="ttu-section-title">' . __( 'Наши популярные маршруты', 'ttu-site-importer' ) . '</h2>';
                $content .= '        [ttu_route_map]';
                $content .= '    </section>';
                $content .= '    <section class="ttu-section">';
                $content .= '        <h2 class="ttu-section-title">' . __( 'Выбранные автомобили для этого маршрута', 'ttu-site-importer' ) . '</h2>';
                $content .= '        [ttu_vehicles_grid type="minivan"]'; // Example: filter vehicles by type
                $content .= '    </section>';
                break;

            default:
                $content .= '    <section class="ttu-section">';
                $content .= '        <p data-i18n="default_content_' . $slug . '">' . __( 'Это общая страница ', 'ttu-site-importer' ) . $h1_title . __( '. Здесь будет располагаться уникальный контент для данной страницы.', 'ttu-site-importer' ) . '</p>';
                $content .= '        [ttu_booking_form]';
                $content .= '    </section>';
                break;
        }

        // Show informational blocks only for main pages, not for specific routes
        if (!$is_transfer_page) {
            $content .= "<div class='ttu-info-sections'>\n";
            $content .= "  <div class='ttu-info-block ttu-animate'>\n";
            $content .= "    <h3 data-i18n='benefits_title'>" . __( 'Почему выбирают нас', 'ttu-site-importer' ) . "</h3>\n";
            $content .= "    <ul class='ttu-benefits-list'>\n";
            $content .= "      <li data-i18n='benefit_1'>" . __( 'Прозрачные цены без скрытых платежей', 'ttu-site-importer' ) . "</li>\n";
            $content .= "      <li data-i18n='benefit_2'>" . __( 'Мониторинг рейсов в реальном времени', 'ttu-site-importer' ) . "</li>\n";
            $content .= "      <li data-i18n='benefit_3'>" . __( 'Опытные и профессиональные водители', 'ttu-site-importer' ) . "</li>\n";
            $content .= "    </ul>\n";
            $content .= "  </div>\n";
            $content .= "  <div class='ttu-info-block ttu-animate'>\n";
            $content .= "    <h3 data-i18n='fleet_title'>" . __( 'Наш автопарк', 'ttu-site-importer' ) . "</h3>\n";
            $content .= "    <p class='ttu-fleet-desc' data-i18n='fleet_desc'>" . __( 'Современные минивэны Mercedes-Benz и Volkswagen обеспечивают комфорт и безопасность для групп до 7 человек.', 'ttu-site-importer' ) . "</p>\n";
            $content .= "  </div>\n";
            $content .= "</div>\n\n";

            $content .= "[ttu_testimonials_block]\n\n";
            $content .= "[ttu_faq_block]\n\n";
            $content .= "[ttu_vehicles_grid]\n\n";

            // Show CTA only on main pages
            $content .= "<!-- Призыв к действию (Book Now) -->\n";
            $content .= "<div class='ttu-cta-section' style='background: #f4f4f4; padding: 40px; text-align: center; margin-top: 20px;'>\n";
            $content .= "  <h2 style='font-size: 24px; margin-bottom: 20px;' data-i18n='cta_section_title'>" . __( 'Готовы забронировать поездку?', 'ttu-site-importer' ) . "</h2>\n";
            $content .= "  <a href='/book/' class='ttu-btn-primary' style='display: inline-block; padding: 15px 30px; font-size: 18px; color: #fff; background: #0073aa; text-decoration: none; border-radius: 5px;' data-i18n='cta_button_text'>" . __( 'Забронировать', 'ttu-site-importer' ) . "</a>\n";
            $content .= "</div>\n";
        }

        $content .= '</div>'; // close ttu-page-content

        // Add some basic styling for the demo content
        $content .= '<style>';
        $content .= '.ttu-hero-section { background-color: #f0f0f5; padding: 80px 0; text-align: center; margin-bottom: 40px; }';
        $content .= '.ttu-hero-section .ttu-page-title { font-size: 3.5em; color: #333; margin-bottom: 15px; }';
        $content .= '.ttu-hero-section .ttu-hero-subtitle { font-size: 1.5em; color: #666; max-width: 800px; margin: 0 auto; }';
        $content .= '.ttu-container { max-width: 1200px; margin: 0 auto; padding: 0 15px; }';
        $content .= '.ttu-section { padding: 60px 0; border-bottom: 1px solid #eee; }';
        $content .= '.ttu-section:last-child { border-bottom: none; }';
        $content .= '.ttu-bg-light { background-color: #f9f9f9; }';
        $content .= '.ttu-section-header { text-align: center; margin-bottom: 40px; }';
        $content .= '.ttu-section-title { font-size: 2.5em; color: #333; margin-bottom: 20px; }';
        $content .= '.ttu-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 30px; }';
        $content .= '.ttu-feature-card { background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); text-align: center; }';
        $content .= '.ttu-feature-card h3 { color: #007cba; margin-bottom: 10px; }';
        $content .= '.ttu-call-to-action { text-align: center; background-color: #007cba; color: #fff; padding: 80px 0; }';
        $content .= '.ttu-call-to-action h2 { color: #fff; font-size: 3em; margin-bottom: 20px; }';
        $content .= '.ttu-call-to-action p { font-size: 1.3em; margin-bottom: 30px; }';
        $content .= '.ttu-button { display: inline-block; background-color: #ffc107; color: #333; padding: 15px 30px; text-decoration: none; border-radius: 5px; font-weight: bold; transition: background-color 0.3s ease; }';
        $content .= '.ttu-button:hover { background-color: #e0a800; }';
        $content .= '@media (max-width: 768px) { .ttu-grid-2 { grid-template-columns: 1fr; } .ttu-hero-section, .ttu-section, .ttu-call-to-action { padding: 40px 0; } .ttu-hero-section .ttu-page-title { font-size: 2.5em; } .ttu-section-title { font-size: 2em; } .ttu-call-to-action h2 { font-size: 2.2em; } }';
        $content .= '</style>';

        return $content;
    }
}