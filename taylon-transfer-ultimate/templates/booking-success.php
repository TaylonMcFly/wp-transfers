<?php
/**
 * Шаблон страницы успешного бронирования
 */
get_header();
?>

<div class="ttu-container">
    <div class="ttu-booking-success">
        <div class="ttu-success-content">
            <div class="ttu-success-icon">✅</div>
            <h2><?php _e('Booking Confirmed!', 'taylon-transfer-ultimate'); ?></h2>
            <p><?php _e('Your payment has been processed successfully and your booking is confirmed.', 'taylon-transfer-ultimate'); ?></p>
            
            <?php
            $booking_id = intval($_GET['booking_id'] ?? 0);
            $session_id = sanitize_text_field($_GET['session_id'] ?? '');
            
            if ($booking_id) {
                global $wpdb;
                $booking_table = $wpdb->prefix . 'ttu_bookings';
                $booking = $wpdb->get_row($wpdb->prepare("SELECT * FROM $booking_table WHERE id = %d", $booking_id));
                
                if ($booking) {
                    echo '<div class="ttu-booking-details">';
                    echo '<h3>' . __('Booking Details', 'taylon-transfer-ultimate') . '</h3>';
                    echo '<p><strong>' . __('Reference:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->booking_reference) . '</p>';
                    echo '<p><strong>' . __('Pickup:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->pickup_location) . '</p>';
                    echo '<p><strong>' . __('Dropoff:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->dropoff_location) . '</p>';
                    echo '<p><strong>' . __('Date:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->booking_date) . '</p>';
                    echo '<p><strong>' . __('Time:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->booking_time) . '</p>';
                    echo '<p><strong>' . __('Vehicle:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->vehicle_type) . '</p>';
                    echo '<p><strong>' . __('Amount:', 'taylon-transfer-ultimate') . '</strong> ' . strtoupper($booking->payment_currency) . ' ' . number_format($booking->payment_amount, 2) . '</p>';
                    echo '</div>';
                }
            }
            ?>
            
            <div class="ttu-success-actions">
                <a href="<?php echo home_url(); ?>" class="ttu-btn ttu-btn-primary"><?php _e('Return to Home', 'taylon-transfer-ultimate'); ?></a>
                <a href="mailto:<?php echo get_option('admin_email'); ?>" class="ttu-btn ttu-btn-secondary"><?php _e('Contact Support', 'taylon-transfer-ultimate'); ?></a>
            </div>
        </div>
    </div>
</div>

<style>
.ttu-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.ttu-booking-success {
    text-align: center;
    padding: 40px 20px;
}

.ttu-success-content {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    padding: 40px;
    margin: 0 auto;
}

.ttu-success-icon {
    font-size: 60px;
    margin-bottom: 20px;
}

.ttu-success-content h2 {
    font-size: 32px;
    color: #27ae60;
    margin-bottom: 15px;
}

.ttu-success-content p {
    font-size: 18px;
    color: #7f8c8d;
    margin-bottom: 30px;
}

.ttu-booking-details {
    background: #f8f9fa;
    border-radius: 8px;
    padding: 20px;
    margin: 25px 0;
    text-align: left;
}

.ttu-booking-details h3 {
    margin-top: 0;
    margin-bottom: 15px;
    color: #2c3e50;
}

.ttu-booking-details p {
    margin: 8px 0;
    text-align: left;
}

.ttu-success-actions {
    margin-top: 30px;
}

.ttu-btn {
    display: inline-block;
    padding: 12px 25px;
    margin: 0 10px;
    text-decoration: none;
    border-radius: 8px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.ttu-btn-primary {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: white;
    box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
}

.ttu-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
}

.ttu-btn-secondary {
    background: #f8f9fa;
    color: #3498db;
    border: 2px solid #3498db;
}

.ttu-btn-secondary:hover {
    background: #e9ecef;
}
</style>

<?php
get_footer();