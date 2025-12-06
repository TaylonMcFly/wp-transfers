document.addEventListener('DOMContentLoaded', function() {
    // Основная функция обработки формы котировки
    function setupQuoteForm(form) {
        const quoteResultDiv = document.getElementById('quote-result');
        const additionalDetailsDiv = document.getElementById('ttu-additional-details');
        const mainSubmitButton = form.querySelector('button[type="submit"]');
        
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            
            // Если детали еще не видны, значит это первый шаг - расчет цены
            if (additionalDetailsDiv.style.display === 'none') {
                calculatePrice(form, mainSubmitButton);
            } else {
                // Иначе, это второй шаг - отправка на оплату
                submitBooking(form);
            }
        });
        
        // Функция для расчета цены
        function calculatePrice(form, button) {
            const formData = new FormData(form);
            const bookingType = document.getElementById('booking-type').value;
            const submitBtn = button;
            const originalText = submitBtn.textContent;
            
            // Проверка заполненности полей
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value) {
                    isValid = false;
                    field.classList.add('ttu-error');
                    setTimeout(() => field.classList.remove('ttu-error'), 3000);
                } else {
                    field.classList.remove('ttu-error');
                }
            });
            
            if (!isValid) {
                submitBtn.textContent = 'Please fill all required fields';
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                }, 3000);
                return;
            }
            
            // Показываем индикатор загрузки
            submitBtn.textContent = 'Calculating...';
            submitBtn.disabled = true;
            
            // Отправляем AJAX-запрос
            fetch(ttuData.ajax_url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: new URLSearchParams({
                    action: 'ttu_calculate_price',
                    nonce: ttuData.nonce,
                    booking_type: bookingType,
                    pickup_location: formData.get('pickup_location'),
                    dropoff_location: formData.get('dropoff_location'),
                    vehicle_type: formData.get('vehicle_type')
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.text(); // Сначала получаем текст
            })
            .then(text => {
                try {
                    const data = JSON.parse(text); // Пытаемся распарсить как JSON
                    if (data.success) {
                        const resultDiv = document.getElementById('quote-result');
                        const fromEl = document.getElementById('quote-from');
                        const toEl = document.getElementById('quote-to');
                        const vehicleEl = document.getElementById('quote-vehicle');
                        const amountEl = document.getElementById('quote-amount');
                        
                        // Заполняем данные
                        fromEl.textContent = formData.get('pickup_location');
                        toEl.textContent = formData.get('dropoff_location');
                        vehicleEl.textContent = formData.get('vehicle_type');
                        amountEl.textContent = data.data.price;
                        
                        // Показываем результат
                        resultDiv.style.display = 'block';
                        resultDiv.style.opacity = '0';
                        resultDiv.style.transform = 'translateY(10px)';
                        
                        setTimeout(() => {
                            resultDiv.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                            resultDiv.style.opacity = '1';
                            resultDiv.style.transform = 'translateY(0)';
                        }, 10);
                        
                        // Показываем дополнительные детали
                        additionalDetailsDiv.style.display = 'block';
                        
                        // Меняем текст на кнопке
                        button.textContent = '<?php _e("Book & Proceed to Payment", "taylon-transfer-ultimate"); ?>';
                        
                        // Скрываем кнопку "Calculate Price" если она отдельная
                        const calculateBtn = document.getElementById('calculate-price-btn'); // Предполагается что у кнопки есть ID
                        if(calculateBtn) calculateBtn.style.display = 'none';
                    } else {
                        throw new Error(data.data.message || 'Error calculating price');
                    }
                } catch (e) {
                    console.error('Response is not valid JSON:', text);
                    throw new Error('Error processing response. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(error.message || 'Error calculating price. Please try again.');
            })
            .finally(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        }
        
        // Функция для отправки бронирования
        function submitBooking(form) {
            const formData = new FormData(form);
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            submitBtn.textContent = '<?php _e("Processing...", "taylon-transfer-ultimate"); ?>';
            submitBtn.disabled = true;
            
            const postData = {
                action: 'ttu_submit_booking',
                nonce: ttuData.nonce,
            };
            
            // Собираем все данные из формы
            for (let [key, value] of formData.entries()) {
                postData[key] = value;
            }
            
            fetch(ttuData.ajax_url, {
                method: 'POST',
                body: new URLSearchParams(postData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.checkout_url) {
                    window.location.href = data.data.checkout_url;
                } else {
                    alert(data.data || '<?php _e("An error occurred.", "taylon-transfer-ultimate"); ?>');
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('<?php _e("A critical error occurred. Please try again.", "taylon-transfer-ultimate"); ?>');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        }
        
        // Добавляем поддержку нажатия Enter
        form.querySelectorAll('input, select').forEach(input => {
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    form.querySelector('.ttu-btn').click();
                }
            });
        });
    }

    // Инициализация формы котировки
    const quoteForm = document.getElementById('ttu-booking-quote');
    if (quoteForm) {
        setupQuoteForm(quoteForm);
    }
    
    // Инициализация формы бронирования из модального окна
    const vehicleBookingForm = document.getElementById('ttu-vehicle-booking-form');
    if (vehicleBookingForm) {
        setupVehicleBookingForm(vehicleBookingForm);
    }
    
    // Обработчик кнопок бронирования транспорта
    const bookVehicleButtons = document.querySelectorAll('.ttu-book-vehicle-btn');
    bookVehicleButtons.forEach(button => {
        button.addEventListener('click', function() {
            const vehicleName = this.getAttribute('data-vehicle');
            const shortPrice = this.getAttribute('data-short-price');
            const longPrice = this.getAttribute('data-long-price');
            const passengers = this.getAttribute('data-passengers');
            const luggage = this.getAttribute('data-luggage');
            const handLuggage = this.getAttribute('data-hand-luggage');
            const babySeats = this.getAttribute('data-baby-seats');
            const boosterSeats = this.getAttribute('data-booster-seats');
            
            // Устанавливаем выбранное транспортное средство
            document.getElementById('selected-vehicle').value = vehicleName;
            
            // Устанавливаем максимальное количество пассажиров и багажа
            const passengersInput = document.getElementById('passengers_count');
            const luggageInput = document.getElementById('luggage_count');
            
            passengersInput.max = passengers;
            luggageInput.max = luggage;
            
            // Открываем модальное окно
            const modal = document.getElementById('ttu-booking-modal');
            modal.style.display = 'block';
            
            // Добавляем анимацию
            setTimeout(() => {
                modal.style.opacity = '1';
            }, 10);
        });
    });
    
    // Обработчик закрытия модального окна
    const modal = document.getElementById('ttu-booking-modal');
    const closeModalBtn = document.querySelector('.ttu-modal-close');
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });
    }
    
    // Закрытие модального окна при клике вне его
    window.addEventListener('click', function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });

    // Функция обработки формы бронирования из модального окна
    function setupVehicleBookingForm(form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            submitBtn.textContent = '<?php _e("Processing...", "taylon-transfer-ultimate"); ?>';
            submitBtn.disabled = true;
            
            const formData = new FormData(form);
            const postData = {
                action: 'ttu_submit_booking',
                nonce: ttuData.nonce,
            };
            
            // Собираем все данные из формы
            for (let [key, value] of formData.entries()) {
                postData[key] = value;
            }
            
            fetch(ttuData.ajax_url, {
                method: 'POST',
                body: new URLSearchParams(postData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.checkout_url) {
                    window.location.href = data.data.checkout_url;
                } else {
                    alert(data.data || '<?php _e("An error occurred.", "taylon-transfer-ultimate"); ?>');
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('<?php _e("A critical error occurred. Please try again.", "taylon-transfer-ultimate"); ?>');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
    }

    // Добавляем поддержку сохранения состояния формы
    const bookingTypeSelect = document.getElementById('booking-type-modal');
    if (bookingTypeSelect) {
        bookingTypeSelect.addEventListener('change', function() {
            localStorage.setItem('ttu_booking_type', this.value);
        });

        // Восстанавливаем последний выбранный тип
        const savedType = localStorage.getItem('ttu_booking_type');
        if (savedType) {
            bookingTypeSelect.value = savedType;
        }
    }

    // Инициализация состояния формы
    if (bookingTypeSelect) {
        bookingTypeSelect.dispatchEvent(new Event('change'));
    }

    // Добавляем обработчик для поля даты, чтобы убедиться, что минимальная дата - сегодня
    const dateInput = document.getElementById('booking_date_modal');
    if (dateInput) {
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    }
    
    // Добавляем функцию для расчета цены в модальном окне
    function calculatePriceInModal() {
        const bookingType = document.getElementById('booking-type-modal').value;
        const pickupLocation = document.getElementById('pickup-location-modal').value;
        const dropoffLocation = document.getElementById('dropoff-location-modal').value;
        const vehicleType = document.getElementById('selected-vehicle').value;
        
        if (!pickupLocation || !dropoffLocation || !vehicleType) {
            return;
        }
        
        const formData = new FormData();
        formData.append('action', 'ttu_calculate_price');
        formData.append('nonce', ttuData.nonce);
        formData.append('booking_type', bookingType);
        formData.append('pickup_location', pickupLocation);
        formData.append('dropoff_location', dropoffLocation);
        formData.append('vehicle_type', vehicleType);
        
        fetch(ttuData.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('quote-from-modal').textContent = pickupLocation;
                document.getElementById('quote-to-modal').textContent = dropoffLocation;
                document.getElementById('quote-vehicle-modal').textContent = vehicleType;
                document.getElementById('quote-amount-modal').textContent = data.data.price;
                
                // Показываем результат расчета
                document.getElementById('ttu-modal-quote-result').style.display = 'block';
            } else {
                console.error('Error calculating price:', data.data);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
    
    // Добавляем обработчики для полей в модальном окне для расчета цены
    const pickupInput = document.getElementById('pickup-location-modal');
    const dropoffInput = document.getElementById('dropoff-location-modal');
    const bookingTypeSelect = document.getElementById('booking-type-modal');
    
    if (pickupInput) {
        pickupInput.addEventListener('input', calculatePriceInModal);
    }
    
    if (dropoffInput) {
        dropoffInput.addEventListener('input', calculatePriceInModal);
    }
    
    if (bookingTypeSelect) {
        bookingTypeSelect.addEventListener('change', calculatePriceInModal);
    }

    // Инициализация системы локализации
    function applyTranslations() {
        const lang = localStorage.getItem('taylon_language') || 'en';
        const translations = window.themeTranslations || {};
        if (!translations[lang]) {
            return;
        }
        
        document.querySelectorAll('[data-i18n]').forEach(element => {
            const key = element.getAttribute('data-i18n');
            if (translations[lang] && translations[lang][key]) {
                if (element.tagName.toLowerCase() === 'input' || 
                    element.tagName.toLowerCase() === 'textarea' || 
                    element.tagName.toLowerCase() === 'select') {
                    element.setAttribute('placeholder', translations[lang][key]);
                } else {
                    element.textContent = translations[lang][key];
                }
            }
        });
    }
    
    document.addEventListener('taylon-language-changed', applyTranslations);
    applyTranslations();
    
    // Улучшенные стили ошибок и интерфейса
    const style = document.createElement('style');
    style.textContent = `
        /* Основные стили */
        .ttu-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .ttu-booking-widget {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            padding: 30px;
            transition: all 0.3s ease;
        }
        
        .ttu-booking-widget:hover {
            box-shadow: 0 15px 35px rgba(0,0,0,0.12);
        }
        
        .ttu-widget-header {
            text-align: center;
            margin-bottom: 25px;
        }
        
        .ttu-widget-header h2 {
            font-size: 28px;
            color: #2c3e50;
            margin-bottom: 10px;
            font-weight: 700;
        }
        
        .ttu-widget-subtitle {
            color: #7f8c8d;
            font-size: 16px;
        }
        
        .ttu-quote-result {
            border-radius: 10px;
            background: #f8f9fa;
            margin-top: 25px;
            padding: 25px;
            border: 1px solid #e9ecef;
        }
        
        .ttu-quote-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px dashed #e9ecef;
        }
        
        .ttu-quote-item:last-child {
            border-bottom: none;
        }
        
        .ttu-quote-label {
            font-weight: 600;
            color: #2c3e50;
        }
        
        .ttu-quote-value {
            font-weight: 500;
            color: #3498db;
        }
        
        .ttu-price-container {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 2px solid #e9ecef;
        }
        
        .ttu-quote-price {
            font-size: 24px;
            font-weight: 700;
            color: #27ae60;
        }
        
        .ttu-btn {
            width: 100%;
            padding: 14px;
            font-size: 16px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .ttu-btn-primary {
            background: linear-gradient(135deg, #3498db 0%, #2c3e50 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .ttu-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }
        
        .ttu-btn-secondary {
            background: #f8f9fa;
            color: #3498db;
            border: 2px solid #3498db;
            margin-top: 15px;
        }
        
        .ttu-btn-secondary:hover {
            background: #e9ecef;
        }
        
        .ttu-select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #f8f9fa;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .ttu-select:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        }
        
        .ttu-form-group {
            margin-bottom: 20px;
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
            gap: 20px;
        }
        
        .ttu-error {
            border-color: #dc3545 !important;
            animation: shake 0.5s;
            box-shadow: 0 0 5px rgba(220, 53, 69, 0.5);
        }
        
        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }
        
        @media (max-width: 768px) {
            .ttu-form-row {
                flex-direction: column;
                gap: 15px;
            }
            .ttu-booking-widget {
                padding: 20px;
            }
        }
    `;
    document.head.appendChild(style);
    
    // Улучшенная валидация формы
    quoteForm?.querySelectorAll('input, select').forEach(field => {
        field.addEventListener('input', function() {
            if (this.value) {
                this.classList.remove('ttu-error');
            }
        });
    });
    
    // Добавляем поддержку динамического обновления цены при выборе транспорта
    const vehicleSelect = document.getElementById('vehicle-type');
    if (vehicleSelect) {
        vehicleSelect.addEventListener('change', function() {
            const bookingType = document.getElementById('booking-type').value;
            const pickup = document.getElementById('pickup-location').value;
            const dropoff = document.getElementById('dropoff-location').value;
            
            if (pickup && dropoff && this.value) {
                // Показываем индикатор загрузки
                const submitBtn = quoteForm.querySelector('.ttu-btn');
                submitBtn.textContent = 'Calculating...';
                submitBtn.disabled = true;
                
                // Отправляем AJAX-запрос
                fetch(ttuData.ajax_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new URLSearchParams({
                        action: 'ttu_calculate_price',
                        nonce: ttuData.nonce,
                        booking_type: bookingType,
                        pickup_location: pickup,
                        dropoff_location: dropoff,
                        vehicle_type: this.value
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.text();
                })
                .then(text => {
                    try {
                        const data = JSON.parse(text);
                        if (data.success) {
                            const resultDiv = document.getElementById('quote-result');
                            const amountEl = document.getElementById('quote-amount');
                            
                            // Заполняем цену
                            amountEl.textContent = data.data.price;
                            
                            // Показываем результат
                            resultDiv.style.display = 'block';
                            resultDiv.style.opacity = '0';
                            resultDiv.style.transform = 'translateY(10px)';
                            
                            setTimeout(() => {
                                resultDiv.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                                resultDiv.style.opacity = '1';
                                resultDiv.style.transform = 'translateY(0)';
                            }, 10);
                        }
                    } catch (e) {
                        console.error('Error parsing JSON:', text);
                    }
                })
                .finally(() => {
                    // Возвращаем исходный текст кнопки
                    const submitBtn = quoteForm.querySelector('.ttu-btn');
                    submitBtn.textContent = 'Calculate Price';
                    submitBtn.disabled = false;
                });
            }
        });
    }
    
    // Добавляем поддержку сохранения состояния формы
    const bookingTypeSelect = document.getElementById('booking-type');
    if (bookingTypeSelect) {
        bookingTypeSelect.addEventListener('change', function() {
            localStorage.setItem('ttu_booking_type', this.value);
        });
        
        // Восстанавливаем последний выбранный тип
        const savedType = localStorage.getItem('ttu_booking_type');
        if (savedType) {
            bookingTypeSelect.value = savedType;
        }
    }
    
    // Инициализация состояния формы
    if (bookingTypeSelect) {
        bookingTypeSelect.dispatchEvent(new Event('change'));
    }
    
    // Улучшенная обработка фокуса на полях
    quoteForm?.querySelectorAll('input, select').forEach(field => {
        field.addEventListener('focus', function() {
            this.style.borderColor = '#3498db';
            this.style.boxShadow = '0 0 0 3px rgba(52, 152, 219, 0.2)';
        });
        
        field.addEventListener('blur', function() {
            this.style.borderColor = '#ddd';
            this.style.boxShadow = 'none';
        });
    });
    
    // Обработка контактной формы
    const contactForm = document.getElementById('ttu-contact-form');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const submitBtn = this.querySelector('.ttu-btn');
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
                return response.text(); // Получаем как текст
            })
            .then(text => {
                try {
                    const data = JSON.parse(text);
                    if (data.success) {
                        // Показываем сообщение об успехе
                        const successMsg = document.createElement('div');
                        successMsg.className = 'ttu-notice ttu-notice--success';
                        successMsg.textContent = data.data.message;
                        contactForm.parentElement.insertBefore(successMsg, contactForm);
                        
                        // Сбрасываем форму
                        contactForm.reset();
                        
                        // Скрываем сообщение через 5 секунд
                        setTimeout(() => {
                            successMsg.remove();
                        }, 5000);
                    } else {
                        throw new Error(data.data.message || 'Error submitting contact form');
                    }
                } catch (e) {
                    console.error('Contact form error:', e);
                    throw new Error('Error processing response. Please try again.');
                }
            })
            .catch(error => {
                console.error('Contact form error:', error);
                // Показываем сообщение об ошибке
                const errorMsg = document.createElement('div');
                errorMsg.className = 'ttu-notice ttu-notice--error';
                errorMsg.textContent = error.message || 'Error submitting contact form. Please try again.';
                contactForm.parentElement.insertBefore(errorMsg, contactForm);
                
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

    // Добавляем обработчик для кнопки "Book Now"
    const bookNowBtn = document.getElementById('ttu-book-now');
    if (bookNowBtn) {
        bookNowBtn.addEventListener('click', function() {
            // Собираем данные формы
            const bookingType = document.getElementById('booking-type').value;
            const pickupLocation = document.getElementById('pickup-location').value;
            const dropoffLocation = document.getElementById('dropoff-location').value;
            const vehicleType = document.getElementById('vehicle-type').value;
            
            // Проверяем, что все поля заполнены
            if (!bookingType || !pickupLocation || !dropoffLocation || !vehicleType) {
                alert('Please fill in all required fields and calculate the price first.');
                return;
            }
            
            // Блокируем кнопку и показываем индикатор загрузки
            const originalText = bookNowBtn.textContent;
            bookNowBtn.textContent = 'Processing...';
            bookNowBtn.disabled = true;
            
            // Отправляем AJAX-запрос для создания бронирования и сессии Stripe
            const formData = new URLSearchParams();
            formData.append('action', 'ttu_submit_booking');
            formData.append('nonce', ttuData.nonce);
            formData.append('booking_type', bookingType);
            formData.append('pickup_location', pickupLocation);
            formData.append('dropoff_location', dropoffLocation);
            formData.append('vehicle_type', vehicleType);
            // Добавляем фиктивные данные для обязательных полей
            formData.append('booking_date', new Date().toISOString().split('T')[0]);
            formData.append('booking_time', '12:00');
            formData.append('passengers', 1);
            formData.append('first_name', 'Customer');
            formData.append('last_name', 'Booking');
            formData.append('email', 'customer@example.com');
            formData.append('phone', '+1234567890');
            
            fetch(ttuData.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success && data.data.checkout_url) {
                    // Перенаправляем на Stripe Checkout
                    window.location.href = data.data.checkout_url;
                } else {
                    throw new Error(data.data.message || 'Failed to create booking');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert(error.message || 'Failed to process booking. Please try again.');
                // Восстанавливаем кнопку
                bookNowBtn.textContent = originalText;
                bookNowBtn.disabled = false;
            });
        });
    }
});