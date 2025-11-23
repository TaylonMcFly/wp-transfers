jQuery(document).ready(function($) {
    // Используем глобальную переменную для медиазагрузчика
    window.ttu_media_uploader = null;

    // Инициализация загрузки изображений
    $(document).on('click', '.ttu-upload-image', function(e) {
        e.preventDefault();
        const button = $(this);
        const image_url_input = button.prev('.ttu-image-url');

        // Проверяем, существует ли уже медиазагрузчик
        if (window.ttu_media_uploader) {
            window.ttu_media_uploader.open();
            return;
        }

        // Создаем новый медиазагрузчик
        window.ttu_media_uploader = wp.media({
            title: 'Select Transport Image',
            button: {
                text: 'Use this image'
            },
            multiple: false
        });

        // Обработка выбора изображения
        window.ttu_media_uploader.on('select', function() {
            const attachment = window.ttu_media_uploader.state().get('selection').first().toJSON();
            image_url_input.val(attachment.url);
        });

        // Открываем медиазагрузку
        window.ttu_media_uploader.open();
    });

    // Добавление новой карточки транспорта
    $('#ttu-add-vehicle').on('click', function(e) {
        e.preventDefault();
        
        const wrapper = $('#ttu-vehicles-wrapper');
        if (!wrapper.length) {
            console.error('Vehicle wrapper not found');
            return;
        }
        
        const index = wrapper.children('.ttu-vehicle-card').length;
        
        const html = `
            <div class="ttu-vehicle-card" data-index="${index}">
                <div class="ttu-card-header">
                    <h3>New Vehicle</h3>
                    <div class="ttu-form-group">
                        <input type="checkbox" name="ttu_vehicles[${index}][active]" id="ttu-vehicle-active-${index}" checked>
                        <label for="ttu-vehicle-active-${index}">Active</label>
                    </div>
                </div>
                
                <div class="ttu-card-body">
                    <div class="ttu-form-group">
                        <label for="ttu-vehicle-name-${index}">Vehicle Name</label>
                        <input type="text" name="ttu_vehicles[${index}][name]" id="ttu-vehicle-name-${index}" class="regular-text" required>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-short-price-${index}">Short Trip Price</label>
                            <input type="number" step="0.01" min="0" name="ttu_vehicles[${index}][short_price]" id="ttu-vehicle-short-price-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-long-price-${index}">Long Trip Price</label>
                            <input type="number" step="0.01" min="0" name="ttu_vehicles[${index}][long_price]" id="ttu-vehicle-long-price-${index}" class="regular-text" required>
                        </div>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-passengers-${index}">Passengers</label>
                            <input type="number" min="1" max="16" name="ttu_vehicles[${index}][passengers]" id="ttu-vehicle-passengers-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-luggage-${index}">Luggage</label>
                            <input type="number" min="0" max="10" name="ttu_vehicles[${index}][luggage]" id="ttu-vehicle-luggage-${index}" class="regular-text" required>
                        </div>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-hand-luggage-${index}">Hand Luggage</label>
                            <input type="number" min="0" max="4" name="ttu_vehicles[${index}][hand_luggage]" id="ttu-vehicle-hand-luggage-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-baby-seats-${index}">Baby Seats</label>
                            <input type="number" min="0" max="2" name="ttu_vehicles[${index}][baby_seats]" id="ttu-vehicle-baby-seats-${index}" class="regular-text" required>
                        </div>
                    </div>
                    
                    <div class="ttu-form-row">
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-booster-seats-${index}">Booster Seats</label>
                            <input type="number" min="0" max="2" name="ttu_vehicles[${index}][booster_seats]" id="ttu-vehicle-booster-seats-${index}" class="regular-text" required>
                        </div>
                        
                        <div class="ttu-form-group">
                            <label for="ttu-vehicle-image-${index}">Image</label>
                            <div class="ttu-image-uploader">
                                <input type="text" name="ttu_vehicles[${index}][image]" id="ttu-vehicle-image-${index}" class="regular-text ttu-image-url">
                                <button type="button" class="button ttu-upload-image">Upload Image</button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="ttu-card-footer">
                    <button type="button" class="button button-danger ttu-remove-vehicle">Remove Vehicle</button>
                </div>
            </div>
        `;
        
        wrapper.append(html);
    });
    
    // Удаление карточки транспорта
    $(document).on('click', '.ttu-remove-vehicle', function(e) {
        e.preventDefault();
        
        if (confirm('Are you sure you want to delete this vehicle?')) {
            $(this).closest('.ttu-vehicle-card').remove();
        }
    });
    
    // Обработка переключения языков
    function applyAdminTranslations() {
        const lang = localStorage.getItem('taylon_language') || 'en';
        const translations = window.themeTranslations || {};
        
        if (!translations[lang]) {
            return;
        }
        
        // Применяем переводы ко всем элементам с data-i18n
        $('[data-i18n]').each(function() {
            const key = $(this).data('i18n');
            if (translations[lang] && translations[lang][key]) {
                if ($(this).is('input, textarea, select')) {
                    $(this).attr('placeholder', translations[lang][key]);
                } else {
                    $(this).text(translations[lang][key]);
                }
            }
        });
    }
    
    // Слушаем событие смены языка от темы
    $(document).on('taylon-language-changed', function() {
        applyAdminTranslations();
    });
    
    // Инициализация при загрузке
    applyAdminTranslations();
    
    // Сохранение настроек транспортов
    $('#ttu-save-vehicles').on('click', function(e) {
        e.preventDefault();
        const formData = new FormData($('#ttu-vehicles-form')[0]);
        const nonce = $('#ttu-vehicles-nonce').val();
        
        $.ajax({
            url: ajaxurl,
            type: 'POST',
            data: {
                action: 'ttu_save_vehicles',
                nonce: nonce,
                vehicles: formData
            },
            success: function(response) {
                if (response.success) {
                    $('#ttu-vehicles-message').html('<div class="notice notice-success">' + response.data.message + '</div>');
                } else {
                    $('#ttu-vehicles-message').html('<div class="notice notice-error">' + response.data.message + '</div>');
                }
            },
            error: function() {
                $('#ttu-vehicles-message').html('<div class="notice notice-error">Error saving vehicles settings</div>');
            }
        });
    });
});