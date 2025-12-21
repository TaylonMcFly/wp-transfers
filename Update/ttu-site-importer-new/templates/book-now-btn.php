<button id="open-book-now-popup" class="ttu-hero-btn">
    <?php 
    $current_lang = defined('T4A_LANG_DATA') && T4A_LANG_DATA['current_lang'] 
        ? T4A_LANG_DATA['current_lang'] 
        : 'en';
    
    $translations = file_exists(TTU_NEW_PLUGIN_DIR . '../tay-astra-child/languages.json') 
        ? json_decode(file_get_contents(TTU_NEW_PLUGIN_DIR . '../tay-astra-child/languages.json'), true) 
        : [];
    
    $lang_data = $translations[$current_lang] ?? $translations['en'] ?? [];
    echo esc_html($lang_data['book_now_button'] ?? 'BOOK NOW');
    ?>
</button>