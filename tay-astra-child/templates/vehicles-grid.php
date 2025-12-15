<?php
// Custom vehicles grid template without Elementor
$vehicles = get_option('ttu_vehicles', array());
$active_vehicles = array_filter($vehicles, function($vehicle) {
    return !empty($vehicle['active']);
});
?>
<div class="ttu-vehicle-grid">
    <?php foreach ($active_vehicles as $vehicle): ?>
        <div class="ttu-vehicle-card <?php echo !empty($vehicle['featured']) ? 'featured' : ''; ?>">
            <div class="ttu-vehicle-image">
                <img src="<?php echo esc_url($vehicle['image']); ?>" alt="<?php echo esc_attr($vehicle['name']); ?>">
            </div>
            <div class="ttu-vehicle-details">
                <h3 class="ttu-vehicle-name"><?php echo esc_html($vehicle['name']); ?></h3>
                <div class="ttu-vehicle-pricing">
                    <span class="ttu-vehicle-price">From €<?php echo esc_html($vehicle['short_price']); ?></span>
                    <?php if (!empty($vehicle['old_price'])): ?>
                        <span class="ttu-vehicle-old-price">€<?php echo esc_html($vehicle['old_price']); ?></span>
                    <?php endif; ?>
                </div>
                <div class="ttu-vehicle-capacity">
                    <div class="ttu-capacity-item">
                        <span class="ttu-capacity-icon">👥</span>
                        <span><?php echo esc_html($vehicle['passengers']); ?> Passengers</span>
                    </div>
                    <div class="ttu-capacity-item">
                        <span class="ttu-capacity-icon">🧳</span>
                        <span><?php echo esc_html($vehicle['luggage']); ?> Luggage</span>
                    </div>
                </div>
                <div class="ttu-vehicle-features">
                    <?php if (!empty($vehicle['description'])): ?>
                        <span><?php echo esc_html($vehicle['description']); ?></span>
                    <?php endif; ?>
                </div>
                <a href="#booking-modal" class="ttu-vehicle-cta book-now-btn">Book Now</a>
            </div>
        </div>
    <?php endforeach; ?>
</div>