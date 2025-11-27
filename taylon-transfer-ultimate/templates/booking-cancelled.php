<?php
/**
 * Шаблон страницы отмены бронирования
 */
get_header();
?>

<div class="ttu-container">
    <div class="ttu-booking-cancelled">
        <div class="ttu-cancelled-content">
            <div class="ttu-cancelled-icon">❌</div>
            <h2><?php _e('Booking Cancelled', 'taylon-transfer-ultimate'); ?></h2>
            <p><?php _e('Your payment was cancelled. You can try booking again or contact us for assistance.', 'taylon-transfer-ultimate'); ?></p>
            
            <?php
            $booking_id = intval($_GET['booking_id'] ?? 0);
            
            if ($booking_id) {
                global $wpdb;
                $booking_table = $wpdb->prefix . 'ttu_bookings';
                $booking = $wpdb->get_row($wpdb->prepare("SELECT * FROM $booking_table WHERE id = %d", $booking_id));
                
                if ($booking) {
                    // Update booking status to cancelled
                    $wpdb->update(
                        $booking_table,
                        ['status' => 'cancelled'],
                        ['id' => $booking_id],
                        ['%s'],
                        ['%d']
                    );
                    
                    echo '<div class=\"ttu-booking-details\">';
                    echo '<h3>' . __('Booking Details', 'taylon-transfer-ultimate') . '</h3>';
                    echo '<p><strong>' . __('Reference:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->booking_reference) . '</p>';
                    echo '<p><strong>' . __('Pickup:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->pickup_location) . '</p>';
                    echo '<p><strong>' . __('Dropoff:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->dropoff_location) . '</p>';
                    echo '<p><strong>' . __('Date:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->booking_date) . '</p>';
                    echo '<p><strong>' . __('Time:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->booking_time) . '</p>';
                    echo '<p><strong>' . __('Vehicle:', 'taylon-transfer-ultimate') . '</strong> ' . esc_html($booking->vehicle_type) . '</p>';
                    echo '</div>';
                }
            }
            ?>
            
            <div class="ttu-cancelled-actions">
                <a href="<?php echo home_url('/'); ?>" class="ttu-btn ttu-btn-primary"><?php _e('Book Again', 'taylon-transfer-ultimate'); ?></a>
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

.ttu-booking-cancelled {
    text-align: center;
    padding: 40px 20px;
}

.ttu-cancelled-content {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    padding: 40px;
    margin: 0 auto;
}

.ttu-cancelled-icon {
    font-size: 60px;
    margin-bottom: 20px;
}

.ttu-cancelled-content h2 {
    font-size: 32px;
    color: #e74c3c;
    margin-bottom: 15px;
}

.ttu-cancelled-content p {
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

.ttu-cancelled-actions {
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
    background: linear-gradient(135deg, #e74c3c, #c0392b);
    color: white;
    box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
}

.ttu-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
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