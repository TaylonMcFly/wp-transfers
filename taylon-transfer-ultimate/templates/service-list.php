<div class="ttu-container">
    <div class="ttu-service-list">
        <h2><?php _e('Our Services', 'taylon-transfer-ultimate'); ?></h2>
        <p><?php _e('Choose from our range of professional transfer services', 'taylon-transfer-ultimate'); ?></p>
        
        <div class="ttu-services-grid">
            <div class="ttu-service-card">
                <div class="ttu-service-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M14 16.5a2.5 2.5 0 0 1-5 0m11 3.5V5a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2z"></path>
                        <path d="M12 9v4m-2-2h4"></path>
                    </svg>
                </div>
                <h3><?php _e('Airport Transfer', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Reliable transfers to and from Berlin Brandenburg Airport (BER) with professional drivers', 'taylon-transfer-ultimate'); ?></p>
                <a href="<?php echo esc_url(home_url('/transfer-berlin-brandenburg/')); ?>" class="ttu-btn ttu-btn-outline"><?php _e('Book Now', 'taylon-transfer-ultimate'); ?></a>
            </div>
            
            <div class="ttu-service-card">
                <div class="ttu-service-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                        <path d="M7.5 4.21l4.5 2.6 4.5-2.6"></path>
                        <path d="M7.5 19.79V14.6L3 12"></path>
                        <path d="M21 12l-4.5 2.6v5.19"></path>
                        <path d="M3.27 6.96 12 12.01l8.73-5.05"></path>
                        <path d="M12 22.08V12"></path>
                    </svg>
                </div>
                <h3><?php _e('Intercity Transfer', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Comfortable transfers to major cities and destinations in Germany and Europe', 'taylon-transfer-ultimate'); ?></p>
                <a href="<?php echo esc_url(home_url('/intercity-transfer/')); ?>" class="ttu-btn ttu-btn-outline"><?php _e('Book Now', 'taylon-transfer-ultimate'); ?></a>
            </div>
            
            <div class="ttu-service-card">
                <div class="ttu-service-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                </div>
                <h3><?php _e('Private Transfer', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Exclusive private transfers with luxury vehicles for business and personal trips', 'taylon-transfer-ultimate'); ?></p>
                <a href="<?php echo esc_url(home_url('/private-transfer/')); ?>" class="ttu-btn ttu-btn-outline"><?php _e('Book Now', 'taylon-transfer-ultimate'); ?></a>
            </div>
            
            <div class="ttu-service-card">
                <div class="ttu-service-icon">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 1-4-4v-1a4 4 0 0 1 8 0v1a4 4 0 0 1-4 4v2"></path>
                        <path d="m9 6 2 2 4-4"></path>
                    </svg>
                </div>
                <h3><?php _e('Group Transfer', 'taylon-transfer-ultimate'); ?></h3>
                <p><?php _e('Group transfers for larger parties with spacious vehicles and professional service', 'taylon-transfer-ultimate'); ?></p>
                <a href="<?php echo esc_url(home_url('/group-transfer/')); ?>" class="ttu-btn ttu-btn-outline"><?php _e('Book Now', 'taylon-transfer-ultimate'); ?></a>
            </div>
        </div>
    </div>
</div>

<style>
.ttu-service-list {
    padding: 40px 20px;
}

.ttu-service-list h2 {
    text-align: center;
    font-size: 32px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.ttu-service-list p {
    text-align: center;
    color: #7f8c8d;
    margin-bottom: 40px;
    font-size: 18px;
}

.ttu-services-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    max-width: 1200px;
    margin: 0 auto;
}

.ttu-service-card {
    background: #fff;
    border-radius: 12px;
    padding: 30px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
}

.ttu-service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
}

.ttu-service-icon {
    margin: 0 auto 20px;
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #3498db, #2c3e50);
    border-radius: 50%;
    color: white;
}

.ttu-service-card h3 {
    font-size: 22px;
    color: #2c3e50;
    margin-bottom: 15px;
}

.ttu-service-card p {
    color: #7f8c8d;
    margin-bottom: 20px;
    line-height: 1.6;
}

.ttu-btn-outline {
    background: transparent;
    border: 2px solid #3498db;
    color: #3498db;
    padding: 12px 24px;
    border-radius: 6px;
    text-decoration: none;
    display: inline-block;
    transition: all 0.3s ease;
}

.ttu-btn-outline:hover {
    background: #3498db;
    color: white;
    transform: translateY(-2px);
}
</style>