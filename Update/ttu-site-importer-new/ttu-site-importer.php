<?php
/**
 * Plugin Name: TTU Site Importer (New)
 * Description: Импортирует и генерирует страницы для TTU с новыми компонентами.
 * Version: 1.0.0
 * Text Domain: ttu-site-importer-new
 */
if (!defined('ABSPATH')) exit;

define('TTU_NEW_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('TTU_NEW_PLUGIN_URL', plugin_dir_url(__FILE__));

class TTU_Site_Importer_New {
    public static function init() {
        register_activation_hook(__FILE__, [__CLASS__, 'activate']);
        add_action('plugins_loaded', [__CLASS__, 'load_textdomain']);
        add_action('init', [__CLASS__, 'register_shortcodes']);
        add_action('wp_enqueue_scripts', [__CLASS__, 'enqueue_assets']);
    }

    public static function activate() {
        flush_rewrite_rules();
    }

    public static function load_textdomain() {
        load_plugin_textdomain('ttu-site-importer-new', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }

    public static function register_shortcodes() {
        add_shortcode('ttu_hero_block', [__CLASS__, 'render_hero_block']);
        add_shortcode('book_now_btn', [__CLASS__, 'render_book_now_btn']);
    }

    public static function enqueue_assets() {
        wp_enqueue_style('ttu-hero-styles', TTU_NEW_PLUGIN_URL . 'assets/css/hero.css', [], '1.0.0');
        wp_enqueue_script('ttu-hero-scripts', TTU_NEW_PLUGIN_URL . 'assets/js/hero.js', ['jquery'], '1.0.0', true);
    }

    public static function render_hero_block() {
        ob_start();
        include TTU_NEW_PLUGIN_DIR . 'templates/hero-block.php';
        return ob_get_clean();
    }

    public static function render_book_now_btn() {
        ob_start();
        include TTU_NEW_PLUGIN_DIR . 'templates/book-now-btn.php';
        return ob_get_clean();
    }
}

TTU_Site_Importer_New::init();