// Улучшенный фронтенд-скрипт для Taylon Transfer Ultimate
document.addEventListener('DOMContentLoaded', function() {
    const quoteForm = document.getElementById('ttu-booking-quote');
    const bookingTypeSelect = document.getElementById('booking-type');
    const vehicleTypeSelect = document.getElementById('vehicle-type');
    const additionalDetails = document.getElementById('ttu-additional-details');
    const quoteResult = document.getElementById('quote-result');
    const bookNowBtn = document.getElementById('ttu-book-now');
    const bookVehicleBtns = document.querySelectorAll('.ttu-book-vehicle-btn');
    const modal = document.getElementById('ttu-booking-modal');
    const modalClose = document.querySelector('.ttu-modal-close');
    const vehicleBookingForm = document.getElementById('ttu-vehicle-booking-form');
    const vehicleModalTrigger = document.querySelector('.book-btn');
    
    // Инициализация виджета
    function initWidget() {
        // Устанавливаем минимальную дату для бронирования (сегодня)
        const today = new Date().toISOString().split('T')[0];
        const bookingDateInputs = document.querySelectorAll('input[type="date"]');
        bookingDateInputs.forEach(input => {
            if (!input.min) {
                input.min = today;
            }
        });
        
        // Устанавливаем текущее время как минимальное для времени бронирования
        const now = new Date();
        const currentTime = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
        const bookingTimeInputs = document.querySelectorAll('input[type="time"]');
        bookingTimeInputs.forEach(input => {
            if (input.id.includes('date') && input.value === today) {
                input.min = currentTime;
            }
        });
        
        // Добавляем обработчики событий
        setupEventListeners();
        
        // Инициализация состояния формы
        if (bookingTypeSelect) {
            bookingTypeSelect.dispatchEvent(new Event('change'));
        }
    }
    
    // Настройка обработчиков событий
    function setupEventListeners() {
        // Обработка типа бронирования
        bookingTypeSelect?.addEventListener('change', function() {
            localStorage.setItem('ttu_booking_type', this.value);
            updateFormForBookingType(this.value);
        });
        
        // Обработка типа транспорта
        vehicleTypeSelect?.addEventListener('change', function() {
            localStorage.setItem('ttu_vehicle_type', this.value);
        });
        
        // Обработка формы расчета цены
        quoteForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Валидация формы
            if (!validateForm(quoteForm)) {
                return;
            }
            
            const formData = new FormData(quoteForm);
            const submitBtn = quoteForm.querySelector('.ttu-btn');
            const originalText = submitBtn.textContent;
            
            // Показываем индикатор загрузки
            submitBtn.textContent = 'Calculating...';
            submitBtn.disabled = true;
            
            // Подготовка данных для отправки
            const postData = {
                action: 'ttu_calculate_quote',
                nonce: ttuData.nonce,
                booking_type: formData.get('booking_type'),
                pickup_location: formData.get('pickup_location'),
                dropoff_location: formData.get('dropoff_location'),
                vehicle_type: formData.get('vehicle_type')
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
                        const resultDiv = document.getElementById('quote-result');
                        const amountEl = document.getElementById('quote-amount');
                        
                        // Заполняем цену
                        amountEl.textContent = data.data.price;
                        
                        // Показываем результат
                        resultDiv.style.display = 'block';
                        
                        // Анимация появления
                        resultDiv.style.opacity = '0';
                        resultDiv.style.transform = 'translateY(10px)';
                        
                        setTimeout(() => {
                            resultDiv.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
                            resultDiv.style.opacity = '1';
                            resultDiv.style.transform = 'translateY(0)';
                        }, 10);
                        
                        // Показываем дополнительные поля
                        if (additionalDetails) {
                            additionalDetails.style.display = 'block';
                        }
                    } else {
                        throw new Error(data.data.message || 'Error calculating quote');
                    }
                } catch (e) {
                    console.error('Error parsing JSON:', e);
                    alert('Error calculating quote: ' + e.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error calculating quote: ' + error.message);
            })
            .finally(() => {
                // Возвращаем исходный текст кнопки
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Обработка формы бронирования
        quoteForm?.addEventListener('submit', function(e) {
            if (e.defaultPrevented) return; // Если событие уже было предотвращено
            
            const bookingType = document.getElementById('booking-type').value;
            const pickupLocation = document.getElementById('pickup-location').value;
            const dropoffLocation = document.getElementById('dropoff-location').value;
            const vehicleType = document.getElementById('vehicle-type').value;
            
            // Проверяем, что все поля заполнены
            if (!bookingType || !pickupLocation || !dropoffLocation || !vehicleType) {
                alert('Please fill in all required fields and calculate the price first.');
                e.preventDefault();
                return;
            }
        });
        
        // Добавляем обработчик для кнопки "Book Now"
        bookNowBtn?.addEventListener('click', function() {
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
        
        // Обработка кнопок быстрого бронирования транспорта
        bookVehicleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const vehicle = this.getAttribute('data-vehicle');
                const shortPrice = this.getAttribute('data-short-price');
                const longPrice = this.getAttribute('data-long-price');
                
                // Устанавливаем выбранный транспорт в модальную форму
                document.getElementById('selected-vehicle').value = vehicle;
                
                // Открываем модальное окно
                openModal();
                
                // Предварительно заполняем форму
                document.getElementById('quote-vehicle-modal').textContent = vehicle;
                document.getElementById('quote-amount-modal').textContent = '€' + shortPrice;
            });
        });
        
        // Обработка открытия модального окна через кнопку на основном виджете
        vehicleModalTrigger?.addEventListener('click', function() {
            openModal();
        });
        
        // Обработка закрытия модального окна
        modalClose?.addEventListener('click', closeModal);
        window.addEventListener('click', function(e) {
            if (e.target === modal) {
                closeModal();
            }
        });
        
        // Обработка формы в модальном окне
        vehicleBookingForm?.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Валидация формы
            if (!validateForm(vehicleBookingForm)) {
                return;
            }
            
            const formData = new FormData(vehicleBookingForm);
            const submitBtn = vehicleBookingForm.querySelector('.ttu-btn');
            const originalText = submitBtn.textContent;
            
            // Показываем индикатор загрузки
            submitBtn.textContent = 'Processing...';
            submitBtn.disabled = true;
            
            // Подготовка данных для отправки
            const postData = {
                action: 'ttu_submit_booking',
                nonce: ttuData.nonce,
                booking_type: formData.get('booking_type'),
                pickup_location: formData.get('pickup_location'),
                dropoff_location: formData.get('dropoff_location'),
                vehicle_type: formData.get('vehicle_type'),
                booking_date: formData.get('booking_date'),
                booking_time: formData.get('booking_time'),
                flight_number: formData.get('flight_number'),
                passengers: formData.get('passengers'),
                luggage: formData.get('luggage'),
                baby_seats: formData.get('baby_seats'),
                booster_seats: formData.get('booster_seats'),
                first_name: formData.get('first_name'),
                last_name: formData.get('last_name'),
                email: formData.get('email'),
                phone: formData.get('phone'),
                special_requests: formData.get('special_requests')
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
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            });
        });
        
        // Улучшенная валидация формы
        quoteForm?.querySelectorAll('input, select').forEach(field => {
            field.addEventListener('input', function() {
                if (this.value) {
                    this.classList.remove('ttu-error');
                }
            });
            
            field.addEventListener('blur', function() {
                if (this.hasAttribute('required') && !this.value.trim()) {
                    this.classList.add('ttu-error');
                }
            });
        });
    }
    
    // Функция валидации формы
    function validateForm(form) {
        let isValid = true;
        const requiredFields = form.querySelectorAll('[required]');
        
        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('ttu-error');
                isValid = false;
            } else {
                field.classList.remove('ttu-error');
            }
        });
        
        return isValid;
    }
    
    // Обновление формы в зависимости от типа бронирования
    function updateFormForBookingType(type) {
        // В зависимости от типа бронирования можно показывать/скрывать поля
        // или изменять поведение
    }
    
    // Открытие модального окна
    function openModal() {
        modal.style.display = 'block';
        document.body.style.overflow = 'hidden'; // Предотвращаем прокрутку фона
    }
    
    // Закрытие модального окна
    function closeModal() {
        modal.style.display = 'none';
        document.body.style.overflow = ''; // Восстанавливаем прокрутку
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
    
    // Инициализация виджета
    initWidget();
    
    // Добавляем адаптивные стили
    const responsiveStyle = document.createElement('style');
    responsiveStyle.textContent = `
        /* Адаптивные стили для виджета */
        @media (max-width: 768px) {
            .ttu-vehicle-grid {
                grid-template-columns: 1fr !important;
                gap: 20px !important;
            }
            
            .ttu-booking-widget {
                padding: 20px !important;
                margin: 0 10px !important;
            }
            
            .ttu-form-row {
                flex-direction: column !important;
                gap: 15px !important;
            }
            
            .ttu-modal-content {
                width: 95% !important;
                margin: 5% auto !important;
            }
            
            .ttu-container {
                padding: 0 10px !important;
            }
        }
        
        @media (max-width: 480px) {
            .ttu-booking-widget {
                padding: 15px !important;
            }
            
            .ttu-widget-header h2 {
                font-size: 24px !important;
            }
            
            .ttu-btn {
                padding: 14px !important;
            }
            
            .ttu-form-group {
                margin-bottom: 20px !important;
            }
        }
        
        /* Улучшенная анимация для плавных переходов */
        .ttu-booking-widget,
        .ttu-vehicle-card,
        .ttu-modal-content {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        
        /* Оптимизация для производительности */
        .ttu-vehicle-card {
            will-change: transform;
        }
        
        .ttu-vehicle-card:hover {
            transform: translateY(-8px);
        }
    `;
    document.head.appendChild(responsiveStyle);
});