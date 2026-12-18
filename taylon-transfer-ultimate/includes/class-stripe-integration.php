<?php
/**
 * Класс для интеграции с Stripe
 */
class TTU_Stripe_Integration {
    
    public function __construct() {
        add_action('init', [$this, 'init_stripe']);
        add_action('admin_init', [$this, 'register_stripe_settings']);
        add_action('admin_menu', [$this, 'add_stripe_settings_page']);
        add_action('wp_ajax_ttu_stripe_webhook', [$this, 'handle_stripe_webhook']);
        add_action('wp_ajax_nopriv_ttu_stripe_webhook', [$this, 'handle_stripe_webhook']);
    }
    
    /**
     * Инициализация Stripe
     */
    public function init_stripe() {
        // Загружаем Stripe SDK если он доступен
        if (class_exists('Stripe\\Stripe')) {
            \Stripe\Stripe::setApiKey($this->get_stripe_secret_key());
        }
    }
    
    /**
     * Регистрация настроек Stripe
     */
    public function register_stripe_settings() {
        register_setting('ttu_stripe_settings_group', 'ttu_stripe_publishable_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => ''
        ]);
        
        register_setting('ttu_stripe_settings_group', 'ttu_stripe_secret_key', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => ''
        ]);
        
        register_setting('ttu_stripe_settings_group', 'ttu_stripe_webhook_secret', [
            'type' => 'string',
            'sanitize_callback' => 'sanitize_text_field',
            'default' => ''
        ]);
        
        register_setting('ttu_stripe_settings_group', 'ttu_stripe_enabled', [
            'type' => 'boolean',
            'sanitize_callback' => 'rest_sanitize_boolean',
            'default' => false
        ]);
    }
    
    /**
     * Добавление страницы настроек Stripe
     */
    public function add_stripe_settings_page() {
        add_submenu_page(
            'ttu-dashboard',
            __('Stripe Settings', 'taylon-transfer-ultimate'),
            __('Stripe', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-stripe-settings',
            [$this, 'stripe_settings_page']
        );
    }
    
    /**
     * Страница настроек Stripe
     */
    public function stripe_settings_page() {
        if (isset($_POST['ttu_stripe_save'])) {
            if (!wp_verify_nonce($_POST['_wpnonce'], 'ttu_stripe_settings_nonce')) {
                wp_die(__('Security check failed', 'taylon-transfer-ultimate'));
            }
            
            update_option('ttu_stripe_publishable_key', sanitize_text_field($_POST['ttu_stripe_publishable_key']));
            update_option('ttu_stripe_secret_key', sanitize_text_field($_POST['ttu_stripe_secret_key']));
            update_option('ttu_stripe_webhook_secret', sanitize_text_field($_POST['ttu_stripe_webhook_secret']));
            update_option('ttu_stripe_enabled', isset($_POST['ttu_stripe_enabled']));
            
            echo '<div class="notice notice-success is-dismissible"><p>' . __('Stripe settings saved.', 'taylon-transfer-ultimate') . '</p></div>';
        }
        
        $publishable_key = get_option('ttu_stripe_publishable_key', '');
        $secret_key = get_option('ttu_stripe_secret_key', '');
        $webhook_secret = get_option('ttu_stripe_webhook_secret', '');
        $enabled = get_option('ttu_stripe_enabled', false);
        ?>
        <div class="wrap">
            <h1><?php _e('Stripe Settings', 'taylon-transfer-ultimate'); ?></h1>
            <form method="post" action="">
                <?php wp_nonce_field('ttu_stripe_settings_nonce', '_wpnonce'); ?>
                <table class="form-table">
                    <tr>
                        <th scope="row"><?php _e('Enable Stripe', 'taylon-transfer-ultimate'); ?></th>
                        <td>
                            <input type="checkbox" name="ttu_stripe_enabled" id="ttu_stripe_enabled" value="1" <?php checked($enabled); ?> />
                            <label for="ttu_stripe_enabled"><?php _e('Enable Stripe payment gateway', 'taylon-transfer-ultimate'); ?></label>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Stripe Publishable Key', 'taylon-transfer-ultimate'); ?></th>
                        <td>
                            <input type="text" name="ttu_stripe_publishable_key" id="ttu_stripe_publishable_key" value="<?php echo esc_attr($publishable_key); ?>" class="regular-text" />
                            <p class="description"><?php _e('Enter your Stripe publishable key (starts with pk_).', 'taylon-transfer-ultimate'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Stripe Secret Key', 'taylon-transfer-ultimate'); ?></th>
                        <td>
                            <input type="password" name="ttu_stripe_secret_key" id="ttu_stripe_secret_key" value="<?php echo esc_attr($secret_key); ?>" class="regular-text" />
                            <p class="description"><?php _e('Enter your Stripe secret key (starts with sk_).', 'taylon-transfer-ultimate'); ?></p>
                        </td>
                    </tr>
                    <tr>
                        <th scope="row"><?php _e('Webhook Secret', 'taylon-transfer-ultimate'); ?></th>
                        <td>
                            <input type="password" name="ttu_stripe_webhook_secret" id="ttu_stripe_webhook_secret" value="<?php echo esc_attr($webhook_secret); ?>" class="regular-text" />
                            <p class="description"><?php _e('Enter your Stripe webhook signing secret (starts with whsec_).', 'taylon-transfer-ultimate'); ?></p>
                        </td>
                    </tr>
                </table>
                <p class="submit">
                    <input type="submit" name="ttu_stripe_save" class="button-primary" value="<?php _e('Save Settings', 'taylon-transfer-ultimate'); ?>" />
                </p>
            </form>
            
            <h2><?php _e('Webhook Configuration', 'taylon-transfer-ultimate'); ?></h2>
            <p><?php _e('To receive payment notifications, configure your webhook endpoint in the Stripe Dashboard:', 'taylon-transfer-ultimate'); ?></p>
            <p><code><?php echo esc_url(admin_url('admin-ajax.php?action=ttu_stripe_webhook')); ?></code></p>
            <p><?php _e('Events to listen for:', 'taylon-transfer-ultimate'); ?></p>
            <ul>
                <li>checkout.session.completed</li>
                <li>payment_intent.succeeded</li>
                <li>payment_intent.payment_failed</li>
                <li>charge.succeeded</li>
                <li>charge.failed</li>
            </ul>
        </div>
        <?php
    }
    
    /**
     * Получение публичного ключа Stripe
     */
    public function get_stripe_publishable_key() {
        return get_option('ttu_stripe_publishable_key', '');
    }
    
    /**
     * Получение секретного ключа Stripe
     */
    public function get_stripe_secret_key() {
        return get_option('ttu_stripe_secret_key', '');
    }
    
    /**
     * Проверка включена ли оплата через Stripe
     */
    public function is_stripe_enabled() {
        return get_option('ttu_stripe_enabled', false) && !empty($this->get_stripe_publishable_key()) && !empty($this->get_stripe_secret_key());
    }
    
    /**
     * Обработка вебхуков Stripe
     */
    public function handle_stripe_webhook() {
        $payload = @file_get_contents('php://input');
        $sig_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
        $endpoint_secret = get_option('ttu_stripe_webhook_secret');
        
        if (empty($endpoint_secret)) {
            wp_die('Webhook secret not configured', 400);
        }
        
        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
        } catch (\UnexpectedValueException $e) {
            error_log('Invalid payload: ' . $e->getMessage());
            wp_die('Invalid payload', 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            error_log('Invalid signature: ' . $e->getMessage());
            wp_die('Invalid signature', 400);
        }
        
        // Обработка различных событий Stripe
        // Only Checkout has the booking reference and the final charged amount.
        if ($event->type === 'checkout.session.completed') {
            $this->handle_checkout_session_completed($event->data->object);
        }
        http_response_code(200);
        exit;
    }
    
    /**
     * Обработка завершения сессии Checkout
     */
    private function handle_checkout_session_completed($session) {
        $booking_id = $session->metadata->booking_id ?? null;
        
        if (!$booking_id) {
            error_log('Stripe webhook: No booking_id in session metadata');
            return;
        }
        
        global $wpdb;
        $booking_table = $wpdb->prefix . 'ttu_bookings';
        
        $reference = $session->metadata->booking_reference ?? '';
        if (!$reference || $session->payment_status !== 'paid' || $session->currency !== 'eur'
            || !is_int($session->amount_total) || $session->amount_total < 1) {
            return;
        }
        // Compare and set in one query. Only the first matching event can send mail.
        $changed = $wpdb->update($booking_table, [
            'status' => 'confirmed',
            'payment_status' => 'succeeded',
            'payment_id' => $session->payment_intent,
        ], [
            'id' => $booking_id,
            'booking_reference' => $reference,
            'status' => 'pending_payment',
            'payment_method' => 'stripe',
            'payment_currency' => 'eur',
            'payment_amount' => number_format($session->amount_total / 100, 2, '.', ''),
        ]);
        if ($changed === false) wp_die('Retry later', '', ['response' => 503]);
        if ($changed === 1) {
            $booking = $wpdb->get_row($wpdb->prepare("SELECT * FROM $booking_table WHERE id = %d", $booking_id));
            if ($booking) $this->send_booking_confirmation($booking);
        }
    }

    /**
     * Отправка подтверждения бронирования
     */
    private function send_booking_confirmation($booking) {
        $subject = __('Your Booking is Confirmed', 'taylon-transfer-ultimate');
        $message = sprintf(
            __("Dear %s %s,\n\nYour booking (Reference: %s) has been confirmed and payment has been received.\n\nDetails:\n- Pickup: %s\n- Dropoff: %s\n- Date: %s\n- Time: %s\n- Vehicle: %s\n- Total Amount: %s %s\n\nOur team will contact you shortly with final details.\n\nThank you for choosing our service!\n\nBest regards,\nTaylon Transfer Team"),
            $booking->first_name,
            $booking->last_name,
            $booking->booking_reference,
            $booking->pickup_location,
            $booking->dropoff_location,
            $booking->booking_date,
            $booking->booking_time,
            $booking->vehicle_type,
            strtoupper($booking->payment_currency),
            $booking->payment_amount
        );
        
        wp_mail($booking->email, $subject, $message);
        
        // Также отправляем уведомление администратору
        $admin_email = get_option('admin_email');
        $admin_subject = __('New Confirmed Booking', 'taylon-transfer-ultimate');
        $admin_message = sprintf(
            __("A new booking has been confirmed through Stripe.\n\nReference: %s\nCustomer: %s %s\nEmail: %s\nPhone: %s\n\nRoute: %s → %s\nDate: %s, Time: %s\nVehicle: %s\nAmount: %s %s\nPayment ID: %s"),
            $booking->booking_reference,
            $booking->first_name,
            $booking->last_name,
            $booking->email,
            $booking->phone,
            $booking->pickup_location,
            $booking->dropoff_location,
            $booking->booking_date,
            $booking->booking_time,
            $booking->vehicle_type,
            strtoupper($booking->payment_currency),
            $booking->payment_amount,
            $booking->payment_id
        );
        
        wp_mail($admin_email, $admin_subject, $admin_message);
    }
    
    /**
     * Отправка уведомления о неудачной оплате
     */
    private function send_payment_failed_notification($booking) {
        $subject = __('Payment Failed for Your Booking', 'taylon-transfer-ultimate');
        $message = sprintf(
            __("Dear %s %s,\n\nWe regret to inform you that the payment for your booking (Reference: %s) has failed.\n\nPlease contact us to complete your booking.\n\nBest regards,\nTaylon Transfer Team"),
            $booking->first_name,
            $booking->last_name,
            $booking->booking_reference
        );
        
        wp_mail($booking->email, $subject, $message);
    }
}