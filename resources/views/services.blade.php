@extends('Layout.layout')
@section('title','Home page')
@section('content')

    <!-- Services Section -->
    <section class="services-showcase">
        <div class="container">
            <div class="services-header">
                <h2 class="services-title">{{ __('messages.what_we_offer') }}</h2>
                <div class="services-underline"></div>
                <p class="services-subtitle">{{ __('messages.what_we_offer_subtitle') }}</p>
            </div>

            <div class="services-grid" id="services-grid">
                <!-- Services will be dynamically loaded here -->
            </div>
        </div>
    </section>

    <!-- Service Detail Modal -->
    <div class="service-modal" id="service-modal">
        <div class="modal-overlay" id="modal-overlay"></div>
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modal-title">{{ __('messages.service_title') }}</h3>
                <button class="modal-close" id="modal-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="modal-image">
                    <img id="modal-image" src="" alt="Service Image">
                </div>
                <div class="modal-description">
                    <p id="modal-description">{{ __('messages.service_description_placeholder') }}</p>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" onclick="closeModal()">{{ __('messages.close') }}</button>
                <button class="btn btn-secondary" onclick="requestQuote()">{{ __('messages.request_quote') }}</button>
            </div>
        </div>
    </div>


    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Services data will be loaded from database
        let servicesData = [];

        // Load services from API
        async function loadServices() {
            try {
                const response = await fetch('/api/services');
                const result = await response.json();
                
                if (result.success) {
                    servicesData = result.services;
                    renderServices();
                } else {
                    console.error('Failed to load services:', result.message);
                }
            } catch (error) {
                console.error('Error loading services:', error);
            }
        }

        // Render services
        function renderServices() {
            const servicesGrid = document.getElementById('services-grid');
            servicesGrid.innerHTML = '';

            servicesData.forEach((service, index) => {
                const serviceCard = document.createElement('div');
                serviceCard.className = 'service-card';
                serviceCard.setAttribute('data-aos', 'fade-up');
                serviceCard.setAttribute('data-aos-delay', (index * 100).toString());

                // Use dynamic image or fallback to default
                const serviceImage = service.image ? `/storage/${service.image}` : 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=600&h=400&fit=crop';
                
                serviceCard.innerHTML = `
                    <div class="service-image">
                        <img src="${serviceImage}" alt="${service.name}">
                        <div class="service-overlay">
                            <div class="service-icon">
                                ${service.icon ? `<img src="/storage/${service.icon}" alt="${service.name} icon">` : '<i class="fas fa-cogs"></i>'}
                            </div>
                        </div>
                    </div>
                    <div class="service-content">
                        <h3 class="service-title">${service.name}</h3>
                        <p class="service-description">${service.description}</p>
                        <button class="service-btn" onclick="openServiceModal(${service.id})">
                            {{ __('messages.learn_more') }} <i class="fas fa-arrow-right"></i>
                        </button>
                    </div>
                `;

                servicesGrid.appendChild(serviceCard);
            });
        }

        // Open service modal
        function openServiceModal(serviceId) {
            const service = servicesData.find(s => s.id === serviceId);
            if (!service) return;

            document.getElementById('modal-title').textContent = service.name;
            
            // Use dynamic image or fallback
            const modalImage = service.image ? `/storage/${service.image}` : 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=600&h=400&fit=crop';
            document.getElementById('modal-image').src = modalImage;
            document.getElementById('modal-image').alt = service.name;
            document.getElementById('modal-description').textContent = service.description;

            document.getElementById('service-modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close modal
        function closeModal() {
            document.getElementById('service-modal').classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Request quote function
        function requestQuote() {
            alert('{{ __('messages.quote_request_functionality') }}');
        }

        // Modal event listeners
        document.getElementById('modal-close').addEventListener('click', closeModal);
        document.getElementById('modal-overlay').addEventListener('click', closeModal);

        // Initialize services on page load
        document.addEventListener('DOMContentLoaded', () => {
            loadServices();
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
@endsection
