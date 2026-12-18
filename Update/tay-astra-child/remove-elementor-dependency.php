<?php
/**
 * Улучшенная оптимизация загрузки ресурсов Elementor
 * 
 * Этот файл отвечает за:
 * - Условную загрузку CSS/JS Elementor только на страницах, где они необходимы
 * - Оптимизацию загрузки jQuery для повышения производительности
 * - Решение проблемы с аргументами функции в редакторе Elementor
 */

/**
 * Проверяет использование Elementor на странице с улучшенной логикой
 */
function is_elementor_used_on_page_tay($post_id = null) {
    // Проверяем контекст, чтобы избежать ошибок в редакторе
    if (is_admin() || (isset($_GET['action']) && $_GET['action'] === 'elementor') || wp_doing_ajax()) {
        // В редакторе всегда возвращаем true, чтобы ресурсы Elementor были доступны
        return true;
    }
    
    // Если ID не передан, пытаемся получить из глобальной переменной
    if ($post_id === null) {
        global $post;
        $post_id = !empty($post->ID) ? $post->ID : get_the_ID();
    }
    
    // Если не удалось получить ID, возвращаем false
    if (!$post_id) {
        return false;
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
    // Проверяем наличие шорткода Elementor
    elseif (has_shortcode(get_post_field('post_content', $post_id), 'elementor') || 
            strpos(get_post_field('post_content', $post_id), '[elementor') !== false) {
        $result = true;
    }
    // Проверяем шаблон страницы
    elseif (get_page_template_slug($post_id) && strpos(get_page_template_slug($post_id), 'elementor') !== false) {
        $result = true;
    }
    // Проверяем через API Elementor
    elseif (class_exists('\\Elementor\\Plugin')) {
        $document = \Elementor\Plugin::$instance->documents->get($post_id);
        if ($document && $document->is_built_with_elementor()) {
            $result = true;
        }
    }
    
    // Кэшируем результат
    wp_cache_set($cache_key, $result, 'performance', 900);
    return $result;
}

/**
 * Условная загрузка ресурсов Elementor
 */
function optimize_elementor_and_jquery_loading() {
    // В редакторе Elementor или AJAX запросах не применяем оптимизации
    if (is_admin() || (isset($_GET['action']) && $_GET['action'] === 'elementor') || wp_doing_ajax()) {
        return;
    }
    
    global $post;
    $post_id = !empty($post->ID) ? $post->ID : get_the_ID();
    
    // Если не удалось определить ID поста, выходим
    if (!$post_id) {
        return;
    }
    
    // Проверяем использование Elementor с полученным ID
    if (!is_elementor_used_on_page_tay($post_id)) {
        add_action('wp_enqueue_scripts', 'disable_elementor_assets', 100);
    } else {
        add_action('wp_enqueue_scripts', 'load_minimal_elementor_assets', 100);
    }
}
add_action('wp_enqueue_scripts', 'optimize_elementor_and_jquery_loading', 100);

/**
 * Отключение всех ресурсов Elementor
 */
function disable_elementor_assets() {
    // Отключаем все CSS Elementor
    wp_dequeue_style('elementor-frontend');
    wp_dequeue_style('elementor-global');
    
    // Отключаем CSS для конкретного поста
    $current_post_id = get_the_ID();
    if ($current_post_id) {
        wp_dequeue_style('elementor-post-' . $current_post_id);
    }
    
    // Отключаем все JS Elementor
    wp_dequeue_script('elementor-frontend');
    wp_dequeue_script('elementor-waypoints');
}

/**
 * Загрузка минимально необходимых ресурсов Elementor
 */
function load_minimal_elementor_assets() {
    // Оставляем только критические стили Elementor
    wp_dequeue_script('elementor-frontend');
}
