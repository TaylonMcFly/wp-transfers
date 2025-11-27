<div class="ttu-container">
    <div class="ttu-booking-widget">
        <div class="ttu-widget-header">
            <h2><?php _e('Book Online Now', 'taylon-transfer-ultimate'); ?></h2>
            <p class="ttu-widget-subtitle"><?php _e('Quick and easy booking process', 'taylon-transfer-ultimate'); ?></p>
        </div>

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

            <div id="ttu-additional-details-quick" style="display: none;">
                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="booking_date_quick" data-i18n="booking_date"><?php _e('Date', 'taylon-transfer-ultimate'); ?></label>
                        <input type="date" id="booking_date_quick" name="booking_date" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="booking_time_quick" data-i18n="booking_time"><?php _e('Time', 'taylon-transfer-ultimate'); ?></label>
                        <input type="time" id="booking_time_quick" name="booking_time" required>
                    </div>
                </div>
                <div class="ttu-form-group">
                    <label for="flight_number_quick" data-i18n="flight_number"><?php _e('Flight Number (Optional)', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="flight_number_quick" name="flight_number" placeholder="<?php _e('e.g. LH123', 'taylon-transfer-ultimate'); ?>">
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="passengers_quick" data-i18n="passengers"><?php _e('Number of Passengers', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="passengers_quick" name="passengers" min="1" max="8" value="1" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="luggage_quick" data-i18n="luggage"><?php _e('Number of Luggage', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="luggage_quick" name="luggage" min="0" max="10" value="0">
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="baby_seats_quick" data-i18n="baby_seats"><?php _e('Baby Seats', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="baby_seats_quick" name="baby_seats" min="0" max="4" value="0">
                    </div>
                    <div class="ttu-form-group">
                        <label for="booster_seats_quick" data-i18n="booster_seats"><?php _e('Booster Seats', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="booster_seats_quick" name="booster_seats" min="0" max="4" value="0">
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="first_name_quick" data-i18n="first_name"><?php _e('First Name', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="first_name_quick" name="first_name" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="last_name_quick" data-i18n="last_name"><?php _e('Last Name', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="last_name_quick" name="last_name" required>
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="email_quick" data-i18n="email"><?php _e('Email', 'taylon-transfer-ultimate'); ?></label>
                        <input type="email" id="email_quick" name="email" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="phone_quick" data-i18n="phone"><?php _e('Phone', 'taylon-transfer-ultimate'); ?></label>
                        <input type="tel" id="phone_quick" name="phone" required>
                    </div>
                </div>

                <div class="ttu-form-group">
                    <label for="special_requests_quick" data-i18n="special_requests"><?php _e('Special Requests (Optional)', 'taylon-transfer-ultimate'); ?></label>
                    <textarea id="special_requests_quick" name="special_requests" placeholder="<?php _e('Any special requests or additional information', 'taylon-transfer-ultimate'); ?>" rows="3"></textarea>
                </div>

                <div class="ttu-form-group">
                    <button type="submit" class="ttu-btn ttu-btn-primary" data-i18n="book_now">
                        <?php _e('Book & Proceed to Payment', 'taylon-transfer-ultimate'); ?>
                    </button>
                </div>

                <div class="ttu-payment-info">
                    <p class="ttu-payment-methods">
                        <strong><?php _e('Secure Payment Methods:', 'taylon-transfer-ultimate'); ?></strong>
                        <span class="ttu-payment-icons">
                            <i class="ttu-payment-icon">💳</i>
                            <i class="ttu-payment-icon">🔒</i>
                        </span>
                    </p>
                </div>
            </div>

            <div id="quote-result-quick" class="ttu-quote-result" style="display: none;">
                <div class="ttu-quote-details">
                    <div class="ttu-quote-item">
                        <span class="ttu-quote-label"><?php _e('From:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-from-quick" class="ttu-quote-value"></span>
                    </div>
                    <div class="ttu-quote-item">
                        <span class="ttu-quote-label"><?php _e('To:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-to-quick" class="ttu-quote-value"></span>
                    </div>
                    <div class="ttu-quote-item">
                        <span class="ttu-quote-label"><?php _e('Vehicle:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-vehicle-quick" class="ttu-quote-value"></span>
                    </div>
                    <div class="ttu-quote-item ttu-price-container">
                        <span class="ttu-quote-label"><?php _e('Total:', 'taylon-transfer-ultimate'); ?></span>
                        <span id="quote-amount-quick" class="ttu-quote-price"></span>
                    </div>
                </div>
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

.ttu-payment-info {
    text-align: center;
    margin-top: 15px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.ttu-payment-methods {
    margin: 0;
    font-size: 14px;
    color: #6c757d;
}

.ttu-payment-icons {
    margin-left: 8px;
}

.ttu-payment-icon {
    margin: 0 3px;
    font-size: 16px;
}

/* Дополнительные стили для новых полей */
.ttu-form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.ttu-form-group {
    flex: 1;
    margin-bottom: 20px;
}

.ttu-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 15px;
}

.ttu-form-group input,
.ttu-form-group select,
.ttu-form-group textarea {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 16px;
    transition: all 0.3s ease;
    background: #f8f9fa;
}

.ttu-form-group input:focus,
.ttu-form-group select:focus,
.ttu-form-group textarea:focus {
    border-color: #3498db;
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

.ttu-form-group textarea {
    resize: vertical;
    min-height: 80px;
}

@media (max-width: 768px) {
    .ttu-form-row {
        flex-direction: column;
        gap: 15px;
    }

    .ttu-booking-widget {
        padding: 20px;
    }
}
</style>