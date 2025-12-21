<?php

defined('ABSPATH') || exit;

// Удаляем таблицы
global $wpdb;
$booking_table = $wpdb->prefix . 'ttu_bookings';
$contact_table = $wpdb->prefix . 'ttu_contact_submissions';

$wpdb->query("DROP TABLE IF EXISTS $booking_table");
$wpdb->query("DROP TABLE IF EXISTS $contact_table");

// Удаляем опции
delete_option('ttu_vehicles');
delete_option('ttu_google_api_key');