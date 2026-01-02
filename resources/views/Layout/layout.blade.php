<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{asset('assets/css/styles.css')}}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="light-theme">
    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-truck"></i>
                <div class="logo-text">
                    <span class="logo-main">Silverway</span>
                    <span class="logo-sub">Transport</span>
                </div>
            </div>

            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link"><i class="fas fa-home"></i><span>{{ __('messages.nav_home') }}</span></a>
                </li>
                <li class="nav-item dropdown">
                    <a href="{{ route('fleet') }}" class="nav-link"><i class="fas fa-truck"></i><span>{{ __('messages.nav_our_fleets') }}</span> <i class="fas fa-chevron-down"></i></a>
                    <div class="dropdown-content">
                        <div class="dropdown-categories">
                            <div class="dropdown-category-item" data-category="buses">
                                <i class="fas fa-bus"></i>
                                <span>{{ __('messages.dropdown_buses') }}</span>
                                <i class="fas fa-chevron-right"></i>
                            </div>
                            <div class="dropdown-category-item" data-category="trailers">
                                <i class="fas fa-trailer"></i>
                                <span>{{ __('messages.dropdown_trailers') }}</span>
                                <i class="fas fa-chevron-right"></i>
                            </div>
                            <div class="dropdown-category-item" data-category="cranes">
                                <i class="fas fa-tools"></i>
                                <span>{{ __('messages.dropdown_cranes') }}</span>
                                <i class="fas fa-chevron-right"></i>
                            </div>
                            <div class="dropdown-category-item" data-category="cars">
                                <i class="fas fa-car"></i>
                                <span>{{ __('messages.dropdown_cars') }}</span>
                                <i class="fas fa-chevron-right"></i>
                            </div>
                        </div>

                        <!-- Sub-dropdown for Buses -->
                        <div class="sub-dropdown" data-submenu="buses">
                            <div class="sub-dropdown-header">
                                <i class="fas fa-bus"></i>
                                <h4>{{ __('messages.dropdown_buses') }}</h4>
                            </div>
                            <div class="sub-dropdown-items">
                                <a href="ourfleets.html#fleet-tour-bus" class="sub-dropdown-link">
                                    <i class="fas fa-route"></i>
                                    <span>{{ __('messages.dropdown_premium_tour_buses') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-labour-bus" class="sub-dropdown-link">
                                    <i class="fas fa-hard-hat"></i>
                                    <span>{{ __('messages.dropdown_labour_buses') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-school-bus" class="sub-dropdown-link">
                                    <i class="fas fa-school"></i>
                                    <span>{{ __('messages.dropdown_school_buses') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-buses" class="sub-dropdown-link view-all-link">
                                    <i class="fas fa-arrow-right"></i>
                                    <span>{{ __('messages.dropdown_view_all_buses') }}</span>
                                </a>
                            </div>
                        </div>

                        <!-- Sub-dropdown for Trailers -->
                        <div class="sub-dropdown" data-submenu="trailers">
                            <div class="sub-dropdown-header">
                                <i class="fas fa-trailer"></i>
                                <h4>{{ __('messages.dropdown_trailers') }}</h4>
                            </div>
                            <div class="sub-dropdown-items">
                                <a href="ourfleets.html#fleet-flatbed-trailer" class="sub-dropdown-link">
                                    <i class="fas fa-project-diagram"></i>
                                    <span>{{ __('messages.dropdown_flatbed_trailers') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-lowbed-trailer" class="sub-dropdown-link">
                                    <i class="fas fa-truck-loading"></i>
                                    <span>{{ __('messages.dropdown_tower_cranes') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-2axle-trailer" class="sub-dropdown-link">
                                    <i class="fas fa-link"></i>
                                    <span>{{ __('messages.dropdown_mobile_cranes') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-trailers" class="sub-dropdown-link view-all-link">
                                    <i class="fas fa-arrow-right"></i>
                                    <span>{{ __('messages.dropdown_view_all_trailers') }}</span>
                                </a>
                            </div>
                        </div>

                        <!-- Sub-dropdown for Cranes -->
                        <div class="sub-dropdown" data-submenu="cranes">
                            <div class="sub-dropdown-header">
                                <i class="fas fa-tools"></i>
                                <h4>{{ __('messages.dropdown_cranes') }}</h4>
                            </div>
                            <div class="sub-dropdown-items">
                                <a href="ourfleets.html#fleet-crane-20t" class="sub-dropdown-link">
                                    <i class="fas fa-weight-hanging"></i>
                                    <span>{{ __('messages.dropdown_20_ton_mobile_crane') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-crane-25t" class="sub-dropdown-link">
                                    <i class="fas fa-weight-hanging"></i>
                                    <span>{{ __('messages.dropdown_25_ton_city_crane') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-crane-50t" class="sub-dropdown-link">
                                    <i class="fas fa-weight-hanging"></i>
                                    <span>{{ __('messages.dropdown_50_ton_all_terrain_crane') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-cranes" class="sub-dropdown-link view-all-link">
                                    <i class="fas fa-arrow-right"></i>
                                    <span>{{ __('messages.dropdown_view_all_cranes') }}</span>
                                </a>
                            </div>
                        </div>

                        <!-- Sub-dropdown for Cars -->
                        <div class="sub-dropdown" data-submenu="cars">
                            <div class="sub-dropdown-header">
                                <i class="fas fa-car"></i>
                                <h4>{{ __('messages.dropdown_cars') }}</h4>
                            </div>
                            <div class="sub-dropdown-items">
                                <a href="ourfleets.html#fleet-corolla" class="sub-dropdown-link">
                                    <i class="fas fa-car-side"></i>
                                    <span>{{ __('messages.dropdown_toyota_corolla') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-civic" class="sub-dropdown-link">
                                    <i class="fas fa-road"></i>
                                    <span>{{ __('messages.dropdown_honda_civic') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-sonata" class="sub-dropdown-link">
                                    <i class="fas fa-road"></i>
                                    <span>{{ __('messages.dropdown_sonata') }}</span>
                                </a>
                                <a href="ourfleets.html#fleet-cars" class="sub-dropdown-link view-all-link">
                                    <i class="fas fa-arrow-right"></i>
                                    <span>{{ __('messages.dropdown_view_all_cars') }}</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link">
                        <i class="fas fa-info-circle"></i>
                        <span>{{ __('messages.about') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('service') }}" class="nav-link">
                        <i class="fas fa-cog"></i>
                        <span>{{ __('messages.service') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('offer') }}" class="nav-link">
                        <i class="fas fa-gift"></i>
                        <span>{{ __('messages.offer') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contact') }}" class="nav-link">
                        <i class="fas fa-phone"></i>
                        <span>{{ __('messages.contact') }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{route('login')}}" class="nav-link admin-link">
                        <i class="fas fa-user-shield"></i>
                        <span>{{ __('messages.admin') }}</span>
                    </a>
                </li>
            </ul>

            <div class="nav-controls">
                <button class="theme-toggle" onclick="toggleTheme()">
                    <i class="fas fa-moon"></i>
                </button>
                <div class="language-switcher">
                    <button class="language-btn" onclick="toggleLanguage()">
                        <i class="fas fa-globe"></i>
                        <span>{{ __('messages.language') }}</span>
                    </button>
                    <div class="language-dropdown">
                        <a href="{{ url()->current() . '?lang=en' }}" class="language-option">{{ __('messages.english') }}</a>
                        <a href="{{ url()->current() . '?lang=ar' }}" class="language-option">{{ __('messages.arabic') }}</a>
                        <a href="{{ url()->current() . '?lang=ur' }}" class="language-option">{{ __('messages.urdu') }}</a>
                    </div>
                </div>
            </div>

            <div class="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </div>
        </div>
    </nav>

@yield('content')



    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>{{ __('messages.about_us') }}</h3>
                    <p>{{ __('messages.about_us_description') }}</p>
                    <form class="subscribe-form" onsubmit="event.preventDefault(); showNotification('{{ __('messages.subscribed') }}', 'success'); this.reset();">
                        <input type="email" placeholder="{{ __('messages.enter_email') }}" required>
                        <button type="submit">{{ __('messages.subscribe') }}</button>
                    </form>
                    <div class="social-links">
                        <a href="https://www.facebook.com/share/17s81TwwC6/" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/silverway_general_transport?igsh=MWVoNGhocWxmM2lvNQ==" class="social-link"><i class="fab fa-instagram"></i></a>
                        {{-- <a href="#" class="social-link"><i class="fab fa-twitter"></i></a> --}}
                        <a href="https://www.linkedin.com/company/silverway-general-transport/" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="https://www.youtube.com/@SilverWayGeneralTransport" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>{{ __('messages.quick_links') }}</h4>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}"><i class="fas fa-home"></i> {{ __('messages.footer_home') }}</a></li>
                        <li><a href="{{ route('fleet') }}"><i class="fas fa-car"></i> {{ __('messages.footer_our_fleet') }}</a></li>
                        <li><a href="{{ route('service') }}"><i class="fas fa-cog"></i> {{ __('messages.footer_services') }}</a></li>
                        <li><a href="{{ route('about') }}"><i class="fas fa-info-circle"></i> {{ __('messages.footer_about_us') }}</a></li>
                        <li><a href="{{ route('offer') }}"><i class="fas fa-gift"></i> {{ __('messages.footer_offers') }}</a></li>
                        <li><a href="{{ route('contact') }}"><i class="fas fa-phone"></i> {{ __('messages.footer_contact_us') }}</a></li>
                        <li><a href="#"><i class="fas fa-calendar"></i> {{ __('messages.footer_online_booking') }}</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h4>{{ __('messages.contact_information') }}</h4>
                    <div class="contact-info">
                        <div class="contact-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>{{ __('messages.contact_address_label') }}</strong><br>
                                Al Jazzeem 3 St - Musaffah - M-37 - Abu Dhabi - United Arab Emirates
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>{{ __('messages.contact_phone_label') }}</strong><br>
                                +97150-7921096
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>{{ __('messages.contact_email_label') }}</strong><br>
                                silverwaytransportuae@gmail.com
                            </div>
                        </div>
                    </div>
                </div>

                <div class="footer-section">
                    <h4>{{ __('messages.business_hours') }}</h4>
                    <ul class="business-hours">
                        <li><strong>{{ __('messages.monday_friday') }}:</strong> <span>{{ __('messages.business_hours_weekday') }}</span></li>
                        <li><strong>{{ __('messages.saturday') }}:</strong> <span>{{ __('messages.business_hours_saturday') }}</span></li>
                        <li><strong>{{ __('messages.sunday') }}:</strong> <span>{{ __('messages.closed') }}</span></li>
                    </ul>
                    <div class="footer-map">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3631.5!2d54.3773!3d24.4539!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDI3JzE0LjAiTiA1NMKwMjInMzguMyJF!5e0!3m2!1sen!2sae!4v1234567890123!5m2!1sen!2sae"
                            width="100%"
                            height="180"
                            style="border:0; border-radius: 12px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>

            </div>

            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; 2025 Silverway General Transport Establishment. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Chat Button -->
    <div class="whatsapp-chat">
        <a href="https://wa.me/9711234567" target="_blank" class="whatsapp-btn">
            <i class="fab fa-whatsapp"></i>
            <span>{{ __('messages.chat_with_us') }}</span>
        </a>
    </div>

    <script src="{{asset('assets/js/script.js')}}"></script>
    <script>
        // Contact form handling
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form data
            const formData = new FormData(this);
            const fullName = formData.get('fullName');
            const email = formData.get('email');
            const phone = formData.get('phone');
            const subject = formData.get('subject');
            const message = formData.get('message');

            // Simple validation
            if (!fullName || !email || !phone || !message) {
                alert('Please fill in all required fields.');
                return;
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                alert('{{ __('messages.valid_email_alert') }}');
                return;
            }

            // Phone validation
            const phoneRegex = /^[\+]?[0-9\s\-\(\)]{10,}$/;
            if (!phoneRegex.test(phone)) {
                alert('Please enter a valid phone number.');
                return;
            }

            // Show success message
            alert('Thank you for your message! We will get back to you soon.');

            // Reset form
            this.reset();
        });
    </script>
    
    @yield('scripts')
</body>
</html>
