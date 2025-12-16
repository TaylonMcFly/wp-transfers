<?php
/**
 * The header for Astra Child Theme
 * 
 * Этот заголовок включает:
 * - Систему языкового переключателя с поддержкой 5 языков
 * - Информационную панель с ключевыми преимуществами (appointment-bar)
 * - Навигационное меню
 * - Все элементы локализованы через data-i18n атрибуты
 * 
 * Важно: Нет избыточного переноса данных из languages.json
 */
$current_url = home_url( add_query_arg( null, null ) );
function is_active_menu($slug) {
    $current_path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $slug = trim($slug, '/');
    return ($slug === '' && $current_path === '') || strpos($current_path, $slug) === 0;
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php astra_body_top(); ?>
<header>
    <div class="site-branding">
        <div class="header-left">
            <div class="site-title" data-i18n="title">
                <!-- Текст будет заменен скриптом перевода -->
            </div>
        </div>
        <div class="header-right">
            <!-- lang switcher -->
            <div class="lang-switcher-container">
                <div class="lang-switcher">
                    <button id="current-lang-btn">
                        <span id="current-lang-flag"></span>
                        <span id="current-lang-label"></span>
                    </button>
                    <!-- Важно: Используем id вместо класса для правильной работы скрипта -->
                    <ul id="lang-dropdown" class="lang-dropdown">
                        <li data-lang="en">🇺🇸 English (US)</li>
                        <li data-lang="fr">🇫🇷 Français</li>
                        <li data-lang="ru">🇷🇺 Русский</li>
                        <li data-lang="es">🇪🇸 Español</li>
                        <li data-lang="pt">🇵🇹 Português</li>
                    </ul>
                </div>
            </div>
            <!-- Payment info -->
            <div class="payment-info">
                <?php 
                // Проверяем существование файла cards.webp
                $cards_image = get_stylesheet_directory() . '/assets/img/cards.webp';
                if (file_exists($cards_image)) {
                    echo '<img src="' . get_stylesheet_directory_uri() . '/assets/img/cards.webp" alt="Accepted Cards" />';
                } else {
                    echo '<div class="no-cards-image" style="width: 250px; height: 27px; background: #f5f5f5; border: 1px solid #ddd; display: flex; align-items: center; justify-content: center; color: #666; font-size: 12px;">Cards image not found</div>';
                    error_log('Tay Astra Child: cards.webp image is missing');
                }
                ?>
            </div>
        </div>
    </div>
    
    <!-- Appointment Bar - Ключевые преимущества -->
    <div class="appointment-bar">
        <div class="appointment-container">
            <div class="appointment-item">
                <div class="appointment-icon">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4.5V19a1 1 0 0 0 1 1h15M7 14l4-4 4 4 5-5m0 0h-3.207M20 9v3.207"/>
                    </svg>
                </div>
                <div class="appointment-text">
                    <strong data-i18n="appointment_airport_specialist"></strong>
                    <span data-i18n="appointment_airport_specialist_desc"></span>
                </div>
            </div>
            <div class="appointment-item">
                <div class="appointment-icon">
                    <svg class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 9h3m-3 3h3m-3 3h3m-6 1c-.306-.613-.933-1-1.618-1H7.618c-.685 0-1.312.387-1.618 1M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Zm7 5a2 2 0 1 1-4 0 2 2 0 0 1 4 0Z"/>
                    </svg>
                </div>
                <div class="appointment-text">
                    <strong data-i18n="appointment_officially_licensed"></strong>
                    <span data-i18n="appointment_officially_licensed_desc"></span>
                </div>
            </div>
            <div class="appointment-item">
                <div class="appointment-icon">
                    <svg class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9.5 11.5 11 13l4-3.5M12 20a16.405 16.405 0 0 1-5.092-5.804A16.694 16.694 0 0 1 5 6.666L12 4l7 2.667a16.695 16.695 0 0 1-1.908 7.529A16.406 16.406 0 0 1 12 20Z"/>
                    </svg>
                </div>
                <div class="appointment-text">
                    <strong data-i18n="appointment_trusted_provider"></strong>
                    <span data-i18n="appointment_trusted_provider_desc"></span>
                </div>
            </div>
            <div class="appointment-item call-center">
                <div class="appointment-icon">
                    <svg class="w-[30px] h-[30px] text-gray-800 dark:text-white" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.427 14.768 17.2 13.542a1.733 1.733 0 0 0-2.45 0l-.613.613a1.732 1.732 0 0 1-2.45 0l-1.838-1.84a1.735 1.735 0 0 1 0-2.452l.612-.613a1.735 1.735 0 0 0 0-2.452L9.237 5.572a1.6 1.6 0 0 0-2.45 0c-3.223 3.2-1.702 6.896 1.519 10.117 3.22 3.221 6.914 4.745 10.12 1.535a1.601 1.601 0 0 0 0-2.456Z"/>
                    </svg>
                </div>
                <div class="appointment-text">
                    <strong data-i18n="appointment_call_center"></strong>
                    <a href="tel:+4917662948160" data-i18n="appointment_call_center_phone"></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Navigation Bar -->
    <nav class="nav-bar" role="navigation" aria-label="Main navigation">
        <div class="nav-container">
            <ul id="nav-menu" class="nav-menu">
                <li>
                    <a href="/" class="<?php echo is_active_menu('') ? 'active' : ''; ?>" data-i18n="nav_home"></a>
                </li>
                <li class="menu-item-has-children">
                    <a href="/book/" class="<?php echo is_active_menu('book') ? 'active' : ''; ?>" data-i18n="nav_bookings"></a>
                    <ul class="sub-menu">
                    </ul>
                </li>
                <li>
                    <a href="/areas-covered/" class="<?php echo is_active_menu('areas-covered') ? 'active' : ''; ?>" data-i18n="nav_areas_covered"></a>
                </li>
                <li>
                    <a href="/contact/" class="<?php echo is_active_menu('contact') ? 'active' : ''; ?>" data-i18n="nav_contact_us"></a>
                </li>
                <li>
                    <a href="/privacy-policy/" class="<?php echo is_active_menu('privacy-policy') ? 'active' : ''; ?>" data-i18n="nav_privacy"></a>
                </li>
                <!-- Book button that triggers the modal -->
                <li class="book-now-li">
                    <a href="#" class="book-btn" data-i18n="book_now">Book Now</a>
                </li>
            </ul>
            <!-- Mobile Menu Toggle -->
            <button class="mobile-toggle" id="mobileMenuToggle" aria-controls="nav-menu" aria-expanded="false" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <div class="menu-overlay"></div>
        </div>
    </nav>
</header>
<main role="main">