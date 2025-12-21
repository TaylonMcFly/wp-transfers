<?php
// Custom booking form template without Elementor
?>
<div class="ttu-booking-form-container">
    <form class="ttu-booking-form" id="ttu-booking-form">
        <div class="form-row">
            <div class="form-group">
                <label for="pickup_location">Pickup Location</label>
                <input type="text" id="pickup_location" name="pickup_location" required>
            </div>
            <div class="form-group">
                <label for="dropoff_location">Dropoff Location</label>
                <input type="text" id="dropoff_location" name="dropoff_location" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="booking_date">Date</label>
                <input type="date" id="booking_date" name="booking_date" required>
            </div>
            <div class="form-group">
                <label for="booking_time">Time</label>
                <input type="time" id="booking_time" name="booking_time" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="vehicle_type">Vehicle Type</label>
                <select id="vehicle_type" name="vehicle_type" required>
                    <option value="">Select Vehicle</option>
                    <?php
                    $vehicles = get_option('ttu_vehicles', array());
                    foreach ($vehicles as $vehicle):
                        if (!empty($vehicle['active'])):
                    ?>
                        <option value="<?php echo esc_attr($vehicle['name']); ?>">
                            <?php echo esc_html($vehicle['name']); ?> (€<?php echo esc_html($vehicle['short_price']); ?>)
                        </option>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="passengers">Passengers</label>
                <select id="passengers" name="passengers" required>
                    <option value="1">1 Passenger</option>
                    <option value="2">2 Passengers</option>
                    <option value="3">3 Passengers</option>
                    <option value="4">4 Passengers</option>
                    <option value="5">5 Passengers</option>
                    <option value="6">6 Passengers</option>
                    <option value="7">7 Passengers</option>
                </select>
            </div>
        </div>
        
        <button type="submit" class="ttu-submit-btn">Get Quote</button>
    </form>
</div>