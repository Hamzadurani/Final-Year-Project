<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Silverway Transport</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{asset('assets/css/admin-styles.css')}}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Admin Navigation -->
    <nav class="admin-navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <button class="mobile-menu-toggle" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <i class="fas fa-user-shield"></i>
                <span>Admin Panel</span>
            </div>

            <div class="nav-menu">
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="fas fa-home"></i>
                    Back to Site
                </a>
                <div class="admin-profile">
                <i class="fas fa-user-circle"></i>
                <span>Admin User</span>
                <div class="profile-dropdown">
                       
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="dropdown-item logout-btn">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </button>
                        </form>
                </div>
                <style>
                    .logout-btn {
                        background: transparent !important;
                        border: none !important;
                        color: #333 !important;
                        padding: 10px 15px !important;
                        width: 100% !important;
                        text-align: left !important;
                        cursor: pointer !important;
                        font-size: 14px !important;
                    }
                    
                    .logout-btn:hover {
                        background: #f5f5f5 !important;
                    }
                    
                    .profile-dropdown {
                        position: absolute;
                        top: 100%;
                        right: 0;
                        background: white;
                        border-radius: 8px;
                        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
                        min-width: 150px;
                        display: none;
                        z-index: 1000;
                    }
                    
                    .admin-profile:hover .profile-dropdown {
                        display: block;
                    }
                    
                    .admin-profile {
                        position: relative;
                        cursor: pointer;
                    }
                </style>
            </div>
            </div>
        </div>
    </nav>

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <ul class="sidebar-menu">
            <li class="menu-item active" data-tab="dashboard">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </li>
            <li class="menu-item" data-tab="vehicles">
                <i class="fas fa-car"></i>
                <span>Manage Vehicles</span>
            </li>
            <li class="menu-item" data-tab="bookings">
                <i class="fas fa-calendar-check"></i>
                <span>Manage Bookings</span>
            </li>
            <li class="menu-item" data-tab="services">
                <i class="fas fa-cogs"></i>
                <span>Manage Services</span>
            </li>
            <li class="menu-item" data-tab="offers">
                <i class="fas fa-gift"></i>
                <span>Manage Offers</span>
            </li>
            <li class="menu-item" data-tab="customers">
                <i class="fas fa-users"></i>
                <span>Manage Customers</span>
            </li>
            <li class="menu-item" data-tab="reviews">
                <i class="fas fa-star"></i>
                <span>Customer Reviews</span>
            </li>
            <li class="menu-item" data-tab="reports">
                <i class="fas fa-chart-bar"></i>
                <span>Reports & Analytics</span>
            </li>
        </ul>
    </aside>

    <!-- Admin Main Content -->
    <main class="admin-main">
        <!-- Dashboard Tab -->
        <div class="tab-content active" id="dashboard">
            <div class="page-header">
                <h1>Dashboard Overview</h1>
                <p>Welcome to Silverway Transport Admin Panel</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-car"></i>
                    </div>
                    <div class="stat-content">
                        <h3 id="totalVehicles">Loading...</h3>
                        <p>Total Vehicles</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 id="activeBookings">Loading...</h3>
                        <p>Active Bookings</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-content">
                        <h3 id="totalCustomers">Loading...</h3>
                        <p>Total Customers</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-content">
                        <h3 id="monthlyRevenue">Loading...</h3>
                        <p>Monthly Revenue</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>Recent Bookings</h3>
                    <div class="recent-bookings" id="recentBookings">
                        <!-- Recent bookings will be loaded dynamically here -->
                    </div>
                </div>

                <div class="dashboard-card">
                    <h3>Vehicle Status</h3>
                    <div class="vehicle-status" id="vehicleStatus">
                        <!-- Vehicle status will be loaded dynamically here -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Vehicles Tab -->
        <div class="tab-content" id="vehicles">
            <div class="page-header">
                <h1>Manage Vehicles</h1>
                <button class="btn-primary" onclick="openAddVehicleModal()">
                    <i class="fas fa-plus"></i>
                    Add New Vehicle
                </button>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Vehicle Type</th>
                            <th>Model</th>
                            <th>Capacity</th>
                            <th>Daily Rate</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="vehiclesTable">
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bookings Tab -->
        <div class="tab-content" id="bookings">
            <div class="page-header">
                <h1>Manage Bookings</h1>
                <div class="header-actions">
                    <select class="filter-select" id="bookingFilter">
                        <option value="">All Bookings</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Booking ID</th>
                            <th>Vehicle Type</th>
                            <th>Pickup Location</th>
                            <th>Dropoff Location</th>
                            <th>Pickup Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="bookingsTable">
                        <!-- Bookings will be loaded dynamically here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Services Tab -->
        <div class="tab-content" id="services">
            <div class="page-header">
                <h1>Manage Services</h1>
                <button class="btn-primary" onclick="openAddServiceModal()">
                    <i class="fas fa-plus"></i>
                    Add New Service
                </button>
            </div>

            <div class="services-grid" id="servicesGrid">
                <!-- Services will be loaded dynamically here -->
            </div>
        </div>

        <!-- Offers Tab -->
        <div class="tab-content" id="offers">
            <div class="page-header">
                <h1>Manage Offers</h1>
                <button class="btn-primary" onclick="openAddOfferModal()">
                    <i class="fas fa-plus"></i>
                    Add New Offer
                </button>
            </div>

            <div class="offers-grid" id="offersGrid">
                <!-- Offers will be loaded dynamically here -->
            </div>
        </div>

        <!-- Customers Tab -->
        <div class="tab-content" id="customers">
            <div class="page-header">
                <h1>Manage Customers</h1>
                <div class="header-actions">
                    <input type="text" class="search-input" placeholder="Search customers...">
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Customer ID</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Total Bookings</th>
                            <th>Last Booking</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="customersTable">
                        <!-- Customers will be loaded dynamically here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Reviews Tab -->
        <div class="tab-content" id="reviews">
            <div class="page-header">
                <div>
                    <h1>Customer Reviews</h1>
                    <p>Manage and moderate customer reviews and testimonials</p>
                </div>
                <div class="header-actions">
                    <select class="filter-select" id="reviewFilter">
                        <option value="">All Reviews</option>
                        <option value="approved">Approved</option>
                        <option value="pending">Pending</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>

            <div class="reviews-container">
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h4>Ahmed Al-Rashid</h4>
                                <div class="review-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span>5.0</span>
                                </div>
                            </div>
                        </div>
                        <span class="review-status approved">Approved</span>
                    </div>
                    <p class="review-text">"Excellent service! The bus was clean, comfortable, and the driver was very professional. Highly recommend Silverway Transport for any group transportation needs."</p>
                    <div class="review-meta">
                        <span><i class="fas fa-calendar"></i> January 10, 2025</span>
                        <span><i class="fas fa-car"></i> 34-seater Bus</span>
                    </div>
                    <div class="review-actions">
                        <button class="btn-approve" onclick="approveReview(1)">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn-reject" onclick="rejectReview(1)">
                            <i class="fas fa-times"></i> Reject
                        </button>
                        <button class="btn-delete" onclick="deleteReview(1)">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>

                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h4>Fatima Hassan</h4>
                                <div class="review-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="far fa-star"></i>
                                    <span>4.0</span>
                                </div>
                            </div>
                        </div>
                        <span class="review-status pending">Pending</span>
                    </div>
                    <p class="review-text">"Good service overall. The vehicle was in good condition and arrived on time. Would use again for future bookings."</p>
                    <div class="review-meta">
                        <span><i class="fas fa-calendar"></i> January 8, 2025</span>
                        <span><i class="fas fa-car"></i> Luxury Sedan</span>
                    </div>
                    <div class="review-actions">
                        <button class="btn-approve" onclick="approveReview(2)">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn-reject" onclick="rejectReview(2)">
                            <i class="fas fa-times"></i> Reject
                        </button>
                        <button class="btn-delete" onclick="deleteReview(2)">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>

                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <div class="reviewer-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h4>Mohammed Ali</h4>
                                <div class="review-rating">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <span>5.0</span>
                                </div>
                            </div>
                        </div>
                        <span class="review-status approved">Approved</span>
                    </div>
                    <p class="review-text">"Outstanding experience! The crane rental service was professional, and the equipment was in perfect condition. Great value for money."</p>
                    <div class="review-meta">
                        <span><i class="fas fa-calendar"></i> January 5, 2025</span>
                        <span><i class="fas fa-tools"></i> Mobile Crane</span>
                    </div>
                    <div class="review-actions">
                        <button class="btn-approve" onclick="approveReview(3)">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button class="btn-reject" onclick="rejectReview(3)">
                            <i class="fas fa-times"></i> Reject
                        </button>
                        <button class="btn-delete" onclick="deleteReview(3)">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reports Tab -->
        <div class="tab-content" id="reports">
            <div class="page-header">
                <h1>Reports & Analytics</h1>
                <div class="header-actions">
                    <select class="filter-select" id="reportPeriod">
                        <option value="daily">Daily</option>
                        <option value="weekly">Weekly</option>
                        <option value="monthly" selected>Monthly</option>
                        <option value="yearly">Yearly</option>
                    </select>
                    <button class="btn-primary" onclick="exportReport()">
                        <i class="fas fa-download"></i>
                        Export Report
                    </button>
                </div>
            </div>

            <div class="reports-grid">
                <div class="report-card">
                    <h3>Revenue Analytics</h3>
                    <div class="chart-container" id="revenueChart">
                        <canvas id="revenueCanvas"></canvas>
                    </div>
                </div>

                <div class="report-card">
                    <h3>Booking Trends</h3>
                    <div class="chart-container" id="bookingChart">
                        <canvas id="bookingCanvas"></canvas>
                    </div>
                </div>

                <div class="report-card">
                    <h3>Vehicle Utilization</h3>
                    <div class="chart-container" id="vehicleChart">
                        <canvas id="vehicleCanvas"></canvas>
                    </div>
                </div>

                <div class="report-card">
                    <h3>Customer Satisfaction</h3>
                    <div class="satisfaction-stats" id="satisfactionStats">
                        <!-- Satisfaction data will be loaded dynamically -->
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Modals -->
    <!-- Add/Edit Vehicle Modal -->
    <div class="modal" id="addVehicleModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add New Vehicle</h3>
                <button class="modal-close" onclick="closeModal('addVehicleModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="addVehicleForm" >
                    <input type="hidden" id="editingVehicleId" name="id" value="">

                    <div class="form-group">
                        <label for="vehicleName">Vehicle Name</label>
                        <input type="text" id="vehicleName" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="vehicleType">Vehicle Type</label>
                        <select id="vehicleType" name="type" required>
                            <option value="">Select Type</option>
                            <option value="bus">Bus</option>
                            <option value="car">Car</option>
                            <option value="trailer">Trailer</option>
                            <option value="crane">Crane</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="vehicleModel">Model</label>
                        <input type="text" id="vehicleModel" name="model" required>
                    </div>

                    <div class="form-group">
                        <label for="vehicleCapacity">Capacity</label>
                        <input type="text" id="vehicleCapacity" name="capacity" required>
                    </div>

                    <div class="form-group">
                        <label for="dailyRate">Daily Rate (AED)</label>
                        <input type="number" id="dailyRate" name="daily_rate" required>
                    </div>

                    <div class="form-group">
                        <label for="vehicleStatus">Status</label>
                        <select id="vehicleStatus" name="status" required>
                            <option value="">Select Status</option>
                            <option value="available">Available</option>
                            <option value="booked">Booked</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="vehicleImage">Vehicle Image</label>
                        <input type="file" id="vehicleImage" name="image" accept="image/*">
                    </div>

                    <div class="form-group">
                        <label for="vehicleIcon">Vehicle Icon (SVG)</label>
                        <input type="file" id="vehicleIcon" name="icon" accept="image/*,.svg">
                    </div>

                    <div class="form-group">
                        <label for="vehicleFeature1">Feature 1</label>
                        <input type="text" id="vehicleFeature1" name="feature1" placeholder="e.g., Air Conditioner">
                    </div>

                    <div class="form-group">
                        <label for="vehicleFeature2">Feature 2</label>
                        <input type="text" id="vehicleFeature2" name="feature2" placeholder="e.g., Flexible Rental">
                    </div>

                    <div class="form-group">
                        <label for="vehicleFeature3">Feature 3</label>
                        <input type="text" id="vehicleFeature3" name="feature3" placeholder="e.g., GPS-Enabled Tracking">
                    </div>

                    <div class="form-group">
                        <label for="vehicleFeature4">Feature 4</label>
                        <input type="text" id="vehicleFeature4" name="feature4" placeholder="e.g., 24/7 Customer Support">
                    </div>

                    <div class="form-group">
                        <label for="vehicleDescription">Description</label>
                        <textarea id="vehicleDescription" name="description" rows="3" placeholder="Enter vehicle description..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('addVehicleModal')">Cancel</button>
                <button class="btn-primary" onclick="saveVehicle()">Save Vehicle</button>
            </div>
        </div>
    </div>

    <!-- Add/Edit Service Modal -->
    <div class="modal" id="addServiceModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="serviceModalTitle">Add New Service</h3>
                <button class="modal-close" onclick="closeModal('addServiceModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="addServiceForm" enctype="multipart/form-data">
                    <input type="hidden" id="editingServiceId" name="id" value="">

                    <div class="form-group">
                        <label for="serviceName">Service Name</label>
                        <input type="text" id="serviceName" name="name" required>
                    </div>

                    <div class="form-group">
                        <label for="serviceCategory">Category</label>
                        <select id="serviceCategory" name="category" required>
                            <option value="">Select Category</option>
                            <option value="transport">Transport</option>
                            <option value="rental">Rental</option>
                            <option value="logistics">Logistics</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="serviceDescription">Description</label>
                        <textarea id="serviceDescription" name="description" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="servicePrice">Price (AED)</label>
                        <input type="number" id="servicePrice" name="price" step="0.01" required>
                    </div>

                    <div class="form-group">
                        <label for="serviceAvailability">Availability</label>
                        <select id="serviceAvailability" name="availability" required>
                            <option value="">Select Availability</option>
                            <option value="1">Available</option>
                            <option value="0">Not Available</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="serviceIcon">Service Icon</label>
                        <input type="file" id="serviceIcon" name="icon" accept="image/*,.svg">
                    </div>

                    <div class="form-group">
                        <label for="serviceImage">Service Image</label>
                        <input type="file" id="serviceImage" name="image" accept="image/*">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('addServiceModal')">Cancel</button>
                <button class="btn-primary" onclick="saveService()">Save Service</button>
            </div>
        </div>
    </div>

    <!-- Add/Edit Offer Modal -->
    <div class="modal" id="addOfferModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="offerModalTitle">Add New Offer</h3>
                <button class="modal-close" onclick="closeModal('addOfferModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="addOfferForm" enctype="multipart/form-data">
                    <input type="hidden" id="editingOfferId" name="id" value="">

                    <div class="form-group">
                        <label for="offerTitle">Offer Title</label>
                        <input type="text" id="offerTitle" name="title" required>
                    </div>

                    <div class="form-group">
                        <label for="offerDescription">Description</label>
                        <textarea id="offerDescription" name="description" rows="4" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="offerCategory">Category</label>
                        <select id="offerCategory" name="category" required>
                            <option value="">Select a category</option>
                            <option value="Special Transport Rental Offers">Special Transport Rental Offers</option>
                            <option value="Seasonal & Festive Promotions">Seasonal & Festive Promotions</option>
                            <option value="Combo & Corporate Offers">Combo & Corporate Offers</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="offerDiscount">Discount Percentage (%)</label>
                        <input type="number" id="offerDiscount" name="discount_percentage" step="0.01" min="0" max="100" required>
                    </div>

                    <div class="form-group">
                        <label for="offerPrice">Price (AED)</label>
                        <input type="number" id="offerPrice" name="price" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="offerStartDate">Start Date</label>
                        <input type="date" id="offerStartDate" name="start_date" required>
                    </div>

                    <div class="form-group">
                        <label for="offerEndDate">End Date</label>
                        <input type="date" id="offerEndDate" name="end_date" required>
                    </div>

                    <div class="form-group">
                        <label for="offerImage">Offer icon</label>
                        <input type="file" id="offerImage" name="image" accept="image/*">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('addOfferModal')">Cancel</button>
                <button class="btn-primary" onclick="saveOffer()">Save Offer</button>
            </div>
        </div>
    </div>

    <!-- Edit Customer Modal -->
    <div class="modal" id="editCustomerModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Customer</h3>
                <button class="modal-close" onclick="closeModal('editCustomerModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <form id="editCustomerForm">
                    <div class="form-group">
                        <label for="customerName">Full Name *</label>
                        <input type="text" id="customerName" required>
                    </div>
                    <div class="form-group">
                        <label for="customerEmail">Email Address *</label>
                        <input type="email" id="customerEmail" required>
                    </div>
                    <div class="form-group">
                        <label for="customerPhone">Phone Number *</label>
                        <input type="tel" id="customerPhone" required>
                    </div>
                    <div class="form-group">
                        <label for="customerAddress">Address</label>
                        <textarea id="customerAddress" rows="3"></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('editCustomerModal')">Cancel</button>
                <button class="btn-primary" onclick="updateCustomer()">Update Customer</button>
            </div>
        </div>
    </div>

    <!-- View Booking Modal -->
    <div class="modal" id="viewBookingModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Booking Details</h3>
                <button class="modal-close" onclick="closeModal('viewBookingModal')">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="booking-details">
                    <div class="detail-item">
                        <strong>Booking ID:</strong>
                        <span id="viewBookingId">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Customer Name:</strong>
                        <span id="viewCustomerName">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Phone Number:</strong>
                        <span id="viewCustomerPhone">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Email:</strong>
                        <span id="viewCustomerEmail">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Vehicle Type:</strong>
                        <span id="viewVehicleType">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Pickup Location:</strong>
                        <span id="viewPickupLocation">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Dropoff Location:</strong>
                        <span id="viewDropoffLocation">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Pickup Date:</strong>
                        <span id="viewPickupDate">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Pickup Time:</strong>
                        <span id="viewPickupTime">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Special Requirements:</strong>
                        <span id="viewSpecialRequirements">-</span>
                    </div>
                    <div class="detail-item">
                        <strong>Status:</strong>
                        <span id="viewBookingStatus">-</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn-secondary" onclick="closeModal('viewBookingModal')">Close</button>
            </div>
        </div>
    </div>

    <script src="assets/js/admin-script.js"></script>
<script>
// Load services and offers when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadServices();
    loadOffers();
});

function openAddServiceModal() {
    const modalTitle = document.getElementById('serviceModalTitle');
    if (modalTitle) {
        modalTitle.textContent = 'Add New Service';
    }
    const form = document.getElementById('addServiceForm');
    if (form) {
        form.reset();
        document.getElementById('editingServiceId').value = '';
    }
    openModal('addServiceModal');
}

function openAddOfferModal() {
    const modalTitle = document.getElementById('offerModalTitle');
    if (modalTitle) {
        modalTitle.textContent = 'Add New Offer';
    }
    const form = document.getElementById('addOfferForm');
    if (form) {
        form.reset();
        document.getElementById('editingOfferId').value = '';
    }
    openModal('addOfferModal');
}

function saveVehicle() {
    const vehicleId = document.getElementById('editingVehicleId').value;
    const form = document.getElementById('addVehicleForm');
    const formData = new FormData(form);

    let url = '/admin/vehicles';
    let method = 'POST';
    if (vehicleId) {
        url = `/admin/vehicles/${vehicleId}`;
        formData.append('_method', 'PUT'); // Tell Laravel this is an update
    }

    fetch(url, {
        method: 'POST', // Always POST because Laravel uses _method for PUT
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            alert(response.message);
            closeModal('addVehicleModal');
            form.reset();
            document.getElementById('editingVehicleId').value = '';
            loadVehicles(); // Reload the table
        } else {
            alert('Something went wrong');
        }
    })
    .catch(err => console.error(err));
}

function editVehicle(vehicleId) {
    fetch(`/admin/vehicles/${vehicleId}`)
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const vehicle = response.vehicle;
                
                // Update modal title
                const modalTitle = document.querySelector('#addVehicleModal .modal-header h3');
                if (modalTitle) {
                    modalTitle.textContent = 'Edit Vehicle';
                }
                
                // Fill form with vehicle data
                document.getElementById('editingVehicleId').value = vehicle.id;
                document.getElementById('vehicleName').value = vehicle.name;
                document.getElementById('vehicleType').value = vehicle.type;
                document.getElementById('vehicleModel').value = vehicle.model;
                document.getElementById('vehicleCapacity').value = vehicle.capacity;
                document.getElementById('dailyRate').value = vehicle.daily_rate;
                document.getElementById('vehicleStatus').value = vehicle.status;
                document.getElementById('vehicleFeature1').value = vehicle.feature1 || '';
                document.getElementById('vehicleFeature2').value = vehicle.feature2 || '';
                document.getElementById('vehicleFeature3').value = vehicle.feature3 || '';
                document.getElementById('vehicleFeature4').value = vehicle.feature4 || '';
                document.getElementById('vehicleDescription').value = vehicle.description || '';
                
                openModal('addVehicleModal');
            }
        })
        .catch(err => {
            console.error('Error loading vehicle data:', err);
            alert('Error loading vehicle data');
        });
}

function saveService() {
    const serviceId = document.getElementById('editingServiceId').value;
    const form = document.getElementById('addServiceForm');
    const formData = new FormData(form);

    let url = '/admin/services';
    let method = 'POST';
    if (serviceId) {
        url = `/admin/services/${serviceId}`;
        formData.append('_method', 'PUT'); // Tell Laravel this is an update
    }

    fetch(url, {
        method: 'POST', // Always POST because Laravel uses _method for PUT
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => {
        console.log('Response status:', res.status);
        return res.json();
    })
    .then(response => {
        console.log('Response:', response);
        if (response.success) {
            alert(response.message);
            closeModal('addServiceModal');
            form.reset();
            document.getElementById('editingServiceId').value = '';
            loadServices(); // Reload the services
        } else {
            console.error('Server response:', response);
            alert('Something went wrong: ' + (response.message || 'Unknown error'));
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        alert('Network error: ' + err.message);
    });
}

function saveOffer() {
    const offerId = document.getElementById('editingOfferId').value;
    const form = document.getElementById('addOfferForm');
    const formData = new FormData(form);

    let url = '/admin/offers';
    let method = 'POST';
    if (offerId) {
        url = `/admin/offers/${offerId}`;
        formData.append('_method', 'PUT'); // Tell Laravel this is an update
    }

    fetch(url, {
        method: 'POST', // Always POST because Laravel uses _method for PUT
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => {
        console.log('Response status:', res.status);
        return res.json();
    })
    .then(response => {
        console.log('Response:', response);
        if (response.success) {
            alert(response.message);
            closeModal('addOfferModal');
            form.reset();
            document.getElementById('editingOfferId').value = '';
            loadOffers(); // Reload the offers
        } else {
            console.error('Server response:', response);
            alert('Something went wrong: ' + (response.message || 'Unknown error'));
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        alert('Network error: ' + err.message);
    });
}

// Service Management Functions
function loadServices() {
    fetch('/admin/services')
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                renderServices(response.services);
            }
        })
        .catch(err => console.error(err));
}

function renderServices(services) {
    const container = document.getElementById('servicesGrid');
    if (!container) return;
    
    container.innerHTML = '';

    if (services.length === 0) {
        container.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">No services found</p>';
        return;
    }

    services.forEach(service => {
        const serviceCard = document.createElement('div');
        serviceCard.className = 'service-card';
        
        // Use icon from SVG or default icons based on category
        let iconHtml = '';
        if (service.icon) {
            iconHtml = `<img src="/storage/${service.icon}" alt="${service.name}" style="width: 48px; height: 48px; object-fit: cover;">`;
        } else {
            // Use category-based icons like original layout
            const categoryIcons = {
                'bus rental': '<i class="fas fa-bus"></i>',
                'car rental': '<i class="fas fa-car"></i>',
                'trailer services': '<i class="fas fa-truck"></i>',
                'crane rental': '<i class="fas fa-tools"></i>',
                'rental': '<i class="fas fa-cog"></i>',
                'transport': '<i class="fas fa-shipping-fast"></i>',
                'logistics': '<i class="fas fa-box"></i>'
            };
            iconHtml = categoryIcons[service.category.toLowerCase()] || '<i class="fas fa-cog"></i>';
        }
        
        serviceCard.innerHTML = `
            <div class="service-icon">
                ${iconHtml}
            </div>
            <h3>${service.name}</h3>
            <p>${service.description}</p>
            <div class="service-actions">
                <button class="btn-edit" onclick="editService(${service.id})">Edit</button>
                <button class="btn-delete" onclick="deleteService(${service.id})">Delete</button>
            </div>
        `;
        container.appendChild(serviceCard);
    });
}

function editService(serviceId) {
    fetch(`/admin/services/${serviceId}`)
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const service = response.service;
                
                // Update modal title
                document.getElementById('serviceModalTitle').textContent = 'Edit Service';
                
                // Fill form with service data
                document.getElementById('editingServiceId').value = service.id;
                document.getElementById('serviceName').value = service.name;
                document.getElementById('serviceCategory').value = service.category;
                document.getElementById('serviceDescription').value = service.description;
                document.getElementById('servicePrice').value = service.price;
                document.getElementById('serviceAvailability').value = service.availability ? '1' : '0';
                
                openModal('addServiceModal');
            }
        })
        .catch(err => {
            console.error('Error loading service data:', err);
            alert('Error loading service data');
        });
}

function deleteService(serviceId) {
    if (confirm('Are you sure you want to delete this service?')) {
        fetch(`/admin/services/${serviceId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                alert(response.message);
                loadServices(); // Reload the services
            } else {
                alert('Something went wrong');
            }
        })
        .catch(err => {
            console.error('Error deleting service:', err);
            alert('Error deleting service');
        });
    }
}

// Offer Management Functions
function loadOffers() {
    fetch('/admin/offers')
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                renderOffers(response.offers);
            }
        })
        .catch(err => console.error(err));
}

function renderOffers(offers) {
    const container = document.getElementById('offersGrid');
    if (!container) return;
    
    container.innerHTML = '';

    if (offers.length === 0) {
        container.innerHTML = '<p style="text-align: center; grid-column: 1/-1;">No offers found</p>';
        return;
    }

    offers.forEach(offer => {
        const offerCard = document.createElement('div');
        offerCard.className = 'offer-card-admin';
        
        // Format end date for display
        const endDate = new Date(offer.end_date).toLocaleDateString('en-US', { 
            month: 'short', 
            year: 'numeric' 
        });
        
        offerCard.innerHTML = `
            <div class="offer-header">
                <h3>${offer.title}</h3>
                <span class="offer-discount">${offer.discount_percentage}% OFF</span>
            </div>
            <p>${offer.description}</p>
            <div class="offer-details">
                <span class="offer-price">From AED ${offer.price}</span>
                <span class="offer-valid">Valid until ${endDate}</span>
            </div>
            <div class="offer-actions">
                <button class="btn-edit" onclick="editOffer(${offer.id})">Edit</button>
                <button class="btn-delete" onclick="deleteOffer(${offer.id})">Delete</button>
                <button class="btn-status">Active</button>
            </div>
        `;
        container.appendChild(offerCard);
    });
}

function editOffer(offerId) {
    fetch(`/admin/offers/${offerId}`)
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const offer = response.offer;
                
                // Update modal title
                document.getElementById('offerModalTitle').textContent = 'Edit Offer';
                
                // Fill form with offer data
                document.getElementById('editingOfferId').value = offer.id;
                document.getElementById('offerTitle').value = offer.title;
                document.getElementById('offerDescription').value = offer.description;
                document.getElementById('offerDiscount').value = offer.discount_percentage;
                document.getElementById('offerPrice').value = offer.price;
                document.getElementById('offerStartDate').value = offer.start_date;
                document.getElementById('offerEndDate').value = offer.end_date;
                
                openModal('addOfferModal');
            }
        })
        .catch(err => {
            console.error('Error loading offer data:', err);
            alert('Error loading offer data');
        });
}

function deleteOffer(offerId) {
    if (confirm('Are you sure you want to delete this offer?')) {
        fetch(`/admin/offers/${offerId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                alert(response.message);
                loadOffers(); // Reload the offers
            } else {
                alert('Something went wrong');
            }
        })
        .catch(err => {
            console.error('Error deleting offer:', err);
            alert('Error deleting offer');
        });
    }
}


// function saveVehicle() {
//     const formData = new FormData();

//     formData.append('type', document.getElementById('vehicleType').value);
//     formData.append('model', document.getElementById('vehicleModel').value);
//     formData.append('capacity', document.getElementById('vehicleCapacity').value);
//     formData.append('daily_rate', document.getElementById('dailyRate').value);

//     const image = document.getElementById('vehicleImage').files[0];
//     if (image) {
//         formData.append('image', image);
//     }

//     fetch('/admin/vehicles', {
//         method: 'POST',
//         headers: {
//             'X-CSRF-TOKEN': document
//                 .querySelector('meta[name="csrf-token"]')
//                 .getAttribute('content')
//         },
//         body: formData
//     })
//     .then(res => res.json())
//     .then(response => {
//         if (response.success) {
//             alert(response.message);
//             closeModal('addVehicleModal');
//         }
//     })
//     .catch(error => console.error(error));
// }

// vehicle data showing in the table form
document.addEventListener('DOMContentLoaded', () => {
    loadVehicles();
});

function loadVehicles() {
    fetch('/admin/vehicles')
        .then(response => response.json())
        .then(result => {
            if (result.success) {
                renderVehicles(result.vehicles);
            }
        })
        .catch(error => console.error(error));
}

function renderVehicles(vehicles) {
    const tbody = document.getElementById('vehiclesTable');
    tbody.innerHTML = '';

    vehicles.forEach((vehicle, index) => {
        const rowNumber = `V${String(index + 1).padStart(3, '0')}`;
        const statusClass = vehicle.status.toLowerCase();

        tbody.innerHTML += `
            <tr>
                <td>${rowNumber}</td>
                <td>${vehicle.name}</td>
                <td>${vehicle.type}</td>
                <td>${vehicle.model}</td>
                <td>${vehicle.capacity}</td>
                <td>AED ${vehicle.daily_rate}</td>
                <td>
                    <span class="status-badge ${statusClass}">
                        ${vehicle.status.charAt(0).toUpperCase() + vehicle.status.slice(1)}
                    </span>
                </td>
                <td>
                    <button class="btn-edit" onclick="editVehicle(${vehicle.id})">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-delete" onclick="deleteVehicle(${vehicle.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}



function deleteVehicle(id) {
    if (!confirm('Are you sure you want to delete this vehicle?')) return;

    fetch(`/admin/vehicles/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
        }
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            loadVehicles();
        }
    })
    .catch(err => console.error(err));
}

function updateVehicle(id) {
    const formData = new FormData(document.getElementById('vehicleForm'));

    // 🔥 THIS LINE FIXES EVERYTHING
    formData.append('_method', 'PUT');

    fetch(`/admin/vehicles/${id}`, {
        method: 'POST', // must be POST
        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            loadVehicles();
            alert('Vehicle updated successfully');
        }
    });
}



    </script>

</body>
</html>
