<div class="ttu-container">
    <div class="ttu-booking-widget">
        <div class="ttu-widget-header">
            <h2><?php _e('Book Your Transfer', 'taylon-transfer-ultimate'); ?></h2>
            <p class="ttu-widget-subtitle"><?php _e('Choose your transfer type and get instant pricing', 'taylon-transfer-ultimate'); ?></p>
        </div>

        <form id="ttu-booking-quote" class="ttu-quote-form">
            <div class="ttu-form-group">
                <label for="booking-type" data-i18n="transfer_type"><?php _e('Transfer Type', 'taylon-transfer-ultimate'); ?></label>
                <div class="ttu-select-wrapper">
                    <select id="booking-type" name="booking_type" class="ttu-select" required>
                        <option value="airport" data-i18n="airport_transfer"><?php _e('Airport Transfer', 'taylon-transfer-ultimate'); ?></option>
                        <option value="long-distance" data-i18n="long_distance"><?php _e('Long Distance', 'taylon-transfer-ultimate'); ?></option>
                    </select>
                    <div class="ttu-select-arrow">▼</div>
                </div>
            </div>

            <div class="ttu-form-row">
                <div class="ttu-form-group">
                    <label for="pickup-location" data-i18n="pickup_location"><?php _e('Pickup Location', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="pickup-location" name="pickup_location" placeholder="<?php _e('Enter pickup location', 'taylon-transfer-ultimate'); ?>" required>
                    <div class="ttu-input-icon">📍</div>
                </div>
                <div class="ttu-form-group">
                    <label for="dropoff-location" data-i18n="dropoff_location"><?php _e('Dropoff Location', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="dropoff-location" name="dropoff_location" placeholder="<?php _e('Enter drop-off location', 'taylon-transfer-ultimate'); ?>" required>
                    <div class="ttu-input-icon">🏁</div>
                </div>
            </div>

            <div class="ttu-form-group">
                <label for="vehicle-type" data-i18n="vehicle_type"><?php _e('Vehicle Type', 'taylon-transfer-ultimate'); ?></label>
                <div class="ttu-select-wrapper">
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
                    <div class="ttu-select-arrow">▼</div>
                </div>
            </div>

            <div id="ttu-additional-details" class="ttu-additional-details" style="display: none;">
                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="booking_date" data-i18n="booking_date"><?php _e('Date', 'taylon-transfer-ultimate'); ?></label>
                        <input type="date" id="booking_date" name="booking_date" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="booking_time" data-i18n="booking_time"><?php _e('Time', 'taylon-transfer-ultimate'); ?></label>
                        <input type="time" id="booking_time" name="booking_time" required>
                    </div>
                </div>
                <div class="ttu-form-group">
                    <label for="flight_number" data-i18n="flight_number"><?php _e('Flight Number (Optional)', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="flight_number" name="flight_number" placeholder="<?php _e('e.g. LH123', 'taylon-transfer-ultimate'); ?>">
                </div>
                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="first_name" data-i18n="first_name"><?php _e('First Name', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="last_name" data-i18n="last_name"><?php _e('Last Name', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>
                </div>
                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="email" data-i18n="email"><?php _e('Email', 'taylon-transfer-ultimate'); ?></label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="phone" data-i18n="phone"><?php _e('Phone', 'taylon-transfer-ultimate'); ?></label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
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
                
                <!-- Trigger for new booking modal -->
                <div class="ttu-booking-modal-trigger" style="margin-top: 20px; text-align: center;">
                    <p><?php _e('Or use our enhanced booking system:', 'taylon-transfer-ultimate'); ?></p>
                    <button type="button" class="ttu-btn ttu-btn-secondary book-btn" data-i18n="book_now">
                        <?php _e('Open New Booking Modal', 'taylon-transfer-ultimate'); ?>
                    </button>
                </div>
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
            </div>
        </form>
    </div>
</div>

<style>
.ttu-booking-widget {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
    padding: 35px;
    transition: all 0.3s ease;
    max-width: 800px;
    margin: 0 auto;
}

.ttu-booking-widget:hover {
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
}

.ttu-widget-header {
    text-align: center;
    margin-bottom: 30px;
}

.ttu-widget-header h2 {
    font-size: 32px;
    color: #2c3e50;
    margin-bottom: 10px;
    font-weight: 700;
}

.ttu-widget-subtitle {
    color: #7f8c8d;
    font-size: 16px;
}

.ttu-form-group {
    position: relative;
    margin-bottom: 25px;
}

.ttu-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 15px;
}

.ttu-form-row {
    display: flex;
    gap: 25px;
    margin-bottom: 25px;
}

.ttu-form-row .ttu-form-group {
    flex: 1;
    margin-bottom: 0;
}

.ttu-select-wrapper {
    position: relative;
    display: block;
}

.ttu-select {
    width: 100%;
    padding: 14px 45px 14px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    background: #f8f9fa;
    font-size: 16px;
    transition: all 0.3s ease;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    cursor: pointer;
    outline: none;
}

.ttu-select:focus {
    border-color: #3498db;
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

.ttu-select-arrow {
    position: absolute;
    right: 15px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #7f8c8d;
    font-size: 12px;
}

input[type="text"],
input[type="email"],
input[type="tel"],
input[type="date"],
input[type="time"] {
    width: 100%;
    padding: 14px 15px 14px 45px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    background: #f8f9fa;
    font-size: 16px;
    transition: all 0.3s ease;
    outline: none;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="tel"]:focus,
input[type="date"]:focus,
input[type="time"]:focus {
    border-color: #3498db;
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

.ttu-input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #7f8c8d;
    font-size: 16px;
}

.ttu-btn {
    display: inline-block;
    padding: 15px 25px;
    background: var(--primary-color);
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    text-align: center;
}

.ttu-btn:hover {
    background: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(52, 152, 219, 0.3);
}

.ttu-btn:active {
    transform: translateY(0);
}

.ttu-btn-primary {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.ttu-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
}

.ttu-btn-secondary {
    background: #fff;
    color: #3498db;
    border: 2px solid #3498db;
    margin-top: 15px;
}

.ttu-btn-secondary:hover {
    background: #f8f9fa;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.2);
}

.ttu-quote-result {
    border-radius: 12px;
    background: #f8f9fa;
    margin-top: 25px;
    padding: 25px;
    border: 1px solid #e9ecef;
}

.ttu-quote-item {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px dashed #e9ecef;
}

.ttu-quote-item:last-child {
    border-bottom: none;
}

.ttu-quote-label {
    font-weight: 600;
    color: #2c3e50;
}

.ttu-quote-value {
    font-weight: 500;
    color: #3498db;
}

.ttu-price-container {
    margin-top: 15px;
    padding-top: 15px;
    border-top: 2px solid #e9ecef;
}

.ttu-quote-price {
    font-size: 26px;
    font-weight: 700;
    color: #27ae60;
}

.ttu-payment-info {
    text-align: center;
    margin-top: 20px;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 10px;
    border: 1px solid #e9ecef;
}

.ttu-payment-methods {
    margin: 0;
    font-size: 15px;
    color: #6c757d;
}

.ttu-payment-icons {
    margin-left: 8px;
}

.ttu-payment-icon {
    margin: 0 3px;
    font-size: 18px;
}

.ttu-additional-details {
    animation: fadeIn 0.4s ease;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 768px) {
    .ttu-container {
        padding: 0 15px;
    }
    
    .ttu-booking-widget {
        padding: 25px;
    }
    
    .ttu-form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .ttu-widget-header h2 {
        font-size: 26px;
    }
    
    .ttu-quote-price {
        font-size: 22px;
    }
    
    .ttu-payment-info {
        padding: 15px;
    }
}

@media (max-width: 480px) {
    .ttu-booking-widget {
        padding: 20px;
    }
    
    .ttu-form-group {
        margin-bottom: 20px;
    }
    
    .ttu-btn {
        padding: 14px;
    }
}
</style>