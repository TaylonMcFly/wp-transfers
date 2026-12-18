<?php
defined('ABSPATH') || exit;
get_header();
?>
<main class="ttu-container">
    <h1>Checkout cancelled</h1>
    <p>Payment was not completed. You can return to the planner to choose another ride.</p>
    <a href="<?php echo esc_url(home_url('/book/')); ?>">Return to planner</a>
</main>
<?php get_footer(); ?>
