<!-- Enhanced Airport Transfer Section -->
<div class="transfer-booking-section">
  <div class="booking-container">
    <div class="booking-header">
      <h2>Airport Transfer from BER to Berlin City & Hotels</h2>
      <p>Добро пожаловать на страницу Airport Transfer from BER to Berlin City & Hotels. Здесь вы найдете всю необходимую информацию о трансфере по этому маршруту.</p>
    </div>

    <div class="booking-form-container">
      <div class="booking-form-inner">
        <form>
          <div class="ttu-form-row">
            <input type="text" id="pickup-location" placeholder="Enter pickup location">
            <input type="text" id="dropoff-location" placeholder="Enter drop-off location">
          </div>
          <div class="ttu-form-row">
            <select id="vehicle-type" class="ttu-select">
              <option value="">Select Vehicle</option>
              <option value="sedan">Sedan</option>
              <option value="suv">SUV</option>
              <option value="van">Van</option>
            </select>
          </div>
          <button type="submit" class="ttu-btn-primary">Get Quote</button>
        </form>
      </div>
    </div>

    <div class="booking-benefits">
      <div class="benefit-item">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
        </svg>
        <span>Фиксированная цена без скрытых платежей</span>
      </div>
      <div class="benefit-item">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        <span>Бесплатный мониторинг рейсов</span>
      </div>
      <div class="benefit-item">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
        </svg>
        <span>Профессиональные водители</span>
      </div>
    </div>
  </div>
</div>

<!-- Testimonials Section -->
<div class="tmx-testimonials">
  <div class="tmx-header-note" data-i18n="testimonials_section_label">Customer Feedback</div>
  <h2 class="tmx-title" data-i18n="testimonials_section_title">What Our Clients Say</h2>

  <div class="tmx-swiper swiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <div class="tmx-card">
          <div class="tmx-stars">★★★★★</div>
          <p class="tmx-text" data-i18n="testimonial_1_text">
            Excellent service and great attention to detail. The team was responsive and professional throughout.
          </p>
          <div class="tmx-author">
            <div class="tmx-avatar">A</div>
            <div class="tmx-author-info">
              <span class="tmx-name" data-i18n="testimonial_1_name">Alex Johnson</span>
              <span class="tmx-role" data-i18n="testimonial_1_role">Business Traveler</span>
            </div>
          </div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="tmx-card">
          <div class="tmx-stars">★★★★★</div>
          <p class="tmx-text" data-i18n="testimonial_2_text">
            I'm impressed by the speed and quality of their work. Everything was delivered exactly as promised.
          </p>
          <div class="tmx-author">
            <div class="tmx-avatar">M</div>
            <div class="tmx-author-info">
              <span class="tmx-name" data-i18n="testimonial_2_name">Maria Garcia</span>
              <span class="tmx-role" data-i18n="testimonial_2_role">Tourist</span>
            </div>
          </div>
        </div>
      </div>

      <div class="swiper-slide">
        <div class="tmx-card">
          <div class="tmx-stars">★★★★★</div>
          <p class="tmx-text" data-i18n="testimonial_3_text">
            The best experience I've had so far! The interface was intuitive, and the support team was very helpful.
          </p>
          <div class="tmx-author">
            <div class="tmx-avatar">T</div>
            <div class="tmx-author-info">
              <span class="tmx-name" data-i18n="testimonial_3_name">Thomas Müller</span>
              <span class="tmx-role" data-i18n="testimonial_3_role">Local Resident</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="swiper-pagination"></div>
    <div class="swiper-button-prev"></div>
    <div class="swiper-button-next"></div>
  </div>
</div>

<!-- Include Child Theme Assets -->
<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/testimonials-block.css">
<script src="<?php echo get_stylesheet_directory_uri(); ?>/testimonials-block.js"></script>

<!-- Styles and Scripts -->
<link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css">
<script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const swiper = new Swiper('.tmx-swiper', {
      loop: true,
      pagination: {
        el: '.swiper-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
      },
    });
  });
</script>

<style>
/* Styles for the enhanced transfer section */
.transfer-booking-section {
  background: linear-gradient(135deg, #003366, #0066cc);
  color: white;
  padding: 80px 0;
  width: 100%;
}

.booking-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.booking-header {
  text-align: center;
  margin-bottom: 40px;
}

.booking-header h2 {
  font-size: 42px;
  font-weight: 700;
  margin-bottom: 16px;
  background: linear-gradient(to right, #fff, #e0f7ff);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.booking-header p {
  font-size: 18px;
  color: #e0e0e0;
  max-width: 600px;
  margin: 0 auto;
}

.booking-form-container {
  background: rgba(255, 255, 255, 0.95);
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
  margin-bottom: 40px;
}

.booking-form-inner {
  padding: 40px;
}

/* Enhanced "Book Now" button styles */
.ttu-btn-primary {
  background: linear-gradient(135deg, #ff7e5f, #feb47b);
  color: white;
  border: none;
  border-radius: 12px;
  padding: 18px;
  font-size: 18px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  letter-spacing: 0.5px;
  box-shadow: 0 4px 15px rgba(255, 126, 95, 0.4);
  margin-top: 10px;
}

.ttu-btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(255, 126, 95, 0.5);
  background: linear-gradient(135deg, #ff9068, #feb47b);
}

.ttu-btn-primary:active {
  transform: translateY(1px);
  box-shadow: 0 3px 10px rgba(255, 126, 95, 0.3);
}

.booking-benefits {
  display: flex;
  justify-content: center;
  gap: 40px;
  margin-top: 20px;
  flex-wrap: wrap;
}

.benefit-item {
  display: flex;
  align-items: center;
  gap: 12px;
  color: #e0e0e0;
}

.benefit-item svg {
  color: #00c9ff;
  flex-shrink: 0;
}

.benefit-item span {
  font-size: 16px;
  line-height: 1.5;
}

/* Styles for Testimonials */
.tmx-testimonials {
  background: #f9f9f9;
  padding: 60px 0;
  border-radius: 20px;
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
  margin-bottom: 40px;
}

.tmx-header-note {
  font-size: 14px;
  color: #999;
  text-align: center;
  margin-bottom: 8px;
}

.tmx-title {
  font-size: 28px;
  font-weight: 700;
  text-align: center;
  margin-bottom: 40px;
  position: relative;
}

.tmx-title:after {
  content: '';
  position: absolute;
  width: 100%;
  height: 2px;
  bottom: -10px;
  left: 0;
  background: linear-gradient(to right, #ff7e5f, #feb47b);
}

.tmx-swiper {
  padding: 20px 0;
}

.tmx-card {
  background: white;
  border-radius: 12px;
  padding: 20px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.tmx-card:hover {
  transform: translateY(-5px);
}

.tmx-stars {
  color: #ffcc00;
  margin-bottom: 12px;
  font-size: 18px;
}

.tmx-text {
  font-size: 16px;
  color: #333;
  margin-bottom: 16px;
  line-height: 1.5;
}

.tmx-author {
  display: flex;
  align-items: center;
  gap: 10px;
}

.tmx-avatar {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #007bff;
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 18px;
}

.tmx-author-info {
  display: flex;
  flex-direction: column;
}

.tmx-name {
  font-size: 16px;
  font-weight: 600;
  color: #007bff;
}

.tmx-role {
  font-size: 14px;
  color: #777;
}
</style>
