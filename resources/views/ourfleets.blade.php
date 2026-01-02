@extends('Layout.layout')
@section('title','Home page')
@section('content')

    <section class="fleets-hero">
        <div class="container">
            <div class="fleets-hero-content">
                <div class="fleets-hero-copy">
                    <div class="fleets-hero-badge">
                        <i class="fas fa-truck"></i>
                        <span>Premium Fleet Services</span>
                    </div>
                    <h1>Fleet Solutions for Every Journey</h1>
                    <p>From executive shuttles to heavy-duty cranes, Silverway Transport delivers certified drivers, compliant permits, and dependable vehicles that keep your projects on schedule across the UAE.</p>
                    <div class="fleets-hero-stats">
                        <div class="hero-stat">
                            <span class="hero-stat-value">250+</span>
                            <span class="hero-stat-label">Active Vehicles</span>
                        </div>
                        <div class="hero-stat">
                            <span class="hero-stat-value">15&nbsp;min</span>
                            <span class="hero-stat-label">Avg Confirmation</span>
                        </div>
                        <div class="hero-stat">
                            <span class="hero-stat-value">24/7</span>
                            <span class="hero-stat-label">Operations Desk</span>
                        </div>
                    </div>
                    <div class="fleets-hero-actions">
                        <a href="#fleet-buses" class="fleets-hero-btn primary"><i class="fas fa-layer-group"></i> Explore Categories</a>
                        <a href="https://wa.me/971507921096?text=Hi%20Silverway,%20I%20need%20assistance%20with%20your%20fleet%20catalogue." class="fleets-hero-btn outline" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp Dispatch</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fleet-buses" class="fleet-category">
        <div class="container">
            <div class="fleet-category-header">
                <span class="fleet-category-tag"><i class="fas fa-bus"></i> Passenger Fleet</span>
                <h2>Buses &amp; Coasters</h2>
                <p>Comfortable, climate-controlled passenger solutions for corporate shuttles, tourism, school transport, and VIP movements with professional chauffeurs.</p>
            </div>
            <div class="fleet-grid" id="busesFleetGrid">
                <!-- Buses will be loaded dynamically here -->
            </div>
        </div>
    </section>

    <section id="fleet-trailers" class="fleet-category alt">
        <div class="container">
            <div class="fleet-category-header">
                <span class="fleet-category-tag"><i class="fas fa-trailer"></i> Cargo Logistics</span>
                <h2>Cargo Trailers &amp; Special Transport</h2>
                <p>Heavy-duty trailer combinations for construction, energy, and logistics projects, supported by certified operators and permits.</p>
            </div>
            <div class="fleet-grid" id="trailersFleetGrid">
                <!-- Trailers will be loaded dynamically here -->
            </div>
        </div>
    </section>

    <section id="fleet-cars" class="fleet-category">
        <div class="container">
            <div class="fleet-category-header">
                <span class="fleet-category-tag"><i class="fas fa-car"></i> Executive Travel</span>
                <h2>Executive Cars &amp; Pickups</h2>
                <p>Chauffeur-driven sedans, SUVs, and statement vehicles that provide comfort, discretion, and dependable transfers.</p>
            </div>
            <div class="fleet-grid" id="carsFleetGrid">
                <!-- Cars will be loaded dynamically here -->
            </div>
        </div>
    </section>

    <section id="fleet-cranes" class="fleet-category alt">
        <div class="container">
            <div class="fleet-category-header">
                <span class="fleet-category-tag"><i class="fas fa-tools"></i> Lifting &amp; Equipment</span>
                <h2>Cranes &amp; Heavy Equipment</h2>
                <p>Certified lifting fleet with duty engineers, safety supervision, and full permit support for construction and energy projects.</p>
            </div>
            <div class="fleet-grid" id="cranesFleetGrid">
                <!-- Cranes will be loaded dynamically here -->
            </div>
        </div>
    </section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load all vehicles and distribute them to categories
    setTimeout(() => {
        loadAllFleet();
    }, 1000);
});

function loadAllFleet() {
    console.log('loadAllFleet called');
    fetch('/api/vehicles')
        .then(res => {
            console.log('Response status:', res.status);
            return res.json();
        })
        .then(response => {
            console.log('Response data:', response);
            if (response.success) {
                const vehicles = response.vehicles;
                console.log('All vehicles:', vehicles);
                
                // Distribute vehicles to categories
                const buses = vehicles.filter(v => v.type.toLowerCase() === 'bus');
                const trailers = vehicles.filter(v => v.type.toLowerCase() === 'trailer');
                const cars = vehicles.filter(v => v.type.toLowerCase() === 'car');
                const cranes = vehicles.filter(v => v.type.toLowerCase() === 'crane');
                
                console.log('Buses:', buses);
                console.log('Cars:', cars);
                console.log('Trailers:', trailers);
                console.log('Cranes:', cranes);
                
                renderFleetCards(buses, 'busesFleetGrid');
                renderFleetCards(trailers, 'trailersFleetGrid');
                renderFleetCards(cars, 'carsFleetGrid');
                renderFleetCards(cranes, 'cranesFleetGrid');
            } else {
                console.error('Response not successful:', response);
            }
        })
        .catch(err => {
            console.error('Error loading fleet:', err);
        });
}

function renderFleetCards(vehicles, containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    container.innerHTML = '';

    if (vehicles.length === 0) {
        container.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">No vehicles available in this category</p>';
        return;
    }

    vehicles.forEach(vehicle => {
        const fleetCard = document.createElement('article');
        fleetCard.className = 'fleet-card';
        
        fleetCard.innerHTML = `
            <div class="fleet-card-image">
                <img src="${vehicle.image ? '/storage/' + vehicle.image : 'assets/images/default-vehicle.jpg'}" alt="${vehicle.name}" loading="lazy">
            </div>
            <div class="fleet-card-body">
                <h3>${vehicle.name}</h3>
                <p>${vehicle.description || 'Premium vehicle for your transportation needs.'}</p>
                <div class="fleet-card-actions">
                    <a href="https://wa.me/971507921096?text=I%20am%20interested%20in%20${encodeURIComponent(vehicle.name)}%20for%20rental." class="fleet-card-btn primary" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp"></i> Book Now
                    </a>
                </div>
            </div>
        `;
        container.appendChild(fleetCard);
    });
}
</script>
@endsection
