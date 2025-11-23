<?php
/**
 * Plugin Name: TTU Site Importer & Demo Content
 * Description: Импортирует структуру сайта из JSON и создает демо-страницы с шаблонным контентом для Taylon Transfer Ultimate и Tay Astra Child Theme.
 * Version: 1.0.5
 * Author: Taylon McFly (адаптировано)
 * Text Domain: ttu-site-importer
 */

defined( 'ABSPATH' ) || exit;

define( 'TTU_IMPORTER_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'TTU_IMPORTER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

require_once TTU_IMPORTER_PLUGIN_DIR . 'includes/class-ttu-importer.php';

class TTU_Site_Importer_Plugin {

    public function __construct() {
        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'admin_post_ttu_import_site_structure', array( $this, 'handle_import' ) );
        // Регистрация шорткодов для блоков
        add_shortcode( 'ttu_faq_block', array( $this, 'render_faq_shortcode' ) );
        add_shortcode( 'ttu_testimonials_block', array( $this, 'render_testimonials_shortcode' ) );
    }

    public function add_admin_menu() {
        add_management_page(
            __( 'Импорт структуры сайта', 'ttu-site-importer' ),
            __( 'Импорт сайта', 'ttu-site-importer' ),
            'manage_options',
            'ttu-site-importer',
            array( $this, 'admin_page' )
        );
    }

    public function admin_page() {
        ?>
        <div class="wrap">
            <h1><?php _e( 'Импорт структуры сайта и демо-контента', 'ttu-site-importer' ); ?></h1>
            <?php if ( isset( $_GET['imported'] ) && $_GET['imported'] == '1' ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php _e( 'Структура сайта и демо-контент успешно импортированы!', 'ttu-site-importer' ); ?></p>
                </div>
            <?php endif; ?>
            <p><?php _e( 'Этот инструмент создаст все страницы из файла структуры и наполнит их шаблонным контентом.', 'ttu-site-importer' ); ?></p>
            <form method="post" action="<?php echo admin_url( 'admin-post.php' ); ?>">
                <?php wp_nonce_field( 'ttu_import_structure', 'ttu_import_nonce' ); ?>
                <input type="hidden" name="action" value="ttu_import_site_structure">
                <?php submit_button( __( 'Импортировать структуру и демо-контент', 'ttu-site-importer' ) ); ?>
            </form>
        </div>
        <?php
    }

    public function handle_import() {
        if ( ! current_user_can( 'manage_options' ) || ! wp_verify_nonce( $_POST['ttu_import_nonce'], 'ttu_import_structure' ) ) {
            wp_die( __( 'У вас нет прав для выполнения этой операции.', 'ttu-site-importer' ) );
        }

        $importer = new TTU_Importer();
        $importer->run();

        wp_redirect( admin_url( 'tools.php?page=ttu-site-importer&imported=1' ) );
        exit;
    }

    // --- Шорткоды для блоков ---
    public function render_faq_shortcode( $atts ) {
        ob_start();
        if ( file_exists( TTU_IMPORTER_PLUGIN_DIR . 'templates/faq-block.php' ) ) {
            include TTU_IMPORTER_PLUGIN_DIR . 'templates/faq-block.php';
        }
        return ob_get_clean();
    }

    public function render_testimonials_shortcode( $atts ) {
        ob_start();
        if ( file_exists( TTU_IMPORTER_PLUGIN_DIR . 'templates/testimonials-block.php' ) ) {
            include TTU_IMPORTER_PLUGIN_DIR . 'templates/testimonials-block.php';
        }
        return ob_get_clean();
    }
}

new TTU_Site_Importer_Plugin();
