/**
 * Taylon Transfer Booking - Языковой переключатель и система локализации
 * 
 * Этот скрипт отвечает за:
 * - Инициализацию языкового переключателя
 * - Загрузку и применение переводов из languages.json
 * - Сохранение выбранного языка в localStorage
 * - Обработку ошибок и fallback-механизм
 */
document.addEventListener('DOMContentLoaded', function() {
    // Проверяем наличие необходимых данных
    if (typeof T4A_LANG_DATA === 'undefined') {
        console.error('T4A_LANG_DATA is not defined. Language switcher will not work.');
        return;
    }
    
    // Инициализация языкового переключателя
    initLanguageSwitcher();
    
    // Инициализация вкладок (если есть на странице)
    initTabs();
    
    // Инициализация автокомплита (если есть формы)
    initAutocomplete();
    
    // Инициализация карточек транспорта (если есть)
    initTransportCards();
    
    // Инициализация мобильного меню
    initMobileMenu();
});

/**
 * Инициализация языкового переключателя
 */
function initLanguageSwitcher() {
    const langButton = document.getElementById('current-lang-btn');
    const langDropdown = document.getElementById('lang-dropdown');
    const langOptions = document.querySelectorAll('.lang-dropdown li');
    
    // Проверяем, существуют ли элементы языкового переключателя
    if (!langButton || !langDropdown) {
        console.error('Language switcher elements not found. Please check your header.php structure.');
        return;
    }
    
    /**
     * Функция для применения переводов
     * @param {string} lang - Языковой код (en, ru, fr и т.д.)
     */
    async function applyTranslations(lang) {
        try {
            // Загружаем переводы
            const response = await fetch(T4A_LANG_DATA.lang_url);
            
            // Если основной запрос не удался, пробуем fallback из плагина
            if (!response.ok) {
                console.warn(`Failed to load translations from theme. Trying plugin fallback...`);
                try {
                    const fallbackResponse = await fetch(T4A_LANG_DATA.plugin_lang_url || T4A_LANG_DATA.lang_url);
                    if (!fallbackResponse.ok) throw new Error('Fallback failed');
                    return await fallbackResponse.json();
                } catch (fallbackError) {
                    console.error('Both theme and plugin translation files failed to load', fallbackError);
                    return { en: {} }; // Возвращаем пустой объект, чтобы не ломать сайт
                }
            }
            
            const translations = await response.json();
            
            // Проверяем структуру translations
            if (!translations || typeof translations !== 'object') {
                console.error('Invalid translations structure', translations);
                return { en: {} };
            }
            
            // Если текущий язык не поддерживается, используем английский
            if (!translations[lang] || typeof translations[lang] !== 'object') {
                console.warn(`Language "${lang}" not found in translations. Falling back to English.`);
                lang = 'en';
            }
            
            // Применяем переводы ко всем элементам с data-i18n
            document.querySelectorAll('[data-i18n]').forEach(element => {
                const key = element.getAttribute('data-i18n');
                const targetLang = translations[lang] || translations.en;
                
                // Проверяем, существует ли перевод для этого ключа
                if (targetLang && targetLang[key]) {
                    // Для input, textarea и select устанавливаем значение в атрибут value или placeholder
                    if (element.tagName === 'INPUT' || 
                        element.tagName === 'TEXTAREA' || 
                        element.tagName === 'SELECT') {
                        if (element.placeholder) {
                            element.placeholder = targetLang[key];
                        } else {
                            element.value = targetLang[key];
                        }
                    } 
                    // Для элементов с data-content (например, tooltip)
                    else if (element.hasAttribute('data-content')) {
                        element.setAttribute('data-content', targetLang[key]);
                    } 
                    // Для остальных элементов устанавливаем innerText
                    else {
                        element.innerText = targetLang[key];
                    }
                } else {
                    // Если перевод отсутствует, но есть английский вариант - используем его
                    if (translations.en && translations.en[key]) {
                        console.warn(`Translation for key "${key}" in language "${lang}" is missing. Using English version.`);
                        if (element.tagName === 'INPUT' || 
                            element.tagName === 'TEXTAREA' || 
                            element.tagName === 'SELECT') {
                            if (element.placeholder) {
                                element.placeholder = translations.en[key];
                            } else {
                                element.value = translations.en[key];
                            }
                        } else if (element.hasAttribute('data-content')) {
                            element.setAttribute('data-content', translations.en[key]);
                        } else {
                            element.innerText = translations.en[key];
                        }
                    }
                }
            });
            
            return translations;
        } catch (error) {
            console.error('Error loading translations:', error);
            
            // Попытка использовать встроенные базовые переводы как последнее средство
            try {
                const baseTranslations = {
                    en: {
                        "book_now": "Book Now",
                        "get_quote": "Get Quote",
                        "loading": "Loading...",
                        "appointment_airport_specialist": "Airport Specialist",
                        "appointment_airport_specialist_desc": "For all major airports",
                        "appointment_officially_licensed": "Officially Licensed",
                        "appointment_officially_licensed_desc": "By Transport for London",
                        "appointment_trusted_provider": "Trusted Provider",
                        "appointment_trusted_provider_desc": "24/7 service for all your needs",
                        "appointment_call_center": "24/7 Call Center",
                        "appointment_call_center_phone": "Call us at 0203 288 3001"
                    }
                };
                
                document.querySelectorAll('[data-i18n]').forEach(element => {
                    const key = element.getAttribute('data-i18n');
                    if (baseTranslations.en && baseTranslations.en[key]) {
                        if (element.tagName === 'INPUT' || 
                            element.tagName === 'TEXTAREA' || 
                            element.tagName === 'SELECT') {
                            if (element.placeholder) {
                                element.placeholder = baseTranslations.en[key];
                            } else {
                                element.value = baseTranslations.en[key];
                            }
                        } else {
                            element.innerText = baseTranslations.en[key];
                        }
                    }
                });
                
                return baseTranslations;
            } catch (fallbackError) {
                console.error('Even fallback translations failed:', fallbackError);
                return null;
            }
        }
    }
    
    /**
     * Обновление кнопки языкового переключателя
     * @param {string} lang - Языковой код
     */
    function updateLangButton(lang) {
        const langButton = document.getElementById('current-lang-btn');
        if (!langButton) return;
        
        // Устанавливаем флаг
        const flagElement = document.getElementById('current-lang-flag');
        if (flagElement) {
            switch(lang) {
                case 'en': flagElement.textContent = '🇺🇸'; break;
                case 'ru': flagElement.textContent = '🇷🇺'; break;
                case 'fr': flagElement.textContent = '🇫🇷'; break;
                case 'es': flagElement.textContent = '🇪🇸'; break;
                case 'pt': flagElement.textContent = '🇵🇹'; break;
                default: flagElement.textContent = '🇬🇧';
            }
        }
        
        // Устанавливаем текст
        const labelElement = document.getElementById('current-lang-label');
        if (labelElement) {
            labelElement.textContent = lang.toUpperCase();
        }
    }
    
    /**
     * Получение текущего языка
     * Приоритет: 1. localStorage 2. Cookie 3. Язык браузера 4. Английский
     */
    function getCurrentLanguage() {
        // Проверяем localStorage
        const savedLang = localStorage.getItem('t4a_language');
        if (savedLang) return savedLang;
        
        // Проверяем cookie
        const name = "lang=";
        const decodedCookie = decodeURIComponent(document.cookie);
        const ca = decodedCookie.split(';');
        for(let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) === ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(name) === 0) {
                return c.substring(name.length, c.length);
            }
        }
        
        // Определяем язык браузера
        const browserLang = navigator.language.split('-')[0];
        return browserLang || 'en';
    }
    
    /**
     * Установка языка в cookie
     * @param {string} lang - Языковой код
     */
    function setLangCookie(lang) {
        const d = new Date();
        d.setTime(d.getTime() + (365*24*60*60*1000)); // 1 год
        const expires = "expires="+ d.toUTCString();
        document.cookie = "lang=" + lang + ";" + expires + ";path=/";
    }
    
    // Настраиваем переключатель языка
    langButton.addEventListener('click', function(e) {
        e.stopPropagation();
        langDropdown.classList.toggle('visible');
    });
    
    // Закрываем выпадающий список при клике вне его
    document.addEventListener('click', function(e) {
        if (!langButton.contains(e.target) && !langDropdown.contains(e.target)) {
            langDropdown.classList.remove('visible');
        }
    });
    
    // Обработка выбора языка
    langOptions.forEach(option => {
        option.addEventListener('click', async function(e) {
            e.preventDefault();
            const selectedLang = this.getAttribute('data-lang');
            if (selectedLang) {
                // Сохраняем выбранный язык
                localStorage.setItem('t4a_language', selectedLang);
                setLangCookie(selectedLang);
                
                // Применяем переводы
                await applyTranslations(selectedLang);
                
                // Обновляем отображение кнопки
                updateLangButton(selectedLang);
                
                // Скрываем выпадающий список
                langDropdown.classList.remove('visible');
                
                // Отправляем событие об изменении языка (для других скриптов)
                document.dispatchEvent(new CustomEvent('languageChanged', {
                    detail: { lang: selectedLang }
                }));
            }
        });
    });
    
    // Инициализация текущего языка при загрузке страницы
    const currentLang = getCurrentLanguage();
    updateLangButton(currentLang);
    
    // Применяем переводы для текущего языка
    applyTranslations(currentLang).then(() => {
        console.log(`Translations applied for language: ${currentLang}`);
        
        // Добавляем отладочное сообщение после полного применения переводов
        console.log('All translations have been successfully applied.');
        
        // Проверяем, правильно ли отобразились элементы appointment-bar
        const appointmentItems = document.querySelectorAll('.appointment-item');
        console.log(`Found ${appointmentItems.length} appointment items.`);
    }).catch(error => {
        console.error('Failed to apply initial translations:', error);
    });
}

/**
 * Инициализация вкладок (для форм и других компонентов)
 */
function initTabs() {
    const quoteTabs = document.querySelectorAll('.quote-tab');
    if (!quoteTabs.length) return;
    
    quoteTabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Удаляем активный класс со всех вкладок
            quoteTabs.forEach(t => t.classList.remove('active'));
            
            // Добавляем активный класс текущей вкладке
            this.classList.add('active');
            
            // Скрываем все панели
            document.querySelectorAll('.quote-tab-pane').forEach(pane => {
                pane.style.display = 'none';
            });
            
            // Показываем выбранную панель
            const target = this.getAttribute('data-tab');
            const activePane = document.querySelector(`.quote-tab-pane[data-tab="${target}"]`);
            if (activePane) activePane.style.display = 'block';
        });
    });
    
    // Активируем первую вкладку по умолчанию
    if (quoteTabs.length > 0) {
        quoteTabs[0].click();
    }
}

/**
 * Инициализация автокомплита для полей адреса
 */
function initAutocomplete() {
    // Проверяем, загружен ли Google Maps API
    if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
        console.log('Google Maps API not loaded yet. Waiting for "google-maps-loaded" event.');
        document.addEventListener('google-maps-loaded', function() {
            initAutocomplete();
        });
        return;
    }
    
    // Инициализация полей автокомплита
    const addressInputs = document.querySelectorAll('[id$="-address"]');
    addressInputs.forEach(input => {
        if (!input) return;
        
        const autocomplete = new google.maps.places.Autocomplete(input, {
            types: ['geocode'],
            componentRestrictions: { country: 'de' }
        });
        
        autocomplete.addListener('place_changed', function() {
            const place = autocomplete.getPlace();
            if (!place.geometry) {
                console.warn("Returned place contains no geometry");
                return;
            }
            // Можно добавить дополнительную обработку здесь
            console.log('Selected place:', place);
        });
    });
}

/**
 * Инициализация карточек транспорта
 */
function initTransportCards() {
    // Инициализация существующих карточек
    document.querySelectorAll('.t4a-transport-card').forEach(card => {
        initTransportCard(card);
    });
    
    // Обработчик добавления новой карточки
    const addBtn = document.getElementById('t4a-add-vehicle');
    if (addBtn) {
        addBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const wrapper = document.getElementById('t4a-vehicles-wrapper');
            if (!wrapper) return;
            
            // Получаем индекс для новой карточки
            const transportIndex = wrapper.querySelectorAll('.t4a-transport-card').length;
            const xhr = new XMLHttpRequest();
            xhr.open('POST', T4A_AJAX.ajax_url, true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    try {
                        const response = JSON.parse(xhr.responseText);
                        if (response.success && response.data) {
                            wrapper.insertAdjacentHTML('beforeend', response.data);
                            const newCard = wrapper.lastElementChild;
                            initTransportCard(newCard);
                        }
                    } catch (e) {
                        console.error('Error parsing response:', e);
                    }
                }
            };
            
            xhr.send('action=t4a_get_transport_fields&index=' + transportIndex + '&_ajax_nonce=' + T4A_AJAX.nonce);
        });
    }
}

/**
 * Инициализация отдельной карточки транспорта
 * @param {HTMLElement} card - Элемент карточки
 */
function initTransportCard(card) {
    // Обработчик удаления карточки
    const removeBtn = card.querySelector('.remove-transport');
    if (removeBtn) {
        removeBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Удалить эту карточку транспорта?')) {
                card.remove();
            }
        });
    }
    
    // Обработчик загрузки изображения
    const imageInput = card.querySelector('.transport-image-input');
    const imagePreview = card.querySelector('.transport-image-preview');
    const uploadBtn = card.querySelector('.upload-transport-image');
    const imageRemoveBtn = card.querySelector('.remove-transport-image'); // Исправлено: переименовано для избежания конфликта имен
    
    if (uploadBtn && imageInput) {
        uploadBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            if (typeof wp === 'undefined' || typeof wp.media === 'undefined') {
                console.error('WordPress media library is not available');
                return;
            }
            
            // Открываем медиа-библиотеку
            const customUploader = wp.media({
                title: 'Выберите изображение транспорта',
                button: {
                    text: 'Использовать это изображение'
                },
                multiple: false
            });
            
            customUploader.on('select', function() {
                const attachment = customUploader.state().get('selection').first().toJSON();
                imageInput.value = attachment.url;
                
                if (imagePreview) {
                    imagePreview.innerHTML = `<img src="${attachment.url}" style="max-width: 100%; max-height: 150px;">`;
                    imagePreview.style.display = 'block';
                }
                
                if (imageRemoveBtn) {
                    imageRemoveBtn.style.display = 'inline-block';
                }
            });
            
            customUploader.open();
        });
    }
    
    // Обработчик удаления изображения
    if (imageRemoveBtn && imageInput) {
        imageRemoveBtn.addEventListener('click', function(e) {
            e.preventDefault();
            imageInput.value = '';
            
            if (imagePreview) {
                imagePreview.style.display = 'none';
                imagePreview.innerHTML = '';
            }
            
            imageRemoveBtn.style.display = 'none';
        });
    }
}

/**
 * Инициализация мобильного меню (гамбургер)
 * Тогглит классы .active у кнопки, .nav-menu и .menu-overlay
 * Добавляет aria-expanded, закрытие по overlay, клику по ссылке, Esc и resize
 */
function initMobileMenu() {
    const toggle = document.getElementById('mobileMenuToggle');
    const navMenu = document.querySelector('.nav-menu');
    const overlay = document.querySelector('.menu-overlay');

    if (!toggle || !navMenu) return;

    // Ensure navMenu has an id for aria-controls
    if (!navMenu.id) navMenu.id = 'nav-menu';

    function closeMenu() {
        toggle.classList.remove('active');
        navMenu.classList.remove('active');
        if (overlay) overlay.classList.remove('active');
        try { toggle.setAttribute('aria-expanded', 'false'); } catch(e){}
    }

    function openMenu() {
        toggle.classList.add('active');
        navMenu.classList.add('active');
        if (overlay) overlay.classList.add('active');
        try { toggle.setAttribute('aria-expanded', 'true'); } catch(e){}
    }

    toggle.addEventListener('click', function(e) {
        e.preventDefault();
        const isActive = toggle.classList.toggle('active');
        navMenu.classList.toggle('active', isActive);
        if (overlay) overlay.classList.toggle('active', isActive);
        toggle.setAttribute('aria-expanded', isActive ? 'true' : 'false');
    });

    // Clicking overlay closes menu
    if (overlay) {
        overlay.addEventListener('click', function() {
            closeMenu();
        });
    }

    // Close menu when clicking any nav link (mobile)
    navMenu.querySelectorAll('a').forEach(a => {
        a.addEventListener('click', function(e) {
            // If it's the book now button, close menu first then open booking modal
            if (this.classList.contains('book-btn') || this.getAttribute('data-i18n') === 'book_now') {
                e.preventDefault();
                closeMenu();
                // Delay opening the booking modal to allow menu to close with animation
                setTimeout(function() {
                    openBookingModal();
                }, 300);
            } else {
                // If link is an anchor to the same page or external, close menu anyway
                closeMenu();
            }
        });
    });

    // Close on escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' || e.key === 'Esc') {
            closeMenu();
        }
    });

    // If viewport becomes desktop size, ensure menu is closed
    window.addEventListener('resize', function() {
        if (window.innerWidth > 768) {
            closeMenu();
        }
    });

    // ensure initial aria state
    try { toggle.setAttribute('aria-expanded', 'false'); } catch(e){}
}

/**
 * Исправление конфликтов с Elementor
 */
function fixElementorConflicts() {
    // Проверяем, загружен ли jQuery и Elementor
    if (typeof jQuery === 'undefined' || typeof elementor === 'undefined') {
        return;
    }
    
    // Исправление конфликта с jQuery UI Sortable
    if (jQuery.ui && jQuery.ui.sortable && !jQuery.ui.sortable.prototype._t4a_fixed) {
        // Сохраняем оригинальный метод
        const originalMouseDrag = jQuery.ui.sortable.prototype._mouseDrag;
        const originalRefresh = jQuery.ui.sortable.prototype.refreshPositions;
        
        // Оборачиваем _mouseDrag в try-catch
        jQuery.ui.sortable.prototype._mouseDrag = function(event) {
            try {
                return originalMouseDrag.apply(this, arguments);
            } catch (e) {
                console.warn('Sortable mouseDrag error ignored:', e);
                return false;
            }
        };
        
        // Оборачиваем refreshPositions в try-catch
        jQuery.ui.sortable.prototype.refreshPositions = function() {
            try {
                return originalRefresh.apply(this, arguments);
            } catch (e) {
                console.warn('Sortable refreshPositions error ignored:', e);
                return false;
            }
        };
        
        // Помечаем как исправленный
        jQuery.ui.sortable.prototype._t4a_fixed = true;
    }
    
    // Дополнительные исправления для Elementor
    if (typeof elementor !== 'undefined') {
        elementor.on('frontend:init', function() {
            console.log('Elementor frontend initialized. Applying fixes...');
            // Можно добавить дополнительные исправления здесь
        });
    }
}

// Инициализируем исправления для Elementor после полной загрузки
document.addEventListener('DOMContentLoaded', function() {
    // Попробовать исправить конфликты сразу
    fixElementorConflicts();
    
    // И повторить через 1 секунду на случай, если Elementor еще не полностью загрузился
    setTimeout(fixElementorConflicts, 1000);
    
    // И ещё раз при полной загрузке всех ресурсов
    window.addEventListener('load', function() {
        setTimeout(fixElementorConflicts, 500);
    });
});

// Проверяем, загружен ли jQuery (для совместимости)
if (typeof jQuery !== 'undefined') {
    jQuery(document).ready(function($) {
        // Дополнительная инициализация для jQuery
        fixElementorConflicts();
    });
}

/**
 * Open the booking modal
 */
function openBookingModal() {
    // Apply translations to modal elements
    applyModalTranslations();
    
    // Show modal
    const modal = document.getElementById('booking-modal');
    if (modal) {
        modal.classList.add('active');
        // Prevent body scroll
        document.body.style.overflow = 'hidden';
        
        // Initialize first step if modal exists
        showStep('step-contact');
    } else {
        console.warn('Booking modal not found. It may not be initialized yet.');
        // Initialize booking modal if it doesn't exist
        if (typeof initBookingModal !== 'undefined') {
            initBookingModal();
            // Then try to open it again
            setTimeout(openBookingModal, 100);
        }
    }
}

/**
 * Apply translations to modal elements
 */
function applyModalTranslations() {
    // This function would apply translations to the modal elements
    // For now, we'll just make sure the translation system is working
    if (typeof T4A_LANG_DATA !== 'undefined' && T4A_LANG_DATA.lang_data) {
        // The translation system should handle elements with data-i18n attributes
        // This will be done automatically by the existing translation system
    }
}