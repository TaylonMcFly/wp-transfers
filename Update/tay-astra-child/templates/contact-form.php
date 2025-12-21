<?php
// Custom contact form template without Elementor
?>
<div class="ttu-contact-form-container">
    <form class="ttu-contact-form" id="ttu-contact-form">
        <div class="form-row">
            <div class="form-group">
                <label for="contact_name">Name</label>
                <input type="text" id="contact_name" name="contact_name" required>
            </div>
            <div class="form-group">
                <label for="contact_email">Email</label>
                <input type="email" id="contact_email" name="contact_email" required>
            </div>
        </div>
        
        <div class="form-group">
            <label for="contact_phone">Phone</label>
            <input type="tel" id="contact_phone" name="contact_phone">
        </div>
        
        <div class="form-group">
            <label for="contact_message">Message</label>
            <textarea id="contact_message" name="contact_message" rows="5" required></textarea>
        </div>
        
        <button type="submit" class="ttu-submit-btn">Send Message</button>
    </form>
</div>