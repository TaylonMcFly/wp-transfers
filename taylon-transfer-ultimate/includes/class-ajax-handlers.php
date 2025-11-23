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
        // Stripe webhook handler
        add_action('wp_ajax_nopriv_ttu_stripe_webhook', [$this, 'handle_stripe_webhook']);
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
        check_ajax_referer( 'ttu_ajax_nonce', 'nonce' );

        // ---- 1️⃣ Сбор и сан‑ит всех полей ----
        $data = [
            'booking_type'     => sanitize_text_field( $_POST['booking_type'] ?? 'airport' ),
            'pickup_location'  => sanitize_text_field( $_POST['pickup_location'] ?? '' ),
            'dropoff_location' => sanitize_text_field( $_POST['dropoff_location'] ?? '' ),
            'flight_number'    => sanitize_text_field( $_POST['flight_number'] ?? '' ),
            'booking_date'     => sanitize_text_field( $_POST['booking_date'] ?? '' ),
            'booking_time'     => sanitize_text_field( $_POST['booking_time'] ?? '' ),
            'vehicle_type'     => sanitize_text_field( $_POST['vehicle_type'] ?? '' ),
            'passengers'       => intval( $_POST['passengers'] ?? 1 ),
            'luggage'          => intval( $_POST['luggage'] ?? 0 ),
            'hand_luggage'     => intval( $_POST['hand_luggage'] ?? 0 ),
            'baby_seats'       => intval( $_POST['baby_seats'] ?? 0 ),
            'booster_seats'    => intval( $_POST['booster_seats'] ?? 0 ),
            'first_name'       => sanitize_text_field( $_POST['first_name'] ?? '' ),
            'last_name'        => sanitize_text_field( $_POST['last_name'] ?? '' ),
            'email'            => sanitize_email( $_POST['email'] ?? '' ),
            'phone'            => sanitize_text_field( $_POST['phone'] ?? '' ),
            'special_requests' => sanitize_textarea_field( $_POST['special_requests'] ?? '' ),
        ];

        // ---- 2️⃣ Базовая валидация ----
        $required = [ 'pickup_location', 'dropoff_location', 'booking_date', 'booking_time',
                      'vehicle_type', 'first_name', 'last_name', 'email', 'phone' ];
        foreach ( $required as $field ) {
            if ( empty( $data[ $field ] ) ) {
                wp_send_json_error( __( 'All required fields must be filled', 'taylon-transfer-ultimate' ) );
            }
        }
        if ( ! is_email( $data['email'] ) ) {
            wp_send_json_error( __( 'Invalid email address', 'taylon-transfer-ultimate' ) );
        }

        // ---- 3️⃣ Уникальный референс и статус ожидания оплаты ----
        $data['booking_reference'] = 'BKG-' . strtoupper( substr( md5( uniqid() ), 0, 6 ) );
        $data['status']            = 'pending_payment';
        $data['created_at']        = current_time( 'mysql' );

        // ---- 4️⃣ Вычисляем цену для Stripe ----
        $type    = $data['booking_type'];
        $vehicle = $data['vehicle_type'];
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

        // ---- 5️⃣ Запись в БД ----
        global $wpdb;
        $table = $wpdb->prefix . 'ttu_bookings';

        $inserted = $wpdb->insert(
            $table,
            $data,
            [
                '%s','%s','%s','%s','%s','%s','%s','%d','%d','%d','%d','%d',
                '%s','%s','%s','%s','%s','%s','%s','%s','%s'
            ]
        );

        if ( $inserted === false ) {
            wp_send_json_error( __( 'Failed to create booking', 'taylon-transfer-ultimate' ) );
        }

        $booking_id = $wpdb->insert_id;

        // ---- 6️⃣ Создаём Stripe Checkout Session ----
        \Stripe\Stripe::setApiKey( get_option( 'ttu_stripe_secret_key' ) );
        try {
            $session = \Stripe\Checkout\Session::create([
                'payment_method_types' => ['card'],
                'line_items' => [[
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => sprintf(
                                __( 'Transfer: %s to %s', 'taylon-transfer-ultimate' ),
                                $data['pickup_location'],
                                $data['dropoff_location']
                            ),
                            'metadata' => [
                                'booking_id' => $booking_id,
                            ],
                        ],
                        'unit_amount' => $price * 100,
                    ],
                    'quantity' => 1,
                ]],
                'mode' => 'payment',
                'success_url' => home_url( '/booking-success?booking_id=' . $booking_id . '&session_id={CHECKOUT_SESSION_ID}' ),
                'cancel_url'  => home_url( '/booking-failed?booking_id=' . $booking_id ),
                'metadata' => [
                    'booking_id' => $booking_id,
                ],
                'customer_email' => $data['email'],
            ]);

            wp_send_json_success([
                'checkout_url' => $session->url,
                'booking_id'   => $booking_id,
                'message'      => __( 'Redirecting to payment...', 'taylon-transfer-ultimate' ),
            ]);
        } catch ( \Exception $e ) {
            // Откатываем запись при ошибке Stripe
            $wpdb->delete( $table, ['id' => $booking_id] );
            wp_send_json_error( __( 'Payment service unavailable. Please try again later.', 'taylon-transfer-ultimate' ) );
        }
    }

    /**
     * Обработчик вебхуков Stripe
     */
    public function handle_stripe_webhook() {
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $endpoint_secret = get_option('ttu_stripe_webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sig_header,
                $endpoint_secret
            );
        } catch(\UnexpectedValueException $e) {
            wp_die('Invalid payload', 400);
        } catch(\Stripe\Exception\SignatureVerificationException $e) {
            wp_die('Invalid signature', 400);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
                $this->handle_checkout_completed($event->data->object);
                break;
            case 'payment_intent.succeeded':
                $this->handle_payment_succeeded($event->data->object);
                break;
            case 'payment_intent.payment_failed':
                $this->handle_payment_failed($event->data->object);
                break;
            // Добавь другие события по необходимости
        }

        http_response_code(200);
        exit;
    }

    /**
     * Обработка успешного платежа
     */
    private function handle_payment_succeeded($payment_intent) {
        $booking_id = $payment_intent->metadata->booking_id ?? null;
        if (!$booking_id) {
            error_log('Stripe webhook: No booking_id in metadata');
            return;
        }
        global $wpdb;
        $table = $wpdb->prefix . 'ttu_bookings';
        $wpdb->update(
            $table,
            [
                'status' => 'confirmed',
                'payment_id' => $payment_intent->id,
                'payment_amount' => $payment_intent->amount / 100,
                'payment_currency' => $payment_intent->currency
            ],
            ['id' => $booking_id],
            ['%s', '%s', '%f', '%s'],
            ['%d']
        );
        $booking = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table WHERE id = %d", $booking_id));
        if ($booking) {
            $this->send_booking_confirmation_email($booking);
        }
        error_log("Stripe payment succeeded for booking #$booking_id");
    }
    // Добавь аналогичные методы для других событий
}