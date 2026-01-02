@extends('Layout.layout')
@section('title','Home page')
@section('content')

    <!-- Search and Filter Section -->
    <section class="search-filter-section">
        <div class="container">
            <div class="search-filter-form">
                <h3><i class="fas fa-search"></i> {{ __('messages.search_filter_vehicles') }}</h3>
                <div class="search-row">
                    <div class="search-group">
                        <input type="text" id="searchInput" placeholder="{{ __('messages.search_placeholder') }}">
                        <i class="fas fa-search"></i>
                    </div>
                    <div class="filter-group">
                        <select id="vehicleType">
                            <option value="">{{ __('messages.all_vehicle_types') }}</option>
                            <option value="bus">{{ __('messages.buses') }}</option>
                            <option value="car">{{ __('messages.cars') }}</option>
                            <option value="trailer">{{ __('messages.trailers') }}</option>
                            <option value="crane">{{ __('messages.cranes') }}</option>
                            <option value="coaster">{{ __('messages.coasters') }}</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <select id="priceRange">
                            <option value="">{{ __('messages.price_range') }}</option>
                            <option value="0-200">{{ __('messages.aed_0_200') }}</option>
                            <option value="200-500">{{ __('messages.aed_200_500') }}</option>
                            <option value="500-1000">{{ __('messages.aed_500_1000') }}</option>
                            <option value="1000+">{{ __('messages.aed_1000_plus') }}</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <select id="availability">
                            <option value="">{{ __('messages.availability') }}</option>
                            <option value="available">{{ __('messages.available_now') }}</option>
                            <option value="booked">{{ __('messages.currently_booked') }}</option>
                            <option value="maintenance">{{ __('messages.under_maintenance') }}</option>
                        </select>
                    </div>
                    <button class="apply-filter-btn" onclick="applyFilters()">
                        <i class="fas fa-filter"></i>
                        {{ __('messages.apply_filters') }}
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-slider">
            <div class="slide active">
                <div class="slide-bg" style="background-image: url('assets/images/Professional Bus Transportation.png')"></div>
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="slide-badge">{{ __('messages.premium_fleet') }}</div>
                    <h1>{{ __('messages.professional_bus_transportation') }}</h1>
                    <p>{{ __('messages.professional_bus_subtitle') }}</p>
                    <div class="hero-buttons">
                        <a href="contact.html" class="hero-btn primary">
                            <i class="fas fa-bus"></i>
                            {{ __('messages.book_bus') }}
                        </a>
                        <a href="tel:+971507921096" class="hero-btn secondary">
                            <i class="fas fa-phone"></i>
                            {{ __('messages.call_us') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="slide">
                <div class="slide-bg" style="background-image: url('assets/images/Executive Luxury Car Services.jpg')"></div>
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="slide-badge">{{ __('messages.executive') }}</div>
                    <h1>{{ __('messages.executive_luxury_car_services') }}</h1>
                    <p>{{ __('messages.executive_luxury_subtitle') }}</p>
                    <div class="hero-buttons">
                        <a href="contact.html" class="hero-btn primary">
                            <i class="fas fa-car"></i>
                            {{ __('messages.book_luxury') }}
                        </a>
                        <a href="tel:+971507921096" class="hero-btn secondary">
                            <i class="fas fa-phone"></i>
                            {{ __('messages.call_now_alt') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="slide">
                <div class="slide-bg" style="background-image: url('assets/images/Professional Cargo Transportation.jpg')"></div>
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="slide-badge">{{ __('messages.heavy_duty') }}</div>
                    <h1>{{ __('messages.professional_cargo_transportation') }}</h1>
                    <p>{{ __('messages.professional_cargo_subtitle') }}</p>
                    <div class="hero-buttons">
                        <a href="contact.html" class="hero-btn primary">
                            <i class="fas fa-truck"></i>
                            {{ __('messages.get_quote') }}
                        </a>
                        <a href="tel:+971507921096" class="hero-btn secondary">
                            <i class="fas fa-phone"></i>
                            {{ __('messages.call_now_alt2') }}
                        </a>
                    </div>
                </div>
            </div>
            <div class="slide">
                <div class="slide-bg" style="background-image: url('assets/images/Intercity Transportation Services.png')"></div>
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="slide-badge">{{ __('messages.professional') }}</div>
                    <h1>{{ __('messages.intercity_transportation_services') }}</h1>
                    <p>{{ __('messages.intercity_subtitle') }}</p>
                    <div class="hero-buttons">
                        <a href="contact.html" class="hero-btn primary">
                            <i class="fas fa-route"></i>
                            {{ __('messages.book_journey') }}
                        </a>
                        <a href="tel:+971507921096" class="hero-btn secondary">
                            <i class="fas fa-phone"></i>
                            {{ __('messages.call_now_alt2') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="slider-controls">
            <button class="slider-btn prev" onclick="changeSlide(-1)">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button class="slider-btn next" onclick="changeSlide(1)">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
        <div class="slider-indicators">
            <span class="indicator active" onclick="currentSlide(1)"></span>
            <span class="indicator" onclick="currentSlide(2)"></span>
            <span class="indicator" onclick="currentSlide(3)"></span>
            <span class="indicator" onclick="currentSlide(4)"></span>
        </div>
    </section>

    <!-- Online Booking Form -->
    <section class="booking-section" id="booking">
        <div class="container">
            <div class="booking-form-card">
                    <div class="booking-form-header">
                        <span class="booking-badge"><i class="fas fa-calendar-check"></i> {{ __('messages.reserve_instantly') }}</span>
                        <h3>{{ __('messages.lock_vehicle_minutes') }}</h3>
                        <p>{{ __('messages.booking_form_subtitle') }}</p>
                    </div>

                    <div id="bookingSuccess" class="booking-success" role="alert" aria-live="polite" hidden>
                        <div class="booking-success-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="booking-success-copy">
                            <strong>{{ __('messages.booking_confirmed') }}</strong>
                            <p>{{ __('messages.booking_success_message') }}</p>
                        </div>
                        <button type="button" class="booking-success-close" aria-label="Dismiss message">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                    <form class="booking-form-content" id="bookingForm">
                        <div class="booking-grid">
                            <div class="form-group">
                                <label for="customerName">{{ __('messages.customer_name') }}</label>
                                <input type="text" id="customerName" name="customer_name" placeholder="{{ __('messages.enter_full_name') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="phoneNumber">{{ __('messages.phone_number') }}</label>
                                <input type="tel" id="phoneNumber" name="phone_number" placeholder="{{ __('messages.phone_placeholder') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="chooseCar">{{ __('messages.choose_vehicle') }}</label>
                                <select id="chooseCar" name="vehicle_type" required>
                                    <option value="">{{ __('messages.select_vehicle') }}</option>
                                    <optgroup label="{{ __('messages.buses') }}">
                                        <option value="hiace">Hiace</option>
                                        <option value="14seater">14-seater Bus</option>
                                        <option value="34seater">34-seater Bus</option>
                                        <option value="60seater">60-seater Bus</option>
                                        <option value="67seater">67-seater Bus</option>
                                    </optgroup>
                                    <optgroup label="{{ __('messages.trailers') }}">
                                        <option value="flatbed">{{ __('messages.flatbed_trailer') }}</option>
                                        <option value="enclosed">{{ __('messages.enclosed_trailer') }}</option>
                                        <option value="refrigerated">{{ __('messages.refrigerated_trailer') }}</option>
                                    </optgroup>
                                    <optgroup label="{{ __('messages.coasters') }}">
                                        <option value="15seater">{{ __('messages.15_seater_coaster') }}</option>
                                        <option value="25seater">{{ __('messages.25_seater_coaster') }}</option>
                                        <option value="30seater">{{ __('messages.30_seater_coaster') }}</option>
                                    </optgroup>
                                    <optgroup label="{{ __('messages.cranes') }}">
                                        <option value="mobile">{{ __('messages.mobile_crane') }}</option>
                                        <option value="tower">{{ __('messages.tower_crane') }}</option>
                                        <option value="overhead">{{ __('messages.overhead_crane') }}</option>
                                    </optgroup>
                                    <optgroup label="{{ __('messages.cars') }}">
                                        <option value="sedan">{{ __('messages.sedan') }}</option>
                                        <option value="suv">{{ __('messages.suv') }}</option>
                                        <option value="hatchback">{{ __('messages.hatchback') }}</option>
                                    </optgroup>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="distance">{{ __('messages.distance_km') }}</label>
                                <input type="number" id="distance" name="distance" placeholder="{{ __('messages.enter_total_kilometres') }}" required>
                            </div>

                            <div class="form-group">
                                <label for="capacity">{{ __('messages.vehicle_capacity') }}</label>
                                <input type="number" id="capacity" name="capacity" placeholder="{{ __('messages.capacity_placeholder') }}" required>
                            </div>
                            <div class="form-group">
                                <label for="frequency">{{ __('messages.frequency') }}</label>
                                <select id="frequency" name="frequency" required>
                                    <option value="">{{ __('messages.select_frequency') }}</option>
                                    <option value="one-time">{{ __('messages.one_time_hire') }}</option>
                                    <option value="daily">{{ __('messages.daily') }}</option>
                                    <option value="weekly">{{ __('messages.weekly') }}</option>
                                    <option value="monthly">{{ __('messages.monthly') }}</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>{{ __('messages.air_conditioned') }}</label>
                                <div class="radio-group" role="radiogroup" aria-label="Air Conditioned">
                                    <label class="radio-option">
                                        <input type="radio" name="airConditioned" value="ac" checked>
                                        <span>AC</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="airConditioned" value="non-ac">
                                        <span>Non-AC</span>
                                    </label>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>{{ __('messages.driver_option') }}</label>
                                <div class="radio-group" role="radiogroup" aria-label="Driver Option">
                                    <label class="radio-option">
                                        <input type="radio" name="driverOption" value="with-driver" checked>
                                        <span>{{ __('messages.with_driver') }}</span>
                                    </label>
                                    <label class="radio-option">
                                        <input type="radio" name="driverOption" value="without-driver">
                                        <span>{{ __('messages.without_driver') }}</span>
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="pickupDate">{{ __('messages.pickup_date') }}</label>
                                <input type="date" id="pickupDate" name="pickup_date" required>
                            </div>
                            <div class="form-group">
                                <label for="returnDate">{{ __('messages.return_date') }}</label>
                                <input type="date" id="returnDate" name="return_date" required>
                            </div>

                            <div class="form-group full">
                                <div class="estimator-inline">
                                    <div class="estimator-group">
                                        <label for="pickupLocation">{{ __('messages.pickup_location') }}</label>
                                        <input type="text" id="pickupLocation" name="pickup_location" placeholder="{{ __('messages.pickup_location_placeholder') }}" required>
                                    </div>
                                    <div class="estimator-group">
                                        <label for="dropoffLocation">{{ __('messages.dropoff_location') }}</label>
                                        <input type="text" id="dropoffLocation" name="dropoff_location" placeholder="{{ __('messages.dropoff_location_placeholder') }}" required>
                                    </div>
                                    <div class="estimator-actions">
                                        <button type="button" id="estimateBtn" class="apply-filter-btn"><i class="fas fa-equals"></i> {{ __('messages.estimate_fare') }}</button>
                                    </div>
                                </div>
                                <div id="estimateResult" class="estimate-result" aria-live="polite"></div>
                            </div>

                            <div class="form-group full">
                                <label for="specialRequirements">{{ __('messages.special_requirements_optional') }}</label>
                                <textarea id="specialRequirements" name="special_requirements" rows="3" placeholder="{{ __('messages.special_requirements_placeholder') }}"></textarea>
                            </div>
                        </div>

                        <div class="booking-actions">
                            <div class="booking-note">
                                <i class="fas fa-lock"></i>
                                <span>{{ __('messages.booking_encrypted') }}</span>
                            </div>
                            <button type="submit" class="book-now-btn">
                                <i class="fas fa-paper-plane"></i>
                                {{ __('messages.confirm_booking') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

     <!-- Fleet Showcase Section -->
    <section class="fleet-showcase">
        <div class="container">
            <div class="section-header">
                <h2>{{ __('messages.our_premium_fleet') }}</h2>
                <p>{{ __('messages.explore_comprehensive_range') }}</p>
            </div>

            <div class="fleet-grid" id="fleetGrid">
                <div class="fleet-card" data-type="bus" data-price="180" data-availability="available">
                    <div class="fleet-image">
                        <img src="{{ asset('assets/images/Luxary Buses.png') }}" alt="Luxury Buses">
                        <div class="fleet-overlay">
                            <div class="fleet-badge">{{ __('messages.most_popular') }}</div>
                        </div>
                    </div>
                    <div class="fleet-content">
                        <div class="fleet-icon">
                            <i class="fas fa-bus"></i>
                        </div>
                        <h3>{{ __('messages.luxury_buses') }}</h3>
                        <p>{{ __('messages.luxury_buses_subtitle') }}</p>
                        <ul class="fleet-features">
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.spacious_comfortable_seating') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.professional_drivers') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.on_time_safe_service') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.daily_monthly_availability') }}</li>
                        </ul>
                        <button class="fleet-btn">
                            <span>{{ __('messages.explore_fleet') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <div class="fleet-card" data-type="trailer" data-price="450" data-availability="available">
                    <div class="fleet-image fleet-image-contain">
                        <img src="assets/images/Heavy Trailers.png" alt="Heavy Trailers">
                        <div class="fleet-overlay">
                            <div class="fleet-badge">{{ __('messages.heavy_duty') }}</div>
                        </div>
                    </div>
                    <div class="fleet-content">
                        <div class="fleet-icon">
                            <i class="fas fa-truck-moving"></i>
                        </div>
                        <h3>{{ __('messages.heavy_trailers') }}</h3>
                        <p>{{ __('messages.heavy_trailers_subtitle') }}</p>
                        <ul class="fleet-features">
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.suitable_all_cargo_types') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.experienced_operators') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.short_long_term_rentals') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.fully_insured_fleet') }}</li>
                        </ul>
                        <button class="fleet-btn">
                            <span>{{ __('messages.explore_fleet') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <div class="fleet-card" data-type="car" data-price="120" data-availability="available">
                    <div class="fleet-image">
                        <img src="assets/images/Cars.png" alt="Cars and Pickups">
                        <div class="fleet-overlay">
                            <div class="fleet-badge">{{ __('messages.executive') }}</div>
                        </div>
                    </div>
                    <div class="fleet-content">
                        <div class="fleet-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <h3>{{ __('messages.cars_pickups') }}</h3>
                        <p>{{ __('messages.executive_subtitle') }}</p>
                        <ul class="fleet-features">
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.air_conditioned_well_maintained') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.flexible_rental_plans') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.gps_enabled_tracking') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.support_24_7_alt') }}</li>
                        </ul>
                        <button class="fleet-btn">
                            <span>{{ __('messages.explore_fleet_alt') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>

                <div class="fleet-card" data-type="crane" data-price="850" data-availability="available">
                    <div class="fleet-image fleet-image-contain">
                        <img src="assets/images/cranes.png" alt="Cranes and Equipment">
                        <div class="fleet-overlay">
                            <div class="fleet-badge">{{ __('messages.professional') }}</div>
                        </div>
                    </div>
                    <div class="fleet-content">
                        <div class="fleet-icon">
                            <i class="fas fa-industry"></i>
                        </div>
                        <h3>{{ __('messages.cranes_equipment') }}</h3>
                        <p>{{ __('messages.professional_subtitle') }}</p>
                        <ul class="fleet-features">
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.certified_experienced_operators') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.modern_hydraulic_systems') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.safe_lifting_procedures') }}</li>
                            <li><i class="fas fa-check-circle"></i> {{ __('messages.project_contract_availability') }}</li>
                        </ul>
                        <button class="fleet-btn">
                            <span>{{ __('messages.explore_fleet_alt') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us">
        <div class="container">
            <div class="section-header">
                <h2>{{ __('messages.why_choose_silverway') }}</h2>
                <p>{{ __('messages.experience_difference') }}</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h3>{{ __('messages.affordable_rates') }}</h3>
                    <p>{{ __('messages.affordable_rates_subtitle') }}</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-headset"></i>
                    </div>
                    <h3>{{ __('messages.support_24_7_alt2') }}</h3>
                    <p>{{ __('messages.support_24_7_subtitle') }}</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <h3>{{ __('messages.licensed_drivers') }}</h3>
                    <p>{{ __('messages.licensed_drivers_subtitle') }}</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-car-side"></i>
                    </div>
                    <h3>{{ __('messages.wide_fleet_range') }}</h3>
                    <p>{{ __('messages.wide_fleet_range_subtitle') }}</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3>{{ __('messages.fully_insured') }}</h3>
                    <p>{{ __('messages.fully_insured_subtitle') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Special Offers Section -->
    <section class="special-offers">
        <div class="container">
            <div class="section-header">
                <h2>{{ __('messages.special_offers_packages') }}</h2>
                <p>{{ __('messages.save_more_exclusive_deals') }}</p>
            </div>

            <div class="offers-grid">
                <div class="offer-card">
                    <div class="offer-badge">25% OFF</div>
                    <div class="offer-icon">
                        <i class="fas fa-bus"></i>
                    </div>
                    <h3>{{ __('messages.monthly_bus_rental_package') }}</h3>
                    <p>{{ __('messages.monthly_bus_subtitle') }}</p>
                    <div class="offer-price">{{ __('messages.from_aed') }} 4,050/month</div>
                    <button class="offer-btn">
                        <i class="fas fa-gem"></i>
                        {{ __('messages.claim_offer') }}
                    </button>
                </div>

                <div class="offer-card">
                    <div class="offer-badge">20% OFF</div>
                    <div class="offer-icon">
                        <i class="fas fa-trailer"></i>
                    </div>
                    <h3>{{ __('messages.weekly_trailer_combo') }}</h3>
                    <p>{{ __('messages.weekly_trailer_subtitle') }}</p>
                    <div class="offer-price">{{ __('messages.from_aed_alt') }} 2,240/week</div>
                    <button class="offer-btn">
                        <i class="fas fa-gem"></i>
                        {{ __('messages.claim_offer_alt') }}
                    </button>
                </div>

                <div class="offer-card">
                    <div class="offer-badge">15% OFF</div>
                    <div class="offer-icon">
                        <i class="fas fa-plane"></i>
                    </div>
                    <h3>{{ __('messages.airport_transfer_bundle') }}</h3>
                    <p>{{ __('messages.airport_transfer_subtitle') }}</p>
                    <div class="offer-price">{{ __('messages.from_aed_alt2') }} 850/bundle</div>
                    <button class="offer-btn">
                        <i class="fas fa-gem"></i>
                        {{ __('messages.claim_offer_alt2') }}
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Customer Testimonials Section -->
    <section class="testimonials">
        <div class="container">
            <div class="section-header">
                <h2>{{ __('messages.what_our_customers_say') }}</h2>
                <p>{{ __('messages.real_experiences_satisfied_customers') }}</p>
            </div>

            <div class="testimonials-grid" id="testimonialsGrid">
                <div class="testimonial-card" data-testimonial-id="1">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&h=80&fit=crop&crop=face" alt="Mohammed Ali">
                        </div>
                        <div class="testimonial-info">
                            <h4 class="testimonial-name">Mohammed Ali</h4>
                            <span class="testimonial-role">{{ __('messages.facility_manager') }}</span>
                            <div class="stars" data-rating="5">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <p class="testimonial-text">"{{ __('messages.monthly_coaster_service') }}"</p>
                    </div>
                    <div class="testimonial-rating">
                        <span class="rating-label">{{ __('messages.service_rating_alt') }}:</span>
                        <span class="rating-value" data-rating-value="5.0">5.0/5</span>
                    </div>
                </div>

                <div class="testimonial-card" data-testimonial-id="2">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">
                            <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=80&h=80&fit=crop&crop=face" alt="Fatima Hassan">
                        </div>
                        <div class="testimonial-info">
                            <h4 class="testimonial-name">Fatima Hassan</h4>
                            <span class="testimonial-role">{{ __('messages.wedding_client') }}</span>
                            <div class="stars" data-rating="5">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <p class="testimonial-text">"{{ __('messages.testimonial_fatima_text') }}"</p>
                    </div>
                    <div class="testimonial-rating">
                        <span class="rating-label">{{ __('messages.service_rating_alt') }}:</span>
                        <span class="rating-value" data-rating-value="5.0">5.0/5</span>
                    </div>
                </div>

                <div class="testimonial-card" data-testimonial-id="3">
                    <div class="testimonial-header">
                        <div class="testimonial-avatar">
                            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=80&h=80&fit=crop&crop=face" alt="Mohammed Al-Zahra">
                        </div>
                        <div class="testimonial-info">
                            <h4 class="testimonial-name">Mohammed Al-Zahra</h4>
                            <span class="testimonial-role">{{ __('messages.construction_company') }}</span>
                            <div class="stars" data-rating="5">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    </div>
                </div>
                    <div class="testimonial-content">
                        <p class="testimonial-text">"{{ __('messages.outstanding_crane_service') }}"</p>
            </div>
                    <div class="testimonial-rating">
                        <span class="rating-label">{{ __('messages.service_rating_alt') }}:</span>
                        <span class="rating-value" data-rating-value="5.0">5.0/5</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <div class="section-header">
                <h2>{{ __('messages.frequently_asked_questions') }}</h2>
                <p>{{ __('messages.faq_subtitle') }}</p>
            </div>

            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>{{ __('messages.faq_what_vehicles') }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>{{ __('messages.faq_what_vehicles_answer') }}</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>{{ __('messages.faq_advance_booking') }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>{{ __('messages.faq_advance_booking_answer') }}</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>{{ __('messages.faq_drivers_provided') }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>{{ __('messages.faq_drivers_provided_answer') }}</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>{{ __('messages.faq_payment_terms') }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>{{ __('messages.faq_payment_terms_answer') }}</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>{{ __('messages.faq_24_7_service') }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>{{ __('messages.faq_24_7_service_answer') }}</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <span>{{ __('messages.faq_service_areas') }}</span>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>{{ __('messages.faq_service_areas_answer') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call-to-Action Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <div class="cta-text">
                    <h2>{{ __('messages.cta_ready_to_book') }}</h2>
                    <p>{{ __('messages.cta_ready_to_book_subtitle') }}</p>
                    <div class="cta-features">
                        <div class="cta-feature">
                            <i class="fas fa-clock"></i>
                            <span>{{ __('messages.cta_24_7_service') }}</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-shield-alt"></i>
                            <span>{{ __('messages.cta_fully_insured') }}</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-user-tie"></i>
                            <span>{{ __('messages.cta_professional_drivers') }}</span>
                        </div>
                        <div class="cta-feature">
                            <i class="fas fa-dollar-sign"></i>
                            <span>{{ __('messages.cta_best_rates') }}</span>
                        </div>
                    </div>
                </div>
                <div class="cta-buttons">
                    <a href="#" class="cta-btn primary" id="ctaGetQuote">
                        <i class="fas fa-phone"></i>
                        {{ __('messages.cta_get_quote_now') }}
                    </a>
                    <a href="tel:+971507921096" class="cta-btn secondary">
                        <i class="fas fa-calendar-alt"></i>
                        {{ __('messages.cta_book_instantly') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

  @endsection

  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Load offers when page loads
        setTimeout(() => {
            loadIndexOffers();
        }, 1000);

        // Static fleet - no dynamic loading needed

        const bookingForm = document.getElementById('bookingForm');
        const bookingSuccess = document.getElementById('bookingSuccess');
        const successClose = document.querySelector('.booking-success-close');

        // Handle form submission
        bookingForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(bookingForm);
            
            // Validate pickup date is not in the past
            const pickupDate = new Date(formData.get('pickup_date'));
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (pickupDate < today) {
                alert('Pickup date cannot be in the past');
                return;
            }

            fetch('/bookings', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message
                    bookingSuccess.hidden = false;
                    bookingForm.reset();
                    
                    // Scroll to success message
                    bookingSuccess.scrollIntoView({ behavior: 'smooth' });
                } else {
                    alert('Something went wrong. Please try again.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Something went wrong. Please try again.');
            });
        });

        // Handle success message close
        successClose.addEventListener('click', function() {
            bookingSuccess.hidden = true;
        });

        // Set minimum date for pickup date to today
        const pickupDateInput = document.getElementById('pickupDate');
        const today = new Date().toISOString().split('T')[0];
        pickupDateInput.setAttribute('min', today);
    });

    // Load offers for index page
    function loadIndexOffers() {
        fetch('/api/offers')
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    renderIndexOffers(response.offers);
                }
            })
            .catch(err => console.error('Error loading offers:', err));
    }

    function renderIndexOffers(offers) {
        console.log('renderIndexOffers called with:', offers);
        const container = document.getElementById('indexOffersGrid');
        if (!container) {
            console.error('Container not found');
            return;
        }
        
        console.log('Container found:', container);
        
        // Force container to stay visible
        container.style.display = 'grid';
        container.style.visibility = 'visible';
        container.style.opacity = '1';
        
        // Clear container with a slight delay to prevent conflicts
        setTimeout(() => {
            console.log('Clearing container...');
            container.innerHTML = '';

            if (offers.length === 0) {
                console.log('No offers to display');
                container.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">No offers available at the moment</p>';
                return;
            }

            console.log('Creating', offers.length, 'offer cards...');
            offers.forEach(offer => {
                const offerCard = document.createElement('div');
                offerCard.className = 'offer-card';
                
                // Use offer icon if available, otherwise use category-based fallback
                let iconHtml = '';
                if (offer.icon) {
                    iconHtml = `<img src="/storage/${offer.icon}" alt="${offer.title}" style="width: 60px; height: 60px; object-fit: cover;">`;
                } else {
                    // Use category-based icons
                    const categoryIcons = {
                        'bus': '<i class="fas fa-bus"></i>',
                        'trailer': '<i class="fas fa-trailer"></i>',
                        'airport': '<i class="fas fa-plane"></i>',
                        'transport': '<i class="fas fa-shipping-fast"></i>',
                        'rental': '<i class="fas fa-car"></i>'
                    };
                    iconHtml = categoryIcons[offer.title.toLowerCase().includes('bus') ? 'bus' : 
                               offer.title.toLowerCase().includes('trailer') ? 'trailer' :
                               offer.title.toLowerCase().includes('airport') ? 'airport' : 'transport'] || 
                               '<i class="fas fa-gem"></i>';
                }
                
                offerCard.innerHTML = `
                    <div class="offer-badge">${offer.discount_percentage}% OFF</div>
                    <div class="offer-icon">
                        ${iconHtml}
                    </div>
                    <h3>${offer.title}</h3>
                    <p>${offer.description}</p>
                    <div class="offer-price">From AED ${offer.price}</div>
                    <button class="offer-btn" onclick="claimOffer(${offer.id})">
                        <i class="fas fa-gem"></i>
                        Claim Offer
                    </button>
                `;
                offerCard.style.display = 'block';
                offerCard.style.visibility = 'visible';
                offerCard.style.opacity = '1';
                container.appendChild(offerCard);
            });
            
            console.log('Offers rendered. Container children count:', container.children.length);
            
            // Final check to ensure offers stay visible
            setTimeout(() => {
                container.style.display = 'grid';
                container.style.visibility = 'visible';
                container.style.opacity = '1';
                
                // Force all offer cards to stay visible
                const cards = container.querySelectorAll('.offer-card');
                cards.forEach(card => {
                    card.style.display = 'block';
                    card.style.visibility = 'visible';
                    card.style.opacity = '1';
                });
                console.log('Final visibility check applied to', cards.length, 'cards');
            }, 500);
            
            // Add observer to detect when content changes
            const observer = new MutationObserver((mutations) => {
                console.log('Container mutated:', mutations);
            });
            observer.observe(container, { childList: true, subtree: true });
            
        }, 100);
    }

    function claimOffer(offerId) {
        // Redirect to booking page or show contact form
        alert('Thank you for your interest! Please contact us to claim this offer.');
    }

    // Fleet is now static - no dynamic loading

    function exploreFleet(vehicleId) {
        // Redirect to booking page or show contact form
        alert('Thank you for your interest! Please contact us to explore this vehicle.');
    }
  </script>
  
