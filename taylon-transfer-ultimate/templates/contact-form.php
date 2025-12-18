<div class="ttu-container">
    <div class="ttu-contact-widget">
        <div class="ttu-widget-header">
            <h2><?php _e('Contact Us', 'taylon-transfer-ultimate'); ?></h2>
            <p class="ttu-widget-subtitle"><?php _e('Get in touch with our team for any inquiries', 'taylon-transfer-ultimate'); ?></p>
        </div>

        <form id="ttu-contact-form" class="ttu-contact-form">
            <div class="ttu-form-row">
                <div class="ttu-form-group">
                    <label for="contact-name" data-i18n="name"><?php _e('Name', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="contact-name" name="name" placeholder="<?php _e('Enter your name', 'taylon-transfer-ultimate'); ?>" required>
                    <div class="ttu-input-icon">👤</div>
                </div>
                <div class="ttu-form-group">
                    <label for="contact-email" data-i18n="email"><?php _e('Email', 'taylon-transfer-ultimate'); ?></label>
                    <input type="email" id="contact-email" name="email" placeholder="<?php _e('Enter your email', 'taylon-transfer-ultimate'); ?>" required>
                    <div class="ttu-input-icon">✉️</div>
                </div>
            </div>

            <div class="ttu-form-row">
                <div class="ttu-form-group">
                    <label for="contact-phone" data-i18n="phone"><?php _e('Phone', 'taylon-transfer-ultimate'); ?></label>
                    <input type="tel" id="contact-phone" name="phone" placeholder="<?php _e('Enter your phone number', 'taylon-transfer-ultimate'); ?>">
                    <div class="ttu-input-icon">📱</div>
                </div>
                <div class="ttu-form-group">
                    <label for="contact-subject" data-i18n="subject"><?php _e('Subject', 'taylon-transfer-ultimate'); ?></label>
                    <input type="text" id="contact-subject" name="subject" placeholder="<?php _e('Enter subject', 'taylon-transfer-ultimate'); ?>" required>
                    <div class="ttu-input-icon">📋</div>
                </div>
            </div>

            <div class="ttu-form-group">
                <label for="contact-message" data-i18n="message"><?php _e('Message', 'taylon-transfer-ultimate'); ?></label>
                <textarea id="contact-message" name="message" rows="5" placeholder="<?php _e('Enter your message', 'taylon-transfer-ultimate'); ?>" required></textarea>
            </div>

            <div class="ttu-form-group">
                <button type="submit" class="ttu-btn ttu-btn-primary" data-i18n="send_message">
                    <?php _e('Send Message', 'taylon-transfer-ultimate'); ?>
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.ttu-contact-widget {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.12);
    padding: 35px;
    transition: all 0.3s ease;
    max-width: 800px;
    margin: 0 auto;
}

.ttu-contact-widget:hover {
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
}

.ttu-widget-header {
    text-align: center;
    margin-bottom: 30px;
}

.ttu-widget-header h2 {
    font-size: 32px;
    color: #2c3e50;
    margin-bottom: 10px;
    font-weight: 700;
}

.ttu-widget-subtitle {
    color: #7f8c8d;
    font-size: 16px;
}

.ttu-form-group {
    position: relative;
    margin-bottom: 25px;
}

.ttu-form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #2c3e50;
    font-size: 15px;
}

.ttu-form-row {
    display: flex;
    gap: 25px;
    margin-bottom: 25px;
}

.ttu-form-row .ttu-form-group {
    flex: 1;
    margin-bottom: 0;
}

input[type="text"],
input[type="email"],
input[type="tel"],
textarea {
    width: 100%;
    padding: 14px 15px 14px 45px;
    border: 2px solid #e1e5e9;
    border-radius: 10px;
    background: #f8f9fa;
    font-size: 16px;
    transition: all 0.3s ease;
    outline: none;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="tel"]:focus,
textarea:focus {
    border-color: #3498db;
    outline: none;
    box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
}

textarea {
    resize: vertical;
    min-height: 120px;
}

.ttu-input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    pointer-events: none;
    color: #7f8c8d;
    font-size: 16px;
}

.ttu-btn {
    display: inline-block;
    padding: 15px 25px;
    background: var(--primary-color);
    color: #fff;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
    text-align: center;
}

.ttu-btn:hover {
    background: #2980b9;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(52, 152, 219, 0.3);
}

.ttu-btn:active {
    transform: translateY(0);
}

.ttu-btn-primary {
    background: linear-gradient(135deg, #3498db, #2c3e50);
    color: white;
    box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
}

.ttu-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
}

@media (max-width: 768px) {
    .ttu-container {
        padding: 0 15px;
    }
    
    .ttu-contact-widget {
        padding: 25px;
    }
    
    .ttu-form-row {
        flex-direction: column;
        gap: 15px;
    }
    
    .ttu-widget-header h2 {
        font-size: 26px;
    }
}

@media (max-width: 480px) {
    .ttu-contact-widget {
        padding: 20px;
    }
    
    .ttu-form-group {
        margin-bottom: 20px;
    }
    
    .ttu-btn {
        padding: 14px;
    }
}
</style>

<script>
    // Добавляем обработчик после полной загрузки DOM
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('ttu-contact-form');
        
        if (form) {
            form.addEventListener('submit', function(e) {
                e.preventDefault(); // КРИТИЧЕСКИ ВАЖНО: предотвращаем стандартное поведение формы
                
                // Далее остальной код обработчика
                const formData = new FormData(form);
                const submitBtn = form.querySelector('.ttu-btn');
                const originalText = submitBtn.textContent;
                
                // Показываем индикатор загрузки
                submitBtn.textContent = 'Sending...';
                submitBtn.disabled = true;
                
                // Подготовка данных для отправки
                const postData = {
                    action: 'ttu_submit_contact',
                    nonce: ttuData.nonce,
                    name: formData.get('name'),
                    email: formData.get('email'),
                    phone: formData.get('phone'),
                    subject: formData.get('subject'),
                    message: formData.get('message')
                };
                
                // Отправляем AJAX-запрос
                fetch(ttuData.ajax_url, {
                    method: 'POST',
                    body: new URLSearchParams(postData)
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success) {
                        // Показываем сообщение об успехе
                        const successMsg = document.createElement('div');
                        successMsg.className = 'ttu-notice ttu-notice--success';
                        successMsg.textContent = data.data.message;
                        form.parentElement.insertBefore(successMsg, form);
                        
                        // Сбрасываем форму
                        form.reset();
                        
                        // Скрываем сообщение через 5 секунд
                        setTimeout(() => {
                            successMsg.remove();
                        }, 5000);
                    } else {
                        throw new Error(data.data.message || 'Error submitting contact form');
                    }
                })
                .catch(error => {
                    console.error('Contact form error:', error);
                    
                    // Показываем сообщение об ошибке
                    const errorMsg = document.createElement('div');
                    errorMsg.className = 'ttu-notice ttu-notice--error';
                    errorMsg.textContent = error.message || 'Error submitting contact form. Please try again.';
                    form.parentElement.insertBefore(errorMsg, form);
                    
                    // Скрываем сообщение через 5 секунд
                    setTimeout(() => {
                        errorMsg.remove();
                    }, 5000);
                })
                .finally(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                });
            });
        }
    });
</script>