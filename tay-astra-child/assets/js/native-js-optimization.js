// Replace jQuery with native JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Replace: $('.selector').click(function() {});
    // With:
    document.querySelectorAll('.selector').forEach(el => {
        el.addEventListener('click', function() {
            // Your click handler code here
        });
    });
    
    // Example: Replace common jQuery functions with native equivalents
    // Instead of: $('#element').hide()
    // Use: document.getElementById('element').style.display = 'none';
    
    // Instead of: $('.class').show()
    // Use: document.querySelectorAll('.class').forEach(el => el.style.display = 'block');
    
    // Instead of: $('.class').addClass('new-class')
    // Use: document.querySelectorAll('.class').forEach(el => el.classList.add('new-class'));
    
    // Instead of: $('.class').removeClass('old-class')
    // Use: document.querySelectorAll('.class').forEach(el => el.classList.remove('old-class'));
    
    // Instead of: $('.class').hasClass('some-class')
    // Use: document.querySelector('.class').classList.contains('some-class');
    
    // Instead of: $('.class').val()
    // Use: document.querySelector('.class').value;
    
    // Instead of: $('.class').val('new-value')
    // Use: document.querySelector('.class').value = 'new-value';
    
    // Instead of: $('.class').html()
    // Use: document.querySelector('.class').innerHTML;
    
    // Instead of: $('.class').html('new-content')
    // Use: document.querySelector('.class').innerHTML = 'new-content';
    
    // Instead of: $('.class').text()
    // Use: document.querySelector('.class').textContent;
    
    // Instead of: $('.class').text('new-text')
    // Use: document.querySelector('.class').textContent = 'new-text';
    
    // Instead of: $('.class').attr('data-attr')
    // Use: document.querySelector('.class').getAttribute('data-attr');
    
    // Instead of: $('.class').attr('data-attr', 'new-value')
    // Use: document.querySelector('.class').setAttribute('data-attr', 'new-value');
    
    // Instead of: $('.class').removeAttr('data-attr')
    // Use: document.querySelector('.class').removeAttribute('data-attr');
    
    // Instead of: $('.class').css('property', 'value')
    // Use: document.querySelector('.class').style.property = 'value';
    
    // Instead of: $('.class').find('.child')
    // Use: document.querySelector('.class').querySelector('.child');
    
    // Instead of: $('.parent').children('.child')
    // Use: Array.from(document.querySelector('.parent').children).filter(child => child.matches('.child'));
    
    // Instead of: $('.element').parent()
    // Use: document.querySelector('.element').parentElement;
    
    // Instead of: $('.element').next()
    // Use: document.querySelector('.element').nextElementSibling;
    
    // Instead of: $('.element').prev()
    // Use: document.querySelector('.element').previousElementSibling;
    
    // Instead of: $('.element').first()
    // Use: document.querySelector('.element');
    
    // Instead of: $('.element').last()
    // Use: document.querySelectorAll('.element')[document.querySelectorAll('.element').length - 1];
    
    // Instead of: $('.element').eq(index)
    // Use: document.querySelectorAll('.element')[index];
    
    // Instead of: $('.element').each(function(index, element) {})
    // Use: document.querySelectorAll('.element').forEach((element, index) => {});
    
    // Instead of: $(document).on('click', '.dynamic-element', handler)
    // Use: document.addEventListener('click', function(e) {
    //     if (e.target.matches('.dynamic-element')) {
    //         // handler code here
    //     }
    // });
});

// Dynamic script loading for analytics or non-essential scripts
const loadAnalytics = () => import('./analytics.js');
document.addEventListener('DOMContentLoaded', loadAnalytics);

// For handling heavy tasks without blocking the UI
function processBookingData(data) {
    if (data.length > 500) {
        // Process first 500 items
        processItems(data.slice(0, 500));
        
        // Schedule remainder for next tick
        setTimeout(() => {
            processBookingData(data.slice(500));
        }, 0);
    } else {
        processItems(data);
    }
}

function processItems(items) {
    // Process items without blocking UI
    items.forEach(item => {
        // Process single item
    });
}

// Use Web Workers for calculations
function calculatePriceWithWorker(distance, vehicleType, passengers) {
    // Create a Web Worker for heavy calculations
    const workerScript = `
        self.onmessage = function(e) {
            const { distance, vehicleType, passengers } = e.data;
            // Heavy calculation logic
            const price = calculatePrice(distance, vehicleType, passengers);
            self.postMessage({ price });
        };

        function calculatePrice(distance, vehicleType, passengers) {
            // Complex pricing logic
            return distance * getRate(vehicleType) * (1 + passengers * 0.1);
        }
    `;
    
    const blob = new Blob([workerScript], { type: 'application/javascript' });
    const worker = new Worker(URL.createObjectURL(blob));
    
    return new Promise((resolve, reject) => {
        worker.postMessage({ distance, vehicleType, passengers });
        worker.onmessage = function(e) {
            resolve(e.data.price);
        };
        worker.onerror = reject;
    });
}