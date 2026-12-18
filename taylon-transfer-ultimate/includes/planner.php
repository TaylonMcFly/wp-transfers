<?php
defined('ABSPATH') || exit;

add_action('rest_api_init', static function () {
    register_rest_route('wp-transfers/v1', '/offers', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => static function (WP_REST_Request $request) {
            try {
                return rest_ensure_response(TTU_Fares::options(get_option('ttu_vehicles', []), $request->get_query_params()));
            } catch (InvalidArgumentException $error) {
                return new WP_Error('invalid_trip', $error->getMessage(), ['status' => 422]);
            }
        }
    ]);
});

function ttu_render_planner() {
    wp_enqueue_style('ttu-planner', TTU_PLUGIN_URL . 'assets/css/planner.css', [], TTU_VERSION);
    wp_enqueue_script('ttu-planner', TTU_PLUGIN_URL . 'assets/js/planner.js', [], TTU_VERSION, true);
    $offers = rest_url('wp-transfers/v1/offers');
    $submit = admin_url('admin-ajax.php');
    $nonce = wp_create_nonce('ttu_ajax_nonce');
    ob_start();
    include TTU_PLUGIN_DIR . 'templates/planner.php';
    return ob_get_clean();
}
