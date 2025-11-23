<div class="ttu-container">
    <form id="ttu-contact-form" class="ttu-contact-form">
        <div class="ttu-form-row">
            <div class="ttu-form-group">
                <label for="ttu-contact-name" data-i18n="first_name">First Name</label>
                <input type="text" id="ttu-contact-name" name="name" required>
            </div>
            
            <div class="ttu-form-group">
                <label for="ttu-contact-email" data-i18n="email">Email</label>
                <input type="email" id="ttu-contact-email" name="email" required>
            </div>
        </div>
        
        <div class="ttu-form-row">
            <div class="ttu-form-group">
                <label for="ttu-contact-phone" data-i18n="phone">Phone</label>
                <input type="tel" id="ttu-contact-phone" name="phone">
            </div>
            
            <div class="ttu-form-group">
                <label for="ttu-contact-subject" data-i18n="subject">Subject</label>
                <input type="text" id="ttu-contact-subject" name="subject" required>
            </div>
        </div>
        
        <div class="ttu-form-group">
            <label for="ttu-contact-message" data-i18n="message">Message</label>
            <textarea id="ttu-contact-message" name="message" rows="5" required></textarea>
        </div>
        
        <div class="ttu-form-group">
            <button type="submit" class="ttu-btn" data-i18n="send_message">Send Message</button>
        </div>
    </form>
    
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
</div>