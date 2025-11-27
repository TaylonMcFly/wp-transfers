<?php
/**
 * Standalone Quote Form Template.
 * Includes HTML, CSS, and vanilla JavaScript for functionality.
 */
?>

<style>
    .ttu-quote-form-container {
        background-color: #f9f9f9;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        max-width: 600px;
        margin: 40px auto;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    }
    .ttu-quote-form-container h2 {
        text-align: center;
        color: #2c3e50;
        margin-bottom: 25px;
    }
    .ttu-form-group {
        margin-bottom: 20px;
    }
    .ttu-form-group label {
        display: block;
        margin-bottom: 8px;
        color: #34495e;
        font-weight: 500;
    }
    .ttu-form-group input[type="text"],
    .ttu-form-group input[type="email"],
    .ttu-form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
        font-size: 16px;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }
    .ttu-form-group input:focus,
    .ttu-form-group textarea:focus {
        outline: none;
        border-color: #3498db;
    }
    .ttu-form-group textarea {
        resize: vertical;
        min-height: 100px;
    }
    .ttu-quote-form-button {
        display: block;
        width: 100%;
        padding: 15px;
        background-color: #3498db;
        color: white;
        border: none;
        border-radius: 6px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .ttu-quote-form-button:hover {
        background-color: #2980b9;
    }
    .ttu-form-message {
        margin-top: 20px;
        padding: 15px;
        border-radius: 6px;
        text-align: center;
        display: none; /* Hidden by default */
    }
    .ttu-form-message.success {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    .ttu-form-message.error {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
</style>

<div id="ttu-quote-form-wrapper" class="ttu-quote-form-container">
    <h2><?php _e('Request a Quote', 'taylon-transfer-ultimate'); ?></h2>
    <form id="ttu-quote-form">
        <div class="ttu-form-group">
            <label for="ttu_name"><?php _e('Full Name', 'taylon-transfer-ultimate'); ?></label>
            <input type="text" id="ttu_name" name="name" required>
        </div>
        <div class="ttu-form-group">
            <label for="ttu_email"><?php _e('Email Address', 'taylon-transfer-ultimate'); ?></label>
            <input type="email" id="ttu_email" name="email" required>
        </div>
        <div class="ttu-form-group">
            <label for="ttu_phone"><?php _e('Phone Number (Optional)', 'taylon-transfer-ultimate'); ?></label>
            <input type="text" id="ttu_phone" name="phone">
        </div>
        <div class="ttu-form-group">
            <label for="ttu_message"><?php _e('Your Message', 'taylon-transfer-ultimate'); ?></label>
            <textarea id="ttu_message" name="message" required></textarea>
        </div>
        <button type="submit" class="ttu-quote-form-button"><?php _e('Send Request', 'taylon-transfer-ultimate'); ?></button>
    </form>
    <div id="ttu-form-message" class="ttu-form-message"></div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('ttu-quote-form');
    const messageDiv = document.getElementById('ttu-form-message');

    if (form) {
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            const formData = new FormData(form);
            const button = form.querySelector('button[type="submit"]');
            button.disabled = true;
            button.textContent = '<?php _e('Sending...', 'taylon-transfer-ultimate'); ?>';

            // Basic AJAX request without jQuery
            const xhr = new XMLHttpRequest();
            xhr.open('POST', '<?php echo esc_url(admin_url('admin-ajax.php')); ?>');
            
            const data = new URLSearchParams();
            for (const pair of formData) {
                data.append(pair[0], pair[1]);
            }
            data.append('action', 'ttu_handle_quote_submission');
            data.append('nonce', '<?php echo wp_create_nonce('ttu_ajax_nonce'); ?>');

            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onload = function() {
                button.disabled = false;
                button.textContent = '<?php _e('Send Request', 'taylon-transfer-ultimate'); ?>';
                
                messageDiv.style.display = 'block';
                messageDiv.className = 'ttu-form-message'; // Reset classes

                if (xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success) {
                            messageDiv.classList.add('success');
                            messageDiv.textContent = response.data.message;
                            form.reset();
                        } else {
                            messageDiv.classList.add('error');
                            messageDiv.textContent = response.data.message || '<?php _e('An unknown error occurred.', 'taylon-transfer-ultimate'); ?>';
                        }
                    } catch (e) {
                        messageDiv.classList.add('error');
                        messageDiv.textContent = '<?php _e('An error occurred while parsing the response.', 'taylon-transfer-ultimate'); ?>';
                    }
                } else {
                    messageDiv.classList.add('error');
                    messageDiv.textContent = '<?php _e('A server error occurred. Please try again later.', 'taylon-transfer-ultimate'); ?>' + ` (Status: ${xhr.status})`;
                }
            };
            
            xhr.onerror = function() {
                button.disabled = false;
                button.textContent = '<?php _e('Send Request', 'taylon-transfer-ultimate'); ?>';
                messageDiv.style.display = 'block';
                messageDiv.className = 'ttu-form-message error';
                messageDiv.textContent = '<?php _e('A network error occurred. Please check your connection.', 'taylon-transfer-ultimate'); ?>';
            };

            xhr.send(data);
        });
    }
});
</script>
