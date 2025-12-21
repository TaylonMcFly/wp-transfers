document.addEventListener('DOMContentLoaded', function() {
  // Инициализация Swiper с улучшенными настройками для мобильных устройств
  const swiper = new Swiper('.tmx-swiper', {
    loop: false,
    slidesPerView: 'auto',
    spaceBetween: 20,
    centeredSlides: false,
    autoplay: { 
      delay: 5000,
      disableOnInteraction: false
    },
    pagination: { 
      el: '.tmx-testimonials .swiper-pagination', 
      clickable: true,
      dynamicBullets: true
    },
    navigation: { 
      nextEl: '.tmx-testimonials .swiper-button-next', 
      prevEl: '.tmx-testimonials .swiper-button-prev' 
    },
    breakpoints: {
      320: { 
        slidesPerView: 1,
        spaceBetween: 15,
        centeredSlides: true
      },
      768: { 
        slidesPerView: 2, 
        spaceBetween: 15,
        centeredSlides: false
      },
      1024: { 
        slidesPerView: 3, 
        spaceBetween: 20,
        centeredSlides: false
      }
    },
    // Дополнительные настройки для плавности
    speed: 400,
    preventInteractionOnTransition: true,
    observer: true,
    observeParents: true,
    observeSlideChildren: true,
    
    // Настройка для лучшей производительности на мобильных устройствах
    lazy: {
      loadPrevNext: true,
      loadPrevNextAmount: 2
    },
    
    // Обработка изменений размера окна
    on: {
      resize: function() {
        this.update();
      },
      afterInit: function() {
        // Принудительное обновление после инициализации
        setTimeout(() => {
          this.update();
        }, 100);
      }
    }
  });
  
  // Плавное появление блока
  const testimonialsBlock = document.querySelector('.tmx-testimonials');
  if (testimonialsBlock) {
    testimonialsBlock.style.opacity = '0';
    testimonialsBlock.style.transform = 'translateY(20px)';
    testimonialsBlock.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    
    setTimeout(() => {
      testimonialsBlock.style.opacity = '1';
      testimonialsBlock.style.transform = 'translateY(0)';
    }, 100);
  }
});