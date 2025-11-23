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
            'routes'        => 'Routes'
        );

        foreach ( $sections as $key => $menu_name ) {
            if ( empty( $this->json_data['site'][ $key ] ) ) {
                continue;
            }
            if ( $key === 'routes' ) {
                foreach ( $this->json_data['site']['routes'] as $group => $items ) {
                    $this->create_page_batch( $items, $group );
                }
            } else {
                $this->create_page_batch( $this->json_data['site'][ $key ], $key );
            }
        }
    }

    private function create_page_batch( array $pages, $group_slug ) {
        $parent_id = 0;

        if ( in_array( $group_slug, array( 'within_germany', 'international' ) ) ) {
            $parent_slug = "routes-{$group_slug}";
            $parent_id   = $this->maybe_create_page( array(
                'post_title'   => ucfirst( str_replace( '_', ' ', $group_slug ) ),
                'post_name'    => $parent_slug,
                'post_content' => '',
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ) );
        }

        $chunks = array_chunk( $pages, $this->batch_size );
        foreach ( $chunks as $chunk ) {
            foreach ( $chunk as $p ) {
                $content = $this->get_content_for_page( $p, $group_slug );
                $post_id = $this->maybe_create_page( array(
                    'post_title'   => $p['h1'],
                    'post_name'    => trim( $p['url'], '/' ),
                    'post_content' => $content,
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                    'post_parent'  => $parent_id,
                ) );
                $this->created_pages[ trim( $p['url'], '/' ) ] = $post_id;
            }

            // Логирование для отладки
            error_log( sprintf( 'TTU Importer: Создано %d страниц для группы %s', count( $chunk ), $group_slug ) );
        }
    }

    private function maybe_create_page( $args ) {
        $existing = get_page_by_path( $args['post_name'], OBJECT, 'page' );
        if ( $existing ) {
            return $existing->ID;
        }
        $post_id = wp_insert_post( $args, true );
        if ( is_wp_error( $post_id ) ) {
            error_log( 'TTU Importer Error: ' . $post_id->get_error_message() );
            return 0;
        }
        return $post_id;
    }

    private function get_content_for_page( $page, $group_slug ) {
        $slug = trim( $page['url'], '/' );
        $h1_title = esc_html( $page['h1'] );

        // Определяем тип страницы и генерируем контент
        $content = "<!-- Заголовок H1 -->\n";
        $content .= "<h1 class='ttu-page-title'><center>{$h1_title}</center></h1>\n\n";

        $content .= "<!-- Краткое вступление (редактируемый текст) -->\n";
        $content .= "<div class='ttu-intro-text ttu-animate'>\n";
        $content .= "<p data-i18n='intro_text_{$slug}'>" . __( 'Добро пожаловать на страницу ', 'ttu-site-importer' ) . $h1_title . __( '. Узнайте больше о наших услугах трансфера и наслаждайтесь комфортной поездкой.', 'ttu-site-importer' ) . "</p>\n";
        $content .= "</div>\n\n";

        // Вставляем подходящий шорткод в зависимости от типа страницы
        if (strpos($slug, 'areas-covered') !== false || strpos($slug, 'districts') !== false || strpos($slug, 'berlin') !== false) {
            // Для страниц районов/покрытия - карта маршрутов
            $content .= "<!-- Карта маршрутов -->\n";
            $content .= "[ttu_route_map]\n\n";
        } elseif (strpos($slug, 'book') !== false || strpos($slug, 'transfer') !== false) {
            // Для страниц трансфера - форма бронирования
            $content .= "<!-- Форма бронирования -->\n";
            $content .= "[ttu_book_online]\n\n";
        } elseif (strpos($slug, 'service') !== false) {
            // Для страниц услуг - список услуг
            $content .= "<!-- Список услуг -->\n";
            $content .= "[ttu_service_list]\n\n";
        } else {
            // Для других страниц - форма квота
            $content .= "<!-- Форма расчета цены -->\n";
            $content .= "[ttu_quote_form]\n\n";
        }

        $content .= "<!-- Информационные блоки -->\n";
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

        $content .= "<!-- Отзывы клиентов -->\n";
        $content .= "[ttu_testimonials_block]\n\n";

        $content .= "<!-- Часто задаваемые вопросы -->\n";
        $content .= "[ttu_faq_block]\n\n";

        $content .= "<!-- Автопарк -->\n";
        $content .= "[ttu_vehicles_grid]\n\n";

        $content .= "<!-- Призыв к действию (Book Now) -->\n";
        $content .= "<div class='ttu-cta-section' style='background: #f4f4f4; padding: 40px; text-align: center; margin-top: 20px;'>\n";
        $content .= "  <h2 style='font-size: 24px; margin-bottom: 20px;' data-i18n='cta_section_title'>" . __( 'Готовы забронировать поездку?', 'ttu-site-importer' ) . "</h2>\n";
        $content .= "  <a href='/book-online/' class='ttu-btn-primary' style='display: inline-block; padding: 15px 30px; font-size: 18px; color: #fff; background: #0073aa; text-decoration: none; border-radius: 5px;' data-i18n='cta_button_text'>" . __( 'Забронировать сейчас', 'ttu-site-importer' ) . "</a>\n";
        $content .= "</div>\n";

        return $content;
    }
}
