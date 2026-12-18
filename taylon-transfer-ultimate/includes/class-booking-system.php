<?php
/**
 * Класс для управления бронированиями
 */
class TTU_Booking_System {
    public function __construct() {
        $this->register_ajax_handlers();
    }
    
    /**
     * Регистрация AJAX-обработчиков
     */
    private function register_ajax_handlers() {
        add_action('wp_ajax_ttu_calculate_price', [$this, 'calculate_price']);
        add_action('wp_ajax_nopriv_ttu_calculate_price', [$this, 'calculate_price']);
        add_action('wp_ajax_ttu_submit_booking', [$this, 'submit_booking']);
        add_action('wp_ajax_nopriv_ttu_submit_booking', [$this, 'submit_booking']);
        add_action('wp_ajax_ttu_submit_contact', [$this, 'submit_contact']);
        add_action('wp_ajax_nopriv_ttu_submit_contact', [$this, 'submit_contact']);
    }
    
    /**
     * Расчет цены для транспорта
     */
    public function calculate_price() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        try {
            $fare = TTU_Fares::selected(get_option('ttu_vehicles', []), wp_unslash($_POST));
        } catch (InvalidArgumentException $error) {
            wp_send_json_error($error->getMessage());
        }
        wp_send_json_success($fare + ['price' => '€' . number_format($fare['total'] / 100, 2)]);
    }

    /**
     * Обработка отправки бронирования
     */
    public function submit_booking() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        foreach ($_POST as $value) {
            if (!is_string($value)) wp_send_json_error('Invalid booking fields.');
        }
        $booking_type = sanitize_text_field($_POST['booking_type'] ?? 'airport');
        $pickup_location = sanitize_text_field($_POST['pickup_location'] ?? '');
        $dropoff_location = sanitize_text_field($_POST['dropoff_location'] ?? '');
        $flight_number = sanitize_text_field($_POST['flight_number'] ?? '');
        $booking_date = sanitize_text_field($_POST['booking_date'] ?? '');
        $booking_time = sanitize_text_field($_POST['booking_time'] ?? '');
        $vehicle_type = sanitize_text_field($_POST['vehicle_type'] ?? '');
        $passengers = intval($_POST['passengers'] ?? 1);
        $luggage = intval($_POST['luggage'] ?? 0);
        $hand_luggage = intval($_POST['hand_luggage'] ?? 0);
        $baby_seats = intval($_POST['baby_seats'] ?? 0);
        // Removed booster seats functionality as requested
        $first_name = sanitize_text_field($_POST['first_name'] ?? '');
        $last_name = sanitize_text_field($_POST['last_name'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $phone = sanitize_text_field($_POST['phone'] ?? '');
        $special_requests = sanitize_textarea_field($_POST['special_requests'] ?? '');
        
        // Валидация
        if (empty($pickup_location) || empty($dropoff_location) || empty($booking_date) || 
            empty($booking_time) || empty($vehicle_type) || empty($first_name) || 
            empty($last_name) || empty($email) || empty($phone)) {
            wp_send_json_error(__('All required fields must be filled', 'taylon-transfer-ultimate'));
        }
        
        if (!is_email($email)) {
            wp_send_json_error(__('Invalid email address', 'taylon-transfer-ultimate'));
        }
        
        $zone = new DateTimeZone('Europe/Berlin');
        $local = "$booking_date $booking_time";
        $pickup = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $local, $zone);
        if (!$pickup || $pickup->format('Y-m-d H:i') !== $local || $pickup <= new DateTimeImmutable('now', $zone)) {
            wp_send_json_error('Choose a future pickup time in Berlin.');
        }
        if (strcasecmp(trim($pickup_location), trim($dropoff_location)) === 0) {
            wp_send_json_error('Pickup and destination must be different.');
        }
        try {
            $fare = TTU_Fares::selected(get_option('ttu_vehicles', []), wp_unslash($_POST));
        } catch (InvalidArgumentException $error) {
            wp_send_json_error($error->getMessage());
        }
        if (isset($_POST['quoted_total']) && (string)$fare['total'] !== $_POST['quoted_total']) {
            wp_send_json_error('Fare changed. Refresh your quote and review the new price.');
        }
        $booking_reference = 'BKG-' . strtoupper(bin2hex(random_bytes(8)));
        $price = number_format($fare['total'] / 100, 2, '.', '');
        $online = (bool)get_option('ttu_stripe_enabled', false);
        $key = get_option('ttu_stripe_secret_key', '');
        if ($online && (!$key || !class_exists('Stripe\\Checkout\\Session'))) {
            wp_send_json_error('Online payment is unavailable. Please try later.');
        }
        global $wpdb;
        $table_name = $wpdb->prefix . 'ttu_bookings';
        
        $result = $wpdb->insert($table_name, [
            'booking_type' => $booking_type,
            'pickup_location' => $pickup_location,
            'dropoff_location' => $dropoff_location,
            'flight_number' => $flight_number,
            'booking_date' => $booking_date,
            'booking_time' => $booking_time,
            'vehicle_type' => $vehicle_type,
            'passengers' => $passengers,
            'luggage' => $luggage,
            'hand_luggage' => $hand_luggage,
            'baby_seats' => $baby_seats,
            'booster_seats' => 0,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'special_requests' => $special_requests,
            'booking_reference' => $booking_reference,
            'status' => $online ? 'pending_payment' : 'pending', // Новый статус для ожидания оплаты
            'payment_amount' => $price,
            'payment_currency' => 'eur',
            'payment_method' => $online ? 'stripe' : 'offline'
        ]);
        if ($result === false) {
            wp_send_json_error('Could not save your request. Please try again.');
        }
        $booking_id = $wpdb->insert_id;
        if ($online) {
            try {
                \Stripe\Stripe::setApiKey($key);
                $session = \Stripe\Checkout\Session::create([
                    'payment_method_types' => ['card'],
                    'line_items' => [[
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => sprintf(
                                    __('Transfer: %s to %s', 'taylon-transfer-ultimate'),
                                    $pickup_location,
                                    $dropoff_location
                                ),
                                'description' => sprintf(
                                    __('Transfer from %s to %s on %s at %s', 'taylon-transfer-ultimate'),
                                    $pickup_location,
                                    $dropoff_location,
                                    $booking_date,
                                    $booking_time
                                ),
                            ],
                            'unit_amount' => $fare['total'], // Stripe использует копейки
                        ],
                        'quantity' => 1,
                    ]],
                    'mode' => 'payment',
                    'success_url' => home_url('/booking-success'),
                    'cancel_url' => home_url('/booking-cancelled'),
                    'customer_email' => $email,
                    'metadata' => [
                        'booking_id' => $booking_id,
                        'booking_reference' => $booking_reference,
                    ],
                ]);

                wp_send_json_success([
                    'checkout_url' => $session->url,
                    'booking_id' => $booking_id,
                    'message' => __('Redirecting to secure payment page...', 'taylon-transfer-ultimate'),
                ]);
            } catch (\Exception $error) {
                $wpdb->update($table_name, ['status' => 'checkout_failed'], ['id' => $booking_id]);
                wp_send_json_error('Checkout is unavailable. No payment was taken.');
            }
        }
        wp_mail($email, 'Transfer request received',
            sprintf("Reference %s\n%s → %s\n%s Berlin time\n%s · EUR %s\nAwait operator confirmation.",
                $booking_reference, $pickup_location, $dropoff_location, $local, $vehicle_type, $price));
        wp_send_json_success(['message' => 'Request received. Await operator confirmation.', 'reference' => $booking_reference]);
    }

    /**
     * Обработка отправки контактной формы
     */
    public function submit_contact() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        $name = sanitize_text_field($_POST['name'] ?? '');
        $email = sanitize_email($_POST['email'] ?? '');
        $phone = sanitize_text_field($_POST['phone'] ?? '');
        $message = sanitize_textarea_field($_POST['message'] ?? '');
        $subject = sanitize_text_field($_POST['subject'] ?? '');
        
        // Валидация
        if (empty($name) || empty($email) || !is_email($email)) {
            wp_send_json_error(__('Please fill in all required fields correctly.', 'taylon-transfer-ultimate'));
        }
        
        global $wpdb;
        $table_name = $wpdb->prefix . 'ttu_contact_submissions';
        
        $result = $wpdb->insert($table_name, [
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'message' => $message,
            'subject' => $subject
        ], [
            '%s', '%s', '%s', '%s', '%s'
        ]);
        
        if ($result !== false) {
            // Отправка email администратору
            $admin_email = get_option('admin_email');
            $admin_subject = __('New Contact Request', 'taylon-transfer-ultimate');
            $admin_body = sprintf(
                __("Name: %s\nEmail: %s\nPhone: %s\nSubject: %s\nMessage: %s",
                'taylon-transfer-ultimate'),
                $name, $email, $phone, $subject, $message
            );
            
            wp_mail($admin_email, $admin_subject, $admin_body);
            
            wp_send_json_success([
                'message' => __('Your message has been sent successfully. We will contact you shortly.', 'taylon-transfer-ultimate')
            ]);
        } else {
            wp_send_json_error(__('Failed to send your message. Please try again.', 'taylon-transfer-ultimate'));
        }
    }
}