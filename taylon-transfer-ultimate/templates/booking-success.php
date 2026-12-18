<?php
defined('ABSPATH') || exit;
get_header();
?>
<main class="ttu-container">
    <h1>Checkout complete</h1>
    <p>Your booking is confirmed only when you receive the confirmation email. Please check your inbox before making another request.</p>
    <a href="<?php echo esc_url(home_url('/book/')); ?>">Return to planner</a>
</main>
<?php get_footer(); ?>
