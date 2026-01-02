@extends('Layout.layout')
@section('title','Home page')
@section('content')

     <!-- Company Overview Section -->
    <section class="company-overview">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">{{ __('messages.about_silverway') }}</h2>
                <div class="offers-section-underline"></div>
                <p class="section-subtitle">{{ __('messages.your_trusted_partner') }}</p>
            </div>

            <div class="overview-cards">
                <div class="overview-card intro-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="card-icon-wrapper">
                        <div class="card-icon intro-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="icon-bg-effect"></div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">{{ __('messages.company_introduction') }}</h3>
                        <div class="card-divider"></div>
                        <p class="card-description">{{ __('messages.company_introduction_description') }}</p>
                    </div>
                    <div class="card-number">01</div>
                </div>

                <div class="overview-card vision-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="card-icon-wrapper">
                        <div class="card-icon vision-icon">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div class="icon-bg-effect"></div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">{{ __('messages.our_vision') }}</h3>
                        <div class="card-divider"></div>
                        <p class="card-description">{{ __('messages.our_vision_description') }}</p>
                    </div>
                    <div class="card-number">02</div>
                </div>

                <div class="overview-card mission-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="card-icon-wrapper">
                        <div class="card-icon mission-icon">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <div class="icon-bg-effect"></div>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">{{ __('messages.our_mission') }}</h3>
                        <div class="card-divider"></div>
                        <p class="card-description">{{ __('messages.our_mission_description') }}</p>
                    </div>
                    <div class="card-number">03</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Numbers Section -->
    <section class="numbers-showcase">
        <div class="container">
            <div class="numbers-header">
                <h2 class="numbers-title">{{ __('messages.by_the_numbers') }}</h2>
                <div class="title-underline"></div>
                <p class="numbers-subtitle">{{ __('messages.by_the_numbers_subtitle') }}</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card customer-card" data-aos="zoom-in" data-aos-delay="100">
                    <div class="stat-icon">
                        <i class="fas fa-smile-beam"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-label">{{ __('messages.happy_customers') }}</h3>
                        <div class="stat-number">
                            <span class="counter" data-target="50">0</span>
                            <span class="plus">+</span>
                        </div>
                    </div>
                    <div class="stat-bg-effect"></div>
                </div>

                <div class="stat-card vehicles-card" data-aos="zoom-in" data-aos-delay="200">
                    <div class="stat-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-label">{{ __('messages.vehicles') }}</h3>
                        <div class="stat-number">
                            <span class="counter" data-target="120">0</span>
                            <span class="plus">+</span>
                        </div>
                    </div>
                    <div class="stat-bg-effect"></div>
                </div>

                <div class="stat-card drivers-card" data-aos="zoom-in" data-aos-delay="300">
                    <div class="stat-icon">
                        <i class="fas fa-user-tie"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-label">{{ __('messages.professional_drivers_stat') }}</h3>
                        <div class="stat-number">
                            <span class="counter" data-target="80">0</span>
                            <span class="plus">+</span>
                        </div>
                    </div>
                    <div class="stat-bg-effect"></div>
                </div>

                <div class="stat-card experience-card" data-aos="zoom-in" data-aos-delay="400">
                    <div class="stat-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-label">{{ __('messages.years_experience') }}</h3>
                        <div class="stat-number">
                            <span class="counter" data-target="15">0</span>
                            <span class="plus">+</span>
                        </div>
                    </div>
                    <div class="stat-bg-effect"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services preview -->
    <section class="services-preview-section" id="services">
        <div class="container">
            <div class="services-preview-header">
                <h2 class="services-preview-title">{{ __('messages.our_services') }}</h2>
                <div class="services-preview-underline"></div>
                <p class="services-preview-subtitle">{{ __('messages.our_services_subtitle') }}</p>
            </div>
            <div class="services-preview-grid">
                <div class="service-preview-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-preview-icon-wrapper">
                        <div class="service-preview-icon corporate-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="service-preview-icon-bg"></div>
                    </div>
                    <div class="service-preview-content">
                        <h3 class="service-preview-title">{{ __('messages.corporate_transport') }}</h3>
                        <p class="service-preview-description">{{ __('messages.corporate_transport_description') }}</p>
                        <a class="service-preview-btn" href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20booking%20Corporate%20Transport%20services.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i>
                            <span>{{ __('messages.book_now') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-preview-card-overlay"></div>
                </div>

                <div class="service-preview-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-preview-icon-wrapper">
                        <div class="service-preview-icon construction-icon">
                            <i class="fas fa-hard-hat"></i>
                        </div>
                        <div class="service-preview-icon-bg"></div>
                    </div>
                    <div class="service-preview-content">
                        <h3 class="service-preview-title">{{ __('messages.construction_logistics') }}</h3>
                        <p class="service-preview-description">{{ __('messages.construction_logistics_description') }}</p>
                        <a class="service-preview-btn" href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20booking%20Construction%20Logistics%20services.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i>
                            <span>{{ __('messages.book_now') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-preview-card-overlay"></div>
                </div>

                <div class="service-preview-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-preview-icon-wrapper">
                        <div class="service-preview-icon transfer-icon">
                            <i class="fas fa-plane-departure"></i>
                        </div>
                        <div class="service-preview-icon-bg"></div>
                    </div>
                    <div class="service-preview-content">
                        <h3 class="service-preview-title">{{ __('messages.airport_city_transfers') }}</h3>
                        <p class="service-preview-description">{{ __('messages.airport_city_transfers_description') }}</p>
                        <a class="service-preview-btn" href="https://wa.me/971507921096?text=Hello%20Silverway%20Transport!%20I%20am%20interested%20in%20booking%20Airport%20%26%20City%20Transfers%20services.%20Please%20provide%20more%20information." target="_blank" rel="noopener noreferrer">
                            <i class="fab fa-whatsapp"></i>
                            <span>{{ __('messages.book_now') }}</span>
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="service-preview-card-overlay"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-showcase">
        <div class="container">
            <div class="team-header">
                <h2 class="team-title">{{ __('messages.our_expert_team') }}</h2>
                <div class="team-underline"></div>
                <p class="team-subtitle">{{ __('messages.our_expert_team_subtitle') }}</p>
            </div>

            <div class="team-grid">
                <div class="team-card ceo-card" data-aos="fade-up" data-aos-delay="100">
                    <div class="profile-image-container">
                        <div class="profile-image">
                            <img src="assets/images/About us/Usman - Chief Executive Officer.png" alt="Usman Gul - CEO">
                        </div>
                        <div class="image-overlay"></div>
                    </div>
                    <div class="team-content">
                        <h3 class="team-name">Usman Gul</h3>
                        <p class="team-role">{{ __('messages.chief_executive_officer') }}</p>
                        <div class="team-divider"></div>
                        <p class="team-description">{{ __('messages.ceo_description') }}</p>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-link facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <div class="team-card cofounder-card" data-aos="fade-up" data-aos-delay="200">
                    <div class="profile-image-container">
                        <div class="profile-image">
                            <img src="assets/images/About us/tariq-Co-Founder.png" alt="Muhammad Tariq - Co-Founder">
                        </div>
                        <div class="image-overlay"></div>
                    </div>
                    <div class="team-content">
                        <h3 class="team-name">Muhammad Tariq</h3>
                        <p class="team-role">{{ __('messages.co_founder') }}</p>
                        <div class="team-divider"></div>
                        <p class="team-description">{{ __('messages.cofounder_description') }}</p>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-link facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>

                <div class="team-card manager-card" data-aos="fade-up" data-aos-delay="300">
                    <div class="profile-image-container">
                        <div class="profile-image">
                            <img src="assets/images/About us/Hamza- Social Media Manager.png" alt="Ameer Hamza - Social Media Manager">
                        </div>
                        <div class="image-overlay"></div>
                    </div>
                    <div class="team-content">
                        <h3 class="team-name">Ameer Hamza</h3>
                        <p class="team-role">{{ __('messages.social_media_manager') }}</p>
                        <div class="team-divider"></div>
                        <p class="team-description">{{ __('messages.social_media_manager_description') }}</p>
                    </div>
                    <div class="social-links">
                        <a href="#" class="social-link facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Brands We Work With Section -->
    <section class="brands-section">
        <div class="container">
            <div class="brands-header">
                <h2 class="brands-title">{{ __('messages.brands_we_work_with') }}</h2>
                <p class="brands-subtitle">{{ __('messages.brands_we_work_with_subtitle') }}</p>
            </div>

            <div class="brands-slider-wrapper">
                <div class="brands-slider">
                    <div class="brands-track">
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Apcc.png" alt="APCC">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/AZTEC middle east and contracting llc.png" alt="AZTEC Middle East and Contracting LLC">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Brightway Shipping.png" alt="Brightway Shipping">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Jazal Engineering.jpg" alt="Jazal Engineering">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Seattle.png" alt="Seattle">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/zarcoo.png" alt="Zarcoo">
                        </div>
                        <!-- Duplicate for seamless loop -->
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Apcc.png" alt="APCC">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/AZTEC middle east and contracting llc.png" alt="AZTEC Middle East and Contracting LLC">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Brightway Shipping.png" alt="Brightway Shipping">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Jazal Engineering.jpg" alt="Jazal Engineering">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/Seattle.png" alt="Seattle">
                        </div>
                        <div class="brand-logo">
                            <img src="assets/images/About us/Brands we work with/zarcoo.png" alt="Zarcoo">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
