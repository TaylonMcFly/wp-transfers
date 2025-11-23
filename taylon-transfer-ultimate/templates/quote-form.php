<div class="ttu-container">
    <div class="ttu-booking-widget">
        <div class="ttu-widget-header">
            <h2><?php _e('Book Your Transfer', 'taylon-transfer-ultimate'); ?></h2>
            <p class="ttu-widget-subtitle"><?php _e('Choose your transfer type and get instant pricing', 'taylon-transfer-ultimate'); ?></p>
        </div>
        
        <form id="ttu-booking-quote" class="ttu-quote-form">
            <div class="ttu-form-group">
                <label for="booking-type" data-i18n="transfer_type"><?php _e('Transfer Type', 'taylon-transfer-ultimate'); ?></label>
                <select id="booking-type" name="booking_type" class="ttu-select" required>
                    <option value="airport" data-i18n="airport_transfer"><?php _e('Airport Transfer', 'taylon-transfer-ultimate'); ?></option>
                    <option value="long-distance" data-i18n="long_distance"><?php _e('Long Distance', 'taylon-transfer-ultimate'); ?></option>
                </select>
            </div>
            
            <div class="ttu-form-row">
                <div class="ttu-form-group">
                    <label for="pickup-location" data-i18n="pickup_location"><?php _e('Pickup Location', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="pickup-location" name="pickup_location" required>
                </div>
                <div class="ttu-form-group">
                    <label for="dropoff-location" data-i18n="dropoff_location"><?php _e('Dropoff Location', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="dropoff-location" name="dropoff_location" required>
                </div>
            </div>
            
            <div class="ttu-form-group">
                <label for="vehicle-type" data-i18n="vehicle_type"><?php _e('Vehicle Type', 'taylon-transfer-ultimate'); ?></label>
                <select id="vehicle-type" name="vehicle_type" class="ttu-select" required>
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
                <button type="submit" class="ttu-btn ttu-btn-primary" data-i18n="get_quote">
                    <?php _e('Calculate Price', 'taylon-transfer-ultimate'); ?>
                </button>
            </div>
            
            <div id="quote-result" class="ttu-quote-result" style="display: none;">
                <div class="ttu-quote-details">
                    <div class="ttu-quote-item">
                        <span class="ttu-quote-label"><?php _e('From:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-from" class="ttu-quote-value"></span>
                    </div>
                    <div class="ttu-quote-item">
                        <span class="ttu-quote-label"><?php _e('To:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-to" class="ttu-quote-value"></span>
                    </div>
                    <div class="ttu-quote-item">
                        <span class="ttu-quote-label"><?php _e('Vehicle:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-vehicle" class="ttu-quote-value"></span>
                    </div>
                    <div class="ttu-quote-item ttu-price-container">
                        <span class="ttu-quote-label"><?php _e('Total:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-amount" class="ttu-quote-price"></span>
                    </div>
                </div>
                <div class="ttu-quote-actions">
                    <a href="<?php echo esc_url(home_url('/book')); ?>" class="ttu-btn ttu-btn-secondary" data-i18n="book_now">
                        <?php _e('Book Now', 'taylon-transfer-ultimate'); ?>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
