# All Shortcodes for T Transfer Ultimate Plugin

## Complete List of Available Shortcodes

This document provides a comprehensive list of all shortcodes available in the T Transfer Ultimate plugin and its associated modules.

### Core Booking System Shortcodes

| Shortcode | Description | Usage |
|-----------|-------------|-------|
| `[ttu_booking_form]` | Full booking form with all fields for creating reservations | `[ttu_booking_form]` |
| `[ttu_quote_form]` | Quote calculation form that shows estimated prices | `[ttu_quote_form]` |
| `[ttu_vehicles_grid]` | Grid display of available vehicles with specifications | `[ttu_vehicles_grid]` |
| `[ttu_contact_form]` | Contact form for customer inquiries | `[ttu_contact_form]` |

### Site Importer Shortcodes

| Shortcode | Description | Usage |
|-----------|-------------|-------|
| `[ttu_faq_block]` | FAQ section with accordion-style questions and answers | `[ttu_faq_block]` |
| `[ttu_testimonials_block]` | Testimonials carousel with customer reviews | `[ttu_testimonials_block]` |

### Additional Shortcodes (To be Implemented)

| Shortcode | Description | Usage |
|-----------|-------------|-------|
| `[ttu_book_online]` | Quick booking form for immediate reservations | `[ttu_book_online]` |
| `[ttu_service_list]` | List of available services | `[ttu_service_list]` |
| `[ttu_route_map]` | Interactive map showing service routes | `[ttu_route_map]` |

## Detailed Usage Instructions

### 1. `[ttu_booking_form]` - Full Booking Form
This shortcode displays the complete booking form with all necessary fields:

```
[ttu_booking_form]
```

**Features:**
- Transfer type selection (Airport/Long Distance)
- Pickup and dropoff location inputs
- Vehicle type selection from available fleet
- Date and time pickers
- Flight number input (for airport transfers)
- Passenger details (first name, last name, email, phone)
- Booking and payment processing

### 2. `[ttu_quote_form]` - Quote Calculator
This shortcode displays a simplified form to calculate transfer prices:

```
[ttu_quote_form]
```

**Features:**
- Transfer type selection
- Pickup and dropoff location inputs
- Vehicle type selection
- Price calculation display
- "Book Now" button to proceed to full booking

### 3. `[ttu_vehicles_grid]` - Vehicle Display Grid
This shortcode displays all available vehicles in a grid layout:

```
[ttu_vehicles_grid]
```

**Features:**
- Shows all active vehicles from the fleet
- Displays vehicle specifications (passengers, luggage capacity, etc.)
- Shows pricing for different trip types
- "Fast Booking" button for each vehicle
- Responsive grid layout

### 4. `[ttu_contact_form]` - Contact Form
This shortcode displays a contact form for customer inquiries:

```
[ttu_contact_form]
```

**Features:**
- Name, email, phone fields
- Subject and message fields
- AJAX-powered submission
- Success/error message handling

### 5. `[ttu_faq_block]` - FAQ Section
This shortcode displays a FAQ section with expandable questions:

```
[ttu_faq_block]
```

**Features:**
- Accordion-style questions and answers
- Pre-populated with common questions
- Responsive design
- Easy to customize content

### 6. `[ttu_testimonials_block]` - Testimonials Carousel
This shortcode displays customer testimonials in a carousel:

```
[ttu_testimonials_block]
```

**Features:**
- Swiper.js-powered testimonial carousel
- Star ratings display
- Customer information (name, role)
- Responsive design
- Navigation controls

## Implementation Details

### Current Vehicle Models Supported:
- Mercedes-Benz V-Class
- Mercedes Vito
- Volkswagen Multivan T7
- Mercedes EQV

### Form Fields Available:
- Basic: Pickup/Dropoff locations, Vehicle type, Date/Time
- Advanced: Flight number, Passenger details, Special requests
- Safety: Baby seats, Booster seats options

### AJAX Endpoints:
- `ttu_calculate_price` - Calculate transfer prices
- `ttu_submit_booking` - Process booking submissions
- `ttu_submit_contact` - Process contact form submissions
- `ttu_stripe_webhook` - Handle payment confirmations

## Integration Notes

### CSS Classes Used:
- `.ttu-container` - Main wrapper
- `.ttu-booking-widget` - Booking form container
- `.ttu-quote-form` - Quote form
- `.ttu-vehicle-grid` - Vehicle display grid
- `.ttu-vehicle-card` - Individual vehicle card
- `.ttu-btn` - Button styles
- `.ttu-select` - Select dropdowns
- `.ttu-form-group` - Form groups
- `.ttu-form-row` - Form rows

### JavaScript Variables:
- `ttuData` - Frontend AJAX data
- `ttuAdminData` - Admin AJAX data
- `ttuData.ajax_url` - AJAX endpoint
- `ttuData.nonce` - Security nonce

## Required Actions

1. **Create additional shortcodes** that were mentioned but not implemented:
   - `[ttu_book_online]`
   - `[ttu_service_list]`
   - `[ttu_route_map]`

2. **Add proper templates** for all page types:
   - Homepage template
   - Services page template
   - Areas covered page template
   - Vehicles page template
   - FAQ page template
   - Contact page template

3. **Ensure all shortcodes are properly registered** in the main plugin file.

4. **Verify functionality** of all existing shortcodes with the required vehicle models.

5. **Add demo content** for all shortcodes to ensure they display properly when no data exists.

## Demo Vehicle Models

The system currently supports these specific vehicle models as requested by the client:
- Mercedes-Benz V-Class
- Mercedes Vito
- Volkswagen Multivan T7
- Mercedes EQV

These should be available in the vehicle selection dropdowns when the booking forms are displayed.