<?php
// Contract checks for PHP 8.1+. No network, database or payment credentials.
require __DIR__.'/../taylon-transfer-ultimate/includes/class-fares.php';
require __DIR__.'/../taylon-transfer-ultimate/includes/class-booking-system.php';
require __DIR__.'/../taylon-transfer-ultimate/includes/class-stripe-integration.php';
function check($ok, $label) {
    if (!$ok) throw new RuntimeException($label);
    echo "PASS $label\n";
}
function add_action(...$args) {}
function check_ajax_referer(...$args) {}
function sanitize_text_field($s) { return trim($s); }
function sanitize_textarea_field($s) { return trim($s); }
function sanitize_email($s) { return $s; }
function is_email($s) { return filter_var($s,FILTER_VALIDATE_EMAIL); }
function wp_unslash($s) { return $s; }
function __($s) { return $s; }
function wp_mail(...$args) { $GLOBALS['mail'][] = $args; }
function wp_send_json_error($msg) { throw new DomainException($msg); }
function wp_send_json_success($data) { throw new LogicException($data['reference']); }
function get_option($key,$fallback = null) { return $GLOBALS['settings'][$key] ?? $fallback; }
$wpdb = new class {
    public $prefix = 'wp_', $insert_id = 7, $row = [];
    function insert($table, $data) { $this->row = ['id'=>7]+$data; return 1; }
    function update($table,$patch,$where) {
        if (array_diff_assoc($where,$this->row)) return 0;
        $this->row = $patch + $this->row;
        return 1;
    }
    function prepare($sql,...$args) { return $sql; }
    function get_row($query) { return (object)$this->row; }
};
$van = ['name'=>'Van','short_price'=>'28.19','long_price'=>'55.50','passengers'=>6,
        'luggage'=>3,'baby_seats'=>2,'active'=>true];
$settings = ['ttu_vehicles'=>[$van,['name'=>'Hidden','active'=>false]+$van], 'admin_email'=>'operator@example.org'];
$trip = ['vehicle_type'=>'Van','booking_type'=>'airport','passengers'=>'2','baby_seats'=>'1',
         'first_name'=>'Test','last_name'=>'Rider','email'=>'test@example.org','phone'=>'12345',
         'booking_date'=>'2099-12-11','booking_time'=>'15:40','pickup_location'=>'BER',
         'dropoff_location'=>'Central','quoted_total'=>'3319'];
$offers = TTU_Fares::options($settings['ttu_vehicles'],$trip);
check(count($offers)===1 && $offers[0]['total']===3319,'active fleet and exact cents');
check(TTU_Fares::selected([$van],['booking_type'=>'long-distance']+$trip)['total']===6050,'long trip');
$service = new TTU_Booking_System();
foreach (['luggage'=>'4','passengers'=>'7','baby_seats'=>'-1','booking_type'=>'other',
          'booking_date'=>'2000-01-01','quoted_total'=>'1','vehicle_type'=>'Hidden'] as $key=>$bad) {
    $_POST = [$key=>$bad]+$trip;
    try { $service->submit_booking(); throw new RuntimeException('Accepted '.$key); }
    catch (DomainException $error) { check(!$wpdb->row,'reject invalid '.$key); }
}
$_POST = $trip;
try { $service->submit_booking(); }
catch (DomainException $error) { throw $error; }
catch (LogicException $ok) {
    check($wpdb->row['payment_amount']==='33.19' && $wpdb->row['status']==='pending' &&
        $wpdb->row['payment_method']==='offline' && count($mail)===1,'offline request');
}
$wpdb->row['payment_method']='stripe';
$wpdb->row['status']='pending_payment';
$session = (object)['payment_status'=>'paid','payment_intent'=>'pi_example','amount_total'=>1,
    'currency'=>'eur','metadata'=>(object)['booking_id'=>7,'booking_reference'=>$wpdb->row['booking_reference']]];
$handler = new ReflectionMethod(TTU_Stripe_Integration::class,'handle_checkout_session_completed');
$stripe = new TTU_Stripe_Integration();
$handler->invoke($stripe,$session);
check($wpdb->row['status']==='pending_payment','reject incorrect payment');
$session->amount_total=3319;
$handler->invoke($stripe,$session);
check($wpdb->row['status']==='confirmed','matching payment');
$count = count($mail);
$handler->invoke($stripe,$session);
check(count($mail)===$count,'duplicate event sends no additional email');
