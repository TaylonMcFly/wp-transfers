<?php
if (!defined('ABSPATH')) exit;

if (isset($_POST['ttu_save_vehicles']) && wp_verify_nonce($_POST['ttu_vehicles_nonce'], 'ttu_vehicles_nonce')) {
    $vehicles = [];
    $post_vehicles = isset($_POST['ttu_vehicles']) ? $_POST['ttu_vehicles'] : [];
    
    foreach ($post_vehicles as $vehicle) {
        $vehicles[] = [
            'name' => sanitize_text_field($vehicle['name'] ?? ''),
            'short_price' => floatval($vehicle['short_price'] ?? 0),
            'long_price' => floatval($vehicle['long_price'] ?? 0),
            'passengers' => intval($vehicle['passengers'] ?? 0),
            'luggage' => intval($vehicle['luggage'] ?? 0),
            'hand_luggage' => intval($vehicle['hand_luggage'] ?? 0),
            'baby_seats' => intval($vehicle['baby_seats'] ?? 0),
            'booster_seats' => intval($vehicle['booster_seats'] ?? 0),
            'image' => esc_url_raw($vehicle['image'] ?? ''),
            'active' => isset($vehicle['active']) ? 1 : 0
        ];
    }
    
    update_option('ttu_vehicles', $vehicles);
    add_settings_error('ttu_messages', 'ttu_vehicles_saved', __('Vehicles settings saved successfully.', 'taylon-transfer-ultimate'), 'updated');
}
settings_errors('ttu_messages');
?>
<div class="wrap ttu-admin-container">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    <form method="post" action="">
        <?php wp_nonce_field('ttu_vehicles_nonce', 'ttu_vehicles_nonce'); ?>
            <div class="ttu-vehicles-container">
                <!-- Контейнер всегда существует -->
                <div id="ttu-vehicles-wrapper">
                    <?php 
                    $vehicles = get_option('ttu_vehicles', []);
                    if (empty($vehicles)): ?>
                        <div class="notice notice-info">
                            <p><?php esc_html_e('No vehicles configured. Please add vehicles below.', 'taylon-transfer-ultimate'); ?></p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($vehicles as $index => $vehicle): ?>
                            <?php if (!empty($vehicle['active']) || empty($vehicle)): ?>
                                <div class="ttu-vehicle-card" data-index="<?php echo $index; ?>">
                                <div class="ttu-card-header">
                                    <h3><?php echo esc_html($vehicle['name'] ?? __('New Vehicle', 'taylon-transfer-ultimate')); ?></h3>
                                    <div class="ttu-form-group">
                                        <input type="checkbox" name="ttu_vehicles[<?php echo $index; ?>][active]" id="ttu-vehicle-active-<?php echo $index; ?>" <?php checked(!empty($vehicle['active'])); ?>>
                                        <label for="ttu-vehicle-active-<?php echo $index; ?>"><?php _e('Active', 'taylon-transfer-ultimate'); ?></label>
                                    </div>
                                </div>
                                
                                <div class="ttu-card-body">
                                    <div class="ttu-form-group">
                                        <label for="ttu-vehicle-name-<?php echo $index; ?>"><?php _e('Vehicle Name', 'taylon-transfer-ultimate'); ?></label>
                                        <input type="text" name="ttu_vehicles[<?php echo $index; ?>][name]" id="ttu-vehicle-name-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['name'] ?? ''); ?>" class="regular-text" required>
                                    </div>
                                    
                                    <div class="ttu-form-row">
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-short-price-<?php echo $index; ?>"><?php _e('Short Trip Price', 'taylon-transfer-ultimate'); ?></label>
                                            <input type="number" step="0.01" min="0" name="ttu_vehicles[<?php echo $index; ?>][short_price]" id="ttu-vehicle-short-price-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['short_price'] ?? ''); ?>" class="regular-text" required>
                                        </div>
                                        
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-long-price-<?php echo $index; ?>"><?php _e('Long Trip Price', 'taylon-transfer-ultimate'); ?></label>
                                            <input type="number" step="0.01" min="0" name="ttu_vehicles[<?php echo $index; ?>][long_price]" id="ttu-vehicle-long-price-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['long_price'] ?? ''); ?>" class="regular-text" required>
                                        </div>
                                    </div>
                                    
                                    <div class="ttu-form-row">
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-passengers-<?php echo $index; ?>"><?php _e('Passengers', 'taylon-transfer-ultimate'); ?></label>
                                            <input type="number" min="1" max="16" name="ttu_vehicles[<?php echo $index; ?>][passengers]" id="ttu-vehicle-passengers-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['passengers'] ?? ''); ?>" class="regular-text" required>
                                        </div>
                                        
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-luggage-<?php echo $index; ?>"><?php _e('Luggage', 'taylon-transfer-ultimate'); ?></label>
                                            <input type="number" min="0" max="10" name="ttu_vehicles[<?php echo $index; ?>][luggage]" id="ttu-vehicle-luggage-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['luggage'] ?? ''); ?>" class="regular-text" required>
                                        </div>
                                    </div>
                                    
                                    <div class="ttu-form-row">
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-hand-luggage-<?php echo $index; ?>"><?php _e('Hand Luggage', 'taylon-transfer-ultimate'); ?></label>
                                            <input type="number" min="0" max="4" name="ttu_vehicles[<?php echo $index; ?>][hand_luggage]" id="ttu-vehicle-hand-luggage-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['hand_luggage'] ?? ''); ?>" class="regular-text" required>
                                        </div>
                                        
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-baby-seats-<?php echo $index; ?>"><?php _e('Baby Seats', 'taylon-transfer-ultimate'); ?></label>
                                            <input type="number" min="0" max="2" name="ttu_vehicles[<?php echo $index; ?>][baby_seats]" id="ttu-vehicle-baby-seats-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['baby_seats'] ?? ''); ?>" class="regular-text" required>
                                        </div>
                                    </div>
                                    
                                    <div class="ttu-form-row">
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-booster-seats-<?php echo $index; ?>"><?php _e('Booster Seats', 'taylon-transfer-ultimate'); ?></label>
                                            <input type="number" min="0" max="2" name="ttu_vehicles[<?php echo $index; ?>][booster_seats]" id="ttu-vehicle-booster-seats-<?php echo $index; ?>" value="<?php echo esc_attr($vehicle['booster_seats'] ?? ''); ?>" class="regular-text" required>
                                        </div>
                                        
                                        <div class="ttu-form-group">
                                            <label for="ttu-vehicle-image-<?php echo $index; ?>"><?php _e('Image', 'taylon-transfer-ultimate'); ?></label>
                                            <div class="ttu-image-uploader">
                                                <input type="text" name="ttu_vehicles[<?php echo $index; ?>][image]" id="ttu-vehicle-image-<?php echo $index; ?>"
                                                       value="<?php echo esc_attr( $vehicle['image'] ?? '' ); ?>" class="regular-text ttu-image-url">
                                                <button type="button" class="button ttu-upload-image">
                                                    <?php _e( 'Upload Image', 'taylon-transfer-ultimate' ); ?>
                                                </button>
                                                <?php if ( ! empty( $vehicle['image'] ) ) : ?>
                                                    <div class="ttu-image-preview" style="margin-top:5px;">
                                                        <img src="<?php echo esc_url( $vehicle['image'] ); ?>" style="max-width:120px;height:auto;">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Вывод фичей транспортного средства -->
                                    <div class="ttu-form-group">
                                        <label><?php _e('Features', 'taylon-transfer-ultimate'); ?></label>
                                        <div class="ttu-vehicle-features">
                                            <?php foreach ( $vehicle['features'] ?? [] as $feat_key ) : ?>
                                                <span class="ttu-vehicle-feature" data-i18n="<?php echo esc_attr( $feat_key ); ?>">
                                                    <?php echo esc_html( $feat_key ); // fallback, будет заменён скриптом ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="ttu-card-footer">
                                    <button type="button" class="button button-danger ttu-remove-vehicle"><?php _e('Remove Vehicle', 'taylon-transfer-ultimate'); ?></button>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>    
        <div class="ttu-vehicles-actions">
            <button type="button" id="ttu-add-vehicle" class="button button-primary"><?php _e('+ Add Vehicle', 'taylon-transfer-ultimate'); ?></button>
            <input type="submit" name="ttu_save_vehicles" class="button button-primary" value="<?php _e('Save Vehicles', 'taylon-transfer-ultimate'); ?>">
        </div>
    </form>
</div>

<script>
jQuery(document).ready(function($) {
    // Добавление новой карточки транспорта
    $('#ttu-add-vehicle').click(function(e) {
        e.preventDefault();
        const wrapper = $('#ttu-vehicles-wrapper');
        const index = wrapper.children('.ttu-vehicle-card').length;
        
        const html = `
            <div class="ttu-vehicle-card" data-index="${index}">
                <div class="ttu-card-header">
                    <h3>New Vehicle</h3>
                    <div class="ttu-form-group">
                        <input type="checkbox" name="ttu_vehicles[${index}][active]" id="ttu-vehicle-active-${index}" checked>
                        <label for="ttu-vehicle-active-${index}">Active</label>
                    </div>
                </div>
                
                <div class="ttu-card-body">
                    <div class="ttu-form-group">
                        <label for="ttu-vehicle-name-${index}">Vehicle Name</label>
                        <input type="text" name="ttu_vehicles[${index}][name]" id="ttu-vehicle-name-${index}" class="regular-text" required>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-short-price-${index}">Short Trip Price</label>
                            <input type="number" step="0.01" min="0" name="ttu_vehicles[${index}][short_price]" id="ttu-vehicle-short-price-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-long-price-${index}">Long Trip Price</label>
                            <input type="number" step="0.01" min="0" name="ttu_vehicles[${index}][long_price]" id="ttu-vehicle-long-price-${index}" class="regular-text" required>
                        </div>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-passengers-${index}">Passengers</label>
                            <input type="number" min="1" max="16" name="ttu_vehicles[${index}][passengers]" id="ttu-vehicle-passengers-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-luggage-${index}">Luggage</label>
                            <input type="number" min="0" max="10" name="ttu_vehicles[${index}][luggage]" id="ttu-vehicle-luggage-${index}" class="regular-text" required>
                        </div>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-hand-luggage-${index}">Hand Luggage</label>
                            <input type="number" min="0" max="4" name="ttu_vehicles[${index}][hand_luggage]" id="ttu-vehicle-hand-luggage-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-baby-seats-${index}">Baby Seats</label>
                            <input type="number" min="0" max="2" name="ttu_vehicles[${index}][baby_seats]" id="ttu-vehicle-baby-seats-${index}" class="regular-text" required>
                        </div>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-booster-seats-${index}">Booster Seats</label>
                            <input type="number" min="0" max="2" name="ttu_vehicles[${index}][booster_seats]" id="ttu-vehicle-booster-seats-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-image-${index}">Image</label>
                            <div class="ttu-image-uploader">
                                <input type="text" name="ttu_vehicles[${index}][image]" id="ttu-vehicle-image-${index}" class="regular-text ttu-image-url">
                                <button type="button" class="button ttu-upload-image">Upload Image</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="ttu-card-footer">
                    <button type="button" class="button button-danger ttu-remove-vehicle">Remove Vehicle</button>
                </div>
            </div>
        `;
        
        wrapper.append(html);
    });
    
    // Удаление карточки транспорта
    $(document).on('click', '.ttu-remove-vehicle', function(e) {
        e.preventDefault();
        
        if (confirm('<?php _e('Are you sure you want to delete this vehicle?', 'taylon-transfer-ultimate'); ?>')) {
            $(this).closest('.ttu-vehicle-card').remove();
        }
    });
    
    // Обработка загрузки изображений
    $(document).on('click', '.ttu-upload-image', function(e) {
        e.preventDefault();
        const button = $(this);
        const image_url_input = button.prev('.ttu-image-url');
        
        // Если медиа-библиотека уже открыта, просто откроем ее
        if (typeof ttu_media_uploader !== 'undefined') {
            ttu_media_uploader.open();
            return;
        }
        
        // Создаем новый медиа-библиотеку
        const ttu_media_uploader = wp.media({
            title: '<?php _e('Select Transport Image', 'taylon-transfer-ultimate'); ?>',
            button: {
                text: '<?php _e('Use this image', 'taylon-transfer-ultimate'); ?>'
            },
            multiple: false
        });
        
        // Обработка выбора изображения
        ttu_media_uploader.on('select', function() {
            const attachment = ttu_media_uploader.state().get('selection').first().toJSON();
            image_url_input.val(attachment.url);
        });
        
        // Открываем медиа-библиотеку
        ttu_media_uploader.open();
    });
});
</script>