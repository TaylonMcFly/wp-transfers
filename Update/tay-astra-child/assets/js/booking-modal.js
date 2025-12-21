/**
 * Booking Modal System
 * Handles the booking modal with transportation selection and price calculation
 */
document.addEventListener('DOMContentLoaded', function() {
    // Check if we need to initialize booking functionality
    if (typeof T4A_LANG_DATA === 'undefined') {
        console.error('T4A_LANG_DATA is not defined. Booking modal will not work.');
        return;
    }

    // Initialize booking modal
    initBookingModal();
});

/**
 * Initialize booking modal functionality
 */
function initBookingModal() {
    // Find all "Book" links/buttons on the page and attach event listeners
    const bookLinks = document.querySelectorAll('a[data-i18n="book"], a[data-i18n="book_now"], .book-btn, [href*="book"], [data-book-modal]');
    
    bookLinks.forEach(link => {
        // Only prevent default behavior for specific elements that should open modal
        if (!link.classList.contains('book-btn') && link.getAttribute('data-i18n') !== 'book_now') {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                openBookingModal();
            });
        } else {
            // For book-btn and book_now elements, change behavior to navigate to /book/
            link.addEventListener('click', function(e) {
                e.preventDefault();
                window.location.href = '/book/';
            });
        }
    });
    
    // Also attach to navigation menu items that have booking links
    const navBookLinks = document.querySelectorAll('nav a[href*="book"], nav a[href="/book-online/"]');
    navBookLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Only prevent default if we're not already on a booking page
            if (!window.location.pathname.includes('book')) {
                e.preventDefault();
                openBookingModal();
            }
        });
    });
    
    // Initialize the modal HTML if it doesn't exist
    initializeBookingModalHTML();
}

/**
 * Initialize the booking modal HTML structure
 */
function initializeBookingModalHTML() {
    // Check if modal already exists
    if (document.getElementById('booking-modal')) {
        return;
    }
    
    // Create modal HTML
    const modalHTML = `
    <div id="booking-modal" class="booking-modal-overlay">
        <div class="booking-modal">
            <div class="booking-modal-header">
                <h2 data-i18n="book_now">Book Your Transfer</h2>
                <button class="booking-modal-close" id="booking-modal-close">&times;</button>
            </div>
            
            <div class="booking-modal-content">
                <form id="booking-form" class="booking-form">
                    <!-- Step 1: Contact Information -->
                    <div class="booking-step active" id="step-contact">
                        <h3 data-i18n="contact_info">Contact Information</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first-name" data-i18n="first_name">First Name</label>
                                <input type="text" id="first-name" name="first_name" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="last-name" data-i18n="last_name">Last Name</label>
                                <input type="text" id="last-name" name="last_name" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="email" data-i18n="email">Email</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="phone" data-i18n="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="flight-number" data-i18n="flight_number">Flight Number (Optional)</label>
                            <input type="text" id="flight-number" name="flight_number" placeholder="e.g. LH123">
                        </div>
                        
                        <div class="form-navigation">
                            <button type="button" class="btn btn-primary" id="contact-next">
                                <span data-i18n="next">Next</span> →
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 2: Transportation Selection -->
                    <div class="booking-step" id="step-transport">
                        <h3 data-i18n="select_transport">Select Transport</h3>
                        
                        <div class="form-group">
                            <label for="pickup-location" data-i18n="pickup_location">Pickup Location</label>
                            <input type="text" id="pickup-location" name="pickup_location" required placeholder="Enter pickup location">
                        </div>
                        
                        <div class="form-group">
                            <label for="dropoff-location" data-i18n="dropoff_location">Dropoff Location</label>
                            <input type="text" id="dropoff-location" name="dropoff_location" required placeholder="Enter drop-off location">
                        </div>
                        
                        <div class="form-group">
                            <label for="booking-type" data-i18n="transfer_type">Transfer Type</label>
                            <select id="booking-type" name="booking_type" required>
                                <option value="airport" data-i18n="airport_transfer">Airport Transfer</option>
                                <option value="long-distance" data-i18n="long_distance">Long Distance</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label data-i18n="preferred_vehicle">Choose Vehicle</label>
                            <div class="vehicle-selection" id="vehicle-selection">
                                <!-- Vehicle options will be loaded dynamically -->
                            </div>
                        </div>
                        
                        <div class="form-navigation">
                            <button type="button" class="btn btn-secondary" id="transport-prev">
                                ← <span data-i18n="back">Back</span>
                            </button>
                            <button type="button" class="btn btn-primary" id="transport-next">
                                <span data-i18n="next">Next</span> →
                            </button>
                        </div>
                    </div>
                    
                    <!-- Step 3: Details and Calculation -->
                    <div class="booking-step" id="step-details">
                        <h3 data-i18n="booking_details">Booking Details</h3>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="booking-date" data-i18n="booking_date">Date</label>
                                <input type="date" id="booking-date" name="booking_date" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="booking-time" data-i18n="booking_time">Time</label>
                                <input type="time" id="booking-time" name="booking_time" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="passengers" data-i18n="passengers">Passengers</label>
                                <input type="number" id="passengers" name="passengers" min="1" max="8" value="1">
                            </div>
                            
                            <div class="form-group">
                                <label for="luggage" data-i18n="luggage">Luggage</label>
                                <input type="number" id="luggage" name="luggage" min="0" max="10" value="0">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="baby-seats" data-i18n="baby_seats">Number of Child Seats</label>
                            <input type="number" id="baby-seats" name="baby_seats" min="0" max="4" value="0">
                        </div>
                        
                        <div class="form-group">
                            <label for="special-requests" data-i18n="special_requests">Special Requests</label>
                            <textarea id="special-requests" name="special_requests" rows="3" placeholder="Any special requirements..."></textarea>
                        </div>
                        
                        <!-- Price Calculation -->
                        <div class="price-calculator" id="price-calculator">
                            <h4 data-i18n="price_calculation">Price Calculation</h4>
                            <div class="price-breakdown">
                                <div class="price-item">
                                    <span data-i18n="vehicle">Vehicle</span>:
                                    <span id="selected-vehicle-price">-</span>
                                </div>
                                <div class="price-item">
                                    <span data-i18n="child_seats">Child Seats</span>:
                                    <span id="child-seats-price">-</span>
                                </div>
                                <div class="price-item total">
                                    <span data-i18n="total">Total</span>:
                                    <span id="total-price">-</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-navigation">
                            <button type="button" class="btn btn-secondary" id="details-prev">
                                ← <span data-i18n="back">Back</span>
                            </button>
                            <button type="submit" class="btn btn-primary" id="submit-booking">
                                <span data-i18n="book_now">Book Now</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>`;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    // Add modal CSS
    addBookingModalCSS();
    
    // Initialize modal functionality
    initBookingModalFunctionality();
}

/**
 * Add CSS for the booking modal
 */
function addBookingModalCSS() {
    const style = document.createElement('style');
    style.id = 'booking-modal-styles';
    style.textContent = `
        .booking-modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            overflow-y: auto;
        }
        
        .booking-modal-overlay.active {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .booking-modal {
            background: white;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            max-height: 90vh;
            margin: 20px auto;
            overflow-y: auto;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        .booking-modal-header {
            padding: 20px 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8f9fa;
            border-radius: 12px 12px 0 0;
        }
        
        .booking-modal-header h2 {
            margin: 0;
            color: #2c3e50;
            font-size: 1.5rem;
        }
        
        .booking-modal-close {
            background: none;
            border: none;
            font-size: 1.8rem;
            cursor: pointer;
            color: #666;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .booking-modal-close:hover {
            color: #333;
        }
        
        .booking-modal-content {
            padding: 25px;
        }
        
        .booking-step {
            display: none;
        }
        
        .booking-step.active {
            display: block;
        }
        
        .form-row {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 2px rgba(52, 152, 219, 0.2);
        }
        
        .vehicle-selection {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
            margin-top: 10px;
        }
        
        .vehicle-option {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .vehicle-option:hover {
            border-color: #3498db;
            background-color: #f8f9fa;
        }
        
        .vehicle-option.selected {
            border-color: #3498db;
            background-color: #e3f2fd;
        }
        
        .vehicle-option input[type="radio"] {
            display: none;
        }
        
        .vehicle-option .vehicle-name {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .vehicle-option .vehicle-price {
            color: #27ae60;
            font-weight: 600;
        }
        
        .form-navigation {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: #3498db;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        .btn-secondary {
            background-color: #95a5a6;
            color: white;
        }
        
        .btn-secondary:hover {
            background-color: #7f8c8d;
        }
        
        .price-calculator {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 20px 0;
        }
        
        .price-breakdown .price-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
        }
        
        .price-breakdown .price-item.total {
            font-weight: 600;
            font-size: 1.1rem;
            padding-top: 10px;
            border-top: 1px solid #dee2e6;
            margin-top: 10px;
        }
        
        .price-breakdown .price-item.total span:last-child {
            color: #e74c3c;
            font-size: 1.2rem;
        }
        
        @media (max-width: 768px) {
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            
            .vehicle-selection {
                grid-template-columns: 1fr;
            }
            
            .booking-modal {
                width: 95%;
                margin: 10px;
            }
        }
    `;
    document.head.appendChild(style);
}

/**
 * Initialize modal functionality
 */
function initBookingModalFunctionality() {
    const modal = document.getElementById('booking-modal');
    const closeModalBtn = document.getElementById('booking-modal-close');
    const form = document.getElementById('booking-form');
    
    // Close modal when clicking the close button or overlay
    closeModalBtn.addEventListener('click', closeBookingModal);
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeBookingModal();
        }
    });
    
    // Initialize form navigation
    initFormNavigation();
    
    // Load vehicle options
    loadVehicleOptions();
    
    // Set min date for booking to today
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('booking-date').min = today;
    
    // Add event listeners for price calculation
    addPriceCalculationListeners();
}

/**
 * Initialize form navigation between steps
 */
function initFormNavigation() {
    const contactNext = document.getElementById('contact-next');
    const transportPrev = document.getElementById('transport-prev');
    const transportNext = document.getElementById('transport-next');
    const detailsPrev = document.getElementById('details-prev');
    
    contactNext.addEventListener('click', function() {
        if (validateStep('step-contact')) {
            showStep('step-transport');
        }
    });
    
    transportPrev.addEventListener('click', function() {
        showStep('step-contact');
    });
    
    transportNext.addEventListener('click', function() {
        if (validateStep('step-transport')) {
            showStep('step-details');
            // Calculate price when moving to details step
            calculateTotalPrice();
        }
    });
    
    detailsPrev.addEventListener('click', function() {
        showStep('step-transport');
    });
    
    // Form submission
    document.getElementById('booking-form').addEventListener('submit', function(e) {
        e.preventDefault();
        submitBooking();
    });
}

/**
 * Show specific step in the form
 */
function showStep(stepId) {
    // Hide all steps
    document.querySelectorAll('.booking-step').forEach(step => {
        step.classList.remove('active');
    });
    
    // Show the requested step
    document.getElementById(stepId).classList.add('active');
    
    // Update navigation based on current step
    updateNavigation();
}

/**
 * Update navigation buttons based on current step
 */
function updateNavigation() {
    const currentStep = document.querySelector('.booking-step.active').id;
    
    // Enable/disable navigation buttons based on current step
    document.querySelectorAll('.form-navigation .btn').forEach(btn => {
        btn.disabled = false;
    });
    
    // Disable back button on first step
    if (currentStep === 'step-contact') {
        document.getElementById('transport-prev').disabled = true;
        document.getElementById('details-prev').disabled = true;
    }
    
    // Disable next button on last step
    if (currentStep === 'step-details') {
        document.getElementById('transport-next').disabled = true;
        document.getElementById('contact-next').disabled = true;
    }
}

/**
 * Validate form step
 */
function validateStep(stepId) {
    const step = document.getElementById(stepId);
    let isValid = true;
    
    // Get all required fields in the step
    const requiredFields = step.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            isValid = false;
            field.style.borderColor = '#e74c3c';
            // Add error message
            if (!field.nextElementSibling || !field.nextElementSibling.classList.contains('error-message')) {
                const errorMsg = document.createElement('div');
                errorMsg.className = 'error-message';
                errorMsg.textContent = 'This field is required';
                errorMsg.style.color = '#e74c3c';
                errorMsg.style.fontSize = '0.85rem';
                errorMsg.style.marginTop = '5px';
                field.parentNode.appendChild(errorMsg);
            }
        } else {
            field.style.borderColor = '#ddd';
            // Remove error message if exists
            const existingErrorMsg = field.nextElementSibling;
            if (existingErrorMsg && existingErrorMsg.classList.contains('error-message')) {
                existingErrorMsg.remove();
            }
        }
    });
    
    return isValid;
}

/**
 * Load vehicle options from the server
 */
function loadVehicleOptions() {
    // In a real implementation, this would fetch from the server via AJAX
    // For now, we'll fetch the vehicle data using AJAX to the WordPress backend
    const vehicleSelection = document.getElementById('vehicle-selection');
    
    // Show loading state
    vehicleSelection.innerHTML = '<div>Loading vehicles...</div>';
    
    // Make AJAX request to get vehicle data
    fetch(T4A_AJAX.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `action=get_vehicles&_ajax_nonce=${T4A_AJAX.nonce}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.data && Array.isArray(data.data)) {
            renderVehicleOptions(data.data, vehicleSelection);
        } else {
            // If AJAX fails, use mock data as fallback
            console.warn('Failed to load vehicles from server, using mock data');
            renderVehicleOptions(getMockVehicles(), vehicleSelection);
        }
    })
    .catch(error => {
        console.error('Error loading vehicles:', error);
        // Use mock data as fallback
        renderVehicleOptions(getMockVehicles(), vehicleSelection);
    });
}

/**
 * Render vehicle options in the UI
 */
function renderVehicleOptions(vehicles, container) {
    // Clear container
    container.innerHTML = '';
    
    if (!vehicles || vehicles.length === 0) {
        container.innerHTML = '<div>No vehicles available at the moment.</div>';
        return;
    }
    
    // Create radio buttons for each vehicle
    vehicles.forEach(vehicle => {
        const vehicleDiv = document.createElement('div');
        vehicleDiv.className = 'vehicle-option';
        vehicleDiv.innerHTML = `
            <input type="radio" id="vehicle-${vehicle.id || vehicle.name.replace(/\s+/g, '-').toLowerCase()}" name="vehicle_type" value="${vehicle.name}" required>
            <label for="vehicle-${vehicle.id || vehicle.name.replace(/\s+/g, '-').toLowerCase()}">
                <div class="vehicle-name">${vehicle.name}</div>
                <div class="vehicle-capacity">Up to ${vehicle.passengers || 4} passengers, ${vehicle.luggage || 2} luggage</div>
                <div class="vehicle-price">From €${vehicle.short_price || 0} (short) / €${vehicle.long_price || 0} (long)</div>
            </label>
        `;
        
        // Add click event to select vehicle
        vehicleDiv.addEventListener('click', function() {
            // Remove selection from other options
            document.querySelectorAll('.vehicle-option').forEach(opt => {
                opt.classList.remove('selected');
            });
            
            // Select this option
            this.classList.add('selected');
            
            // Check the radio button
            const radio = this.querySelector('input[type="radio"]');
            radio.checked = true;
            
            // Calculate price after selection
            calculateTotalPrice();
        });
        
        container.appendChild(vehicleDiv);
    });
}

/**
 * Get mock vehicle data as fallback
 */
function getMockVehicles() {
    return [
        { id: 'saloon', name: 'Saloon', short_price: 35, long_price: 80, passengers: 4, luggage: 2 },
        { id: 'executive', name: 'Executive', short_price: 45, long_price: 100, passengers: 4, luggage: 3 },
        { id: 'estate', name: 'Estate', short_price: 50, long_price: 110, passengers: 4, luggage: 4 },
        { id: 'mpv', name: 'MPV', short_price: 60, long_price: 130, passengers: 6, luggage: 5 },
        { id: 'mpv-plus', name: 'MPV Plus', short_price: 70, long_price: 150, passengers: 7, luggage: 6 },
        { id: 'minibus', name: 'Partner Minibus', short_price: 90, long_price: 200, passengers: 16, luggage: 10 }
    ];
}

/**
 * Add event listeners for price calculation
 */
function addPriceCalculationListeners() {
    // Add listeners for fields that affect price
    const priceFields = ['booking-type', 'baby-seats', 'passengers', 'luggage'];
    
    priceFields.forEach(fieldId => {
        const field = document.getElementById(fieldId);
        if (field) {
            field.addEventListener('change', calculateTotalPrice);
            field.addEventListener('input', calculateTotalPrice);
        }
    });
    
    // Also listen for vehicle selection changes
    document.querySelectorAll('input[name="vehicle_type"]').forEach(radio => {
        radio.addEventListener('change', calculateTotalPrice);
    });
}

/**
 * Calculate total price based on selections
 */
function calculateTotalPrice() {
    const bookingType = document.getElementById('booking-type').value;
    const selectedVehicle = document.querySelector('input[name="vehicle_type"]:checked');
    const babySeats = parseInt(document.getElementById('baby-seats').value) || 0;
    
    if (!selectedVehicle) {
        document.getElementById('total-price').textContent = '-';
        document.getElementById('selected-vehicle-price').textContent = '-';
        document.getElementById('child-seats-price').textContent = '-';
        return;
    }
    
    // In a real implementation, this would fetch from server
    // For now, using mock data based on vehicle selection
    let vehiclePrice = 0;
    let childSeatPrice = babySeats * 5; // €5 per child seat
    
    // Mock pricing based on vehicle selection
    switch(selectedVehicle.value) {
        case 'saloon':
            vehiclePrice = bookingType === 'airport' ? 35 : 80;
            break;
        case 'executive':
            vehiclePrice = bookingType === 'airport' ? 45 : 100;
            break;
        case 'estate':
            vehiclePrice = bookingType === 'airport' ? 50 : 110;
            break;
        case 'mpv':
            vehiclePrice = bookingType === 'airport' ? 60 : 130;
            break;
        case 'mpv-plus':
            vehiclePrice = bookingType === 'airport' ? 70 : 150;
            break;
        case 'minibus':
            vehiclePrice = bookingType === 'airport' ? 90 : 200;
            break;
        default:
            vehiclePrice = 0;
    }
    
    const totalPrice = vehiclePrice + childSeatPrice;
    
    // Update price display
    document.getElementById('selected-vehicle-price').textContent = `€${vehiclePrice}`;
    document.getElementById('child-seats-price').textContent = `€${childSeatPrice}`;
    document.getElementById('total-price').textContent = `€${totalPrice}`;
}

/**
 * Submit booking to server
 */
function submitBooking() {
    // Validate the entire form
    if (!validateStep('step-details')) {
        return;
    }
    
    // Get form data
    const formData = new FormData(document.getElementById('booking-form'));
    
    // Add nonce for security
    formData.append('action', 'ttu_submit_booking');
    formData.append('_ajax_nonce', T4A_AJAX.nonce);
    
    // Show loading state
    const submitBtn = document.getElementById('submit-booking');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span data-i18n="loading">Loading...</span>';
    submitBtn.disabled = true;
    
    // Send AJAX request
    fetch(T4A_AJAX.ajax_url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Success message
            alert(data.data.message || 'Your booking has been submitted successfully!');
            
            // Close modal and reset form
            closeBookingModal();
            document.getElementById('booking-form').reset();
            
            // If there's a checkout URL, redirect to it
            if (data.data.checkout_url) {
                window.location.href = data.data.checkout_url;
            }
        } else {
            // Error message
            alert(data.data || data.message || 'There was an error processing your booking. Please try again.');
        }
    })
    .catch(error => {
        console.error('Booking submission error:', error);
        alert('There was an error processing your booking. Please try again.');
    })
    .finally(() => {
        // Restore button state
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

/**
 * Open the booking modal
 */
function openBookingModal() {
    // Apply translations to modal elements
    applyModalTranslations();
    
    // Show modal
    document.getElementById('booking-modal').classList.add('active');
    
    // Prevent body scroll
    document.body.style.overflow = 'hidden';
    
    // Initialize first step
    showStep('step-contact');
}

/**
 * Close the booking modal
 */
function closeBookingModal() {
    document.getElementById('booking-modal').classList.remove('active');
    document.body.style.overflow = 'auto';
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