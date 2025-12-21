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
        <div class="wrap ttu-importer-page">
            <h1 class="wp-heading-inline"><?php _e( 'TTU Site Importer', 'ttu-site-importer' ); ?></h1>
            <hr class="wp-header-end">
            
            <div class="ttu-importer-header">
                <div class="ttu-importer-header-content">
                    <h2><?php _e( 'Импорт структуры сайта и демо-контента', 'ttu-site-importer' ); ?></h2>
                    <p><?php _e( 'Этот инструмент создаст все страницы из файла структуры и наполнит их шаблонным контентом.', 'ttu-site-importer' ); ?></p>
                </div>
            </div>
            
            <?php if ( isset( $_GET['imported'] ) && $_GET['imported'] == '1' ) : ?>
                <div class="notice notice-success is-dismissible">
                    <p><?php _e( 'Структура сайта и демо-контент успешно импортированы!', 'ttu-site-importer' ); ?></p>
                </div>
            <?php endif; ?>
            
            <div class="ttu-importer-content">
                <div class="ttu-importer-card">
                    <div class="ttu-importer-card-header">
                        <h3><?php _e( 'Импорт сайта', 'ttu-site-importer' ); ?></h3>
                        <p><?php _e( 'Нажмите кнопку ниже, чтобы импортировать структуру сайта и демо-контент.', 'ttu-site-importer' ); ?></p>
                    </div>
                    
                    <div class="ttu-importer-card-body">
                        <form method="post" action="<?php echo admin_url( 'admin-post.php' ); ?>" class="ttu-importer-form">
                            <?php wp_nonce_field( 'ttu_import_structure', 'ttu_import_nonce' ); ?>
                            <input type="hidden" name="action" value="ttu_import_site_structure">
                            
                            <div class="ttu-importer-info">
                                <h4><?php _e( 'Что будет импортировано:', 'ttu-site-importer' ); ?></h4>
                                <ul>
                                    <li><?php _e( 'Основные страницы (Главная, Услуги, Цены, О нас, Блог, FAQ, Контакты)', 'ttu-site-importer' ); ?></li>
                                    <li><?php _e( 'Страницы услуг (Трансферы в/из аэропорта, междугородние перевозки и т.д.)', 'ttu-site-importer' ); ?></li>
                                    <li><?php _e( 'Страницы маршрутов (внутри Германии и международные)', 'ttu-site-importer' ); ?></li>
                                    <li><?php _e( 'Шаблонный контент для всех страниц', 'ttu-site-importer' ); ?></li>
                                </ul>
                            </div>
                            
                            <?php submit_button( 
                                __( 'Импортировать структуру и демо-контент', 'ttu-site-importer' ), 
                                'primary', 
                                'submit', 
                                false, 
                                array( 'class' => 'ttu-importer-button' )
                            ); ?>
                        </form>
                    </div>
                </div>
                
                <div class="ttu-importer-sidebar">
                    <div class="ttu-importer-card">
                        <div class="ttu-importer-card-header">
                            <h3><?php _e( 'Информация', 'ttu-site-importer' ); ?></h3>
                        </div>
                        <div class="ttu-importer-card-body">
                            <p><?php _e( 'После импорта будут созданы все необходимые страницы с шаблонным контентом. Вы можете отредактировать их позже через админку WordPress.', 'ttu-site-importer' ); ?></p>
                            <p><strong><?php _e( 'Внимание:', 'ttu-site-importer' ); ?></strong> <?php _e( 'Если страницы уже существуют, они будут обновлены.', 'ttu-site-importer' ); ?></p>
                        </div>
                    </div>
                    
                    <div class="ttu-importer-card">
                        <div class="ttu-importer-card-header">
                            <h3><?php _e( 'Дополнительные действия', 'ttu-site-importer' ); ?></h3>
                        </div>
                        <div class="ttu-importer-card-body">
                            <p><?php _e( 'После импорта рекомендуется:', 'ttu-site-importer' ); ?></p>
                            <ul>
                                <li><?php _e( 'Проверить меню сайта', 'ttu-site-importer' ); ?></li>
                                <li><?php _e( 'Настроить виджеты и сайдбары', 'ttu-site-importer' ); ?></li>
                                <li><?php _e( 'Проверить SEO настройки', 'ttu-site-importer' ); ?></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <style>
                .ttu-importer-page {
                    background: #f0f0f1;
                    padding: 20px;
                }
                
                .ttu-importer-header {
                    background: #fff;
                    border-left: 4px solid #007cba;
                    padding: 20px;
                    margin-bottom: 20px;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                }
                
                .ttu-importer-content {
                    display: flex;
                    gap: 20px;
                    flex-wrap: wrap;
                }
                
                .ttu-importer-card {
                    background: #fff;
                    border: 1px solid #ccd0d4;
                    box-shadow: 0 1px 3px rgba(0,0,0,0.1);
                    margin-bottom: 20px;
                }
                
                .ttu-importer-card-header {
                    padding: 20px;
                    border-bottom: 1px solid #ccd0d4;
                }
                
                .ttu-importer-card-header h3 {
                    margin: 0 0 10px 0;
                    font-size: 1.3em;
                }
                
                .ttu-importer-card-body {
                    padding: 20px;
                }
                
                .ttu-importer-info {
                    background: #f9f9f9;
                    border-left: 4px solid #007cba;
                    padding: 15px;
                    margin-bottom: 20px;
                }
                
                .ttu-importer-info h4 {
                    margin-top: 0;
                }
                
                .ttu-importer-info ul {
                    margin-bottom: 0;
                }
                
                .ttu-importer-button.button-primary {
                    background: #007cba;
                    border-color: #007cba;
                    height: 40px;
                    line-height: 40px;
                    padding: 0 20px;
                    font-size: 16px;
                }
                
                .ttu-importer-sidebar {
                    flex: 1;
                    min-width: 300px;
                }
                
                .ttu-importer-sidebar .ttu-importer-card {
                    margin-bottom: 20px;
                }
                
                @media (max-width: 768px) {
                    .ttu-importer-content {
                        flex-direction: column;
                    }
                    
                    .ttu-importer-sidebar {
                        min-width: 100%;
                    }
                }
            </style>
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
