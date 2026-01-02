// Theme Toggle Functionality
function toggleTheme() {
    const body = document.body;
    const themeToggle = document.querySelector('.theme-toggle i');
    
    if (body.classList.contains('dark-theme')) {
        body.classList.remove('dark-theme');
        themeToggle.className = 'fas fa-moon';
        localStorage.setItem('theme', 'light');
    } else {
        body.classList.add('dark-theme');
        themeToggle.className = 'fas fa-sun';
        localStorage.setItem('theme', 'dark');
    }
}

// Load saved theme
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme');
    const themeToggle = document.querySelector('.theme-toggle i');
    
    if (savedTheme === 'dark') {
        document.body.classList.add('dark-theme');
        themeToggle.className = 'fas fa-sun';
    } else {
        document.body.classList.remove('dark-theme');
        themeToggle.className = 'fas fa-moon';
    }
});

// Price Estimator integrated with booking form
document.addEventListener('DOMContentLoaded', function() {
    const estimateBtn = document.getElementById('estimateBtn');
    if (!estimateBtn) return;

    estimateBtn.addEventListener('click', async function() {
        const pickup = (document.getElementById('pickupLocation') || {}).value?.trim();
        const dropoff = (document.getElementById('dropoffLocation') || {}).value?.trim();
        const resultEl = document.getElementById('estimateResult');
        const distanceInput = document.getElementById('distance');
        const chooseCar = document.getElementById('chooseCar');

        if (!pickup || !dropoff) {
            resultEl.textContent = 'Please enter both pickup and drop-off locations.';
            return;
        }

        estimateBtn.disabled = true;
        const original = estimateBtn.innerHTML;
        estimateBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Calculating...';

        try {
            const [from, to] = await Promise.all([geocodeAddress(pickup), geocodeAddress(dropoff)]);
            if (!from || !to) {
                resultEl.textContent = 'Could not find one or both locations. Please try a more specific address.';
                return;
            }
            const km = haversineKm(from.lat, from.lon, to.lat, to.lon);
            if (distanceInput) distanceInput.value = km.toFixed(2);

            const vehicleValue = chooseCar ? chooseCar.value : 'car';
            const category = mapVehicleCategory(vehicleValue);
            const rate = getRatePerKm(category);
            const estimated = Math.round(km * rate);
            resultEl.innerHTML = `Distance: <strong>${km.toFixed(2)} km</strong> • Vehicle: <strong>${category}</strong> • Estimated Price: <strong>AED ${estimated.toLocaleString()}</strong>`;
        } catch (e) {
            console.error(e);
            resultEl.textContent = 'An error occurred while estimating. Please try again.';
        } finally {
            estimateBtn.disabled = false;
            estimateBtn.innerHTML = original;
        }
    });
});

async function geocodeAddress(query) {
    const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`;
    const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
    if (!res.ok) return null;
    const data = await res.json();
    if (!Array.isArray(data) || data.length === 0) return null;
    return { lat: parseFloat(data[0].lat), lon: parseFloat(data[0].lon) };
}

function haversineKm(lat1, lon1, lat2, lon2) {
    const R = 6371; // km
    const dLat = toRad(lat2 - lat1);
    const dLon = toRad(lon2 - lon1);
    const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
        Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
        Math.sin(dLon / 2) * Math.sin(dLon / 2);
    const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    return R * c;
}
function toRad(v) { return v * Math.PI / 180; }

function mapVehicleCategory(value) {
    const map = {
        sedan: 'car', suv: 'car', hatchback: 'car',
        corolla: 'car', civic: 'car', sonata: 'car', landcruiser: 'car', fortuner: 'car', limousine: 'car',
        hiace: 'bus', '14seater': 'bus', '34seater': 'bus', '60seater': 'bus', '67seater': 'bus',
        tour: 'bus', labour: 'bus', school: 'bus', luxury: 'bus',
        flatbed: 'trailer', lowbed: 'trailer', '2axle': 'trailer', '3axle': 'trailer', enclosed: 'trailer', refrigerated: 'trailer',
        mobile: 'crane', tower: 'crane', overhead: 'crane', '20t': 'crane', '25t': 'crane', '50t': 'crane', '70t': 'crane', '100t': 'crane'
    };
    return map[value] || 'car';
}

function getRatePerKm(category) {
    const rates = { car: 50, bus: 45, coaster: 50, trailer: 65, crane: 80 };
    return rates[category] || 50;
}
// Nested dropdown: show sub-menu only when hovering a category
document.addEventListener('DOMContentLoaded', function() {
    const dropdown = document.querySelector('.dropdown-content');
    if (!dropdown) return;

    const categoryItems = dropdown.querySelectorAll('.dropdown-category-item');
    const subDropdowns = dropdown.querySelectorAll('.sub-dropdown');

    function hideAllSubs() {
        subDropdowns.forEach(sub => {
            sub.style.opacity = '0';
            sub.style.visibility = 'hidden';
            sub.style.transform = 'translateX(20px)';
            sub.style.pointerEvents = 'none';
        });
    }

    hideAllSubs();

    categoryItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            const category = item.getAttribute('data-category');
            hideAllSubs();
            const target = dropdown.querySelector(`.sub-dropdown[data-submenu="${category}"]`);
            if (target) {
                target.style.opacity = '1';
                target.style.visibility = 'visible';
                target.style.transform = 'translateX(0)';
                target.style.pointerEvents = 'auto';
            }
        });
    });

    dropdown.addEventListener('mouseleave', hideAllSubs);
});

// Language Switcher
function toggleLanguage() {
    const languageDropdown = document.querySelector('.language-dropdown');
    languageDropdown.style.display = languageDropdown.style.display === 'block' ? 'none' : 'block';
}

// Close language dropdown when clicking outside
document.addEventListener('click', function(event) {
    const languageSwitcher = document.querySelector('.language-switcher');
    if (!languageSwitcher.contains(event.target)) {
        document.querySelector('.language-dropdown').style.display = 'none';
    }
});

// Hero Slider functionality - Old implementation removed, using enhanced version below

// Testimonial Slider
let testimonialIndex = 0;
const testimonials = document.querySelectorAll('.testimonial-card');

function showTestimonial(n) {
    testimonials.forEach(card => card.classList.remove('active'));
    
    testimonialIndex += n;
    
    if (testimonialIndex >= testimonials.length) {
        testimonialIndex = 0;
    }
    if (testimonialIndex < 0) {
        testimonialIndex = testimonials.length - 1;
    }
    
    testimonials[testimonialIndex].classList.add('active');
}

function changeTestimonial(n) {
    showTestimonial(n);
}

// Auto testimonial rotation
setInterval(() => {
    showTestimonial(1);
}, 6000);

// Enhanced Hamburger menu
const hamburger = document.querySelector('.hamburger');
const navMenu = document.querySelector('.nav-menu');

if (hamburger) {
    hamburger.addEventListener('click', () => {
        hamburger.classList.toggle('active');
        navMenu.classList.toggle('active');
        
        // Prevent body scroll when menu is open
        if (navMenu.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    });
}

// Close mobile menu when clicking a link
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.body.style.overflow = 'auto';
    });
});

// Close mobile menu when clicking outside
document.addEventListener('click', function(event) {
    if (!hamburger.contains(event.target) && !navMenu.contains(event.target)) {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
});

// Search and Filter Functionality
function applyFilters() {
    const searchInput = document.getElementById('searchInput').value.toLowerCase();
    const vehicleType = document.getElementById('vehicleType').value;
    const priceRange = document.getElementById('priceRange').value;
    const availability = document.getElementById('availability').value;
    
    const fleetCards = document.querySelectorAll('.fleet-card');
    
    fleetCards.forEach(card => {
        let showCard = true;
        
        // Search filter
        if (searchInput) {
            const cardText = card.textContent.toLowerCase();
            if (!cardText.includes(searchInput)) {
                showCard = false;
            }
        }
        
        // Vehicle type filter
        if (vehicleType) {
            const cardType = card.getAttribute('data-type');
            if (cardType !== vehicleType) {
                showCard = false;
            }
        }
        
        // Price range filter
        if (priceRange) {
            const cardPrice = parseInt(card.getAttribute('data-price'));
            const [min, max] = priceRange.split('-').map(Number);
            
            if (priceRange.endsWith('+')) {
                if (cardPrice < min) {
                    showCard = false;
                }
            } else if (max) {
                if (cardPrice < min || cardPrice > max) {
                    showCard = false;
                }
            }
        }
        
        // Availability filter
        if (availability) {
            const cardAvailability = card.getAttribute('data-availability');
            if (cardAvailability !== availability) {
                showCard = false;
            }
        }
        
        // Show/hide card
        if (showCard) {
            card.classList.remove('hidden');
            card.style.display = 'block';
        } else {
            card.classList.add('hidden');
            card.style.display = 'none';
        }
    });
    
    // Show notification
    const visibleCards = document.querySelectorAll('.fleet-card:not(.hidden)').length;
    showNotification(`Showing ${visibleCards} vehicles matching your criteria`, 'info');
}

function resetFilters() {
    const searchInput = document.getElementById('searchInput');
    const filterIds = ['vehicleType', 'priceRange', 'availability'];

    if (searchInput) {
        searchInput.value = '';
    }

    filterIds.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.selectedIndex = 0;
        }
    });

    applyFilters();
    showNotification('Filters cleared. Showing all vehicles.', 'success');
}

// Real-time search
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
    
    // Add event listeners to filter selects
    const filterSelects = ['vehicleType', 'priceRange', 'availability'];
    filterSelects.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.addEventListener('change', applyFilters);
        }
    });
});

// Enhanced Booking Form
const bookingForm = document.querySelector('.booking-form-content');
const bookingSuccess = document.getElementById('bookingSuccess');
const bookingSuccessTitle = bookingSuccess ? bookingSuccess.querySelector('strong') : null;
const bookingSuccessText = bookingSuccess ? bookingSuccess.querySelector('p') : null;
const bookingSuccessClose = bookingSuccess ? bookingSuccess.querySelector('.booking-success-close') : null;

function displayBookingSuccess(title, message) {
    if (!bookingSuccess) return;

    if (bookingSuccessTitle) {
        bookingSuccessTitle.textContent = title;
    }

    if (bookingSuccessText) {
        bookingSuccessText.textContent = message;
    }

    bookingSuccess.removeAttribute('hidden');
    bookingSuccess.classList.add('visible');

    bookingSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

if (bookingSuccessClose && bookingSuccess) {
    bookingSuccessClose.addEventListener('click', () => {
        bookingSuccess.classList.remove('visible');
        bookingSuccess.setAttribute('hidden', '');
    });
}

if (bookingForm) {
    bookingForm.addEventListener('submit', (e) => {
        e.preventDefault();
        
        const formData = {
            customerName: document.getElementById('customerName').value,
            phoneNumber: document.getElementById('phoneNumber').value,
            vehicle: document.getElementById('chooseCar').value,
            distance: document.getElementById('distance').value,
            capacity: document.getElementById('capacity') ? document.getElementById('capacity').value : '',
            airConditioned: (document.querySelector('input[name="airConditioned"]:checked') || {}).value,
            driverOption: (document.querySelector('input[name="driverOption"]:checked') || {}).value,
            frequency: document.getElementById('frequency') ? document.getElementById('frequency').value : '',
            pickupDate: document.getElementById('pickupDate').value,
            returnDate: document.getElementById('returnDate').value
        };
        
        // Show loading state
        const submitBtn = bookingForm.querySelector('.book-now-btn');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        submitBtn.disabled = true;
        
        // Simulate API call
        setTimeout(() => {
            console.log('Booking Details:', formData);
            
            // Show success message
            const vehicleSelect = document.getElementById('chooseCar');
            const vehicleLabel = vehicleSelect && vehicleSelect.selectedOptions.length
                ? vehicleSelect.selectedOptions[0].textContent
                : formData.vehicle || 'selected vehicle';
            const contactNumber = formData.phoneNumber || 'your provided number';
            displayBookingSuccess(
                `Booking Confirmed${formData.customerName ? `, ${formData.customerName}` : ''}!`,
                `Your ${vehicleLabel} reservation is locked in. Our dispatch desk will call ${contactNumber} shortly to finalise pickup on ${formData.pickupDate || 'your chosen date'}.`
            );

            showNotification(`Booking received! We'll confirm ${vehicleLabel} with you on ${contactNumber}.`, 'success');
            if (bookingSuccess) {
                setTimeout(() => {
                    if (bookingSuccess.classList.contains('visible')) {
                        bookingSuccess.classList.remove('visible');
                        bookingSuccess.setAttribute('hidden', '');
                    }
                }, 6000);
            }
            
            // Reset form
            bookingForm.reset();
            const estimateResult = document.getElementById('estimateResult');
            if (estimateResult) {
                estimateResult.textContent = '';
            }
            
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 2000);
    });
}

// Notification System
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
            <span>${message}</span>
            <button class="notification-close" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;
    
    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: ${type === 'success' ? '#10b981' : type === 'info' ? '#3b82f6' : '#ef4444'};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        z-index: 10000;
        max-width: 400px;
        animation: slideInRight 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 5000);
}

// Smooth scroll for anchor links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const offsetTop = target.offsetTop - 90; // Account for fixed navbar
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    });
});

// Enhanced Navbar scroll effect
let lastScrollTop = 0;
window.addEventListener('scroll', () => {
    const navbar = document.querySelector('.navbar');
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    if (scrollTop > 100) {
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.15)';
        
        if (document.body.classList.contains('dark-theme')) {
            navbar.style.background = 'rgba(30, 41, 59, 0.98)';
        }
    } else {
        navbar.style.background = 'rgba(255, 255, 255, 0.95)';
        navbar.style.boxShadow = '0 2px 10px rgba(0, 0, 0, 0.1)';
        
        if (document.body.classList.contains('dark-theme')) {
            navbar.style.background = 'rgba(30, 41, 59, 0.95)';
        }
    }
    
    // Hide/show navbar on scroll
    if (scrollTop > lastScrollTop && scrollTop > 200) {
        navbar.style.transform = 'translateY(-100%)';
    } else {
        navbar.style.transform = 'translateY(0)';
    }
    lastScrollTop = scrollTop;
});

// Intersection Observer for animations
const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
        }
    });
}, observerOptions);

// Observe elements for animation
document.addEventListener('DOMContentLoaded', function() {
    // Fleet cards animation
    document.querySelectorAll('.fleet-card').forEach((card, index) => {
        card.classList.add('fade-in');
        card.style.animationDelay = `${index * 0.1}s`;
        observer.observe(card);
    });
    
    // Feature cards animation
    document.querySelectorAll('.feature-card').forEach((card, index) => {
        card.classList.add('fade-in');
        card.style.animationDelay = `${index * 0.1}s`;
        observer.observe(card);
    });
    
    // Offer cards animation
    document.querySelectorAll('.offer-card').forEach((card, index) => {
        card.classList.add('fade-in');
        card.style.animationDelay = `${index * 0.1}s`;
        observer.observe(card);
    });
});

// Set minimum date for date inputs
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const pickupDateInput = document.getElementById('pickupDate');
    const returnDateInput = document.getElementById('returnDate');
    
    if (pickupDateInput) {
        pickupDateInput.setAttribute('min', today);
        pickupDateInput.addEventListener('change', (e) => {
            returnDateInput.setAttribute('min', e.target.value);
        });
    }
    
    if (returnDateInput) {
        returnDateInput.setAttribute('min', today);
    }
});

// Counter animation for stats
function animateCounter(element, target, duration = 2000) {
    let start = 0;
    const increment = target / (duration / 16);
    
    const timer = setInterval(() => {
        start += increment;
        if (start >= target) {
            element.textContent = target + (element.textContent.includes('+') ? '+' : '');
            clearInterval(timer);
        } else {
            element.textContent = Math.floor(start) + (element.textContent.includes('+') ? '+' : '');
        }
    }, 16);
}

// Animate stats when they come into view
const statsObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            // Look for both .counter and .stat-value elements
            const statValues = entry.target.querySelectorAll('.counter, .stat-value');
            statValues.forEach(stat => {
                // Get target from data-target attribute or text content
                let target;
                if (stat.getAttribute('data-target')) {
                    target = parseInt(stat.getAttribute('data-target'));
                } else {
                    const text = stat.textContent;
                    const numbers = text.match(/\d+/);
                    if (numbers) {
                        target = parseInt(numbers[0]);
                    }
                }
                
                if (target) {
                    animateCounter(stat, target);
                }
            });
            statsObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.5 });

document.addEventListener('DOMContentLoaded', function() {
    // Observe stats sections and fleet cards
    const statsSections = document.querySelectorAll('.stats-grid, .numbers-showcase, .fleet-card');
    statsSections.forEach(section => {
        statsObserver.observe(section);
    });
});

// Mobile touch gestures for slider
let startX = 0;
let endX = 0;

const hero = document.querySelector('.hero');
if (hero) {
    hero.addEventListener('touchstart', (e) => {
        startX = e.touches[0].clientX;
    });
    
    hero.addEventListener('touchend', (e) => {
        endX = e.changedTouches[0].clientX;
        handleSwipe();
    });
}

function handleSwipe() {
    const threshold = 50;
    const diff = startX - endX;
    
    if (Math.abs(diff) > threshold) {
        if (diff > 0) {
            changeSlide(1); // Swipe left - next slide
        } else {
            changeSlide(-1); // Swipe right - previous slide
        }
    }
}

// Keyboard navigation for slider
document.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowLeft') {
        changeSlide(-1);
    } else if (e.key === 'ArrowRight') {
        changeSlide(1);
    }
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .notification-close {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        margin-left: auto;
    }
    
    .navbar {
        transition: all 0.3s ease;
    }
    
    .fleet-card,
    .feature-card,
    .offer-card {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease;
    }
    
    .fleet-card.visible,
    .feature-card.visible,
    .offer-card.visible {
        opacity: 1;
        transform: translateY(0);
    }
    
    .fleet-card.hidden {
        display: none !important;
    }
`;
document.head.appendChild(style);

// Performance optimization: Throttle scroll events
function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Apply throttling to scroll events
window.addEventListener('scroll', throttle(() => {
    // Scroll-based animations and effects
}, 16));

// Hero button interactions - Redirect to WhatsApp
document.addEventListener('DOMContentLoaded', function() {
    const heroButtons = document.querySelectorAll('.hero-btn');
    const whatsappNumber = '971507921096'; // WhatsApp number (without + and -)
    
    heroButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            // Only handle primary buttons (Book Bus, Book Luxury, Get Quote, Book Journey)
            if (button.classList.contains('primary')) {
                e.preventDefault();
                
                // Get slide information
                const slide = button.closest('.slide');
                const slideTitle = slide ? slide.querySelector('h1')?.textContent : '';
                const slideBadge = slide ? slide.querySelector('.slide-badge')?.textContent : '';
                const buttonText = button.textContent.trim();
                
                // Create WhatsApp message based on button text
                let serviceType = '';
                let message = '';
                
                if (buttonText.includes('Book Bus') || buttonText.includes('Bus')) {
                    serviceType = 'Bus Transportation';
                    message = encodeURIComponent(
                        `Hello! I'm interested in booking:\n\n` +
                        `🚌 ${serviceType}\n` +
                        `📋 ${slideTitle || 'Professional Bus Transportation'}\n\n` +
                        `Please provide more details and availability.`
                    );
                } else if (buttonText.includes('Book Luxury') || buttonText.includes('Luxury')) {
                    serviceType = 'Luxury Car Service';
                    message = encodeURIComponent(
                        `Hello! I'm interested in booking:\n\n` +
                        `🚗 ${serviceType}\n` +
                        `📋 ${slideTitle || 'Executive Luxury Car Services'}\n\n` +
                        `Please provide more details and availability.`
                    );
                } else if (buttonText.includes('Get Quote') || buttonText.includes('Quote')) {
                    serviceType = 'Cargo Transportation';
                    message = encodeURIComponent(
                        `Hello! I need a quote for:\n\n` +
                        `🚚 ${serviceType}\n` +
                        `📋 ${slideTitle || 'Professional Cargo Transportation'}\n\n` +
                        `Please provide pricing and availability details.`
                    );
                } else if (buttonText.includes('Book Journey') || buttonText.includes('Journey')) {
                    serviceType = 'Intercity Transportation';
                    message = encodeURIComponent(
                        `Hello! I'm interested in booking:\n\n` +
                        `🛣️ ${serviceType}\n` +
                        `📋 ${slideTitle || 'Intercity Transportation Services'}\n\n` +
                        `Please provide more details and availability.`
                    );
                } else {
                    // Default message
                    message = encodeURIComponent(
                        `Hello! I'm interested in your transportation services.\n\n` +
                        `Please provide more information.`
                    );
                }
                
                // Redirect to WhatsApp
                const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${message}`;
                window.open(whatsappUrl, '_blank');
                
                // Show notification
                showNotification(`Opening WhatsApp to book ${serviceType || 'service'}...`, 'success');
            }
            // Secondary buttons (Call Us, Call Now) will work as normal tel: links
        });
    });
});

// Fleet card interactions - Navigate to ourfleets.html with category
document.addEventListener('DOMContentLoaded', function() {
    const fleetButtons = document.querySelectorAll('.fleet-btn');
    
    fleetButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const card = button.closest('.fleet-card');
            const category = card.getAttribute('data-type');
            
            // Map data-type to section IDs in ourfleets.html
            const categoryMap = {
                'bus': 'buses',
                'trailer': 'trailers',
                'car': 'cars',
                'crane': 'cranes'
            };
            
            const sectionId = categoryMap[category] || category;
            const url = `ourfleets.html#${sectionId}`;
            
            // Add smooth transition effect
            button.style.transform = 'scale(0.95)';
            setTimeout(() => {
                window.location.href = url;
            }, 200);
        });
    });
});

// Offer button interactions - Redirect to WhatsApp
document.addEventListener('DOMContentLoaded', function() {
    const offerButtons = document.querySelectorAll('.offer-btn');
    const whatsappNumber = '9711234567'; // WhatsApp number (without +)
    
    offerButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            e.preventDefault();
            const card = button.closest('.offer-card');
            const title = card.querySelector('h3') ? card.querySelector('h3').textContent : 'Special Offer';
            const badge = card.querySelector('.offer-badge') ? card.querySelector('.offer-badge').textContent : '';
            const price = card.querySelector('.offer-price') ? card.querySelector('.offer-price').textContent : '';
            
            // Create WhatsApp message
            const message = encodeURIComponent(
                `Hello! I'm interested in claiming this offer:\n\n` +
                `📦 ${title}\n` +
                `🎁 ${badge}\n` +
                `💰 ${price}\n\n` +
                `Please provide more details about this offer.`
            );
            
            // Redirect to WhatsApp
            const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${message}`;
            window.open(whatsappUrl, '_blank');
            
            // Show notification
            showNotification(`Opening WhatsApp to claim ${title}...`, 'success');
        });
    });
});

// Clear all filters
function clearAllFilters() {
    document.getElementById('searchInput').value = '';
    document.getElementById('vehicleType').value = '';
    document.getElementById('priceRange').value = '';
    document.getElementById('availability').value = '';
    
    // Show all cards
    document.querySelectorAll('.fleet-card').forEach(card => {
        card.classList.remove('hidden');
        card.style.display = 'block';
    });
    
    showNotification('All filters cleared', 'info');
}

// Add clear filters button functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add a clear filters button if needed
    const searchForm = document.querySelector('.search-filter-form');
    if (searchForm) {
        const clearBtn = document.createElement('button');
        clearBtn.type = 'button';
        clearBtn.className = 'apply-filter-btn'; // same styling as Apply
        clearBtn.innerHTML = '<i class="fas fa-times"></i> Clear Filters';
        clearBtn.onclick = clearAllFilters;

        const searchRow = searchForm.querySelector('.search-row');
        const applyBtn = searchForm.querySelector('.apply-filter-btn');
        if (searchRow && applyBtn) {
            applyBtn.insertAdjacentElement('afterend', clearBtn); // place after Apply
        } else if (searchRow) {
            searchRow.appendChild(clearBtn);
        }
    }
});

// Lazy loading for images
const imageObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.classList.remove('lazy');
            imageObserver.unobserve(img);
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    const lazyImages = document.querySelectorAll('img[data-src]');
    lazyImages.forEach(img => imageObserver.observe(img));
});

// Map initialization (if needed)
document.addEventListener('DOMContentLoaded', function() {
    // Initialize map functionality if needed
    const mapContainer = document.querySelector('.map-container');
    if (mapContainer) {
        // Add any map-related initialization here
        console.log('Map container found');
    }
});

// FAQ Accordion functionality
document.addEventListener('DOMContentLoaded', function() {
    const faqItems = document.querySelectorAll('.faq-item');
    
    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');
        
        if (question) {
            question.addEventListener('click', function() {
                // Close all other FAQ items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('active');
                    }
                });
                
                // Toggle current item
                item.classList.toggle('active');
            });
        }
    });
});

// Enhanced Hero Slider functionality
let currentSlideIndex = 0;
let autoSlideInterval = null;

// Make functions global for onclick attributes
window.showSlide = function(index) {
    const slides = document.querySelectorAll('.slide');
    const indicators = document.querySelectorAll('.indicator');
    const totalSlides = slides.length;
    
    if (totalSlides === 0) return;
    
    // Ensure index is within bounds
    if (index >= totalSlides) {
        index = 0;
    } else if (index < 0) {
        index = totalSlides - 1;
    }
    
    // Remove active class from all slides and indicators
    slides.forEach(slide => slide.classList.remove('active'));
    indicators.forEach(indicator => indicator.classList.remove('active'));
    
    // Add active class to current slide and indicator
    if (slides[index]) {
        slides[index].classList.add('active');
    }
    if (indicators[index]) {
        indicators[index].classList.add('active');
    }
    
    currentSlideIndex = index;
};

window.changeSlide = function(direction) {
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;
    
    if (totalSlides === 0) return;
    
    // Reset auto-slide timer when manually changing slides
    resetAutoSlide();
    
    currentSlideIndex += direction;
    
    if (currentSlideIndex >= totalSlides) {
        currentSlideIndex = 0;
    } else if (currentSlideIndex < 0) {
        currentSlideIndex = totalSlides - 1;
    }
    
    window.showSlide(currentSlideIndex);
};

window.currentSlide = function(index) {
    // Reset auto-slide timer when clicking indicator
    resetAutoSlide();
    currentSlideIndex = index - 1;
    window.showSlide(currentSlideIndex);
};

// Auto-slide functionality
function autoSlide() {
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;
    
    if (totalSlides === 0) return;
    
    currentSlideIndex += 1;
    
    if (currentSlideIndex >= totalSlides) {
        currentSlideIndex = 0;
    }
    
    window.showSlide(currentSlideIndex);
}

function startAutoSlide() {
    stopAutoSlide(); // Clear any existing interval
    
    // Start auto-slide with 5 second interval
    autoSlideInterval = setInterval(function() {
        autoSlide();
    }, 5000);
}

function stopAutoSlide() {
    if (autoSlideInterval) {
        clearInterval(autoSlideInterval);
        autoSlideInterval = null;
    }
}

function resetAutoSlide() {
    stopAutoSlide();
    startAutoSlide();
}

// Initialize hero slider on page load
document.addEventListener('DOMContentLoaded', function() {
    const heroSlider = document.querySelector('.hero-slider');
    const slides = document.querySelectorAll('.slide');
    
    if (slides.length > 0) {
        // Show first slide
        window.showSlide(0);
        
        // Start auto-slide after a short delay to ensure DOM is ready
        setTimeout(function() {
            startAutoSlide();
        }, 1000);
        
        // Pause on hover
        if (heroSlider) {
            heroSlider.addEventListener('mouseenter', function() {
                stopAutoSlide();
            });
            
            heroSlider.addEventListener('mouseleave', function() {
                startAutoSlide();
            });
        }
        
        // Also pause on touch (for mobile)
        heroSlider.addEventListener('touchstart', function() {
            stopAutoSlide();
        });
        
        heroSlider.addEventListener('touchend', function() {
            setTimeout(function() {
                startAutoSlide();
            }, 3000); // Resume after 3 seconds
        });
    } else {
        console.warn('No slides found for hero slider');
    }
    
    // Handle Online Booking link from footer - works from any page
    const bookingLinks = document.querySelectorAll('.booking-link, a[href*="#booking"]');
    bookingLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            // Check if we're on index.html or need to navigate
            if (href.includes('index.html')) {
                // If already on index.html, just scroll
                if (window.location.pathname.endsWith('index.html') || window.location.pathname === '/' || window.location.pathname.endsWith('/')) {
                    e.preventDefault();
                    const bookingSection = document.getElementById('booking');
                    if (bookingSection) {
                        const offsetTop = bookingSection.offsetTop - 90; // Account for fixed navbar
                        window.scrollTo({
                            top: offsetTop,
                            behavior: 'smooth'
                        });
                    }
                }
                // Otherwise, let the browser navigate to index.html#booking
            } else if (href.startsWith('#')) {
                // Handle anchor links on same page
                e.preventDefault();
                const targetId = href.substring(1);
                const targetSection = document.getElementById(targetId);
                if (targetSection) {
                    const offsetTop = targetSection.offsetTop - 90;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
    
    // Handle hash in URL on page load (if someone comes directly to index.html#booking)
    if (window.location.hash === '#booking') {
        setTimeout(() => {
            const bookingSection = document.getElementById('booking');
            if (bookingSection) {
                const offsetTop = bookingSection.offsetTop - 90;
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        }, 100);
    }
    
    // CTA Section - Get Quote Now button (WhatsApp redirect)
    const ctaGetQuoteBtn = document.getElementById('ctaGetQuote');
    if (ctaGetQuoteBtn) {
        ctaGetQuoteBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const whatsappNumber = '971507921096';
            const message = encodeURIComponent(
                `Hello! I need a quote for transportation services.\n\n` +
                `Please provide:\n` +
                `📋 Vehicle type and requirements\n` +
                `📍 Pickup and drop-off locations\n` +
                `📅 Preferred dates\n` +
                `💰 Pricing information\n\n` +
                `Thank you!`
            );
            const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${message}`;
            window.open(whatsappUrl, '_blank');
            showNotification('Opening WhatsApp to get your quote...', 'success');
        });
    }
});