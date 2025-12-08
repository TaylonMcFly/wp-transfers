<div class="ttu-container">
    <div class="ttu-booking-widget">
        <?php if (isset($shortcode_atts['show_title']) && $shortcode_atts['show_title']): ?>
        <div class="ttu-widget-header">
            <h2><?php echo esc_html($shortcode_atts['title']); ?></h2>
            <p class="ttu-widget-subtitle"><?php _e('Quick and easy booking process', 'taylon-transfer-ultimate'); ?></p>
        </div>
        <?php endif; ?>
        
        <?php if (isset($shortcode_atts['show_payment_badge']) && $shortcode_atts['show_payment_badge']): ?>
        <div class="ttu-payment-badge">
            <div class="ttu-stripe-badge">
                <span class="ttu-stripe-text"><?php _e('Secured by Stripe', 'taylon-transfer-ultimate'); ?></span>
                <svg width="64" height="24" viewBox="0 0 64 24" class="ttu-stripe-logo">
                    <path d="M10.1,11.2c0.3-0.8,0.8-1.5,1.5-2c0.7-0.5,1.5-0.8,2.3-0.8c0.9,0,1.7,0.3,2.3,0.8c0.6,0.5,1,1.2,1.3,2 c0.3,0.8,0.4,1.6,0.3,2.4c-0.1,0.8-0.3,1.6-0.7,2.3c-0.4,0.7-0.9,1.3-1.5,1.7c-0.6,0.4-1.3,0.7-2.1,0.8c-0.8,0.1-1.6,0-2.3-0.3 c-0.7-0.3-1.3-0.8-1.8-1.4c-0.5-0.6-0.8-1.4-0.9-2.2c-0.1-0.8,0-1.6,0.3-2.3L10.1,11.2z M12.1,14.8c-0.1,0.5,0,1,0.2,1.4 c0.2,0.4,0.5,0.7,0.9,0.9c0.4,0.2,0.8,0.3,1.3,0.3c0.4,0,0.8-0.1,1.1-0.3c0.4-0.2,0.6-0.5,0.8-0.9c0.2-0.4,0.3-0.8,0.2-1.3 c-0.1-0.5-0.3-0.9-0.6-1.2c-0.3-0.3-0.7-0.5-1.2-0.6c-0.5-0.1-0.9,0-1.3,0.2c-0.4,0.2-0.7,0.5-0.9,0.9C12.2,13.9,12.1,14.4,12.1,14.8 L12.1,14.8z" fill="#6772E5"/>
                </svg>
            </div>
        </div>
        <?php endif; ?>
        
        <form id="ttu-book-online" class="ttu-quote-form">
            <div class="ttu-form-group">
                <label for="booking-type-quick" data-i18n="transfer_type"><?php _e('Transfer Type', 'taylon-transfer-ultimate'); ?></label>
                <select id="booking-type-quick" name="booking_type" class="ttu-select" required>
                    <option value="airport" data-i18n="airport_transfer"><?php _e('Airport Transfer', 'taylon-transfer-ultimate'); ?></option>
                    <option value="long-distance" data-i18n="long_distance"><?php _e('Long Distance', 'taylon-transfer-ultimate'); ?></option>
                </select>
            </div>
            
            <div class="ttu-form-row">
                <div class="ttu-form-group">
                    <label for="pickup-location-quick" data-i18n="pickup_location"><?php _e('Pickup Location', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="pickup-location-quick" name="pickup_location" required>
                </div>
                <div class="ttu-form-group">
                    <label for="dropoff-location-quick" data-i18n="dropoff_location"><?php _e('Dropoff Location', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="dropoff-location-quick" name="dropoff_location" required>
                </div>
            </div>
            
            <div class="ttu-form-group">
                <label for="vehicle-type-quick" data-i18n="vehicle_type"><?php _e('Vehicle Type', 'taylon-transfer-ultimate'); ?></label>
                <select id="vehicle-type-quick" name="vehicle_type" class="ttu-select" required>
                    <option value=""><?php _e('Select Vehicle', 'taylon-transfer-ultimate'); ?></option>
                    <?php 
                    $vehicles = get_option('ttu_vehicles', []);
                    foreach ($vehicles as $vehicle): 
                        if (!empty($vehicle['active'])): ?>
                            <option value="<?php echo esc_attr($vehicle['name']); ?>">
                                <?php echo esc_html($vehicle['name']); ?>
                            </option>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="ttu-form-group">
                <button type="submit" class="ttu-btn ttu-btn-primary" data-i18n="book_now">
                    <?php _e('Book Now', 'taylon-transfer-ultimate'); ?>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.ttu-booking-widget {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    padding: 30px;
    transition: all 0.3s ease;
}

.ttu-booking-widget:hover {
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
}

.ttu-widget-header {
    text-align: center;
    margin-bottom: 25px;
}

.ttu-widget-header h2 {
    font-size: 28px;
    color: #2c3e50;
    margin-bottom: 10px;
    font-weight: 700;
}

.ttu-widget-subtitle {
    color: #7f8c8d;
    font-size: 16px;
}

.ttu-btn-primary {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    width: 100%;
    padding: 15px;
    font-size: 18px;
}

.ttu-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
}
</style>