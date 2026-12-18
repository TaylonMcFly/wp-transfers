document.addEventListener('DOMContentLoaded', function() {
    const openPopupBtn = document.getElementById('open-book-now-popup');
    if (openPopupBtn) {
        openPopupBtn.addEventListener('click', function() {
            // Проверяем, доступен ли метод из плагина taylon-transfer-ultimate
            if (typeof window.openBookingModal === 'function') {
                window.openBookingModal();
            } else {
                // Резервный вариант - переходим на страницу бронирования
                window.location.href = '/book/';
            }
        });
    }
});