<?php
/**
 * Класс для управления флотом транспортных средств
 * Implements sophisticated fleet management system
 */
class TTU_Fleet_Management {
    
    /**
     * Конструктор класса
     */
    public function __construct() {
        add_action('init', [$this, 'init_fleet_management']);
        add_action('admin_menu', [$this, 'add_fleet_management_menu']);
        add_action('wp_ajax_ttu_update_fleet_status', [$this, 'update_fleet_status']);
        add_action('wp_ajax_ttu_get_fleet_availability', [$this, 'get_fleet_availability']);
        add_action('wp_ajax_ttu_assign_driver', [$this, 'assign_driver']);
        add_action('wp_ajax_ttu_get_fleet_status', [$this, 'get_fleet_status']);
    }
    
    /**
     * Инициализация системы управления флотом
     */
    public function init_fleet_management() {
        // Создание таблицы для флота при активации плагина
        add_action('ttu_activate', [$this, 'create_fleet_table']);
        
        // Регистрация кастомного типа поста для транспортных средств
        $this->register_vehicle_post_type();
    }
    
    /**
     * Создание таблицы для хранения информации о флоте
     */
    public function create_fleet_table() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'ttu_fleet';
        
        $charset_collate = $wpdb->get_charset_collate();
        
        $sql = "CREATE TABLE $table_name (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            vehicle_name varchar(255) NOT NULL,
            vehicle_type varchar(100) NOT NULL,
            license_plate varchar(50) UNIQUE,
            vin_number varchar(17) UNIQUE,
            year_manufactured int(4),
            capacity_passengers tinyint(3),
            capacity_luggage tinyint(3),
            capacity_hand_luggage tinyint(3),
            baby_seats tinyint(2),
            booster_seats tinyint(2),
            features text,
            status varchar(20) DEFAULT 'available',
            current_location varchar(255),
            last_maintenance_date datetime,
            next_maintenance_date datetime,
            maintenance_notes text,
            driver_assigned_id int(11),
            booking_id int(11),
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id),
            UNIQUE KEY license_plate (license_plate),
            UNIQUE KEY vin_number (vin_number)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Создание таблицы для водителей
        $drivers_table = $wpdb->prefix . 'ttu_drivers';
        $drivers_sql = "CREATE TABLE $drivers_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            user_id int(11),
            driver_license_number varchar(50),
            license_expiry_date date,
            insurance_info text,
            status varchar(20) DEFAULT 'active',
            current_vehicle_id int(11),
            total_trips int(11) DEFAULT 0,
            rating decimal(3,2) DEFAULT 0.00,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            PRIMARY KEY  (id)
        ) $charset_collate;";
        
        dbDelta($drivers_sql);
        
        // Создание таблицы для истории поездок
        $trips_table = $wpdb->prefix . 'ttu_trip_history';
        $trips_sql = "CREATE TABLE $trips_table (
            id mediumint(9) NOT NULL AUTO_INCREMENT,
            booking_id int(11) NOT NULL,
            vehicle_id int(11) NOT NULL,
            driver_id int(11) NOT NULL,
            pickup_location text NOT NULL,
            dropoff_location text NOT NULL,
            pickup_datetime datetime NOT NULL,
            dropoff_datetime datetime,
            distance_km decimal(8,2),
            trip_duration_minutes int(11),
            status varchar(20) DEFAULT 'completed',
            rating decimal(3,2),
            feedback text,
            created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
            PRIMARY KEY  (id),
            KEY booking_id (booking_id),
            KEY vehicle_id (vehicle_id),
            KEY driver_id (driver_id)
        ) $charset_collate;";
        
        dbDelta($trips_sql);
    }
    
    /**
     * Регистрация кастомного типа поста для транспортных средств
     */
    private function register_vehicle_post_type() {
        $args = array(
            'public' => true,
            'label'  => 'Vehicles',
            'show_in_rest' => true,
            'supports' => array('title', 'editor', 'thumbnail', 'custom-fields'),
            'menu_icon' => 'dashicons-car',
            'labels' => array(
                'name' => __('Vehicles', 'taylon-transfer-ultimate'),
                'singular_name' => __('Vehicle', 'taylon-transfer-ultimate'),
                'add_new' => __('Add New', 'taylon-transfer-ultimate'),
                'add_new_item' => __('Add New Vehicle', 'taylon-transfer-ultimate'),
                'edit_item' => __('Edit Vehicle', 'taylon-transfer-ultimate'),
                'new_item' => __('New Vehicle', 'taylon-transfer-ultimate'),
                'view_item' => __('View Vehicle', 'taylon-transfer-ultimate'),
                'search_items' => __('Search Vehicles', 'taylon-transfer-ultimate'),
                'not_found' => __('No vehicles found', 'taylon-transfer-ultimate'),
                'not_found_in_trash' => __('No vehicles found in trash', 'taylon-transfer-ultimate'),
            ),
        );
        register_post_type('ttu_vehicle', $args);
    }
    
    /**
     * Добавление меню управления флотом
     */
    public function add_fleet_management_menu() {
        add_submenu_page(
            'ttu-dashboard',
            __('Fleet Management', 'taylon-transfer-ultimate'),
            __('Fleet', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-fleet-management',
            [$this, 'fleet_management_page']
        );
        
        add_submenu_page(
            'ttu-dashboard',
            __('Drivers', 'taylon-transfer-ultimate'),
            __('Drivers', 'taylon-transfer-ultimate'),
            'manage_options',
            'ttu-drivers',
            [$this, 'drivers_page']
        );
    }
    
    /**
     * Страница управления флотом
     */
    public function fleet_management_page() {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'ttu_fleet';
        $fleet = $wpdb->get_results("SELECT * FROM $table_name ORDER BY vehicle_name ASC");
        
        $vehicle_types = $this->get_vehicle_types();
        ?>
        <div class="wrap">
            <h1><?php _e('Fleet Management', 'taylon-transfer-ultimate'); ?></h1>
            
            <div class="tablenav top">
                <div class="alignleft actions bulkactions">
                    <a href="<?php echo admin_url('admin.php?page=ttu-fleet-management&action=add'); ?>" class="button button-primary">
                        <?php _e('Add New Vehicle', 'taylon-transfer-ultimate'); ?>
                    </a>
                </div>
                <br class="clear">
            </div>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Vehicle', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Type', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('License Plate', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Capacity', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Status', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Location', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Driver', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Actions', 'taylon-transfer-ultimate'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($fleet as $vehicle): ?>
                        <tr>
                            <td><?php echo esc_html($vehicle->vehicle_name); ?></td>
                            <td><?php echo esc_html($vehicle->vehicle_type); ?></td>
                            <td><?php echo esc_html($vehicle->license_plate); ?></td>
                            <td>
                                <?php echo $vehicle->capacity_passengers; ?> <?php _e('passengers', 'taylon-transfer-ultimate'); ?>, 
                                <?php echo $vehicle->capacity_luggage; ?> <?php _e('luggage', 'taylon-transfer-ultimate'); ?>
                            </td>
                            <td>
                                <span class="fleet-status status-<?php echo esc_attr($vehicle->status); ?>">
                                    <?php echo esc_html(ucfirst($vehicle->status)); ?>
                                </span>
                            </td>
                            <td><?php echo esc_html($vehicle->current_location); ?></td>
                            <td>
                                <?php 
                                if ($vehicle->driver_assigned_id) {
                                    $driver = $this->get_driver_by_id($vehicle->driver_assigned_id);
                                    echo $driver ? esc_html($driver->display_name) : __('None', 'taylon-transfer-ultimate');
                                } else {
                                    _e('None', 'taylon-transfer-ultimate');
                                }
                                ?>
                            </td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=ttu-fleet-management&action=edit&id=' . $vehicle->id); ?>" class="button button-small">
                                    <?php _e('Edit', 'taylon-transfer-ultimate'); ?>
                                </a>
                                <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=ttu-fleet-management&action=delete&id=' . $vehicle->id), 'delete_vehicle', '_wpnonce'); ?>" 
                                   class="button button-small button-link-delete" 
                                   onclick="return confirm('<?php _e('Are you sure you want to delete this vehicle?', 'taylon-transfer-ultimate'); ?>');">
                                    <?php _e('Delete', 'taylon-transfer-ultimate'); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if (isset($_GET['action']) && $_GET['action'] == 'add' || isset($_GET['action']) && $_GET['action'] == 'edit'): ?>
                <div class="card" style="margin-top: 20px; padding: 20px;">
                    <h2><?php echo isset($_GET['action']) && $_GET['action'] == 'edit' ? __('Edit Vehicle', 'taylon-transfer-ultimate') : __('Add New Vehicle', 'taylon-transfer-ultimate'); ?></h2>
                    <?php $this->vehicle_form(isset($_GET['id']) ? intval($_GET['id']) : null); ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
    
    /**
     * Форма добавления/редактирования транспортного средства
     */
    private function vehicle_form($vehicle_id = null) {
        global $wpdb;
        
        $vehicle = null;
        if ($vehicle_id) {
            $table_name = $wpdb->prefix . 'ttu_fleet';
            $vehicle = $wpdb->get_row($wpdb->prepare("SELECT * FROM $table_name WHERE id = %d", $vehicle_id));
        }
        
        $vehicle_types = $this->get_vehicle_types();
        $drivers = $this->get_available_drivers();
        ?>
        <form method="post" action="">
            <?php wp_nonce_field('ttu_fleet_nonce', 'fleet_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="vehicle_name"><?php _e('Vehicle Name', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="text" id="vehicle_name" name="vehicle_name" value="<?php echo $vehicle ? esc_attr($vehicle->vehicle_name) : ''; ?>" class="regular-text" required /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="vehicle_type"><?php _e('Vehicle Type', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <select id="vehicle_type" name="vehicle_type" class="regular-text" required>
                            <?php foreach ($vehicle_types as $type): ?>
                                <option value="<?php echo esc_attr($type); ?>" <?php selected($vehicle ? $vehicle->vehicle_type : '', $type); ?>>
                                    <?php echo esc_html($type); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="license_plate"><?php _e('License Plate', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="text" id="license_plate" name="license_plate" value="<?php echo $vehicle ? esc_attr($vehicle->license_plate) : ''; ?>" class="regular-text" required /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="vin_number"><?php _e('VIN Number', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="text" id="vin_number" name="vin_number" value="<?php echo $vehicle ? esc_attr($vehicle->vin_number) : ''; ?>" class="regular-text" maxlength="17" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="year_manufactured"><?php _e('Year of Manufacture', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="number" id="year_manufactured" name="year_manufactured" value="<?php echo $vehicle ? esc_attr($vehicle->year_manufactured) : date('Y'); ?>" class="regular-text" min="1990" max="<?php echo date('Y') + 1; ?>" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="capacity_passengers"><?php _e('Passenger Capacity', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="number" id="capacity_passengers" name="capacity_passengers" value="<?php echo $vehicle ? esc_attr($vehicle->capacity_passengers) : '4'; ?>" class="regular-text" min="1" max="16" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="capacity_luggage"><?php _e('Luggage Capacity', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="number" id="capacity_luggage" name="capacity_luggage" value="<?php echo $vehicle ? esc_attr($vehicle->capacity_luggage) : '2'; ?>" class="regular-text" min="0" max="20" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="capacity_hand_luggage"><?php _e('Hand Luggage Capacity', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="number" id="capacity_hand_luggage" name="capacity_hand_luggage" value="<?php echo $vehicle ? esc_attr($vehicle->capacity_hand_luggage) : '2'; ?>" class="regular-text" min="0" max="10" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="baby_seats"><?php _e('Baby Seats', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="number" id="baby_seats" name="baby_seats" value="<?php echo $vehicle ? esc_attr($vehicle->baby_seats) : '0'; ?>" class="regular-text" min="0" max="4" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="booster_seats"><?php _e('Booster Seats', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="number" id="booster_seats" name="booster_seats" value="<?php echo $vehicle ? esc_attr($vehicle->booster_seats) : '0'; ?>" class="regular-text" min="0" max="4" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="features"><?php _e('Features', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <textarea id="features" name="features" class="large-text" rows="3"><?php echo $vehicle ? esc_textarea($vehicle->features) : ''; ?></textarea>
                        <p class="description"><?php _e('Enter vehicle features separated by commas', 'taylon-transfer-ultimate'); ?></p>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="status"><?php _e('Status', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <select id="status" name="status" class="regular-text">
                            <option value="available" <?php selected($vehicle ? $vehicle->status : 'available', 'available'); ?>><?php _e('Available', 'taylon-transfer-ultimate'); ?></option>
                            <option value="in_use" <?php selected($vehicle ? $vehicle->status : 'available', 'in_use'); ?>><?php _e('In Use', 'taylon-transfer-ultimate'); ?></option>
                            <option value="maintenance" <?php selected($vehicle ? $vehicle->status : 'available', 'maintenance'); ?>><?php _e('Maintenance', 'taylon-transfer-ultimate'); ?></option>
                            <option value="out_of_service" <?php selected($vehicle ? $vehicle->status : 'available', 'out_of_service'); ?>><?php _e('Out of Service', 'taylon-transfer-ultimate'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="current_location"><?php _e('Current Location', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="text" id="current_location" name="current_location" value="<?php echo $vehicle ? esc_attr($vehicle->current_location) : ''; ?>" class="regular-text" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="driver_assigned_id"><?php _e('Assigned Driver', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <select id="driver_assigned_id" name="driver_assigned_id" class="regular-text">
                            <option value=""><?php _e('No Driver', 'taylon-transfer-ultimate'); ?></option>
                            <?php foreach ($drivers as $driver): ?>
                                <option value="<?php echo esc_attr($driver->id); ?>" <?php selected($vehicle ? $vehicle->driver_assigned_id : '', $driver->id); ?>>
                                    <?php echo esc_html($driver->display_name); ?> (<?php echo esc_html($driver->driver_license_number); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="last_maintenance_date"><?php _e('Last Maintenance Date', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="date" id="last_maintenance_date" name="last_maintenance_date" value="<?php echo $vehicle ? esc_attr($vehicle->last_maintenance_date) : ''; ?>" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="next_maintenance_date"><?php _e('Next Maintenance Date', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="date" id="next_maintenance_date" name="next_maintenance_date" value="<?php echo $vehicle ? esc_attr($vehicle->next_maintenance_date) : ''; ?>" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="maintenance_notes"><?php _e('Maintenance Notes', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <textarea id="maintenance_notes" name="maintenance_notes" class="large-text" rows="3"><?php echo $vehicle ? esc_textarea($vehicle->maintenance_notes) : ''; ?></textarea>
                    </td>
                </tr>
            </table>
            
            <?php if ($vehicle_id): ?>
                <input type="hidden" name="vehicle_id" value="<?php echo esc_attr($vehicle_id); ?>" />
                <input type="hidden" name="action" value="update_vehicle" />
            <?php else: ?>
                <input type="hidden" name="action" value="add_vehicle" />
            <?php endif; ?>
            
            <p class="submit">
                <input type="submit" name="submit" class="button-primary" value="<?php echo $vehicle_id ? __('Update Vehicle', 'taylon-transfer-ultimate') : __('Add Vehicle', 'taylon-transfer-ultimate'); ?>" />
                <a href="<?php echo admin_url('admin.php?page=ttu-fleet-management'); ?>" class="button"><?php _e('Cancel', 'taylon-transfer-ultimate'); ?></a>
            </p>
        </form>
        
        <script>
        jQuery(document).ready(function($) {
            // Handle form submission
            $('form').on('submit', function(e) {
                // Validate required fields
                var requiredFields = ['vehicle_name', 'vehicle_type', 'license_plate', 'capacity_passengers', 'capacity_luggage'];
                var isValid = true;
                
                $.each(requiredFields, function(index, fieldId) {
                    var field = $('#' + fieldId);
                    if (!field.val().trim()) {
                        field.addClass('error');
                        isValid = false;
                    } else {
                        field.removeClass('error');
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    alert('<?php _e('Please fill in all required fields.', 'taylon-transfer-ultimate'); ?>');
                    return false;
                }
            });
        });
        </script>
        
        <style>
        .fleet-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }
        .status-available { background-color: #d4edda; color: #155724; }
        .status-in_use { background-color: #fff3cd; color: #856404; }
        .status-maintenance { background-color: #f8d7da; color: #721c24; }
        .status-out_of_service { background-color: #6c757d; color: white; }
        </style>
        <?php
    }
    
    /**
     * Страница управления водителями
     */
    public function drivers_page() {
        global $wpdb;
        
        $drivers_table = $wpdb->prefix . 'ttu_drivers';
        $drivers = $wpdb->get_results("SELECT d.*, u.display_name, u.user_email FROM $drivers_table d LEFT JOIN $wpdb->users u ON d.user_id = u.ID ORDER BY u.display_name ASC");
        
        ?>
        <div class="wrap">
            <h1><?php _e('Driver Management', 'taylon-transfer-ultimate'); ?></h1>
            
            <div class="tablenav top">
                <div class="alignleft actions bulkactions">
                    <a href="<?php echo admin_url('admin.php?page=ttu-drivers&action=add'); ?>" class="button button-primary">
                        <?php _e('Add New Driver', 'taylon-transfer-ultimate'); ?>
                    </a>
                </div>
                <br class="clear">
            </div>
            
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th><?php _e('Name', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Email', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('License Number', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Status', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Current Vehicle', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Total Trips', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Rating', 'taylon-transfer-ultimate'); ?></th>
                        <th><?php _e('Actions', 'taylon-transfer-ultimate'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($drivers as $driver): ?>
                        <tr>
                            <td><?php echo esc_html($driver->display_name); ?></td>
                            <td><?php echo esc_html($driver->user_email); ?></td>
                            <td><?php echo esc_html($driver->driver_license_number); ?></td>
                            <td>
                                <span class="driver-status status-<?php echo esc_attr($driver->status); ?>">
                                    <?php echo esc_html(ucfirst($driver->status)); ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                if ($driver->current_vehicle_id) {
                                    $vehicle = $this->get_vehicle_by_id($driver->current_vehicle_id);
                                    echo $vehicle ? esc_html($vehicle->vehicle_name) : __('None', 'taylon-transfer-ultimate');
                                } else {
                                    _e('None', 'taylon-transfer-ultimate');
                                }
                                ?>
                            </td>
                            <td><?php echo $driver->total_trips; ?></td>
                            <td><?php echo number_format($driver->rating, 1); ?>/5.0</td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=ttu-drivers&action=edit&id=' . $driver->id); ?>" class="button button-small">
                                    <?php _e('Edit', 'taylon-transfer-ultimate'); ?>
                                </a>
                                <a href="<?php echo wp_nonce_url(admin_url('admin.php?page=ttu-drivers&action=delete&id=' . $driver->id), 'delete_driver', '_wpnonce'); ?>" 
                                   class="button button-small button-link-delete" 
                                   onclick="return confirm('<?php _e('Are you sure you want to delete this driver?', 'taylon-transfer-ultimate'); ?>');">
                                    <?php _e('Delete', 'taylon-transfer-ultimate'); ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <?php if (isset($_GET['action']) && $_GET['action'] == 'add' || isset($_GET['action']) && $_GET['action'] == 'edit'): ?>
                <div class="card" style="margin-top: 20px; padding: 20px;">
                    <h2><?php echo isset($_GET['action']) && $_GET['action'] == 'edit' ? __('Edit Driver', 'taylon-transfer-ultimate') : __('Add New Driver', 'taylon-transfer-ultimate'); ?></h2>
                    <?php $this->driver_form(isset($_GET['id']) ? intval($_GET['id']) : null); ?>
                </div>
            <?php endif; ?>
        </div>
        <?php
    }
    
    /**
     * Форма добавления/редактирования водителя
     */
    private function driver_form($driver_id = null) {
        global $wpdb;
        
        $driver = null;
        if ($driver_id) {
            $drivers_table = $wpdb->prefix . 'ttu_drivers';
            $driver = $wpdb->get_row($wpdb->prepare("SELECT * FROM $drivers_table WHERE id = %d", $driver_id));
        }
        
        $users = get_users(['role__in' => ['driver', 'administrator', 'editor', 'author']]);
        $vehicles = $this->get_available_vehicles();
        ?>
        <form method="post" action="">
            <?php wp_nonce_field('ttu_driver_nonce', 'driver_nonce'); ?>
            
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="user_id"><?php _e('WordPress User', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <select id="user_id" name="user_id" class="regular-text" required>
                            <option value=""><?php _e('Select User', 'taylon-transfer-ultimate'); ?></option>
                            <?php foreach ($users as $user): ?>
                                <option value="<?php echo esc_attr($user->ID); ?>" <?php selected($driver ? $driver->user_id : '', $user->ID); ?>>
                                    <?php echo esc_html($user->display_name); ?> (<?php echo esc_html($user->user_email); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="driver_license_number"><?php _e('Driver License Number', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="text" id="driver_license_number" name="driver_license_number" value="<?php echo $driver ? esc_attr($driver->driver_license_number) : ''; ?>" class="regular-text" required /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="license_expiry_date"><?php _e('License Expiry Date', 'taylon-transfer-ultimate'); ?></label></th>
                    <td><input type="date" id="license_expiry_date" name="license_expiry_date" value="<?php echo $driver ? esc_attr($driver->license_expiry_date) : ''; ?>" /></td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="insurance_info"><?php _e('Insurance Information', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <textarea id="insurance_info" name="insurance_info" class="large-text" rows="3"><?php echo $driver ? esc_textarea($driver->insurance_info) : ''; ?></textarea>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="status"><?php _e('Status', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <select id="status" name="status" class="regular-text">
                            <option value="active" <?php selected($driver ? $driver->status : 'active', 'active'); ?>><?php _e('Active', 'taylon-transfer-ultimate'); ?></option>
                            <option value="inactive" <?php selected($driver ? $driver->status : 'active', 'inactive'); ?>><?php _e('Inactive', 'taylon-transfer-ultimate'); ?></option>
                            <option value="on_leave" <?php selected($driver ? $driver->status : 'active', 'on_leave'); ?>><?php _e('On Leave', 'taylon-transfer-ultimate'); ?></option>
                        </select>
                    </td>
                </tr>
                
                <tr>
                    <th scope="row"><label for="current_vehicle_id"><?php _e('Current Vehicle', 'taylon-transfer-ultimate'); ?></label></th>
                    <td>
                        <select id="current_vehicle_id" name="current_vehicle_id" class="regular-text">
                            <option value=""><?php _e('No Vehicle', 'taylon-transfer-ultimate'); ?></option>
                            <?php foreach ($vehicles as $vehicle): ?>
                                <option value="<?php echo esc_attr($vehicle->id); ?>" <?php selected($driver ? $driver->current_vehicle_id : '', $vehicle->id); ?>>
                                    <?php echo esc_html($vehicle->vehicle_name); ?> (<?php echo esc_html($vehicle->license_plate); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
            </table>
            
            <?php if ($driver_id): ?>
                <input type="hidden" name="driver_id" value="<?php echo esc_attr($driver_id); ?>" />
                <input type="hidden" name="action" value="update_driver" />
            <?php else: ?>
                <input type="hidden" name="action" value="add_driver" />
            <?php endif; ?>
            
            <p class="submit">
                <input type="submit" name="submit" class="button-primary" value="<?php echo $driver_id ? __('Update Driver', 'taylon-transfer-ultimate') : __('Add Driver', 'taylon-transfer-ultimate'); ?>" />
                <a href="<?php echo admin_url('admin.php?page=ttu-drivers'); ?>" class="button"><?php _e('Cancel', 'taylon-transfer-ultimate'); ?></a>
            </p>
        </form>
        
        <style>
        .driver-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 12px;
        }
        .status-active { background-color: #d4edda; color: #155724; }
        .status-inactive { background-color: #f8d7da; color: #721c24; }
        .status-on_leave { background-color: #fff3cd; color: #856404; }
        </style>
        <?php
    }
    
    /**
     * Получить доступные типы транспортных средств
     */
    private function get_vehicle_types() {
        return [
            'Mercedes-Benz V-Class',
            'Mercedes Vito',
            'Volkswagen Multivan T7',
            'Mercedes EQV',
            'Toyota Sienna',
            'Ford Transit',
            'Volkswagen Transporter',
            'Mercedes Sprinter',
            'Toyota Alphard',
            'BMW 5 Series',
            'Audi A6',
            'Mercedes E-Class'
        ];
    }
    
    /**
     * Получить доступных водителей
     */
    private function get_available_drivers() {
        global $wpdb;
        
        $drivers_table = $wpdb->prefix . 'ttu_drivers';
        return $wpdb->get_results("SELECT d.*, u.display_name FROM $drivers_table d LEFT JOIN $wpdb->users u ON d.user_id = u.ID WHERE d.status = 'active' ORDER BY u.display_name ASC");
    }
    
    /**
     * Получить доступные транспортные средства
     */
    private function get_available_vehicles() {
        global $wpdb;
        
        $fleet_table = $wpdb->prefix . 'ttu_fleet';
        return $wpdb->get_results("SELECT * FROM $fleet_table WHERE status IN ('available', 'in_use') ORDER BY vehicle_name ASC");
    }
    
    /**
     * Получить водителя по ID
     */
    private function get_driver_by_id($driver_id) {
        global $wpdb;
        
        $drivers_table = $wpdb->prefix . 'ttu_drivers';
        return $wpdb->get_row($wpdb->prepare("SELECT d.*, u.display_name FROM $drivers_table d LEFT JOIN $wpdb->users u ON d.user_id = u.ID WHERE d.id = %d", $driver_id));
    }
    
    /**
     * Получить транспортное средство по ID
     */
    private function get_vehicle_by_id($vehicle_id) {
        global $wpdb;
        
        $fleet_table = $wpdb->prefix . 'ttu_fleet';
        return $wpdb->get_row($wpdb->prepare("SELECT * FROM $fleet_table WHERE id = %d", $vehicle_id));
    }
    
    /**
     * Обновить статус транспортного средства
     */
    public function update_fleet_status() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'taylon-transfer-ultimate'));
        }
        
        $vehicle_id = intval($_POST['vehicle_id'] ?? 0);
        $status = sanitize_text_field($_POST['status'] ?? '');
        
        if (!$vehicle_id || !$status) {
            wp_send_json_error(__('Invalid parameters', 'taylon-transfer-ultimate'));
        }
        
        global $wpdb;
        $fleet_table = $wpdb->prefix . 'ttu_fleet';
        
        $result = $wpdb->update(
            $fleet_table,
            ['status' => $status],
            ['id' => $vehicle_id],
            ['%s'],
            ['%d']
        );
        
        if ($result !== false) {
            wp_send_json_success([
                'message' => __('Vehicle status updated successfully', 'taylon-transfer-ultimate')
            ]);
        } else {
            wp_send_json_error(__('Failed to update vehicle status', 'taylon-transfer-ultimate'));
        }
    }
    
    /**
     * Получить доступность транспортных средств для определенной даты и времени
     */
    public function get_fleet_availability() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        $date = sanitize_text_field($_POST['date'] ?? '');
        $time = sanitize_text_field($_POST['time'] ?? '');
        $pickup_location = sanitize_text_field($_POST['pickup_location'] ?? '');
        $dropoff_location = sanitize_text_field($_POST['dropoff_location'] ?? '');
        
        if (!$date || !$time) {
            wp_send_json_error(__('Date and time are required', 'taylon-transfer-ultimate'));
        }
        
        global $wpdb;
        $fleet_table = $wpdb->prefix . 'ttu_fleet';
        $bookings_table = $wpdb->prefix . 'ttu_bookings';
        
        // Get available vehicles (not already booked for this time slot)
        $sql = "SELECT f.* FROM $fleet_table f 
                WHERE f.status = 'available' 
                AND f.id NOT IN (
                    SELECT DISTINCT vehicle_id 
                    FROM $bookings_table 
                    WHERE booking_date = %s 
                    AND booking_time = %s 
                    AND status IN ('pending_payment', 'confirmed', 'in_progress')
                )";
        
        $vehicles = $wpdb->get_results($wpdb->prepare($sql, $date, $time));
        
        wp_send_json_success([
            'vehicles' => $vehicles,
            'count' => count($vehicles)
        ]);
    }
    
    /**
     * Public method to get fleet availability (for use in booking system)
     */
    public function get_fleet_availability_for_booking($date = null, $time = null) {
        global $wpdb;
        $fleet_table = $wpdb->prefix . 'ttu_fleet';
        $bookings_table = $wpdb->prefix . 'ttu_bookings';
        
        // Use current date/time if not provided
        if (!$date) {
            $date = date('Y-m-d');
        }
        if (!$time) {
            $time = date('H:i');
        }
        
        // Get available vehicles (not already booked for this time slot)
        $sql = "SELECT f.* FROM $fleet_table f 
                WHERE f.status = 'available' 
                AND f.id NOT IN (
                    SELECT DISTINCT vehicle_id 
                    FROM $bookings_table 
                    WHERE booking_date = %s 
                    AND booking_time = %s 
                    AND status IN ('pending_payment', 'confirmed', 'in_progress')
                )";
        
        $vehicles = $wpdb->get_results($wpdb->prepare($sql, $date, $time));
        
        return [
            'data' => (object) [
                'vehicles' => $vehicles,
                'count' => count($vehicles)
            ]
        ];
    }
    
    /**
     * Назначить водителя на транспортное средство
     */
    public function assign_driver() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        if (!current_user_can('manage_options')) {
            wp_die(__('Insufficient permissions', 'taylon-transfer-ultimate'));
        }
        
        $vehicle_id = intval($_POST['vehicle_id'] ?? 0);
        $driver_id = intval($_POST['driver_id'] ?? 0);
        
        if (!$vehicle_id || !$driver_id) {
            wp_send_json_error(__('Vehicle and driver IDs are required', 'taylon-transfer-ultimate'));
        }
        
        global $wpdb;
        $fleet_table = $wpdb->prefix . 'ttu_fleet';
        $drivers_table = $wpdb->prefix . 'ttu_drivers';
        
        // Update vehicle with assigned driver
        $result1 = $wpdb->update(
            $fleet_table,
            ['driver_assigned_id' => $driver_id],
            ['id' => $vehicle_id],
            ['%d'],
            ['%d']
        );
        
        // Update driver with assigned vehicle
        $result2 = $wpdb->update(
            $drivers_table,
            ['current_vehicle_id' => $vehicle_id],
            ['id' => $driver_id],
            ['%d'],
            ['%d']
        );
        
        if ($result1 !== false && $result2 !== false) {
            wp_send_json_success([
                'message' => __('Driver assigned successfully', 'taylon-transfer-ultimate')
            ]);
        } else {
            wp_send_json_error(__('Failed to assign driver', 'taylon-transfer-ultimate'));
        }
    }
    
    /**
     * Получить статус флота
     */
    public function get_fleet_status() {
        check_ajax_referer('ttu_ajax_nonce', 'nonce');
        
        global $wpdb;
        $fleet_table = $wpdb->prefix . 'ttu_fleet';
        
        $total_vehicles = $wpdb->get_var("SELECT COUNT(*) FROM $fleet_table");
        $available_vehicles = $wpdb->get_var("SELECT COUNT(*) FROM $fleet_table WHERE status = 'available'");
        $in_use_vehicles = $wpdb->get_var("SELECT COUNT(*) FROM $fleet_table WHERE status = 'in_use'");
        $maintenance_vehicles = $wpdb->get_var("SELECT COUNT(*) FROM $fleet_table WHERE status = 'maintenance'");
        $out_of_service_vehicles = $wpdb->get_var("SELECT COUNT(*) FROM $fleet_table WHERE status = 'out_of_service'");
        
        wp_send_json_success([
            'total_vehicles' => (int) $total_vehicles,
            'available' => (int) $available_vehicles,
            'in_use' => (int) $in_use_vehicles,
            'maintenance' => (int) $maintenance_vehicles,
            'out_of_service' => (int) $out_of_service_vehicles
        ]);
    }
    
    /**
     * Получить статистику поездок для отчетов
     */
    public function get_trip_statistics($start_date = null, $end_date = null) {
        global $wpdb;
        $trips_table = $wpdb->prefix . 'ttu_trip_history';
        
        $where_clause = "WHERE 1=1";
        $params = [];
        
        if ($start_date) {
            $where_clause .= " AND pickup_datetime >= %s";
            $params[] = $start_date;
        }
        
        if ($end_date) {
            $where_clause .= " AND pickup_datetime <= %s";
            $params[] = $end_date;
        }
        
        $sql = "SELECT 
                    COUNT(*) as total_trips,
                    AVG(rating) as avg_rating,
                    SUM(distance_km) as total_distance,
                    AVG(distance_km) as avg_distance,
                    SUM(trip_duration_minutes) as total_duration,
                    AVG(trip_duration_minutes) as avg_duration
                FROM $trips_table 
                $where_clause";
        
        if (!empty($params)) {
            $sql = $wpdb->prepare($sql, $params);
        }
        
        return $wpdb->get_row($sql);
    }
    
    /**
     * Создать запись о поездке
     */
    public function create_trip_record($booking_id, $vehicle_id, $driver_id, $pickup_location, $dropoff_location, $pickup_datetime) {
        global $wpdb;
        $trips_table = $wpdb->prefix . 'ttu_trip_history';
        
        $result = $wpdb->insert($trips_table, [
            'booking_id' => $booking_id,
            'vehicle_id' => $vehicle_id,
            'driver_id' => $driver_id,
            'pickup_location' => $pickup_location,
            'dropoff_location' => $dropoff_location,
            'pickup_datetime' => $pickup_datetime,
            'status' => 'in_progress'
        ], ['%d', '%d', '%d', '%s', '%s', '%s', '%s']);
        
        return $result !== false ? $wpdb->insert_id : false;
    }
    
    /**
     * Обновить статус поездки
     */
    public function update_trip_status($trip_id, $status, $additional_data = []) {
        global $wpdb;
        $trips_table = $wpdb->prefix . 'ttu_trip_history';
        
        $data = ['status' => $status];
        $data = array_merge($data, $additional_data);
        
        $format = ['%s'];
        foreach ($additional_data as $key => $value) {
            $format[] = is_numeric($value) ? '%f' : '%s';
        }
        
        $result = $wpdb->update(
            $trips_table,
            $data,
            ['id' => $trip_id],
            $format,
            ['%d']
        );
        
        return $result !== false;
    }
    
    /**
     * Получить историю поездок для водителя
     */
    public function get_driver_trips($driver_id, $limit = 50) {
        global $wpdb;
        $trips_table = $wpdb->prefix . 'ttu_trip_history';
        $bookings_table = $wpdb->prefix . 'ttu_bookings';
        
        $sql = "SELECT t.*, b.booking_reference, b.first_name, b.last_name, b.email
                FROM $trips_table t
                LEFT JOIN $bookings_table b ON t.booking_id = b.id
                WHERE t.driver_id = %d
                ORDER BY t.pickup_datetime DESC
                LIMIT %d";
        
        return $wpdb->get_results($wpdb->prepare($sql, $driver_id, $limit));
    }
    
    /**
     * Получить историю поездок для транспортного средства
     */
    public function get_vehicle_trips($vehicle_id, $limit = 50) {
        global $wpdb;
        $trips_table = $wpdb->prefix . 'ttu_trip_history';
        $bookings_table = $wpdb->prefix . 'ttu_bookings';
        
        $sql = "SELECT t.*, b.booking_reference, b.first_name, b.last_name, b.email
                FROM $trips_table t
                LEFT JOIN $bookings_table b ON t.booking_id = b.id
                WHERE t.vehicle_id = %d
                ORDER BY t.pickup_datetime DESC
                LIMIT %d";
        
        return $wpdb->get_results($wpdb->prepare($sql, $vehicle_id, $limit));
    }
}