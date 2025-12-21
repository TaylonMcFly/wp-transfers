<div class="ttu-container">
    <?php $vehicles = get_option( 'ttu_vehicles', [] ); ?>
    <?php if ( empty( $vehicles ) ) : ?>
        <div class="ttu-notice ttu-notice--error" data-i18n="no_vehicles_configured">
            <?php esc_html_e( 'No vehicles configured.', 'taylon-transfer-ultimate' ); ?>
        </div>
    <?php else : ?>
        <div class="ttu-vehicle-grid">
            <?php foreach ( $vehicles as $vehicle ) : ?>
                <?php if ( empty( $vehicle['active'] ) ) continue; ?>
                <div class="ttu-vehicle-card">
                    <?php if ( ! empty( $vehicle['image'] ) ) : ?>
                        <div class="ttu-vehicle-image">
                            <img src="<?php echo esc_url( $vehicle['image'] ); ?>" alt="<?php echo esc_attr( $vehicle['name'] ); ?>">
                        </div>
                    <?php endif; ?>

                    <div class="ttu-vehicle-details">
                        <h3 class="ttu-vehicle-name"><?php echo esc_html( $vehicle['name'] ); ?></h3>

                        <div class="ttu-vehicle-pricing">
                            <div><strong data-i18n="short_trip"><?php esc_html_e( 'Short Trip', 'taylon-transfer-ultimate' ); ?>:</strong> €<?php echo number_format( $vehicle['short_price'], 2 ); ?></div>
                            <div><strong data-i18n="long_trip"><?php esc_html_e( 'Long Trip', 'taylon-transfer-ultimate' ); ?>:</strong> €<?php echo number_format( $vehicle['long_price'], 2 ); ?></div>
                        </div>

                        <ul class="ttu-vehicle-specs">
                            <li><strong data-i18n="passengers"><?php esc_html_e( 'Passengers', 'taylon-transfer-ultimate' ); ?>:</strong> <?php echo esc_html( $vehicle['passengers'] ); ?></li>
                            <li><strong data-i18n="luggage"><?php esc_html_e( 'Luggage', 'taylon-transfer-ultimate' ); ?>:</strong> <?php echo esc_html( $vehicle['luggage'] ); ?></li>
                            <li><strong data-i18n="hand_luggage"><?php esc_html_e( 'Hand Luggage', 'taylon-transfer-ultimate' ); ?>:</strong> <?php echo esc_html( $vehicle['hand_luggage'] ); ?></li>
                            <li><strong data-i18n="baby_seats"><?php esc_html_e( 'Baby Seats', 'taylon-transfer-ultimate' ); ?>:</strong> <?php echo esc_html( $vehicle['baby_seats'] ); ?></li>
                            <li><strong data-i18n="booster_seats"><?php esc_html_e( 'Booster Seats', 'taylon-transfer-ultimate' ); ?>:</strong> <?php echo esc_html( $vehicle['booster_seats'] ); ?></li>
                        </ul>

                        <?php if ( ! empty( $vehicle['features'] ) ) : ?>
                            <div class="ttu-vehicle-features">
                                <?php foreach ( $vehicle['features'] as $feat ) : ?>
                                    <span data-i18n="<?php echo esc_attr( $feat ); ?>">
                                        <?php echo esc_html( $feat ); // fallback ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <button type="button" class="ttu-btn ttu-btn-primary ttu-book-vehicle-btn" data-vehicle="<?php echo esc_attr( $vehicle['name'] ); ?>" data-short-price="<?php echo esc_attr( $vehicle['short_price'] ); ?>" data-long-price="<?php echo esc_attr( $vehicle['long_price'] ); ?>" data-passengers="<?php echo esc_attr( $vehicle['passengers'] ); ?>" data-luggage="<?php echo esc_attr( $vehicle['luggage'] ); ?>" data-hand-luggage="<?php echo esc_attr( $vehicle['hand_luggage'] ); ?>" data-baby-seats="<?php echo esc_attr( $vehicle['baby_seats'] ); ?>" data-booster-seats="<?php echo esc_attr( $vehicle['booster_seats'] ); ?>" data-i18n="fast_booking">
                            <?php esc_html_e( 'Fast Booking', 'taylon-transfer-ultimate' ); ?>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- Booking Modal -->
<div id="ttu-booking-modal" class="ttu-modal" style="display: none;">
    <div class="ttu-modal-content">
        <span class="ttu-modal-close">&times;</span>
        <div class="ttu-modal-header">
            <h2><?php _e('Book Your Transfer', 'taylon-transfer-ultimate'); ?></h2>
            <p class="ttu-modal-subtitle"><?php _e('Complete the details below to book your transfer', 'taylon-transfer-ultimate'); ?></p>
        </div>
        <div class="ttu-booking-form-container">
            <form id="ttu-vehicle-booking-form" class="ttu-booking-form">
                <input type="hidden" id="selected-vehicle" name="vehicle_type" required>
                
                <div class="ttu-form-group">
                    <label for="booking-type-modal" data-i18n="transfer_type"><?php _e('Transfer Type', 'taylon-transfer-ultimate'); ?></label>
                    <div class="ttu-select-wrapper">
                        <select id="booking-type-modal" name="booking_type" class="ttu-select" required>
                            <option value="airport" data-i18n="airport_transfer"><?php _e('Airport Transfer', 'taylon-transfer-ultimate'); ?></option>
                            <option value="long-distance" data-i18n="long_distance"><?php _e('Long Distance', 'taylon-transfer-ultimate'); ?></option>
                        </select>
                        <div class="ttu-select-arrow">▼</div>
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="pickup-location-modal" data-i18n="pickup_location"><?php _e('Pickup Location', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="pickup-location-modal" name="pickup_location" placeholder="<?php _e('Enter pickup location', 'taylon-transfer-ultimate'); ?>" required>
                        <div class="ttu-input-icon">📍</div>
                    </div>
                    <div class="ttu-form-group">
                        <label for="dropoff-location-modal" data-i18n="dropoff_location"><?php _e('Dropoff Location', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="dropoff-location-modal" name="dropoff_location" placeholder="<?php _e('Enter drop-off location', 'taylon-transfer-ultimate'); ?>" required>
                        <div class="ttu-input-icon">🏁</div>
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="booking_date_modal" data-i18n="booking_date"><?php _e('Date', 'taylon-transfer-ultimate'); ?></label>
                        <input type="date" id="booking_date_modal" name="booking_date" required min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="ttu-form-group">
                        <label for="booking_time_modal" data-i18n="booking_time"><?php _e('Time', 'taylon-transfer-ultimate'); ?></label>
                        <input type="time" id="booking_time_modal" name="booking_time" required>
                    </div>
                </div>

                <div class="ttu-form-group">
                    <label for="flight_number_modal" data-i18n="flight_number"><?php _e('Flight Number (Optional)', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="flight_number_modal" name="flight_number" placeholder="<?php _e('e.g. LH123', 'taylon-transfer-ultimate'); ?>">
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="passengers_count" data-i18n="passengers"><?php _e('Passengers', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="passengers_count" name="passengers" min="1" max="8" value="1" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="luggage_count" data-i18n="luggage"><?php _e('Luggage', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="luggage_count" name="luggage" min="0" max="10" value="0" required>
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="baby_seats" data-i18n="baby_seats"><?php _e('Baby Seats', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="baby_seats" name="baby_seats" min="0" max="4" value="0">
                    </div>
                    <div class="ttu-form-group">
                        <label for="booster_seats" data-i18n="booster_seats"><?php _e('Booster Seats', 'taylon-transfer-ultimate'); ?></label>
                        <input type="number" id="booster_seats" name="booster_seats" min="0" max="4" value="0">
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="first_name_modal" data-i18n="first_name"><?php _e('First Name', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="first_name_modal" name="first_name" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="last_name_modal" data-i18n="last_name"><?php _e('Last Name', 'taylon-transfer-ultimate'); ?></label>
                        <input type="text" id="last_name_modal" name="last_name" required>
                    </div>
                </div>

                <div class="ttu-form-row">
                    <div class="ttu-form-group">
                        <label for="email_modal" data-i18n="email"><?php _e('Email', 'taylon-transfer-ultimate'); ?></label>
                        <input type="email" id="email_modal" name="email" required>
                    </div>
                    <div class="ttu-form-group">
                        <label for="phone_modal" data-i18n="phone"><?php _e('Phone', 'taylon-transfer-ultimate'); ?></label>
                        <input type="tel" id="phone_modal" name="phone" required>
                    </div>
                </div>

                <div class="ttu-form-group">
                    <label for="special_requests" data-i18n="special_requests"><?php _e('Special Requests', 'taylon-transfer-ultimate'); ?></label>
                    <textarea id="special_requests" name="special_requests" class="ttu-textarea" rows="3" placeholder="<?php _e('Any special requests or additional information', 'taylon-transfer-ultimate'); ?>"></textarea>
                </div>

                <div class="ttu-quote-result" id="ttu-modal-quote-result" style="display: none;">
                    <div class="ttu-quote-details">
                        <div class="ttu-quote-item">
                            <span class="ttu-quote-label"><?php _e('From:', 'taylon-transfer-ultimate'); ?></span>
                            <span id="quote-from-modal" class="ttu-quote-value"></span>
                        </div>
                        <div class="ttu-quote-item">
                            <span class="ttu-quote-label"><?php _e('To:', 'taylon-transfer-ultimate'); ?></span>
                            <span id="quote-to-modal" class="ttu-quote-value"></span>
                        </div>
                        <div class="ttu-quote-item">
                            <span class="ttu-quote-label"><?php _e('Vehicle:', 'taylon-transfer-ultimate'); ?></span>
                            <span id="quote-vehicle-modal" class="ttu-quote-value"></span>
                        </div>
                        <div class="ttu-quote-item ttu-price-container">
                            <span class="ttu-quote-label"><?php _e('Total:', 'taylon-transfer-ultimate'); ?></span>
                            <span id="quote-amount-modal" class="ttu-quote-price"></span>
                        </div>
                    </div>
                </div>

                <div class="ttu-form-group">
                    <button type="submit" class="ttu-btn ttu-btn-primary" data-i18n="book_now">
                        <?php _e('Book & Proceed to Payment', 'taylon-transfer-ultimate'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.ttu-vehicle-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
    margin: 40px 0;
}

.ttu-vehicle-card {
    border: 1px solid var(--gray);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    background: #fff;
}

.ttu-vehicle-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}

.ttu-vehicle-image {
    height: 200px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gray-light);
}

.ttu-vehicle-image img {
    max-width: 100%;
    max-height: 170px;
    object-fit: contain;
}

.ttu-vehicle-details {
    padding: 25px;
}

.ttu-vehicle-name {
    margin-bottom: 15px;
    font-size: 1.3rem;
    color: var(--primary-dark);
}

.ttu-vehicle-pricing {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px;
    font-weight: 600;
    color: var(--primary-color);
}

.ttu-vehicle-specs {
    list-style: none;
    margin-bottom: 20px;
}

.ttu-vehicle-specs li {
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    padding: 8px 0;
    border-bottom: 1px solid #eee;
}

.ttu-vehicle-specs li:last-child {
    border-bottom: none;
}

.ttu-vehicle-specs li::before {
    content: "•";
    color: var(--primary-color);
    font-weight: bold;
    display: inline-block;
    width: 1em;
    margin-left: -1em;
    font-size: 20px;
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

/* Modal styles */
.ttu-modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.6);
}

.ttu-modal-content {
    background-color: #fefefe;
    margin: 2% auto;
    padding: 0;
    border: none;
    border-radius: 16px;
    width: 90%;
    max-width: 700px;
    position: relative;
    max-height: 96vh;
    overflow-y: auto;
    animation: modalSlideIn 0.3s ease;
}

@keyframes modalSlideIn {
    from { opacity: 0; transform: translateY(-50px); }
    to { opacity: 1; transform: translateY(0); }
}

.ttu-modal-close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    position: absolute;
    right: 20px;
    top: 15px;
    cursor: pointer;
    z-index: 10000;
    background: #fff;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.ttu-modal-close:hover,
.ttu-modal-close:focus {
    color: #000;
    transform: scale(1.1);
}

.ttu-modal-header {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    padding: 25px 30px;
    border-radius: 16px 16px 0 0;
}

.ttu-modal-header h2 {
    margin: 0 0 5px 0;
    font-size: 24px;
}

.ttu-modal-subtitle {
    margin: 0;
    opacity: 0.9;
    font-size: 15px;
}

.ttu-booking-form-container {
    padding: 30px;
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
input[type="time"],
input[type="number"] {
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
input[type="time"]:focus,
input[type="number"]:focus {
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

.ttu-textarea {
    width: 100%;
    padding: 14px 15px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    font-size: 16px;
    font-family: inherit;
    transition: all 0.3s ease;
    resize: vertical;
    background: #f8f9fa;
}

.ttu-textarea:focus {
    border-color: #3498db;
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

.ttu-quote-result {
    border-radius: 12px;
    background: #f8f9fa;
    margin: 25px 0;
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

@media (max-width: 768px) {
    .ttu-vehicle-grid {
        grid-template-columns: 1fr;
        gap: 25px;
    }
    
    .ttu-modal-content {
        width: 95%;
        margin: 5% auto;
    }
    
    .ttu-form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .ttu-booking-form-container {
        padding: 20px;
    }
    
    .ttu-modal-header {
        padding: 20px;
    }
    
    .ttu-modal-header h2 {
        font-size: 22px;
    }
}

@media (max-width: 480px) {
    .ttu-vehicle-grid {
        gap: 20px;
    }
    
    .ttu-vehicle-card {
        margin: 0 10px;
    }
    
    .ttu-vehicle-details {
        padding: 20px;
    }
    
    .ttu-modal-close {
        right: 15px;
        top: 10px;
        font-size: 24px;
        width: 35px;
        height: 35px;
    }
}
</style>