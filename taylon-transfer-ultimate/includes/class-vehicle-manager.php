<?php
/**
 * Класс для управления транспортными средствами
 */
class TTU_Vehicle_Manager {
    /**
     * Санитизация данных транспортных средств
     * 
     * @param array $input Массив данных транспортных средств
     * @return array Очищенные данные
     */
    public function sanitize_vehicles($input) {
        if (!is_array($input)) {
            return [];
        }
        
        $sanitized = [];
        foreach ($input as $vehicle) {
            $sanitized[] = [
                'name' => sanitize_text_field($vehicle['name'] ?? ''),
                'short_price' => floatval($vehicle['short_price'] ?? 0),
                'long_price' => floatval($vehicle['long_price'] ?? 0),
                'passengers' => intval($vehicle['passengers'] ?? 0),
                'luggage' => intval($vehicle['luggage'] ?? 0),
                'hand_luggage' => intval($vehicle['hand_luggage'] ?? 0),
                'baby_seats' => intval($vehicle['baby_seats'] ?? 0),
                'booster_seats' => intval($vehicle['booster_seats'] ?? 0),
                'image' => esc_url_raw($vehicle['image'] ?? ''),
                'active' => isset($vehicle['active']) ? 1 : 0
            ];
        }
        
        return $sanitized;
    }
    
    /**
     * Получение активных транспортных средств
     * 
     * @return array Список активных транспортных средств
     */
    public function get_active_vehicles() {
        $vehicles = get_option('ttu_vehicles', []);
        return array_filter($vehicles, function($vehicle) {
            return !empty($vehicle['active']);
        });
    }
    
    /**
     * Получение всех транспортных средств
     * 
     * @return array Список всех транспортных средств
     */
    public function get_all_vehicles() {
        return get_option('ttu_vehicles', []);
    }
    
    /**
     * Получение информации о конкретном транспорте по имени
     * 
     * @param string $name Название транспорта
     * @return array|null Информация о транспорте или null
     */
    public function get_vehicle_by_name($name) {
        $vehicles = $this->get_all_vehicles();
        foreach ($vehicles as $vehicle) {
            if ($vehicle['name'] === $name) {
                return $vehicle;
            }
        }
        return null;
    }
}