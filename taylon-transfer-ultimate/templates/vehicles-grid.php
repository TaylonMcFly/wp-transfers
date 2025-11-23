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

                        <a href="<?php echo esc_url( home_url( '/book' ) ); ?>" class="ttu-btn ttu-btn-primary" data-i18n="fast_booking">
                            <?php esc_html_e( 'Fast Booking', 'taylon-transfer-ultimate' ); ?>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>