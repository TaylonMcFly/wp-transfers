<?php
/**
 * Класс для обработки AJAX-запросов
 */
class TTU_Ajax_Handlers {
    public function __construct() {
        // Регистрация обработчиков
        add_action('wp_ajax_ttu_calculate_price', [$this, 'calculate_price']);
        add_action('wp_ajax_nopriv_ttu_calculate_price', [$this, 'calculate_price']);
        add_action('wp_ajax_ttu_submit_booking', [$this, 'submit_booking']);
        add_action('wp_ajax_nopriv_ttu_submit_booking', [$this, 'submit_booking']);
        add_action('wp_ajax_ttu_submit_contact', [$this, 'submit_contact']);
        add_action('wp_ajax_nopriv_ttu_submit_contact', [$this, 'submit_contact']);
        add_action('wp_ajax_ttu_load_booking_form', [$this, 'load_booking_form']);
        add_action('wp_ajax_nopriv_ttu_load_booking_form', [$this, 'load_booking_form']);
    }
    
    /**
     * Обработчик расчета цены
     */
    public function calculate_price() {
        check_ajax_referer( 'ttu_ajax_nonce', 'nonce' );

        $type    = sanitize_text_field( $_POST['booking_type'] ?? 'airport' );
        $pickup  = sanitize_text_field( $_POST['pickup_location'] ?? '' );
        $drop    = sanitize_text_field( $_POST['dropoff_location'] ?? '' );
        $vehicle = sanitize_text_field( $_POST['vehicle_type'] ?? '' );

        if ( empty( $pickup ) || empty( $drop ) || empty( $vehicle ) ) {
            wp_send_json_error( __( 'Please fill in all required fields.', 'taylon-transfer-ultimate' ) );
        }

        // 1️⃣ Кеш цен
        $cache_key = 'ttu_price_' . md5( $type . $vehicle );
        $price     = get_transient( $cache_key );

        if ( false === $price ) {
            $vehicles = get_option( 'ttu_vehicles', [] );
            $selected = null;
            foreach ( $vehicles as $v ) {
                if ( $v['name'] === $vehicle ) {
                    $selected = $v;
                    break;
                }
            }
            if ( ! $selected ) {
                wp_send_json_error( __( 'Invalid vehicle selected.', 'taylon-transfer-ultimate' ) );
            }
            $price = $type === 'airport' ? $selected['short_price'] : $selected['long_price'];
            // Сохраняем в кеш на 5 минут
            set_transient( $cache_key, $price, 5 * MINUTE_IN_SECONDS );
        }

        wp_send_json_success( [ 'price' => '€' . number_format( $price, 2 ) ] );
    }
    
    /**
     * Обработчик отправки бронирования
     */
    public function submit_booking() {
        // Перенаправляем на метод из системы бронирования
        $booking_system = Taylon_Transfer_Ultimate::get_instance('booking_system');
        $booking_system->submit_booking();
    }
    
    /**
     * Обработчик загрузки формы бронирования
     */
    public function load_booking_form() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        // Получаем шорткод формы бронирования и возвращаем его содержимое
        $form_content = do_shortcode('[ttu_booking_form]');
        wp_send_json_success($form_content);
    }
}