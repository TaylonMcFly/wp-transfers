<?php
if (!defined('ABSPATH')) exit;

if (isset($_POST['ttu_settings_nonce']) && wp_verify_nonce($_POST['ttu_settings_nonce'], 'ttu_save_settings')) {
    if (isset($_POST['ttu_google_api_key'])) {
        update_option('ttu_google_api_key', sanitize_text_field($_POST['ttu_google_api_key']));
    }
    
    add_settings_error('ttu_messages', 'ttu_settings_saved', __('Settings saved successfully.', 'taylon-transfer-ultimate'), 'updated');
}
settings_errors('ttu_messages');
?>
<div class="wrap ttu-admin-container">
    <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
    <form method="post" action="">
        <?php wp_nonce_field('ttu_save_settings', 'ttu_settings_nonce'); ?>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="ttu_google_api_key"><?php _e('Google Maps API Key', 'taylon-transfer-ultimate'); ?></label></th>
                <td>
                    <input type="text" name="ttu_google_api_key" id="ttu_google_api_key" value="<?php echo esc_attr(get_option('ttu_google_api_key', '')); ?>" class="regular-text">
                    <p class="description"><?php _e('Enter your Google Maps API key to enable location search functionality.', 'taylon-transfer-ultimate'); ?></p>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
</div>
<tr>
    <th scope="row"><label for="ttu_stripe_publishable_key"><?php _e('Stripe Publishable Key', 'taylon-transfer-ultimate'); ?></label></th>
    <td>
        <input type="text" name="ttu_stripe_publishable_key" id="ttu_stripe_publishable_key" 
               value="<?php echo esc_attr(get_option('ttu_stripe_publishable_key', '')); ?>" 
               class="regular-text">
        <p class="description"><?php _e('Get this from your Stripe dashboard (Developers → API keys)', 'taylon-transfer-ultimate'); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"><label for="ttu_stripe_secret_key"><?php _e('Stripe Secret Key', 'taylon-transfer-ultimate'); ?></label></th>
    <td>
        <input type="password" name="ttu_stripe_secret_key" id="ttu_stripe_secret_key" 
               value="<?php echo esc_attr(get_option('ttu_stripe_secret_key', '')); ?>" 
               class="regular-text">
        <p class="description"><?php _e('Keep this secret! Used for server-side operations', 'taylon-transfer-ultimate'); ?></p>
    </td>
</tr>
<tr>
    <th scope="row"><label for="ttu_stripe_webhook_secret"><?php _e('Stripe Webhook Secret', 'taylon-transfer-ultimate'); ?></label></th>
    <td>
        <input type="password" name="ttu_stripe_webhook_secret" id="ttu_stripe_webhook_secret" 
               value="<?php echo esc_attr(get_option('ttu_stripe_webhook_secret', '')); ?>" 
               class="regular-text">
        <p class="description">
            <?php _e('Get this from Stripe dashboard → Developers → Webhooks → [your endpoint] → Signing secret', 'taylon-transfer-ultimate'); ?>
            <br><strong><?php _e('Webhook URL:', 'taylon-transfer-ultimate'); ?></strong> 
            <?php echo esc_url(admin_url('admin-ajax.php?action=ttu_stripe_webhook')); ?>
        </p>
    </td>
</tr>