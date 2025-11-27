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
echo '<div class="ttu-container">';
echo '<header class="ttu-page-header">';
echo '<h1 class="ttu-page-title" data-i18n="book">Booking</h1>';
echo '</header>';

// Форма бронирования
echo '<div class="ttu-booking-section">';
echo do_shortcode('[ttu_booking_form]');
echo '</div>';

echo '</div>'; // Закрытие контейнера

// Конец основного контента
echo '</main>';
echo '</div>';

get_footer();