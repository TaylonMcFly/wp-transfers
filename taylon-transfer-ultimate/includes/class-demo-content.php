<?php
/**
 * Класс для управления демо-контентом
 */
class TTU_Demo_Content {
    /**
     * Создание демо-транспортов
     * 
     * @return bool Успешно ли созданы демо-транспорты
     */
    public static function create_demo_vehicles() {
        // Проверяем, существуют ли уже транспорты
        $existing_vehicles = get_option('ttu_vehicles', []);
        if (!empty($existing_vehicles)) {
            return false;
        }
        
        $demo_vehicles = [
            [
                'name' => 'Mercedes-Benz V-Class',
                'short_price' => 35.00,
                'long_price' => 65.00,
                'passengers' => 7,
                'luggage' => 4,
                'hand_luggage' => 4,
                'baby_seats' => 2,
                'booster_seats' => 2,
                'image' => TTU_PLUGIN_URL . 'assets/images/v-class.jpg',
                'active' => true
            ],
            [
                'name' => 'Mercedes Vito',
                'short_price' => 28.00,
                'long_price' => 50.00,
                'passengers' => 6,
                'luggage' => 3,
                'hand_luggage' => 3,
                'baby_seats' => 2,
                'booster_seats' => 2,
                'image' => TTU_PLUGIN_URL . 'assets/images/vito.jpg',
                'active' => true
            ],
            [
                'name' => 'Volkswagen Multivan T7',
                'short_price' => 28.00,
                'long_price' => 50.00,
                'passengers' => 6,
                'luggage' => 3,
                'hand_luggage' => 3,
                'baby_seats' => 2,
                'booster_seats' => 2,
                'image' => TTU_PLUGIN_URL . 'assets/images/multivan.jpg',
                'active' => true
            ],
            [
                'name' => 'Mercedes EQV',
                'short_price' => 40.00,
                'long_price' => 75.00,
                'passengers' => 6,
                'luggage' => 3,
                'hand_luggage' => 3,
                'baby_seats' => 2,
                'booster_seats' => 2,
                'image' => TTU_PLUGIN_URL . 'assets/images/eqv.jpg',
                'active' => true
            ]
        ];
        
        update_option('ttu_vehicles', $demo_vehicles);
        return true;
    }
    
    /**
     * Создание демо-бронирований
     * 
     * @param int $count Количество демо-бронирований
     * @return bool Успешно ли созданы демо-бронирования
     */
    public static function create_demo_bookings($count = 5) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ttu_bookings';
        
        // Генерируем случайные данные
        $booking_types = ['airport', 'long-distance'];
        $vehicle_types = [
            'Mercedes-Benz V-Class',
            'Mercedes Vito',
            'Volkswagen Multivan T7',
            'Mercedes EQV'
        ];
        
        $demo_bookings = [];
        for ($i = 0; $i < $count; $i++) {
            $booking_date = date('Y-m-d', strtotime('+' . rand(1, 30) . ' days'));
            $booking_time = sprintf('%02d:%02d:00', rand(0, 23), rand(0, 59));
            
            $demo_bookings[] = [
                'booking_type' => $booking_types[array_rand($booking_types)],
                'pickup_location' => 'BER Terminal ' . rand(1, 2),
                'dropoff_location' => 'Berlin City Center',
                'flight_number' => 'FL' . rand(100, 999),
                'booking_date' => $booking_date,
                'booking_time' => $booking_time,
                'vehicle_type' => $vehicle_types[array_rand($vehicle_types)],
                'passengers' => rand(1, 7),
                'luggage' => rand(0, 4),
                'hand_luggage' => rand(0, 4),
                'baby_seats' => rand(0, 2),
                'booster_seats' => rand(0, 2),
                'first_name' => 'Demo',
                'last_name' => 'User ' . ($i + 1),
                'email' => 'demo' . ($i + 1) . '@example.com',
                'phone' => '+49 ' . rand(100, 999) . ' ' . rand(100, 999) . ' ' . rand(100, 999),
                'special_requests' => '',
                'booking_reference' => 'DEMO-' . strtoupper(substr(md5(uniqid()), 0, 6)),
                'status' => 'pending'
            ];
        }
        
        // Вставляем демо-бронирования в базу данных
        foreach ($demo_bookings as $booking) {
            $wpdb->insert($table_name, $booking, [
                '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%d', '%d', '%d', '%d', 
                '%s', '%s', '%s', '%s', '%s', '%s', '%s'
            ]);
        }
        
        return true;
    }
    
    /**
     * Создание демо-сообщений
     * 
     * @param int $count Количество демо-сообщений
     * @return bool Успешно ли созданы демо-сообщения
     */
    public static function create_demo_messages($count = 5) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'ttu_contact_submissions';
        
        $demo_messages = [];
        for ($i = 0; $i < $count; $i++) {
            $demo_messages[] = [
                'name' => 'Demo',
                'email' => 'demo' . ($i + 1) . '@example.com',
                'phone' => '+49 ' . rand(100, 999) . ' ' . rand(100, 999) . ' ' . rand(100, 999),
                'message' => 'This is a demo message for testing purposes.',
                'subject' => 'Demo Message ' . ($i + 1)
            ];
        }
        
        // Вставляем демо-сообщения в базу данных
        foreach ($demo_messages as $message) {
            $wpdb->insert($table_name, $message, [
                '%s', '%s', '%s', '%s', '%s'
            ]);
        }
        
        return true;
    }
}