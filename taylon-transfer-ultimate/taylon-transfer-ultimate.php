<?php
/**
 * Plugin Name: T Transfer 
 * Description: Улучшенная система бронирования трансферов для Берлина с поддержкой 5 языков и интеграцией с системой локализации темы
 * Version: 1.0.0
 * Author: Taylon McFly
 * Author URI: https://github.com/TaylonMcFly
 * Text Domain: taylon-transfer-ultimate
 */
// Autoload Composer dependencies
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}
// Защита от прямого доступа
defined('ABSPATH') || exit;

// Определение констант
define('TTU_VERSION', '1.0.0');
define('TTU_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TTU_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Класс-загрузчик плагина
 */
class Taylon_Transfer_Ultimate {
    public static function init() {
        register_activation_hook(__FILE__, [__CLASS__, 'activate']);
        register_deactivation_hook(__FILE__, [__CLASS__, 'deactivate']);
        
        add_action('init', [__CLASS__, 'register_post_types']);
        add_action('admin_init', [__CLASS__, 'register_settings']);
        add_action('admin_menu', [__CLASS__, 'admin_menu']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_frontend_scripts']);
        add_action('admin_enqueue_scripts', [__CLASS__, 'enqueue_admin_scripts']);
        
        // Регистрация шорткодов
        add_shortcode('ttu_booking_form', [__CLASS__, 'booking_form_shortcode']);
        add_shortcode('ttu_quote_form', [__CLASS__, 'quote_form_shortcode']);
        add_shortcode('ttu_vehicles_grid', [__CLASS__, 'vehicles_grid_shortcode']);
        add_shortcode('ttu_contact_form', [__CLASS__, 'contact_form_shortcode']);
        add_shortcode('ttu_book_online', [__CLASS__, 'book_online_shortcode']);
        add_shortcode('ttu_service_list', [__CLASS__, 'service_list_shortcode']);
        add_shortcode('ttu_route_map', [__CLASS__, 'route_map_shortcode']);
        
        // Загрузка классов
        self::load_classes();
        
        // Добавляем обработку страниц бронирования
        add_action('template_redirect', [__CLASS__, 'handle_booking_pages']);
    }
    
    public static function activate() {
        global $wpdb;
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        $charset_collate = $wpdb->get_charset_collate();
        
        // Таблицы для бронирований
        $booking_table = $wpdb->prefix . 'ttu_bookings';
        $sql_booking = "CREATE TABLE $booking_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            booking_type varchar(20) NOT NULL,
            pickup_location text NOT NULL,
            dropoff_location text NOT NULL,
            flight_number varchar(50),
            booking_date varchar(20),
            booking_time varchar(20),
            vehicle_type varchar(50) NOT NULL,
            passengers tinyint(3) NOT NULL,
            luggage tinyint(3) NOT NULL,
            hand_luggage tinyint(3) NOT NULL,
            baby_seats tinyint(3) NOT NULL,
            booster_seats tinyint(3) NOT NULL,
            first_name varchar(50) NOT NULL,
            last_name varchar(50) NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(20) NOT NULL,
            special_requests text,
            booking_reference varchar(20) NOT NULL,
            status varchar(20) DEFAULT 'pending',
            payment_id varchar(100),
            payment_status varchar(20) DEFAULT 'pending',
            payment_amount decimal(10,2),
            payment_currency varchar(10) DEFAULT 'eur',
            payment_method varchar(20),
            assigned_vehicle_id int(11),
            trip_id int(11),
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        
        // Таблицы для контактов
        $contact_table = $wpdb->prefix . 'ttu_contact_submissions';
        $sql_contact = "CREATE TABLE $contact_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            name varchar(100) NOT NULL,
            email varchar(100) NOT NULL,
            phone varchar(20),
            message text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        
        dbDelta($sql_booking);
        dbDelta($sql_contact);
        
        // Устанавливаем демо-транспорты при активации
        if (!get_option('ttu_vehicles')) {
            $default_vehicles = [
                [
                    'name' => 'Mercedes-Benz V-Class',
                    'short_price' => 35.00,
                    'long_price' => 65.00,
                    'passengers' => 7,
                    'luggage' => 4,
                    'hand_luggage' => 4,
                    'baby_seats' => 2,
                    'booster_seats' => 2,
                    'image' => TTU_PLUGIN_URL . 'assets/images/v-class.jpg',
                    'active' => true
                ],
                [
                    'name' => 'Mercedes Vito',
                    'short_price' => 28.00,
                    'long_price' => 50.00,
                    'passengers' => 6,
                    'luggage' => 3,
                    'hand_luggage' => 3,
                    'baby_seats' => 2,
                    'booster_seats' => 2,
                    'image' => TTU_PLUGIN_URL . 'assets/images/vito.jpg',
                    'active' => true
                ],
                [
                    'name' => 'Volkswagen Multivan T7',
                    'short_price' => 28.00,
                    'long_price' => 50.00,
                    'passengers' => 6,
                    'luggage' => 3,
                    'hand_luggage' => 3,
                    'baby_seats' => 2,
                    'booster_seats' => 2,
                    'image' => TTU_PLUGIN_URL . 'assets/images/multivan.jpg',
                    'active' => true
                ],
                [
                    'name' => 'Mercedes EQV',
                    'short_price' => 40.00,
                    'long_price' => 75.00,
                    'passengers' => 6,
                    'luggage' => 3,
                    'hand_luggage' => 3,
                    'baby_seats' => 2,
                    'booster_seats' => 2,
                    'image' => TTU_PLUGIN_URL . 'assets/images/eqv.jpg',
                    'active' => true
                ]
            ];
            update_option('ttu_vehicles', $default_vehicles);
        }
        
        flush_rewrite_rules();
    }
    
    public static function deactivate() {
        flush_rewrite_rules();
    }
    
    public static function register_post_types() {
        // Здесь можно добавить регистрацию кастомных типов постов при необходимости
    }
    
    public static function register_settings() {
        register_setting('ttu_settings_group', 'ttu_google_api_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => ''
        ]);
        
        register_setting('ttu_settings_group', 'ttu_vehicles', [
            'type' => 'array',
            'sanitize_callback' => [self::get_instance('vehicle_manager'), 'sanitize_vehicles'],
            'default' => []
        ]);
    }
    
    public static function admin_menu() {
        add_menu_page(
            __('Taylon Transfer Ultimate', 'taylon-transfer-ultimate'),
            __('Taylon Booking', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-dashboard',
            [__CLASS__, 'dashboard_page'],
            'dashicons-car',
            60
        );
        
        add_submenu_page(
            'ttu-dashboard',
            __('Books', 'taylon-transfer-ultimate'),
            __('Books', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-books',
            [__CLASS__, 'books_page']
        );
        
        add_submenu_page(
            'ttu-dashboard',
            __('Messages', 'taylon-transfer-ultimate'),
            __('Messages', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-messages',
            [__CLASS__, 'messages_page']
        );
        
        add_submenu_page(
            'ttu-dashboard',
            __('Vehicles', 'taylon-transfer-ultimate'),
            __('Vehicles', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-vehicles',
            [__CLASS__, 'vehicles_page']
        );
        
        add_submenu_page(
            'ttu-dashboard',
            __('Settings', 'taylon-transfer-ultimate'),
            __('Settings', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-settings',
            [__CLASS__, 'settings_page']
        );
    }
    
    public static function dashboard_page() {
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Taylon Transfer Ultimate Dashboard', 'taylon-transfer-ultimate') . '</h1>';
        echo '<p>' . esc_html__('Welcome to the enhanced transfer booking system. Use the menu on the left to manage vehicles, bookings, messages, and settings.', 'taylon-transfer-ultimate') . '</p>';
        echo '<p><strong>' . esc_html__('Version:', 'taylon-transfer-ultimate') . '</strong> ' . TTU_VERSION . '</p>';
        echo '</div>';
    }
    
    public static function books_page() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ttu_bookings';
        $bookings = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
        
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Bookings', 'taylon-transfer-ultimate') . '</h1>';
        
        if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
            echo '<div class="notice notice-success is-dismissible">';
            echo '<p>' . esc_html__('Booking deleted successfully.', 'taylon-transfer-ultimate') . '</p>';
            echo '</div>';
        }
        
        if (empty($bookings)) {
            echo '<div class="notice notice-info">';
            echo '<p>' . esc_html__('No bookings found.', 'taylon-transfer-ultimate') . '</p>';
            echo '</div>';
        } else {
            echo '<table class="wp-list-table widefat fixed striped">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>' . esc_html__('ID', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Name', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Email', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Pickup', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Dropoff', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Vehicle', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Date', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Status', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Actions', 'taylon-transfer-ultimate') . '</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            
            foreach ($bookings as $booking) {
                $name = $booking->first_name . ' ' . $booking->last_name;
                $date = date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($booking->created_at));
                
                echo '<tr>';
                echo '<td>' . esc_html($booking->id) . '</td>';
                echo '<td>' . esc_html($name) . '</td>';
                echo '<td>' . esc_html($booking->email) . '</td>';
                echo '<td>' . esc_html($booking->pickup_location) . '</td>';
                echo '<td>' . esc_html($booking->dropoff_location) . '</td>';
                echo '<td>' . esc_html($booking->vehicle_type) . '</td>';
                echo '<td>' . esc_html($date) . '</td>';
                echo '<td><span class="booking-status status-' . esc_attr($booking->status) . '">' . esc_html(ucfirst($booking->status)) . '</span></td>';
                echo '<td><a href="' . wp_nonce_url(admin_url('admin.php?page=ttu-books&action=delete&id=' . $booking->id), 'delete_booking', '_wpnonce') . '" class="button button-link-delete" onclick="return confirm(\'' . esc_js(__('Are you sure you want to delete this booking?', 'taylon-transfer-ultimate')) . '\');">' . esc_html__('Delete', 'taylon-transfer-ultimate') . '</a></td>';
                echo '</tr>';
            }
            
            echo '</tbody>';
            echo '</table>';
        }
        
        echo '</div>';
        
        if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_booking')) {
            $id = intval($_GET['id']);
            $wpdb->delete($table_name, ['id' => $id]);
            wp_redirect(admin_url('admin.php?page=ttu-books&deleted=1'));
            exit;
        }
    }
    
    public static function messages_page() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ttu_contact_submissions';
        $submissions = $wpdb->get_results("SELECT * FROM $table_name ORDER BY created_at DESC");
        
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Messages', 'taylon-transfer-ultimate') . '</h1>';
        
        if (isset($_GET['deleted']) && $_GET['deleted'] == '1') {
            echo '<div class="notice notice-success is-dismissible">';
            echo '<p>' . esc_html__('Message deleted successfully.', 'taylon-transfer-ultimate') . '</p>';
            echo '</div>';
        }
        
        if (empty($submissions)) {
            echo '<div class="notice notice-info">';
            echo '<p>' . esc_html__('No messages found.', 'taylon-transfer-ultimate') . '</p>';
            echo '</div>';
        } else {
            echo '<table class="wp-list-table widefat fixed striped">';
            echo '<thead>';
            echo '<tr>';
            echo '<th>' . esc_html__('ID', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Name', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Email', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Phone', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Message', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Date', 'taylon-transfer-ultimate') . '</th>';
            echo '<th>' . esc_html__('Actions', 'taylon-transfer-ultimate') . '</th>';
            echo '</tr>';
            echo '</thead>';
            echo '<tbody>';
            
            foreach ($submissions as $submission) {
                $date = date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($submission->created_at));
                
                echo '<tr>';
                echo '<td>' . esc_html($submission->id) . '</td>';
                echo '<td>' . esc_html($submission->name) . '</td>';
                echo '<td>' . esc_html($submission->email) . '</td>';
                echo '<td>' . esc_html($submission->phone) . '</td>';
                echo '<td>' . wp_trim_words(esc_html($submission->message), 10) . '</td>';
                echo '<td>' . esc_html($date) . '</td>';
                echo '<td><a href="' . wp_nonce_url(admin_url('admin.php?page=ttu-messages&action=delete&id=' . $submission->id), 'delete_message', '_wpnonce') . '" class="button button-link-delete" onclick="return confirm(\'' . esc_js(__('Are you sure you want to delete this message?', 'taylon-transfer-ultimate')) . '\');">' . esc_html__('Delete', 'taylon-transfer-ultimate') . '</a></td>';
                echo '</tr>';
            }
            
            echo '</tbody>';
            echo '</table>';
        }
        
        echo '</div>';
        
        if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id']) && wp_verify_nonce($_GET['_wpnonce'], 'delete_message')) {
            $id = intval($_GET['id']);
            $wpdb->delete($table_name, ['id' => $id]);
            wp_redirect(admin_url('admin.php?page=ttu-messages&deleted=1'));
            exit;
        }
    }
    
    public static function vehicles_page() {
        include_once TTU_PLUGIN_DIR . 'admin/vehicles.php';
    }
    
    public static function settings_page() {
        include_once TTU_PLUGIN_DIR . 'admin/settings.php';
    }
    
    public static function booking_form_shortcode($atts) {
        $atts = shortcode_atts([
            'show_title' => 'true',
            'title' => __('Book Your Transfer', 'taylon-transfer-ultimate')
        ], $atts, 'ttu_booking_form');
        
        $atts['show_title'] = filter_var($atts['show_title'], FILTER_VALIDATE_BOOLEAN);
        
        // Make attributes available to the template
        $shortcode_atts = $atts;
        ob_start();
        include TTU_PLUGIN_DIR . 'templates/booking-form.php';
        return ob_get_clean();
    }
    
    public static function quote_form_shortcode($atts) {
        $atts = shortcode_atts([
            'show_title' => 'true',
            'title' => __('Get a Quote', 'taylon-transfer-ultimate'),
            'type' => 'standard'
        ], $atts, 'ttu_quote_form');
        
        $atts['show_title'] = filter_var($atts['show_title'], FILTER_VALIDATE_BOOLEAN);
        $atts['type'] = sanitize_text_field($atts['type']);
        
        // Make attributes available to the template
        $shortcode_atts = $atts;
        ob_start();
        include TTU_PLUGIN_DIR . 'templates/quote-form.php';
        return ob_get_clean();
    }
    
    public static function vehicles_grid_shortcode($atts) {
        $atts = shortcode_atts([
            'columns' => 3,
            'show_filter' => 'true',
            'limit' => -1
        ], $atts, 'ttu_vehicles_grid');
        
        $atts['columns'] = absint($atts['columns']);
        $atts['show_filter'] = filter_var($atts['show_filter'], FILTER_VALIDATE_BOOLEAN);
        $atts['limit'] = intval($atts['limit']);
        
        // Make attributes available to the template
        $shortcode_atts = $atts;
        ob_start();
        include TTU_PLUGIN_DIR . 'templates/vehicles-grid.php';
        return ob_get_clean();
    }
    
    public static function contact_form_shortcode($atts) {
        $atts = shortcode_atts([
            'show_title' => 'true',
            'title' => __('Contact Us', 'taylon-transfer-ultimate'),
            'show_subject' => 'true'
        ], $atts, 'ttu_contact_form');
        
        $atts['show_title'] = filter_var($atts['show_title'], FILTER_VALIDATE_BOOLEAN);
        $atts['show_subject'] = filter_var($atts['show_subject'], FILTER_VALIDATE_BOOLEAN);
        
        // Make attributes available to the template
        $shortcode_atts = $atts;
        ob_start();
        include TTU_PLUGIN_DIR . 'templates/contact-form.php';
        return ob_get_clean();
    }
    
    public static function book_online_shortcode($atts) {
        $atts = shortcode_atts([
            'show_title' => 'true',
            'title' => __('Book Online Now', 'taylon-transfer-ultimate'),
            'show_payment_badge' => 'true'
        ], $atts, 'ttu_book_online');
        
        $atts['show_title'] = filter_var($atts['show_title'], FILTER_VALIDATE_BOOLEAN);
        $atts['show_payment_badge'] = filter_var($atts['show_payment_badge'], FILTER_VALIDATE_BOOLEAN);
        
        // Make attributes available to the template
        $shortcode_atts = $atts;
        ob_start();
        include TTU_PLUGIN_DIR . 'templates/book-online.php';
        return ob_get_clean();
    }
    
    public static function service_list_shortcode($atts) {
        $atts = shortcode_atts([
            'columns' => 2,
            'show_icons' => 'true'
        ], $atts, 'ttu_service_list');
        
        $atts['columns'] = absint($atts['columns']);
        $atts['show_icons'] = filter_var($atts['show_icons'], FILTER_VALIDATE_BOOLEAN);
        
        // Make attributes available to the template
        $shortcode_atts = $atts;
        ob_start();
        include TTU_PLUGIN_DIR . 'templates/service-list.php';
        return ob_get_clean();
    }
    
    public static function route_map_shortcode($atts) {
        $atts = shortcode_atts([
            'height' => '400px',
            'zoom' => 12,
            'show_directions' => 'true'
        ], $atts, 'ttu_route_map');
        
        $atts['height'] = sanitize_text_field($atts['height']);
        $atts['zoom'] = absint($atts['zoom']);
        $atts['show_directions'] = filter_var($atts['show_directions'], FILTER_VALIDATE_BOOLEAN);
        
        // Make attributes available to the template
        $shortcode_atts = $atts;
        ob_start();
        include TTU_PLUGIN_DIR . 'templates/route-map.php';
        return ob_get_clean();
    }
    
    public static function enqueue_frontend_scripts() {
        if (!self::has_plugin_shortcode() && !is_singular()) {
            return;
        }
        // Используем правильные имена файлов
        wp_enqueue_style('ttu-main-styles', TTU_PLUGIN_URL . 'assets/css/frontend.css', [], TTU_VERSION);
        
        $api_key = get_option('ttu_google_api_key', '');
        if (!empty($api_key)) {
            wp_enqueue_script(
                'ttu-google-maps',
                "https://maps.googleapis.com/maps/api/js?key=" . $api_key . "&libraries=places",
                [],
                null,
                true
            );
            // Добавляем скрипт инициализации
            wp_add_inline_script('ttu-google-maps', '
                document.addEventListener("DOMContentLoaded", function() {
                    if (typeof google !== "undefined" && google.maps) {
                        document.dispatchEvent(new Event("google-maps-loaded"));
                    }
                });
            ');
        }
        
        // Используем правильные имена файлов
        wp_enqueue_script(
            'ttu-main-scripts',
            TTU_PLUGIN_URL . 'assets/js/frontend.js',
            ['jquery'],
            TTU_VERSION,
            true
        );
        
        // Локализуем данные для JavaScript
        $booking_nonce = wp_create_nonce('ttu_ajax_nonce');
        wp_localize_script('ttu-main-scripts', 'ttuData', [
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => $booking_nonce
        ]);
    }
    
    public static function enqueue_admin_scripts($hook) {
        if (isset($_GET['page']) && strpos($_GET['page'], 'ttu-') === 0) {
            wp_enqueue_style('ttu-admin-styles', TTU_PLUGIN_URL . 'assets/css/admin.css', [], TTU_VERSION);
            
            wp_enqueue_script(
                'ttu-admin-scripts',
                TTU_PLUGIN_URL . 'assets/js/admin.js',
                ['jquery'],
                TTU_VERSION,
                true
            );
            
            $booking_nonce = wp_create_nonce('ttu_ajax_nonce');
            wp_localize_script('ttu-admin-scripts', 'ttuAdminData', [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce' => $booking_nonce,
                'i18n' => [
                    'confirm_delete' => __('Are you sure you want to delete this item?', 'taylon-transfer-ultimate')
                ]
            ]);
        }
    }
    
    public static function has_plugin_shortcode() {
        $post = get_post();
        if (!$post || empty($post->post_content)) {
            return false;
    }
    
    public static function has_shortcode_on_page($shortcodes) {
        $post = get_post();
        
        if (!$post || empty($post->post_content)) {
            return false;
        }
        
        foreach ($shortcodes as $shortcode) {
            if (has_shortcode($post->post_content, $shortcode)) {
                return true;
            }
        }
        
        return false;
    }
        }
        
        $shortcodes = [
            'ttu_booking_form',
            'ttu_quote_form',
            'ttu_vehicles_grid',
            'ttu_contact_form',
            'ttu_route_map'
        ];
        
        foreach ($shortcodes as $shortcode) {
            if (has_shortcode($post->post_content, $shortcode)) {
                return true;
            }
        }
        
        return false;
    }
    
    public static function has_shortcode_on_page($shortcodes) {
        $post = get_post();
        
        if (!$post || empty($post->post_content)) {
            return false;
        }
        
        foreach ($shortcodes as $shortcode) {
            if (has_shortcode($post->post_content, $shortcode)) {
                return true;
            }
        }
        
        return false;
    }
    }
    
    private static function load_classes() {
        require_once TTU_PLUGIN_DIR . 'includes/class-vehicle-manager.php';
        require_once TTU_PLUGIN_DIR . 'includes/class-booking-system.php';
        require_once TTU_PLUGIN_DIR . 'includes/class-ajax-handlers.php';
        require_once TTU_PLUGIN_DIR . 'includes/class-stripe-integration.php';
        require_once TTU_PLUGIN_DIR . 'includes/class-fleet-management.php';
        
        self::get_instance('vehicle_manager');
        self::get_instance('booking_system');
        self::get_instance('ajax_handlers');
        self::get_instance('stripe_integration');
        self::get_instance('fleet_management');
    }
    
    /**
     * Обработка страниц бронирования
     */
    public static function handle_booking_pages() {
        $current_url = $_SERVER['REQUEST_URI'] ?? '';
        
        // Обработка страницы бронирования
        if (strpos($current_url, '/book') !== false || strpos($current_url, 'book') !== false) {
            if (file_exists(TTU_PLUGIN_DIR . 'templates/booking-page.php')) {
                include TTU_PLUGIN_DIR . 'templates/booking-page.php';
                exit;
            }
        }
        
        // Обработка страницы успешного бронирования
        if (strpos($current_url, '/booking-success') !== false || strpos($current_url, 'booking-success') !== false) {
            if (file_exists(TTU_PLUGIN_DIR . 'templates/booking-success.php')) {
                include TTU_PLUGIN_DIR . 'templates/booking-success.php';
                exit;
            }
        }
        
        // Обработка страницы отмены бронирования
        if (strpos($current_url, '/booking-cancelled') !== false || strpos($current_url, 'booking-cancelled') !== false) {
            if (file_exists(TTU_PLUGIN_DIR . 'templates/booking-cancelled.php')) {
                include TTU_PLUGIN_DIR . 'templates/booking-cancelled.php';
                exit;
            }
        }
    }
    
    public static function get_instance($class) {
        static $instances = [];
        
        if (!isset($instances[$class])) {
            $class_name = 'TTU_' . ucwords(str_replace('-', '_', $class));
            $instances[$class] = new $class_name();
        }
        
        return $instances[$class];
    }
}

// Инициализация плагина
Taylon_Transfer_Ultimate::init();