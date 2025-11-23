<!-- FAQ Block -->
<div class="faq-container">
  <div class="header-note" data-i18n="faq_header_note">Frequently Asked Questions</div>
  <h2 class="main-title" data-i18n="faq_main_title">Find Answers to Your Questions</h2>

  <div class="accordion-item">
    <div class="accordion-header" data-i18n="faq_1_title">How to Change My Photo from Admin Dashboard?</div>
    <div class="accordion-content">
      <p data-i18n="faq_1_content">You can change your photo by navigating to the profile settings in the admin dashboard. Upload a new photo and save the changes.</p>
    </div>
  </div>

  <div class="accordion-item">
    <div class="accordion-header" data-i18n="faq_2_title">How to Reset My Password?</div>
    <div class="accordion-content">
      <p data-i18n="faq_2_content">To reset your password, click on the "Forgot Password" link on the login page and follow the instructions sent to your email.</p>
    </div>
  </div>

  <div class="accordion-item">
    <div class="accordion-header" data-i18n="faq_3_title">How to Upgrade My Subscription Plan?</div>
    <div class="accordion-content">
      <p data-i18n="faq_3_content">Go to the subscription settings in your account dashboard, select the desired plan, and complete the payment process.</p>
    </div>
  </div>
</div>

<style>
  .faq-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 20px;
    font-family: Arial, sans-serif;
  }

  .header-note {
    color: #0073aa;
    font-size: 14px;
    margin-bottom: 10px;
    text-transform: uppercase;
  }

  .main-title {
    font-size: 2rem;
    margin-bottom: 20px;
    color: #333;
  }

  .accordion-item {
    border: 1px solid #ddd;
    border-radius: 8px;
    margin-bottom: 10px;
    overflow: hidden;
  }

  .accordion-header {
    background: #f9f9f9;
    padding: 15px;
    cursor: pointer;
    font-weight: bold;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }

  .accordion-header:hover {
    background: #e9ecef;
  }

  .accordion-header::after {
    content: '\25B6';
    font-size: 12px;
    transition: transform 0.3s;
  }

  .accordion-header.active::after {
    transform: rotate(90deg);
  }

  .accordion-content {
    padding: 15px;
    display: none;
    background: #fff;
  }

  .accordion-content p {
    margin: 0;
    color: #555;
  }
</style>

<script>
  document.querySelectorAll('.accordion-header').forEach(header => {
    header.addEventListener('click', () => {
      const content = header.nextElementSibling;
      const isActive = header.classList.contains('active');

      document.querySelectorAll('.accordion-header').forEach(h => {
        h.classList.remove('active');
        h.nextElementSibling.style.display = 'none';
      });

      if (!isActive) {
        header.classList.add('active');
        content.style.display = 'block';
      }
    });
  });
</script>
