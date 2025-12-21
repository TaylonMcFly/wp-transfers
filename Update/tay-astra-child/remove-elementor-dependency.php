<?php
/**
 * Улучшенная оптимизация загрузки ресурсов Elementor
 * 
 * Этот файл отвечает за:
 * - Условную загрузку CSS/JS Elementor только на страницах, где они необходимы
 * - Оптимизацию загрузки jQuery для повышения производительности
 * - Управление зависимостями Elementor для улучшения скорости загрузки страниц
 */

/**
 * Условная загрузка ресурсов Elementor
 */
function optimized_elementor_asset_loading() {
    // Получаем текущий пост
    global $post;
    
    // Если нет поста или мы в админке, выходим
    if (!$post || is_admin()) {
        return;
    }
    
    // Проверяем, используется ли Elementor на этой странице
    if (is_elementor_used_on_page_tay($post->ID)) {
        // Если используется Elementor, загружаем только необходимые ресурсы
        add_action('wp_enqueue_scripts', 'load_minimal_elementor_assets', 100);
    } else {
        // Если Elementor не используется, отключаем все его ресурсы
        add_action('wp_enqueue_scripts', 'disable_elementor_assets', 100);
    }
}
add_action('wp', 'optimized_elementor_asset_loading');

/**
 * Проверяет использование Elementor на странице с улучшенной логикой
 */
function is_elementor_used_on_page_tay($post_id = null) {
    // Если ID не передан, пытаемся получить текущий
    if ($post_id === null) {
        $post_id = get_the_ID();
    }
    
    // Проверяем кэш
    $cache_key = 'elementor_used_check_' . $post_id;
    $cached_result = wp_cache_get($cache_key, 'performance');
    
    if ($cached_result !== false) {
        return $cached_result;
    }
    
    $result = false;
    
    // Проверяем режим редактирования Elementor
    if (get_post_meta($post_id, '_elementor_edit_mode', true) === 'builder') {
        $result = true;
    }
    // Проверяем наличие шорткода Elementor в контенте
    elseif (has_shortcode(get_post_field('post_content', $post_id), 'elementor-template') || 
            has_shortcode(get_post_field('post_content', $post_id), 'elementor') ||
            strpos(get_post_field('post_content', $post_id), '[elementor') !== false) {
        $result = true;
    }
    // Проверяем шаблон страницы
    elseif (get_page_template_slug($post_id) && strpos(get_page_template_slug($post_id), 'elementor') !== false) {
        $result = true;
    }
    // Проверяем Elementor шаблоны, которые могут быть использованы
    elseif (class_exists('\\Elementor\\Plugin')) {
        $document = \Elementor\Plugin::$instance->documents->get($post_id);
        if ($document && $document->is_built_with_elementor()) {
            $result = true;
        }
    }
    
    // Кэшируем результат
    wp_cache_set($cache_key, $result, 'performance', 900); // 15 минут
    
    return $result;
}

/**
 * Загрузка минимально необходимых ресурсов Elementor
 */
function load_minimal_elementor_assets() {
    // Оставляем только критические стили Elementor
    wp_dequeue_style('elementor-frontend');
    wp_dequeue_script('elementor-frontend');
    
    // Загружаем только базовые стили, если они нужны
    if (apply_filters('tay_load_basic_elementor_styles', true)) {
        // Получаем URL базового CSS Elementor
        $elementor_css = site_url('/wp-content/plugins/elementor/assets/css/frontend.min.css');
        
        // Подключаем с асинхронной загрузкой
        wp_enqueue_style(
            'elementor-frontend-minimal',
            $elementor_css,
            [],
            ELEMENTOR_VERSION
        );
        
        // Делаем стили асинхронными
        wp_style_add_data('elementor-frontend-minimal', 'after', 'media="print" onload="this.media=\'all\'"');
    }
}

/**
 * Отключение всех ресурсов Elementor
 */
function disable_elementor_assets() {
    // Отключаем все CSS Elementor
    wp_dequeue_style('elementor-frontend');
    wp_dequeue_style('elementor-global');
    wp_dequeue_style('elementor-post-' . get_the_ID());
    
    // Отключаем все JS Elementor
    wp_dequeue_script('elementor-frontend');
    wp_dequeue_script('elementor-waypoints');
    wp_dequeue_script('share-link');
    wp_dequeue_script('swipe');
}

/**
 * Оптимизация jQuery для страниц без Elementor
 */
function optimized_jquery_for_non_elementor_pages() {
    global $post;
    
    if (!$post || is_admin() || is_elementor_used_on_page_tay($post->ID)) {
        return;
    }
    
    // Для страниц без Elementor можем использовать отложенную загрузку jQuery
    add_filter('script_loader_tag', function($tag, $handle) {
        if ('jquery-core' === $handle || 'jquery' === $handle) {
            if (!wp_script_is('jquery', 'registered')) {
                return str_replace(' src', ' defer src', $tag);
            }
        }
        return $tag;
    }, 10, 2);
}
add_action('wp_enqueue_scripts', 'optimized_jquery_for_non_elementor_pages', 99);

/**
 * Улучшенная система кэширования для определения использования Elementor
 */
function clear_elementor_usage_cache_tay($post_id) {
    wp_cache_delete('elementor_used_check_' . $post_id, 'performance');
    wp_cache_delete('elementor_used_' . $post_id, 'performance');
}
add_action('save_post', 'clear_elementor_usage_cache_tay');
add_action('elementor/editor/after_save', 'clear_elementor_usage_cache_tay');

// Remove unnecessary blocks and replace with custom solutions
function remove_unnecessary_blocks_and_add_custom_solutions() {
    // Remove unnecessary blocks
    add_filter('allowed_block_types_all', function($allowed_block_types, $editor_context) {
        // Only allow specific blocks for pages (excluding Elementor blocks)
        if (isset($editor_context->post) && $editor_context->post->post_type === 'page') {
            return [
                'core/paragraph',
                'core/heading',
                'core/image',
                'core/gallery',
                'core/list',
                'core/quote',
                'core/audio',
                'core/video',
                'core/file',
                'core/embed',
                'core/table',
                'core/buttons',
                'core/button',
                'core/columns',
                'core/group',
                'core/separator',
                'core/spacer',
                'core/shortcode',
                'core/html',
                'core/freeform',
                'core/block',
                'core/template-part',
                'core/site-title',
                'core/site-tagline',
                'core/site-logo',
                'core/navigation',
                'core/page-list',
                'core/social-links',
                'core/loginout',
                'core/post-title',
                'core/post-content',
                'core/post-excerpt',
                'core/post-featured-image',
                'core/post-terms',
                'core/post-date',
                'core/post-author',
                'core/post-navigation-link',
                'core/comments-query-loop',
                'core/comments',
                'core/comment-count',
                'core/comment-form',
                'core/archives',
                'core/categories',
                'core/latest-posts',
                'core/latest-comments',
                'core/search',
                'core/calendar',
                'core/tag-cloud',
                'core/query',
                'core/post-template',
                'core/post-comments-form',
                'core/site-tagline',
                'core/site-title',
                'core/site-logo',
                'core/navigation-link',
                'core/navigation-submenu',
                'ttu/booking-form',  // Custom booking form block
                'ttu/vehicles-grid', // Custom vehicles grid block
                'ttu/contact-form',  // Custom contact form block
            ];
        }
        return $allowed_block_types;
    }, 10, 2);
}

// Register custom vehicle grid block
function register_ttu_vehicle_grid_block() {
    wp_enqueue_script(
        'ttu-vehicle-grid-block',
        get_stylesheet_directory_uri() . '/assets/js/blocks/vehicle-grid-block.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_stylesheet_directory() . '/assets/js/blocks/vehicle-grid-block.js')
    );
    
    register_block_type('ttu/vehicles-grid', array(
        'editor_script' => 'ttu-vehicle-grid-block',
        'render_callback' => 'render_ttu_vehicles_grid_block'
    ));
}

function render_ttu_vehicles_grid_block($attributes) {
    ob_start();
    include get_stylesheet_directory() . '/templates/vehicles-grid.php';
    return ob_get_clean();
}

// Register custom booking form block
function register_ttu_booking_form_block() {
    wp_enqueue_script(
        'ttu-booking-form-block',
        get_stylesheet_directory_uri() . '/assets/js/blocks/booking-form-block.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_stylesheet_directory() . '/assets/js/blocks/booking-form-block.js')
    );
    
    register_block_type('ttu/booking-form', array(
        'editor_script' => 'ttu-booking-form-block',
        'render_callback' => 'render_ttu_booking_form_block'
    ));
}

function render_ttu_booking_form_block($attributes) {
    ob_start();
    include get_stylesheet_directory() . '/templates/booking-form.php';
    return ob_get_clean();
}

// Register custom contact form block
function register_ttu_contact_form_block() {
    wp_enqueue_script(
        'ttu-contact-form-block',
        get_stylesheet_directory_uri() . '/assets/js/blocks/contact-form-block.js',
        array('wp-blocks', 'wp-element', 'wp-editor'),
        filemtime(get_stylesheet_directory() . '/assets/js/blocks/contact-form-block.js')
    );
    
    register_block_type('ttu/contact-form', array(
        'editor_script' => 'ttu-contact-form-block',
        'render_callback' => 'render_ttu_contact_form_block'
    ));
}

function render_ttu_contact_form_block($attributes) {
    ob_start();
    include get_stylesheet_directory() . '/templates/contact-form.php';
    return ob_get_clean();
}

// Add custom blocks that match the design style
function add_custom_blocks_for_design_style() {
    add_action('init', 'register_ttu_vehicle_grid_block');
    add_action('init', 'register_ttu_booking_form_block');
    add_action('init', 'register_ttu_contact_form_block');
}

// Initialize the custom blocks
add_action('init', 'remove_unnecessary_blocks_and_add_custom_solutions');
add_action('init', 'add_custom_blocks_for_design_style');

// Create custom templates for the blocks
function create_custom_templates_for_blocks() {
    // Create directory if it doesn't exist
    $templates_dir = get_stylesheet_directory() . '/templates';
    if (!file_exists($templates_dir)) {
        wp_mkdir_p($templates_dir);
    }
    
    // Create vehicles grid template
    $vehicles_grid_template = $templates_dir . '/vehicles-grid.php';
    if (!file_exists($vehicles_grid_template)) {
        file_put_contents($vehicles_grid_template, '<?php
        // Custom vehicles grid template without Elementor
        $vehicles = get_option(\'ttu_vehicles\', array());
        $active_vehicles = array_filter($vehicles, function($vehicle) {
            return !empty($vehicle[\'active\']);
        });
        ?>
        <div class="ttu-vehicle-grid">
            <?php foreach ($active_vehicles as $vehicle): ?>
                <div class="ttu-vehicle-card <?php echo !empty($vehicle[\'featured\']) ? \'featured\' : \'\'; ?>">
                    <div class="ttu-vehicle-image">
                        <img src="<?php echo esc_url($vehicle[\'image\']); ?>" alt="<?php echo esc_attr($vehicle[\'name\']); ?>">
                    </div>
                    <div class="ttu-vehicle-details">
                        <h3 class="ttu-vehicle-name"><?php echo esc_html($vehicle[\'name\']); ?></h3>
                        <div class="ttu-vehicle-pricing">
                            <span class="ttu-vehicle-price">From €<?php echo esc_html($vehicle[\'short_price\']); ?></span>
                            <?php if (!empty($vehicle[\'old_price\'])): ?>
                                <span class="ttu-vehicle-old-price">€<?php echo esc_html($vehicle[\'old_price\']); ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="ttu-vehicle-capacity">
                            <div class="ttu-capacity-item">
                                <span class="ttu-capacity-icon">👥</span>
                                <span><?php echo esc_html($vehicle[\'passengers\']); ?> Passengers</span>
                            </div>
                            <div class="ttu-capacity-item">
                                <span class="ttu-capacity-icon">🧳</span>
                                <span><?php echo esc_html($vehicle[\'luggage\']); ?> Luggage</span>
                            </div>
                        </div>
                        <div class="ttu-vehicle-features">
                            <?php if (!empty($vehicle[\'description\'])): ?>
                                <span><?php echo esc_html($vehicle[\'description\']); ?></span>
                            <?php endif; ?>
                        </div>
                        <a href="#booking-modal" class="ttu-vehicle-cta book-now-btn">Book Now</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>');
    }
    
    // Create booking form template
    $booking_form_template = $templates_dir . '/booking-form.php';
    if (!file_exists($booking_form_template)) {
        file_put_contents($booking_form_template, '<?php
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
                            $vehicles = get_option(\'ttu_vehicles\', array());
                            foreach ($vehicles as $vehicle):
                                if (!empty($vehicle[\'active\'])):
                            ?>
                                <option value="<?php echo esc_attr($vehicle[\'name\']); ?>">
                                    <?php echo esc_html($vehicle[\'name\']); ?> (€<?php echo esc_html($vehicle[\'short_price\']); ?>)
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
        </div>');
    }
    
    // Create contact form template
    $contact_form_template = $templates_dir . '/contact-form.php';
    if (!file_exists($contact_form_template)) {
        file_put_contents($contact_form_template, '<?php
        // Custom contact form template without Elementor
        ?>
        <div class="ttu-contact-form-container">
            <form class="ttu-contact-form" id="ttu-contact-form">
                <div class="form-row">
                    <div class="form-group">
                        <label for="contact_name">Name</label>
                        <input type="text" id="contact_name" name="contact_name" required>
                    </div>
                    <div class="form-group">
                        <label for="contact_email">Email</label>
                        <input type="email" id="contact_email" name="contact_email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="contact_phone">Phone</label>
                    <input type="tel" id="contact_phone" name="contact_phone">
                </div>
                
                <div class="form-group">
                    <label for="contact_message">Message</label>
                    <textarea id="contact_message" name="contact_message" rows="5" required></textarea>
                </div>
                
                <button type="submit" class="ttu-submit-btn">Send Message</button>
            </form>
        </div>');
    }
}

