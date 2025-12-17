<?php
/**
 * Theme functions for Tay Astra Child Theme
 * 
 * @package Tay Astra Child
 * @version 1.0.0
 * 
 * Этот файл отвечает за:
 * - Оптимизацию загрузки стилей и скриптов
 * - Локализацию (языковой переключатель)
 * - Настройку шаблона
 * - Исправление конфликтов с Elementor
 */
// Remove unnecessary scripts and styles
add_action('init', function() {
    // Disable Gutenberg block styles
    add_filter('use_block_editor_for_post', '__return_false', 10);
    // Disable emoji scripts
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    add_filter('emoji_svg_url', '__return_false');
}, 5);

// Handle CSS optimization
add_action('wp_enqueue_scripts', function() {
    // Dequeue unnecessary styles
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('wc-block-style');
    
    // Dequeue Astra theme scripts if not needed
    wp_dequeue_script('astra-theme-js');
    wp_dequeue_script('astra-addon-js');
    
    // Dequeue jQuery if not required by theme/plugins
    if (!is_admin()) {
        // wp_deregister_script('jquery');
    }
    
    // Enqueue consolidated design styles
    wp_enqueue_style(
        'tay-consolidated-design',
        get_stylesheet_directory_uri() . '/assets/css/consolidated-design.css',
        [],
        filemtime(get_stylesheet_directory() . '/assets/css/consolidated-design.css')
    );
}, 20);

// Load theme styles with async loading
add_action('wp_enqueue_scripts', function() {
    // Theme styles
    wp_enqueue_style(
        'tay-custom-css', 
        get_stylesheet_directory_uri() . '/assets/css/custom.css', 
        [], 
        filemtime(get_stylesheet_directory() . '/assets/css/custom.css') // Version based on file modification time
    );
    
    // Responsive overrides
    wp_enqueue_style(
        'tay-responsive-overrides',
        get_stylesheet_directory_uri() . '/assets/css/responsive-overrides.css',
        ['tay-custom-css'], // depend on custom.css
        filemtime(get_stylesheet_directory() . '/assets/css/responsive-overrides.css')
    );
    
    // Font Awesome (load only solid icons to reduce size)
    wp_enqueue_style(
        'font-awesome', 
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/solid.min.css', 
        [], 
        '6.5.0'
    );
}, 30);

// Make CSS loading asynchronous
add_filter('style_loader_tag', function($tag, $handle, $href) {
    $async_styles = ['tay-custom-css', 'font-awesome'];
    if (in_array($handle, $async_styles)) {
        return "<link rel='preload' as='style' href='$href' onload=\"this.onload=null;this.rel='stylesheet'\">" . 
               "<noscript><link rel='stylesheet' href='$href'></noscript>";
    }
    return $tag;
}, 10, 3);

// Add critical CSS inlining
function add_critical_css() {
    if (is_front_page() || is_home()) {
        echo '<style type="text/css">';
        echo file_get_contents(get_stylesheet_directory() . '/assets/css/critical.css');
        echo '</style>';
    }
}
add_action('wp_head', 'add_critical_css', 1);

// Add resource hints
function add_resource_hints() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    echo '<link rel="preconnect" href="https://maps.googleapis.com">';
    echo '<link rel="preconnect" href="https://maps.gstatic.com" crossorigin>';
}
add_action('wp_head', 'add_resource_hints');

// Optimize image loading
function optimize_images($content) {
    return str_replace('<img ', '<img loading="lazy" ', $content);
}
add_filter('the_content', 'optimize_images');

// Versioning with hashes for cache busting
function theme_versioned_asset($asset_path) {
  $full_path = get_stylesheet_directory() . $asset_path;
  $version = file_exists($full_path) ? filemtime($full_path) : time();
  return get_stylesheet_directory_uri() . $asset_path . '?ver=' . $version;
}

// Function to add long-term caching headers
function add_cache_headers_htaccess($rules) {
    $cache_rules = "
# BEGIN Cache Headers
<IfModule mod_expires.c>
    ExpiresActive on
    ExpiresByType text/css \"access plus 1 year\"
    ExpiresByType application/javascript \"access plus 1 year\"
    ExpiresByType application/x-javascript \"access plus 1 year\"
    ExpiresByType image/jpg \"access plus 1 year\"
    ExpiresByType image/jpeg \"access plus 1 year\"
    ExpiresByType image/gif \"access plus 1 year\"
    ExpiresByType image/png \"access plus 1 year\"
    ExpiresByType image/webp \"access plus 1 year\"
    ExpiresByType image/svg+xml \"access plus 1 year\"
    ExpiresByType image/x-icon \"access plus 1 year\"
</IfModule>

<IfModule mod_headers.c>
    <filesMatch \"\\.(css|js|jpg|jpeg|png|gif|webp|svg|ico)$\">
        Header set Cache-Control \"public, max-age=31536000, immutable\"
    </filesMatch>
</IfModule>
# END Cache Headers
";
    return $cache_rules . $rules;
}
add_filter('mod_rewrite_rules', 'add_cache_headers_htaccess');

// Handle JavaScript optimization
add_action('wp_enqueue_scripts', function() {
    // Theme custom script (only if file exists)
    $custom_js_path = get_stylesheet_directory() . '/assets/js/custom.js';
    if (file_exists($custom_js_path)) {
        wp_enqueue_script(
            'tay-custom-js',
            get_stylesheet_directory_uri() . '/assets/js/custom.js',
            [], 
            filemtime($custom_js_path),
            true
        );
        
        // Make the script load with defer attribute
        wp_script_add_data('tay-custom-js', 'strategy', 'defer');
        
        // === Локализация для языкового переключателя ===
        $lang_file_path = get_stylesheet_directory() . '/languages.json';
        
        // Get only the current language data instead of the full file
        $current_lang = get_current_lang();
        $lang_data = [];
        if (file_exists($lang_file_path)) {
            $all_lang_data = json_decode(file_get_contents($lang_file_path), true);
            if (isset($all_lang_data[$current_lang])) {
                $lang_data = $all_lang_data[$current_lang];
            }
        }
        
        // Локализация для custom.js with only current language data
        wp_localize_script('tay-custom-js', 'T4A_LANG_DATA', array(
            'current_lang' => $current_lang,
            'lang_data' => $lang_data,
            'lang_url' => get_stylesheet_directory_uri() . '/languages.json',
            'plugin_lang_url' => get_stylesheet_directory_uri() . '/languages.json'
        ));
        
        // Локализация AJAX для custom.js
        wp_localize_script('tay-custom-js', 'T4A_AJAX', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('t4a-ajax-nonce')
        ));
        // === Конец локализации ===
    }
    
    // Responsive design script
    $responsive_js_path = get_stylesheet_directory() . '/assets/js/responsive-design.js';
    if (file_exists($responsive_js_path)) {
        wp_enqueue_script(
            'tay-responsive-design',
            get_stylesheet_directory_uri() . '/assets/js/responsive-design.js',
            ['tay-custom-js'], // depend on custom.js to ensure it runs after
            filemtime($responsive_js_path),
            true
        );
        
        // Make the script load with defer attribute
        wp_script_add_data('tay-responsive-design', 'strategy', 'defer');
    }
    
    // Booking modal script
    $booking_modal_path = get_stylesheet_directory() . '/assets/js/booking-modal.js';
    if (file_exists($booking_modal_path)) {
        wp_enqueue_script(
            'tay-booking-modal',
            get_stylesheet_directory_uri() . '/assets/js/booking-modal.js',
            ['jquery'], 
            filemtime($booking_modal_path),
            true
        );
        
        // Make the script load with defer attribute
        wp_script_add_data('tay-booking-modal', 'strategy', 'defer');
        
        // Localize booking modal script with same data as custom.js
        wp_localize_script('tay-booking-modal', 'T4A_LANG_DATA', array(
            'current_lang' => $current_lang,
            'lang_data' => $lang_data,
            'lang_url' => get_stylesheet_directory_uri() . '/languages.json',
            'plugin_lang_url' => get_stylesheet_directory_uri() . '/languages.json'
        ));
        
        wp_localize_script('tay-booking-modal', 'T4A_AJAX', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('t4a-ajax-nonce')
        ));
    }
});

// Add defer attribute to scripts that don't have dependencies
function add_defer_to_scripts($tag, $handle) {
    // List of scripts to defer
    $scripts_to_defer = array(
        'tay-custom-js',
        'tay-booking-modal',
        'font-awesome'
    );
    
    foreach($scripts_to_defer as $script) {
        if ($handle === $script) {
            return str_replace(' src', ' defer src', $tag);
        }
    }
    
    return $tag;
}
add_filter('script_loader_tag', 'add_defer_to_scripts', 10, 2);

// Defer JavaScript loading
add_filter('script_loader_tag', function($tag, $handle) {
    $defer_scripts = ['tay-custom-js'];
    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src=', ' defer src=', $tag);
    }
    return $tag;
}, 10, 2);



// Optimize Google Maps loading
function optimize_google_maps_loading() {
    if (is_page_template('route-map.php') || has_shortcode(get_post()->post_content, 'ttu_route_map')) {
        echo '<script>
        function loadGoogleMapsAPI() {
            const script = document.createElement("script");
            script.src = "https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&libraries=places&callback=initMap";
            script.async = true;
            script.defer = true;
            document.head.appendChild(script);
        }
        // Load maps when needed
        document.addEventListener("DOMContentLoaded", function() {
            const mapElement = document.getElementById("ttu-interactive-map");
            if (mapElement) {
                // Load when user scrolls to map
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            loadGoogleMapsAPI();
                            observer.unobserve(mapElement);
                        }
                    });
                });
                observer.observe(mapElement);
            }
        });
        </script>';
    }
}
add_action('wp_footer', 'optimize_google_maps_loading');

// Remove query strings from static resources
function remove_script_version($src) {
    return remove_query_arg('ver', $src);
}
add_filter('script_loader_src', 'remove_script_version');
add_filter('style_loader_src', 'remove_script_version');

// Add AJAX handler to get vehicles
add_action('wp_ajax_get_vehicles', 'get_vehicles_callback');
add_action('wp_ajax_nopriv_get_vehicles', 'get_vehicles_callback');

function get_vehicles_callback() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['_ajax_nonce'], 't4a-ajax-nonce')) {
        wp_die('Security check failed');
    }
    
    // Get vehicles from the TTU plugin
    $vehicles = get_option('ttu_vehicles', []);
    
    // Filter active vehicles
    $active_vehicles = [];
    foreach ($vehicles as $vehicle) {
        if (!empty($vehicle['active'])) {
            $active_vehicles[] = array(
                'id' => sanitize_text_field($vehicle['name']),
                'name' => sanitize_text_field($vehicle['name']),
                'short_price' => floatval($vehicle['short_price']),
                'long_price' => floatval($vehicle['long_price']),
                'passengers' => intval($vehicle['passengers']),
                'luggage' => intval($vehicle['luggage']),
                'description' => sanitize_text_field($vehicle['description'])
            );
        }
    }
    
    wp_send_json_success($active_vehicles);
}
function get_current_lang() {
    // Priority: GET parameter > Cookie > Browser > Default
    $supported_langs = ['en', 'fr', 'ru', 'es', 'pt'];
    
    // Check GET parameter
    if (isset($_GET['lang']) && in_array($_GET['lang'], $supported_langs)) {
        $lang = sanitize_text_field($_GET['lang']);
        setcookie('lang', $lang, time() + 3600 * 24 * 30, '/');
        return $lang;
    }
    
    // Check cookie
    if (isset($_COOKIE['lang']) && in_array($_COOKIE['lang'], $supported_langs)) {
        return sanitize_text_field($_COOKIE['lang']);
    }
    
    // Check browser language
    $browser_lang = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'en', 0, 2);
    if (in_array($browser_lang, $supported_langs)) {
        return $browser_lang;
    }
    
    // Default language
    return 'en';
}

// Set lang attribute in html tag
add_filter('language_attributes', function($output) {
    $lang = get_current_lang();
    return str_replace('lang="en"', 'lang="' . esc_attr($lang) . '"', $output);
});

function register_custom_menu() {
    register_nav_menu('primary-menu', __('Primary Menu'));
}
add_action('init', 'register_custom_menu');

// Всегда загружаем jQuery, если активирован Elementor
add_action('wp_enqueue_scripts', 'tay_astra_child_ensure_jquery_for_elementor', 5);
function tay_astra_child_ensure_jquery_for_elementor() {
    if (defined('ELEMENTOR_VERSION')) {
        wp_enqueue_script('jquery');
        wp_enqueue_script('jquery-ui-core');
    }
}

// Hide page titles when creating new pages
function hide_page_titles($content) {
    if (is_page() && !is_front_page()) {
        // Remove the page title from the content
        $content = preg_replace('/<h1[^>]*class="[^"]*entry-title[^"]*"[^>]*>.*?<\/h1>/i', '', $content, 1);
    }
    return $content;
}
add_filter('the_content', 'hide_page_titles', 1);

// Alternative method: Add CSS to hide page titles
function hide_page_titles_css() {
    echo '<style>.page .entry-header, .page .entry-title, .page-title { display: none !important; }</style>';
}
add_action('wp_head', 'hide_page_titles_css', 999);

// Исправление конфликтов с jQuery UI в Elementor
add_action('wp_footer', 'tay_astra_child_elementor_jquery_fixes');
function tay_astra_child_elementor_jquery_fixes() {
    if (defined('ELEMENTOR_VERSION')) {
        ?>
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Проверяем, загружен ли jQuery UI sortable
            if (typeof jQuery !== 'undefined' && typeof jQuery.ui !== 'undefined' && jQuery.ui.sortable) {
                // Проверяем, не переопределён ли уже sortable
                if (!jQuery.ui.sortable.prototype._t4a_fixed) {
                    var originalMouseDrag = jQuery.ui.sortable.prototype._mouseDrag;
                    jQuery.ui.sortable.prototype._mouseDrag = function(event) {
                        try {
                            return originalMouseDrag.apply(this, arguments);
                        } catch (e) {
                            console.warn('Sortable error ignored:', e);
                            return false;
                        }
                    };
                    // Помечаем как исправленный
                    jQuery.ui.sortable.prototype._t4a_fixed = true;
                }
            }
        });
        </script>
        <?php
    }
}

// Include the Elementor dependency removal script
include_once get_stylesheet_directory() . '/remove-elementor-dependency.php';

/**
 * Гарантируем загрузку jQuery в редакторе Elementor
 */
add_action('elementor/editor/before_enqueue_scripts', 'tay_astra_child_ensure_jquery_in_elementor_editor');
function tay_astra_child_ensure_jquery_in_elementor_editor() {
    wp_enqueue_script('jquery');
    wp_enqueue_script('jquery-ui-core');
}

// Optimize font loading
function optimize_font_loading() {
    // Preconnect to Google Fonts
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
    
    // Preload critical Roboto font for faster loading
    echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';
    echo '<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap"></noscript>';
    
    // Load Inter font as fallback
    echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">';
    echo '<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"></noscript>';
}
add_action('wp_head', 'optimize_font_loading', 1);

// Add font display optimization
function add_font_display_optimization() {
    echo '<style>body { font-family: Roboto, Inter, system-ui, sans-serif; }</style>';
}
add_action('wp_head', 'add_font_display_optimization', 2);



// Prevent Elementor from loading CSS on non-Elementor pages
add_action('wp_enqueue_scripts', function() {
  if (!is_page()) return;
  
  // Check if this is an Elementor page
  $post = get_post();
  if (!$post) return;
  
  $is_elementor_page = get_post_meta($post->ID, '_elementor_edit_mode', true);
  $has_elementor_data = get_post_meta($post->ID, '_elementor_data', true);
  
  // Only dequeue if this page is not using Elementor
  if (!$is_elementor_page && empty($has_elementor_data)) {
    wp_dequeue_style('elementor-frontend');
    wp_dequeue_style('elementor-frontend-legacy');
    wp_dequeue_script('elementor-frontend');
  }
}, 100);

function optimize_head_cleanup() {
    // Remove generator meta tag
    remove_action('wp_head', 'wp_generator');
    
    // Remove shortlink
    remove_action('wp_head', 'wp_shortlink_wp_head');
    
    // Remove REST API link
    remove_action('wp_head', 'rest_output_link_wp_head', 10);
    
    // Remove WLW manifest
    remove_action('wp_head', 'wlwmanifest_link');
    
    // Remove RSD link
    remove_action('wp_head', 'rsd_link');
    
    // Remove emoji stuff
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
}
add_action('init', 'optimize_head_cleanup', 100);

// Optimize CSS delivery by inlining critical CSS
function inline_critical_css() {
    if (is_front_page() || is_home()) {
        $critical_css = get_stylesheet_directory() . '/assets/css/critical.css';
        if (file_exists($critical_css)) {
            echo '<style>' . file_get_contents($critical_css) . '</style>';
        }
    }
}
add_action('wp_head', 'inline_critical_css', 2);

// Load non-critical CSS asynchronously
function load_non_critical_css() {
  if (wp_is_mobile()) {
    echo '<link rel="stylesheet" href="' . get_stylesheet_directory_uri() . '/assets/css/non-critical.css" media="print" onload="this.media=\'all\'">';
  }
}
add_action('wp_head', 'load_non_critical_css', 99);

// Preload critical resources
function preload_critical_resources() {
  echo '<link rel="preload" href="' . get_stylesheet_directory_uri() . '/assets/fonts/inter.woff2" as="font" type="font/woff2" crossorigin>';
  echo '<link rel="preload" href="' . get_stylesheet_directory_uri() . '/assets/js/main.min.js" as="script">';
}
add_action('wp_head', 'preload_critical_resources');

// Minify HTML output
function minify_html($html) {
  $search = [
    '/\>[^\S ]+/s',  // strip whitespaces after tags, except space
    '/[^\S ]+\</s',  // strip whitespaces before tags, except space
    '/(\s)+/s',      // shorten multiple whitespace sequences
    '/<!--(.|\s)*?-->/' // remove HTML comments
  ];
  $replace = [
    '>',
    '<',
    '\\1',
    ''
  ];
  return preg_replace($search, $replace, $html);
}

if (!is_admin()) {
  ob_start('minify_html');
}

/**
 * Оптимизация загрузки jQuery и Elementor ресурсов
 */
function optimize_elementor_and_jquery_loading() {
    // Отложенная загрузка jQuery на страницах без Elementor
    if (!is_admin() && !is_elementor_editor() && !doing_action('elementor/editor/before_enqueue_scripts')) {
        // Проверяем, используется ли Elementor на текущей странице
        if (!is_elementor_used_on_page_tay()) {
            // Удаляем jQuery, если он не нужен
            wp_dequeue_script('jquery');
            wp_deregister_script('jquery');
        }
    }
    
    // Условная загрузка ресурсов Elementor только на страницах, где они используются
    if (is_admin() || is_elementor_editor() || doing_action('elementor/editor/before_enqueue_scripts')) {
        return;
    }

    if (!is_elementor_used_on_page_tay()) {
        wp_dequeue_style('elementor-frontend');
        wp_dequeue_script('elementor-frontend');
    }
}
add_action('wp_enqueue_scripts', 'optimize_elementor_and_jquery_loading', 100);



/**
 * Проверяет, находится ли пользователь в редакторе Elementor
 */
function is_elementor_editor() {
    return isset($_GET['action']) && $_GET['action'] === 'elementor';
}

/**
 * Добавляет атрибут defer для jQuery и других JS файлов
 */
function add_defer_to_jquery($tag, $handle) {
    if ('jquery-core' === $handle || 'jquery' === $handle) {
        // Добавляем defer только если не используется Elementor или на странице без Elementor
        if (!is_elementor_used_on_page_tay()) {
            return str_replace(' src', ' defer src', $tag);
        }
    }
    return $tag;
}
add_filter('script_loader_tag', 'add_defer_to_jquery', 10, 2);

/**
 * Оптимизированный способ предзагрузки критических ресурсов
 */
function optimized_preload_resources() {
    // Предзагрузка критических CSS файлов
    echo '<link rel="preload" href="' . get_template_directory_uri() . '/assets/css/minified/main.min.css" as="style">' . "\n";
    
    // Предзагрузка jQuery если он будет использоваться
    global $post;
    if ($post && is_elementor_used_on_page_tay()) {
        echo '<link rel="preload" href="' . site_url('/wp-includes/js/jquery/jquery.min.js') . '" as="script">' . "\n";
    }
    
    // Предзагрузка Elementor CSS если используется
    if ($post && is_elementor_used_on_page_tay()) {
        echo '<link rel="preload" href="' . site_url('/wp-content/plugins/elementor/assets/css/frontend.min.css') . '" as="style">' . "\n";
    }
}
add_action('wp_head', 'optimized_preload_resources', 1);

/**
 * Улучшенная оптимизация загрузки шрифтов
 */
function enhanced_font_optimization() {
    // Заменяем предыдущую функцию оптимизации шрифтов
    echo '<link rel="preconnect" href="https://fonts.googleapis.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    
    // Прелоад самого важного начертания Roboto
    echo '<link rel="preload" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" as="style" onload="this.onload=null;this.rel=\'stylesheet\'">' . "\n";
    echo '<noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap"></noscript>' . "\n";
}
// Заменяем предыдущий хук для оптимизации шрифтов
remove_action('wp_head', 'optimize_font_loading');
add_action('wp_head', 'enhanced_font_optimization', 1);

/**
 * Дополнительные оптимизации для ускорения загрузки
 */
function additional_performance_optimizations() {
    // Удаляем ненужные CSS/JS файлы WordPress на страницах без комментариев
    if (!is_singular() || !comments_open() || !get_option('thread_comments')) {
        wp_dequeue_script('comment-reply');
    }
    
    // Оптимизация загрузки Google Fonts
    wp_dequeue_style('google-fonts-for-backup');
}
add_action('wp_enqueue_scripts', 'additional_performance_optimizations', 20);

/**
 * Асинхронная загрузка CSS файлов
 */
function load_css_asynchronously($html, $handle, $href, $media) {
    if (false !== strpos($handle, 'tay-') || false !== strpos($handle, 'elementor')) {
        $html = "<link rel='preload' as='style' onload=\"this.onload=null;this.rel='stylesheet'\" href='{$href}' media='{$media}'>";
    }
    return $html;
}
add_filter('style_loader_tag', 'load_css_asynchronously', 10, 4);


/**
 * Оптимизированная версия функции для отключения jQuery
 */
function optimized_jquery_management() {
    if (is_admin() || is_elementor_editor() || doing_action('elementor/editor/before_enqueue_scripts')) {
        return;
    }

    if (!is_elementor_used_on_page_tay()) {
        // Отключаем jQuery если не используется Elementor
        if (!wp_script_is('jquery', 'enqueued')) {
            wp_dequeue_script('jquery-core');
            wp_deregister_script('jquery');
            wp_dequeue_script('jquery-migrate');
        }
    }
}
add_action('wp_enqueue_scripts', 'optimized_jquery_management', 101);