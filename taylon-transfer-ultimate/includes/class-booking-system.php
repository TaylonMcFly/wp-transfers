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

        $booking_type = sanitize_text_field($_POST['booking_type'] ?? 'airport');
        $pickup_location = sanitize_text_field($_POST['pickup_location'] ?? '');
        $dropoff_location = sanitize_text_field($_POST['dropoff_location'] ?? '');
        $vehicle_type = sanitize_text_field($_POST['vehicle_type'] ?? '');

        if (empty($pickup_location) || empty($dropoff_location) || empty($vehicle_type)) {
            wp_send_json_error(__('Please fill in all required fields.', 'taylon-transfer-ultimate'));
        }

        $vehicles = get_option('ttu_vehicles', []);
        $selected_vehicle = null;

        foreach ($vehicles as $vehicle) {
            if ($vehicle['name'] === $vehicle_type) {
                $selected_vehicle = $vehicle;
                break;
            }
        }

        if (!$selected_vehicle) {
            wp_send_json_error(__('Invalid vehicle type selected.', 'taylon-transfer-ultimate'));
        }

        $price = $booking_type === 'airport' ? $selected_vehicle['short_price'] : $selected_vehicle['long_price'];

        wp_send_json_success([
            'price' => '$' . number_format($price, 2)
        ]);
    }

    /**
     * Обработка отправки бронирования
     */
    public function submit_booking() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');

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
        $booster_seats = intval($_POST['booster_seats'] ?? 0);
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

        // Проверяем вместимость транспорта
        $total_passengers = $passengers + $baby_seats + $booster_seats;
        if ($total_passengers > $selected_vehicle['passengers']) {
            wp_send_json_error(sprintf(
                __('The selected vehicle can accommodate only %d passengers in total. Please adjust the number of passengers and child seats.', 'taylon-transfer-ultimate'),
                $selected_vehicle['passengers']
            ));
        }

        // Проверяем вместимость багажа
        if ($luggage > $selected_vehicle['luggage']) {
            wp_send_json_error(sprintf(
                __('The selected vehicle can carry only %d luggage pieces. Please adjust the number of luggage.', 'taylon-transfer-ultimate'),
                $selected_vehicle['luggage']
            ));
        }

        // Проверяем вместимость ручной клади
        if ($hand_luggage > $selected_vehicle['hand_luggage']) {
            wp_send_json_error(sprintf(
                __('The selected vehicle can carry only %d hand luggage pieces. Please adjust the number of hand luggage.', 'taylon-transfer-ultimate'),
                $selected_vehicle['hand_luggage']
            ));
        }

        // Проверяем количество детских сидений
        if ($baby_seats > $selected_vehicle['baby_seats']) {
            wp_send_json_error(sprintf(
                __('The selected vehicle can provide only %d baby seats. Please adjust the number of baby seats.', 'taylon-transfer-ultimate'),
                $selected_vehicle['baby_seats']
            ));
        }

        if ($booster_seats > $selected_vehicle['booster_seats']) {
            wp_send_json_error(sprintf(
                __('The selected vehicle can provide only %d booster seats. Please adjust the number of booster seats.', 'taylon-transfer-ultimate'),
                $selected_vehicle['booster_seats']
            ));
        }

        // Генерируем уникальный номер бронирования
        $booking_reference = 'BKG-' . strtoupper(substr(md5(uniqid()), 0, 6));

        // Получаем цену для бронирования
        $vehicles = get_option('ttu_vehicles', []);
        $selected_vehicle = null;
        foreach ($vehicles as $vehicle) {
            if ($vehicle['name'] === $vehicle_type) {
                $selected_vehicle = $vehicle;
                break;
            }
        }

        if (!$selected_vehicle) {
            wp_send_json_error(__('Invalid vehicle type selected.', 'taylon-transfer-ultimate'));
        }

        $price = $booking_type === 'airport' ? $selected_vehicle['short_price'] : $selected_vehicle['long_price'];

        // Сохраняем в базу данных со статусом ожидания оплаты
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
            'booster_seats' => $booster_seats,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'email' => $email,
            'phone' => $phone,
            'special_requests' => $special_requests,
            'booking_reference' => $booking_reference,
            'status' => 'pending_payment', // Новый статус для ожидания оплаты
            'payment_amount' => $price,
            'payment_currency' => 'eur',
            'payment_method' => 'stripe'
        ], [
            '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%d', '%d', '%d',
            '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%f', '%s', '%s'
        ]);

        if ($result !== false) {
            $booking_id = $wpdb->insert_id;

            // Проверяем, включена ли оплата через Stripe
            $stripe_enabled = get_option('ttu_stripe_enabled', false);
            $stripe_publishable_key = get_option('ttu_stripe_publishable_key', '');
            $stripe_secret_key = get_option('ttu_stripe_secret_key', '');

            if ($stripe_enabled && !empty($stripe_publishable_key) && !empty($stripe_secret_key)) {
                // Инициализируем Stripe и создаем сессию оплаты
                if (class_exists('Stripe\\Stripe')) {
                    \Stripe\Stripe::setApiKey($stripe_secret_key);

                    try {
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
                                    'unit_amount' => $price * 100, // Stripe использует копейки
                                ],
                                'quantity' => 1,
                            ]],
                            'mode' => 'payment',
                            'success_url' => home_url('/booking-success?booking_id=' . $booking_id . '&session_id={CHECKOUT_SESSION_ID}'),
                            'cancel_url' => home_url('/booking-cancelled?booking_id=' . $booking_id),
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
                    } catch (\Exception $e) {
                        // Если ошибка Stripe, удаляем запись бронирования и возвращаем ошибку
                        $wpdb->delete($table_name, ['id' => $booking_id]);
                        wp_send_json_error(__('Payment processing error: ', 'taylon-transfer-ultimate') . $e->getMessage());
                    }
                } else {
                    // Stripe SDK не установлен, просто подтверждаем бронирование
                    $client_subject = __('Your booking has been confirmed', 'taylon-transfer-ultimate');
                    $client_body = sprintf(
                        __("Dear %s %s,\n\nYour booking with reference %s has been confirmed.\n\nPickup from: %s\nDropoff at: %s\nDate: %s\nTime: %s\nVehicle: %s\n\nWe will contact you shortly to confirm details.\n\nBest regards,\nTaylon Transfer Team",
                        'taylon-transfer-ultimate'),
                        $first_name, $last_name, $booking_reference, $pickup_location, $dropoff_location,
                        $booking_date, $booking_time, $vehicle_type
                    );

                    wp_mail($email, $client_subject, $client_body);

                    wp_send_json_success([
                        'message' => __('Your booking has been submitted successfully. We will contact you shortly.', 'taylon-transfer-ultimate'),
                        'reference' => $booking_reference
                    ]);
                }
            } else {
                // Stripe не включен, просто подтверждаем бронирование
                $client_subject = __('Your booking has been confirmed', 'taylon-transfer-ultimate');
                $client_body = sprintf(
                    __("Dear %s %s,\n\nYour booking with reference %s has been confirmed.\n\nPickup from: %s\nDropoff at: %s\nDate: %s\nTime: %s\nVehicle: %s\n\nWe will contact you shortly to confirm details.\n\nBest regards,\nTaylon Transfer Team",
                    'taylon-transfer-ultimate'),
                    $first_name, $last_name, $booking_reference, $pickup_location, $dropoff_location,
                    $booking_date, $booking_time, $vehicle_type
                );

                wp_mail($email, $client_subject, $client_body);

                wp_send_json_success([
                    'message' => __('Your booking has been submitted successfully. We will contact you shortly.', 'taylon-transfer-ultimate'),
                    'reference' => $booking_reference
                ]);
            }
        } else {
            wp_send_json_error(__('Failed to process your booking. Please try again.', 'taylon-transfer-ultimate'));
        }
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