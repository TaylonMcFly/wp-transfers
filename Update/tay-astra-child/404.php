<?php
/**
 * Custom 404 Page Template
 * Properly uses WordPress template functions
 */
get_header(); ?>

<main id="content" class="site-404">
    <div class="error-404">
        <section class="error-404">
            <h1 data-i18n="page_not_found"></h1>
            <p data-i18n="page_not_found_message"></p>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="button" data-i18n="home"></a>
        </section>
    </div>
</main>

<?php get_footer(); ?>