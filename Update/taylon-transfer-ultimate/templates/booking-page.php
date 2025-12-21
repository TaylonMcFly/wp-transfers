<?php
/**
 * Шаблон страницы бронирования
 * Этот файл будет отображаться при переходе на /book
 */

// Заголовок страницы
get_header();

// Начало основного контента
echo '<div id="primary" class="content-area primary">';
echo '<main id="main" class="site-main">';

// Заголовок страницы
echo '<div class="ttu-template-wrapper">';
echo '<section class="ttu-hero-booking-page-section">';
echo '<div class="ttu-container">';
echo '<h1 class="ttu-page-title">' . __('Your Booking Details', 'taylon-transfer-ultimate') . '</h1>';
echo '<p class="ttu-hero-subtitle">' . __('Review your transfer information and manage your reservation.', 'taylon-transfer-ultimate') . '</p>';
echo '</div>';
echo '</section>';

echo '<section class="ttu-booking-details-section ttu-section ttu-bg-light">';
echo '<div class="ttu-container">';
echo '<div class="ttu-section-header">';
echo '<h2>' . __('Booking Summary', 'taylon-transfer-ultimate') . '</h2>';
echo '<p>' . __('Below are the details of your upcoming transfer. Please verify all information.', 'taylon-transfer-ultimate') . '</p>';
echo '</div>';
echo '<div class="ttu-booking-details-card">';
// Placeholder for dynamic booking details
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Booking Reference:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>TTU-XXXXXXXX</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Service Type:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>' . __('Airport Transfer', 'taylon-transfer-ultimate') . '</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Pickup Location:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>' . __('Berlin Brandenburg Airport (BER)', 'taylon-transfer-ultimate') . '</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Dropoff Location:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>' . __('Berlin City Center', 'taylon-transfer-ultimate') . '</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Date & Time:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>' . date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime('+1 day')) . '</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Vehicle Type:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>' . __('Standard Minivan', 'taylon-transfer-ultimate') . '</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Passengers:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>4</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Total Price:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span>€99.00</span>';
echo '</div>';
echo '<div class="ttu-detail-item">';
echo '<strong>' . __('Payment Status:', 'taylon-transfer-ultimate') . '</strong>';
echo '<span class="ttu-payment-status ttu-status-pending">' . __('Pending', 'taylon-transfer-ultimate') . '</span>';
echo '</div>';

echo '<div class="ttu-action-buttons ttu-flex-center">';
echo '<a href="#" class="ttu-button ttu-button-secondary">' . __('Modify Booking', 'taylon-transfer-ultimate') . '</a>';
echo '<a href="#" class="ttu-button ttu-button-danger">' . __('Cancel Booking', 'taylon-transfer-ultimate') . '</a>';
echo '</div>';
echo '</div>';
echo '</div>';
echo '</section>';

echo '<section class="ttu-contact-support-section ttu-section">';
echo '<div class="ttu-container ttu-text-center">';
echo '<h2>' . __('Need Help?', 'taylon-transfer-ultimate') . '</h2>';
echo '<p>' . __('If you have any questions or need further assistance with your booking, please do not hesitate to contact us.', 'taylon-transfer-ultimate') . '</p>';
echo '<a href="/contact-us/" class="ttu-button ttu-button-primary">' . __('Contact Support', 'taylon-transfer-ultimate') . '</a>';
echo '</div>';
echo '</section>';

echo '<style>';
echo '.ttu-template-wrapper {';
echo 'font-family: \'Roboto\', sans-serif;';
echo 'color: #333;';
echo 'line-height: 1.6;';
echo '}';
echo '.ttu-container {';
echo 'max-width: 1200px;';
echo 'margin: 0 auto;';
echo 'padding: 0 15px;';
echo '}';
echo '.ttu-section {';
echo 'padding: 80px 0;';
echo 'border-bottom: 1px solid #eee;';
echo '}';
echo '.ttu-section:last-child { border-bottom: none; }';
echo '.ttu-bg-light { background-color: #f9f9f9; }';
echo '.ttu-text-center {';
echo 'text-align: center;';
echo '}';
echo '.ttu-flex-center {';
echo 'display: flex;';
echo 'justify-content: center;';
echo 'gap: 20px;';
echo 'flex-wrap: wrap;';
echo '}';

echo '.ttu-hero-booking-page-section {';
echo 'background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url(\'https://via.placeholder.com/1920x600/007cba/ffffff?text=Booking+Page+Background\') no-repeat center center;';
echo 'background-size: cover;';
echo 'color: #fff;';
echo 'text-align: center;';
echo 'padding: 120px 0;';
echo '}';
echo '.ttu-hero-booking-page-section .ttu-page-title {';
echo 'font-size: 4em;';
echo 'margin-bottom: 20px;';
echo 'text-shadow: 2px 2px 4px rgba(0,0,0,0.5);';
echo '}';
echo '.ttu-hero-booking-page-section .ttu-hero-subtitle {';
echo 'font-size: 1.8em;';
echo 'max-width: 900px;';
echo 'margin: 0 auto;';
echo '}';
echo '.ttu-booking-details-card {';
echo 'background: #fff;';
echo 'padding: 40px;';
echo 'border-radius: 10px;';
echo 'box-shadow: 0 10px 30px rgba(0,0,0,0.1);';
echo 'max-width: 800px;';
echo 'margin: 0 auto;';
echo 'text-align: left;';
echo '}';
echo '.ttu-detail-item {';
echo 'display: flex;';
echo 'justify-content: space-between;';
echo 'padding: 10px 0;';
echo 'border-bottom: 1px dashed #eee;';
echo 'font-size: 1.1em;';
echo '}';
echo '.ttu-detail-item:last-of-type {';
echo 'border-bottom: none;';
echo 'margin-bottom: 30px;';
echo '}';
echo '.ttu-detail-item strong {';
echo 'color: #333;';
echo '}';
echo '.ttu-payment-status {';
echo 'font-weight: bold;';
echo '}';
echo '.ttu-status-pending { color: #ffc107; }';
echo '.ttu-status-confirmed { color: #28a745; }';
echo '.ttu-status-cancelled { color: #dc3545; }';

echo '.ttu-action-buttons .ttu-button {';
echo 'display: inline-block;';
echo 'padding: 12px 25px;';
echo 'text-decoration: none;';
echo 'border-radius: 5px;';
echo 'font-weight: bold;';
echo 'margin: 0 10px;';
echo 'transition: background-color 0.3s ease, border-color 0.3s ease, color 0.3s ease;';
echo '}';
echo '.ttu-button-primary {';
echo 'background-color: #007cba;';
echo 'color: #fff;';
echo 'border: 2px solid #007cba;';
echo '}';
echo '.ttu-button-primary:hover {';
echo 'background-color: #0056b3;';
echo 'border-color: #0056b3;';
echo '}';
echo '.ttu-button-secondary {';
echo 'background-color: #6c757d;';
echo 'color: #fff;';
echo 'border: 2px solid #6c757d;';
echo '}';
echo '.ttu-button-secondary:hover {';
echo 'background-color: #5a6268;';
echo 'border-color: #5a6268;';
echo '}';
echo '.ttu-button-danger {';
echo 'background-color: #dc3545;';
echo 'color: #fff;';
echo 'border: 2px solid #dc3545;';
echo '}';
echo '.ttu-button-danger:hover {';
echo 'background-color: #c82333;';
echo 'border-color: #bd2130;';
echo '}';

echo '@media (max-width: 768px) {';
echo '.ttu-hero-booking-page-section {';
echo 'padding: 80px 0;';
echo '}';
echo '.ttu-hero-booking-page-section .ttu-page-title {';
echo 'font-size: 2.8em;';
echo '}';
echo '.ttu-hero-booking-page-section .ttu-hero-subtitle {';
echo 'font-size: 1.2em;';
echo '}';
echo '.ttu-booking-details-card {';
echo 'padding: 20px;';
echo '}';
echo '.ttu-detail-item {';
echo 'flex-direction: column;';
echo 'align-items: flex-start;';
echo '}';
echo '.ttu-action-buttons .ttu-button {';
echo 'display: block;';
echo 'margin: 10px 0;';
echo '}';
echo '}';
echo '</style>';
echo '</div>';

// Конец основного контента
echo '</main>';
echo '</div>';

get_footer();