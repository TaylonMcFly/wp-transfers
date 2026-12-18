<?php
// Получаем текущий язык
$current_lang = defined('T4A_LANG_DATA') && T4A_LANG_DATA['current_lang'] 
    ? T4A_LANG_DATA['current_lang'] 
    : 'en';

// Загружаем переводы
$translations = file_exists(TTU_NEW_PLUGIN_DIR . '../tay-astra-child/languages.json') 
    ? json_decode(file_get_contents(TTU_NEW_PLUGIN_DIR . '../tay-astra-child/languages.json'), true) 
    : [];

$lang_data = $translations[$current_lang] ?? $translations['en'] ?? [];
$hero_title = $lang_data['h1'] ?? 'Berlin Airport Transfer: Minivans with Fixed Price';
$cta_text = $lang_data['hero_subtitle'] ?? 'Professional drivers, 24/7 online booking.';
$btn_text = $lang_data['book_now_button'] ?? 'BOOK NOW';
?>

<section class="ttu-hero-section">
    <div class="ttu-container">
        <div class="ttu-hero-content">
            <h1 class="ttu-hero-title"><?php echo esc_html($hero_title); ?></h1>
            <p class="ttu-hero-subtitle"><?php echo esc_html($cta_text); ?></p>
            <?php echo do_shortcode('[book_now_btn]'); ?>
        </div>
    </div>
</section>