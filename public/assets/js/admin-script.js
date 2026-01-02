// Admin Panel JavaScript

// Tab switching functionality
document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.menu-item');
    const tabContents = document.querySelectorAll('.tab-content');

    menuItems.forEach(item => {
        item.addEventListener('click', () => {
            // Remove active class from all menu items and tab contents
            menuItems.forEach(mi => mi.classList.remove('active'));
            tabContents.forEach(tc => tc.classList.remove('active'));

            // Add active class to clicked menu item
            item.classList.add('active');

            // Show corresponding tab content
            const tabId = item.getAttribute('data-tab');
            const tabContent = document.getElementById(tabId);
            if (tabContent) {
                tabContent.classList.add('active');
                
                // Load bookings when bookings tab is activated
                if (tabId === 'bookings') {
                    loadBookings();
                }
            }
        });
    });
    
    // Booking filter functionality
    const bookingFilter = document.getElementById('bookingFilter');
    if (bookingFilter) {
        bookingFilter.addEventListener('change', function() {
            const selectedStatus = this.value;
            loadBookings(selectedStatus);
        });
    }
});

// Modal functionality
function openModal(modalId) {
    console.log('openModal called with ID:', modalId);
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        console.log('Modal found and opened:', modalId);
    } else {
        console.error('Modal not found:', modalId);
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        const activeModal = document.querySelector('.modal.active');
        if (activeModal) {
            activeModal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }
    }
});

// Toggle Sidebar for Mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    sidebar.classList.toggle('active');
}



// Vehicle Management Functions
function openAddVehicleModal() {
    const form = document.getElementById('addVehicleForm');
    if (form) {
        form.reset();
        document.getElementById('editingVehicleId').value = '';
    }
    openModal('addVehicleModal');
}

function editVehicle(vehicleId) {
    console.log('editVehicle called with ID:', vehicleId);
    
    // Save the vehicle ID in the hidden input
    document.getElementById('editingVehicleId').value = vehicleId;

    fetch(`/admin/vehicles/${vehicleId}`)
        .then(res => res.json())
        .then(response => {
            if (!response.success) {
                showAdminNotification('Vehicle not found', 'error');
                return;
            }

            const v = response.vehicle;

            // Populate the modal with vehicle data
            document.getElementById('vehicleName').value = v.name;
            document.getElementById('vehicleType').value = v.type;
            document.getElementById('vehicleModel').value = v.model;
            document.getElementById('vehicleCapacity').value = v.capacity;
            document.getElementById('dailyRate').value = v.daily_rate;
            document.getElementById('vehicleStatus').value = v.status;

            openModal('addVehicleModal');
        })
        .catch(err => console.error(err));
}


function deleteVehicle(vehicleId) {
    if (confirm('Are you sure you want to delete this vehicle?')) {
        // In a real application, this would make an API call
        console.log('Deleting vehicle:', vehicleId);
        showAdminNotification('Vehicle deleted successfully', 'success');

        // Remove from table (simulated)
        const row = document.querySelector(`tr[data-vehicle-id="${vehicleId}"]`);
        if (row) {
            row.remove();
        }
    }
}

// function saveVehicle() {
//     const form = document.getElementById('addVehicleForm');
//     const formData = new FormData(form);

//     // Validate form
//     const vehicleType = document.getElementById('vehicleType').value;
//     const vehicleModel = document.getElementById('vehicleModel').value;
//     const vehicleCapacity = document.getElementById('vehicleCapacity').value;
//     const dailyRate = document.getElementById('dailyRate').value;

//     if (!vehicleType || !vehicleModel || !vehicleCapacity || !dailyRate) {
//         showAdminNotification('Please fill in all required fields', 'error');
//         return;
//     }

//     // In a real application, this would make an API call
//     console.log('Saving vehicle:', {
//         type: vehicleType,
//         model: vehicleModel,
//         capacity: vehicleCapacity,
//         rate: dailyRate
//     });

//     showAdminNotification('Vehicle saved successfully', 'success');
//     closeModal('addVehicleModal');
//     form.reset();

//     // Refresh vehicle table (simulated)
//     refreshVehicleTable();
// }

// Booking Management Functions
function confirmBooking(bookingId) {
    if (confirm('Are you sure you want to confirm this booking?')) {
        console.log('Confirming booking:', bookingId);
        showAdminNotification('Booking confirmed successfully', 'success');

        // Update status in table
        const statusElement = document.querySelector(`tr[data-booking-id="${bookingId}"] .status-badge`);
        if (statusElement) {
            statusElement.textContent = 'Confirmed';
            statusElement.className = 'status-badge confirmed';
        }
    }
}

function cancelBooking(bookingId) {
    if (confirm('Are you sure you want to cancel this booking?')) {
        console.log('Cancelling booking:', bookingId);
        showAdminNotification('Booking cancelled successfully', 'warning');

        // Update status in table
        const statusElement = document.querySelector(`tr[data-booking-id="${bookingId}"] .status-badge`);
        if (statusElement) {
            statusElement.textContent = 'Cancelled';
            statusElement.className = 'status-badge cancelled';
        }
    }
}

function viewBooking(bookingId) {
    console.log('Viewing booking details:', bookingId);
    showAdminNotification('Booking details loaded', 'info');
}

// Service Management Functions
function openAddServiceModal() {
    const modalTitle = document.getElementById('serviceModalTitle');
    if (modalTitle) {
        modalTitle.textContent = 'Add New Service';
    }
    const form = document.getElementById('addServiceForm');
    if (form) {
        form.reset();
    }
    openModal('addServiceModal');
}

function editService(serviceId) {
    console.log('editService called with ID:', serviceId);
    
    // Save the service ID in the hidden input
    document.getElementById('editingServiceId').value = serviceId;

    fetch(`/admin/services/${serviceId}`)
        .then(res => res.json())
        .then(response => {
            if (!response.success) {
                showAdminNotification('Service not found', 'error');
                return;
            }

            const s = response.service;

            // Update modal title
            const modalTitle = document.getElementById('serviceModalTitle');
            if (modalTitle) {
                modalTitle.textContent = 'Edit Service';
            }

            // Populate the modal with service data
            document.getElementById('serviceName').value = s.name;
            document.getElementById('serviceCategory').value = s.category;
            document.getElementById('serviceDescription').value = s.description;
            document.getElementById('servicePrice').value = s.price;
            document.getElementById('serviceAvailability').value = s.availability;

            openModal('addServiceModal');
        })
        .catch(err => {
            console.error(err);
            showAdminNotification('Error loading service data', 'error');
        });
}

function saveService() {
    const serviceId = document.getElementById('editingServiceId').value;
    const form = document.getElementById('addServiceForm');
    const formData = new FormData(form);

    // Validate required fields
    const serviceName = document.getElementById('serviceName').value;
    const serviceCategory = document.getElementById('serviceCategory').value;
    const serviceDescription = document.getElementById('serviceDescription').value;
    const servicePrice = document.getElementById('servicePrice').value;
    const serviceAvailability = document.getElementById('serviceAvailability').value;

    if (!serviceName || !serviceCategory || !serviceDescription || !servicePrice || serviceAvailability === '') {
        alert('Please fill in all required fields');
        return;
    }

    // Convert availability to boolean
    formData.set('availability', serviceAvailability === '1');

    let url = '/admin/services';
    if (serviceId) {
        url = `/admin/services/${serviceId}`;
        formData.append('_method', 'PUT');
    }

    console.log('Sending request to:', url);
    console.log('FormData:', Array.from(formData.entries()));

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => {
        console.log('Response status:', res.status);
        console.log('Response headers:', res.headers);
        
        if (!res.ok) {
            return res.text().then(text => {
                console.log('Error response:', text);
                throw new Error(`HTTP ${res.status}: ${text}`);
            });
        }
        return res.json();
    })
    .then(response => {
        console.log('Response:', response);
        if (response.success) {
            alert(response.message);
            closeModal('addServiceModal');
            form.reset();
            document.getElementById('editingServiceId').value = '';
            // loadServices(); // Uncomment if you have this function
        } else {
            alert('Something went wrong: ' + (response.message || 'Unknown error'));
        }
    })
    .catch(err => {
        console.error('Fetch error:', err);
        alert('Error saving service: ' + err.message);
    });
}

// Offer Management Functions
function openAddOfferModal() {
    const modalTitle = document.getElementById('offerModalTitle');
    if (modalTitle) {
        modalTitle.textContent = 'Add New Offer';
    }
    const form = document.getElementById('addOfferForm');
    if (form) {
        form.reset();
    }
    openModal('addOfferModal');
}

function editOffer(offerId) {
    console.log('editOffer called with ID:', offerId);
    
    // Save the offer ID in the hidden input
    document.getElementById('editingOfferId').value = offerId;

    fetch(`/admin/offers/${offerId}`)
        .then(res => res.json())
        .then(response => {
            if (!response.success) {
                showAdminNotification('Offer not found', 'error');
                return;
            }

            const o = response.offer;

            // Update modal title
            const modalTitle = document.getElementById('offerModalTitle');
            if (modalTitle) {
                modalTitle.textContent = 'Edit Offer';
            }

            // Populate the modal with offer data
            document.getElementById('offerTitle').value = o.title;
            document.getElementById('offerDescription').value = o.description;
            document.getElementById('offerCategory').value = o.category;
            document.getElementById('offerDiscount').value = o.discount_percentage;
            document.getElementById('offerPrice').value = o.price;
            document.getElementById('offerStartDate').value = o.start_date;
            document.getElementById('offerEndDate').value = o.end_date;

            openModal('addOfferModal');
        })
        .catch(err => {
            console.error(err);
            showAdminNotification('Error loading offer data', 'error');
        });
}

function saveOffer() {
    const offerId = document.getElementById('editingOfferId').value;
    const form = document.getElementById('addOfferForm');
    const formData = new FormData(form);

    // Validate required fields
    const offerTitle = document.getElementById('offerTitle').value;
    const offerDescription = document.getElementById('offerDescription').value;
    const offerDiscount = document.getElementById('offerDiscount').value;
    const offerPrice = document.getElementById('offerPrice').value;
    const offerStartDate = document.getElementById('offerStartDate').value;
    const offerEndDate = document.getElementById('offerEndDate').value;

    if (!offerTitle || !offerDescription || !offerDiscount || !offerPrice || !offerStartDate || !offerEndDate) {
        alert('Please fill in all required fields');
        return;
    }

    // Validate dates
    if (new Date(offerEndDate) <= new Date(offerStartDate)) {
        alert('End date must be after start date');
        return;
    }

    let url = '/admin/offers';
    if (offerId) {
        url = `/admin/offers/${offerId}`;
        formData.append('_method', 'PUT');
    }

    fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            alert(response.message);
            closeModal('addOfferModal');
            form.reset();
            document.getElementById('editingOfferId').value = '';
            // loadOffers(); // Uncomment if you have this function
        } else {
            alert('Something went wrong');
        }
    })
    .catch(err => console.error(err));
}

// Booking Management Functions
let allBookings = [];

function loadBookings(statusFilter = '') {
    console.log('loadBookings called with filter:', statusFilter);
    let url = '/admin/bookings';
    if (statusFilter) {
        url += `?status=${statusFilter}`;
    }
    
    fetch(url)
        .then(res => {
            console.log('Response status:', res.status);
            return res.json();
        })
        .then(response => {
            console.log('Response data:', response);
            if (response.success) {
                allBookings = response.bookings;
                console.log('Bookings loaded:', allBookings);
                renderBookings(allBookings);
            } else {
                console.error('Response not successful:', response);
            }
        })
        .catch(err => {
            console.error('Error loading bookings:', err);
        });
}

// Manual test function
function testBookings() {
    console.log('Manual test - calling loadBookings');
    loadBookings();
}

function renderBookings(bookings) {
    const tbody = document.getElementById('bookingsTable');
    tbody.innerHTML = '';

    if (bookings.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align: center;">No bookings found</td></tr>';
        return;
    }

    bookings.forEach((booking, index) => {
        const bookingNumber = `B${String(booking.id).padStart(3, '0')}`;
        const statusClass = booking.status.toLowerCase();
        
        // Format date to day/month/year
        const formattedDate = new Date(booking.pickup_date).toLocaleDateString('en-GB');

        tbody.innerHTML += `
            <tr>
                <td>${bookingNumber}</td>
                <td>${booking.vehicle_type}</td>
                <td>${booking.pickup_location}</td>
                <td>${booking.dropoff_location}</td>
                <td>${formattedDate}</td>
                <td>
                    <span class="status-badge ${statusClass}">
                        ${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}
                    </span>
                </td>
                <td>
                    ${getBookingActions(booking)}
                </td>
            </tr>
        `;
    });
}

function getBookingActions(booking) {
    let actions = '';
    
    if (booking.status === 'pending') {
        actions += `
            <button class="btn-confirm" onclick="updateBookingStatus(${booking.id}, 'confirmed')" title="Confirm">
                <i class="fas fa-check"></i>
            </button>
            <button class="btn-cancel" onclick="updateBookingStatus(${booking.id}, 'cancelled')" title="Cancel">
                <i class="fas fa-times"></i>
            </button>
        `;
    } else if (booking.status === 'confirmed') {
        actions += `
            <button class="btn-complete" onclick="updateBookingStatus(${booking.id}, 'completed')" title="Complete">
                <i class="fas fa-check-double"></i>
            </button>
            <button class="btn-cancel" onclick="updateBookingStatus(${booking.id}, 'cancelled')" title="Cancel">
                <i class="fas fa-times"></i>
            </button>
        `;
    } else if (booking.status === 'completed') {
        // Show delete button for completed bookings
        actions += `
            <button class="btn-delete" onclick="deleteBooking(${booking.id})" title="Delete">
                <i class="fas fa-trash"></i>
            </button>
        `;
    } else if (booking.status === 'cancelled') {
        // No actions for cancelled bookings
        actions = '<span style="color: #999;">No actions</span>';
    }
    
    return actions;
}

function updateBookingStatus(bookingId, newStatus) {
    const formData = new FormData();
    formData.append('status', newStatus);
    formData.append('_method', 'PUT');

    fetch(`/admin/bookings/${bookingId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: formData
    })
    .then(res => res.json())
    .then(response => {
        if (response.success) {
            showAdminNotification(`Booking ${newStatus} successfully`, 'success');
            loadBookings();
        } else {
            showAdminNotification('Something went wrong', 'error');
        }
    })
    .catch(err => {
        console.error(err);
        showAdminNotification('Error updating booking', 'error');
    });
}

function viewBooking(bookingId) {
    fetch(`/admin/bookings/${bookingId}`)
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const booking = response.booking;
                
                // Update modal content
                document.getElementById('viewBookingId').textContent = `B${String(bookingId).padStart(3, '0')}`;
                document.getElementById('viewCustomerName').textContent = booking.customer_name;
                document.getElementById('viewCustomerPhone').textContent = booking.phone_number;
                document.getElementById('viewCustomerEmail').textContent = booking.email || 'Not provided';
                document.getElementById('viewVehicleType').textContent = booking.vehicle_type;
                document.getElementById('viewDistance').textContent = booking.distance || 'Not specified';
                document.getElementById('viewCapacity').textContent = booking.capacity || 'Not specified';
                document.getElementById('viewFrequency').textContent = booking.frequency || 'Not specified';
                document.getElementById('viewAirConditioned').textContent = booking.air_conditioned || 'AC';
                document.getElementById('viewDriverOption').textContent = booking.driver_option || 'With Driver';
                document.getElementById('viewPickupLocation').textContent = booking.pickup_location;
                document.getElementById('viewDropoffLocation').textContent = booking.dropoff_location;
                document.getElementById('viewPickupDate').textContent = booking.pickup_date;
                document.getElementById('viewReturnDate').textContent = booking.return_date || 'Not specified';
                document.getElementById('viewSpecialRequirements').textContent = booking.special_requirements || 'None';
                document.getElementById('viewBookingStatus').textContent = booking.status.charAt(0).toUpperCase() + booking.status.slice(1);
                
                openModal('viewBookingModal');
            }
        })
        .catch(err => {
            console.error(err);
            showAdminNotification('Error loading booking details', 'error');
        });
}

function deleteBooking(bookingId) {
    if (confirm('Are you sure you want to delete this booking?')) {
        fetch(`/admin/bookings/${bookingId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                showAdminNotification('Booking deleted successfully', 'success');
                loadBookings();
            } else {
                showAdminNotification('Something went wrong', 'error');
            }
        })
        .catch(err => {
            console.error(err);
            showAdminNotification('Error deleting booking', 'error');
        });
    }
}

// Customer Management Functions
let allCustomers = [];

function loadCustomers() {
    fetch('/admin/bookings')
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                // Extract unique customers from bookings
                const uniqueCustomers = [];
                const customerMap = new Map();
                
                response.bookings.forEach(booking => {
                    const key = `${booking.customer_name}_${booking.phone_number}`;
                    if (!customerMap.has(key)) {
                        customerMap.set(key, {
                            id: booking.id,
                            customer_name: booking.customer_name,
                            phone_number: booking.phone_number,
                            email: booking.email,
                            total_bookings: 1,
                            last_booking: booking.pickup_date,
                            preferred_vehicle: booking.vehicle_type
                        });
                    } else {
                        const customer = customerMap.get(key);
                        customer.total_bookings += 1;
                        if (new Date(booking.pickup_date) > new Date(customer.last_booking)) {
                            customer.last_booking = booking.pickup_date;
                        }
                    }
                });
                
                allCustomers = Array.from(customerMap.values());
                renderCustomers(allCustomers);
            }
        })
        .catch(err => console.error(err));
}

function renderCustomers(customers) {
    const tbody = document.getElementById('customersTable');
    if (!tbody) return;
    
    tbody.innerHTML = '';

    if (customers.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" style="text-align: center;">No customers found</td></tr>';
        return;
    }

    customers.forEach((customer, index) => {
        const customerNumber = `C${String(index + 1).padStart(3, '0')}`;
        
        // Format date to day/month/year
        const formattedDate = new Date(customer.last_booking).toLocaleDateString('en-GB');

        tbody.innerHTML += `
            <tr>
                <td>${customerNumber}</td>
                <td>${customer.customer_name}</td>
                <td>${customer.phone_number}</td>
                <td>${customer.email || 'Not provided'}</td>
                <td>${customer.total_bookings}</td>
                <td>${formattedDate}</td>
                <td>
                    <button class="btn-view" onclick="viewCustomerDetails('${customer.customer_name}', '${customer.phone_number}')" title="View Details">
                        <i class="fas fa-eye"></i>
                    </button>
                </td>
            </tr>
        `;
    });
}

function viewCustomerDetails(customerName, phoneNumber) {
    // Find all bookings for this customer
    fetch('/admin/bookings')
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const customerBookings = response.bookings.filter(
                    booking => booking.customer_name === customerName && booking.phone_number === phoneNumber
                );
                
                // Create a simple modal or alert to show customer details
                let bookingDetails = `Customer: ${customerName}\nPhone: ${phoneNumber}\n\nBookings:\n`;
                customerBookings.forEach((booking, index) => {
                    // Format date to day/month/year
                    const formattedDate = new Date(booking.pickup_date).toLocaleDateString('en-GB');
                    bookingDetails += `${index + 1}. ${booking.vehicle_type} - ${formattedDate} (${booking.status})\n`;
                });
                
                alert(bookingDetails);
            }
        })
        .catch(err => {
            console.error(err);
            showAdminNotification('Error loading customer details', 'error');
        });
}

// Dashboard Statistics Functions
function loadDashboardStats() {
    fetch('/dashboard/stats')
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const stats = response.stats;
                
                // Update main statistics
                document.getElementById('totalVehicles').textContent = stats.total_vehicles;
                document.getElementById('activeBookings').textContent = stats.active_bookings;
                document.getElementById('totalCustomers').textContent = stats.total_customers;
                document.getElementById('monthlyRevenue').textContent = `AED ${stats.monthly_revenue.toLocaleString()}`;
                
                // Update vehicle status
                updateVehicleStatus(response.vehicle_status);
                
                // Update recent bookings
                updateRecentBookings(response.recent_bookings);
            }
        })
        .catch(err => {
            console.error('Error loading dashboard stats:', err);
            // Show default values on error
            document.getElementById('totalVehicles').textContent = '0';
            document.getElementById('activeBookings').textContent = '0';
            document.getElementById('totalCustomers').textContent = '0';
            document.getElementById('monthlyRevenue').textContent = 'AED 0';
        });
}

function updateVehicleStatus(vehicleStatus) {
    const container = document.getElementById('vehicleStatus');
    container.innerHTML = `
        <div class="status-item">
            <span class="status-label">Available</span>
            <span class="status-count available">${vehicleStatus.available}</span>
        </div>
        <div class="status-item">
            <span class="status-label">Booked</span>
            <span class="status-count booked">${vehicleStatus.booked}</span>
        </div>
    `;
}

function updateRecentBookings(recentBookings) {
    const container = document.getElementById('recentBookings');
    
    if (recentBookings.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #999;">No recent bookings</p>';
        return;
    }
    
    container.innerHTML = recentBookings.map(booking => {
        const formattedDate = new Date(booking.pickup_date).toLocaleDateString('en-GB');
        const statusClass = booking.status.toLowerCase();
        
        return `
            <div class="booking-item">
                <div class="booking-info">
                    <strong>${booking.customer_name}</strong>
                    <span>${booking.vehicle_type} - ${formattedDate}</span>
                </div>
                <div class="booking-status ${statusClass}">${booking.status.charAt(0).toUpperCase() + booking.status.slice(1)}</div>
            </div>
        `;
    }).join('');
}

// Reports & Analytics Functions
function loadReportsAnalytics() {
    fetch('/reports/analytics')
        .then(res => res.json())
        .then(response => {
            if (response.success) {
                const data = response.data;
                
                // Update Revenue Chart
                updateRevenueChart(data.revenue_analytics);
                
                // Update Booking Trends Chart
                updateBookingChart(data.booking_trends);
                
                // Update Vehicle Utilization Chart
                updateVehicleChart(data.vehicle_utilization);
                
                // Update Customer Satisfaction
                updateSatisfactionStats(data.customer_satisfaction);
            }
        })
        .catch(err => {
            console.error('Error loading reports analytics:', err);
        });
}

function updateRevenueChart(revenueData) {
    const canvas = document.getElementById('revenueCanvas');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    const labels = revenueData.map(item => item.month);
    const values = revenueData.map(item => item.revenue);
    
    // Simple bar chart implementation
    canvas.width = canvas.parentElement.offsetWidth - 40;
    canvas.height = 200;
    
    const maxValue = Math.max(...values, 1);
    const barWidth = canvas.width / labels.length * 0.6;
    const spacing = canvas.width / labels.length * 0.4;
    
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    values.forEach((value, index) => {
        const barHeight = (value / maxValue) * (canvas.height - 40);
        const x = index * (barWidth + spacing) + spacing/2;
        const y = canvas.height - barHeight - 20;
        
        // Draw bar
        ctx.fillStyle = '#4CAF50';
        ctx.fillRect(x, y, barWidth, barHeight);
        
        // Draw label
        ctx.fillStyle = '#666';
        ctx.font = '10px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(labels[index], x + barWidth/2, canvas.height - 5);
        
        // Draw value
        ctx.fillText(`AED ${value}`, x + barWidth/2, y - 5);
    });
}

function updateBookingChart(bookingData) {
    const canvas = document.getElementById('bookingCanvas');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    const labels = bookingData.map(item => item.month);
    const values = bookingData.map(item => item.bookings);
    
    canvas.width = canvas.parentElement.offsetWidth - 40;
    canvas.height = 200;
    
    const maxValue = Math.max(...values, 1);
    const barWidth = canvas.width / labels.length * 0.6;
    const spacing = canvas.width / labels.length * 0.4;
    
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    values.forEach((value, index) => {
        const barHeight = (value / maxValue) * (canvas.height - 40);
        const x = index * (barWidth + spacing) + spacing/2;
        const y = canvas.height - barHeight - 20;
        
        // Draw bar
        ctx.fillStyle = '#2196F3';
        ctx.fillRect(x, y, barWidth, barHeight);
        
        // Draw label
        ctx.fillStyle = '#666';
        ctx.font = '10px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(labels[index], x + barWidth/2, canvas.height - 5);
        
        // Draw value
        ctx.fillText(value, x + barWidth/2, y - 5);
    });
}

function updateVehicleChart(vehicleData) {
    const canvas = document.getElementById('vehicleCanvas');
    if (!canvas) return;
    
    const ctx = canvas.getContext('2d');
    
    canvas.width = canvas.parentElement.offsetWidth - 40;
    canvas.height = 200;
    
    const centerX = canvas.width / 2;
    const centerY = canvas.height / 2;
    const radius = Math.min(centerX, centerY) - 20;
    
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    const data = [
        { label: 'Available', value: vehicleData.available, color: '#4CAF50' },
        { label: 'Booked', value: vehicleData.booked, color: '#FF9800' },
        { label: 'Maintenance', value: vehicleData.maintenance, color: '#F44336' }
    ];
    
    const total = data.reduce((sum, item) => sum + item.value, 0);
    let currentAngle = -Math.PI / 2;
    
    data.forEach((segment, index) => {
        const sliceAngle = (segment.value / total) * 2 * Math.PI;
        
        // Draw pie slice
        ctx.beginPath();
        ctx.arc(centerX, centerY, radius, currentAngle, currentAngle + sliceAngle);
        ctx.lineTo(centerX, centerY);
        ctx.fillStyle = segment.color;
        ctx.fill();
        
        // Draw label
        const labelAngle = currentAngle + sliceAngle / 2;
        const labelX = centerX + Math.cos(labelAngle) * (radius / 2);
        const labelY = centerY + Math.sin(labelAngle) * (radius / 2);
        
        ctx.fillStyle = 'white';
        ctx.font = '12px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(`${segment.label}`, labelX, labelY - 5);
        ctx.fillText(`${segment.value.toFixed(1)}%`, labelX, labelY + 10);
        
        currentAngle += sliceAngle;
    });
}

function updateSatisfactionStats(satisfactionData) {
    const container = document.getElementById('satisfactionStats');
    if (!container) return;
    
    container.innerHTML = `
        <div class="rating-item">
            <span>5 Stars</span>
            <div class="rating-bar">
                <div class="rating-fill" style="width: ${satisfactionData['5_stars']}%"></div>
            </div>
            <span>${satisfactionData['5_stars']}%</span>
        </div>
        <div class="rating-item">
            <span>4 Stars</span>
            <div class="rating-bar">
                <div class="rating-fill" style="width: ${satisfactionData['4_stars']}%"></div>
            </div>
            <span>${satisfactionData['4_stars']}%</span>
        </div>
        <div class="rating-item">
            <span>3 Stars</span>
            <div class="rating-bar">
                <div class="rating-fill" style="width: ${satisfactionData['3_stars']}%"></div>
            </div>
            <span>${satisfactionData['3_stars']}%</span>
        </div>
        <div class="rating-item">
            <span>2 Stars</span>
            <div class="rating-bar">
                <div class="rating-fill" style="width: ${satisfactionData['2_stars']}%"></div>
            </div>
            <span>${satisfactionData['2_stars']}%</span>
        </div>
        <div class="rating-item">
            <span>1 Star</span>
            <div class="rating-bar">
                <div class="rating-fill" style="width: ${satisfactionData['1_star']}%"></div>
            </div>
            <span>${satisfactionData['1_star']}%</span>
        </div>
    `;
}

function exportReport() {
    // Simple export functionality
    showAdminNotification('Report exported successfully!', 'success');
    
    // In a real application, this would generate and download a PDF/Excel report
    console.log('Exporting report...');
}

// Load reports when reports tab is clicked
document.addEventListener('DOMContentLoaded', function() {
    // Load dashboard statistics
    loadDashboardStats();
    
    // Load bookings when bookings tab is clicked
    const bookingsTab = document.querySelector('[data-tab="bookings"]');
    if (bookingsTab) {
        bookingsTab.addEventListener('click', loadBookings);
    }
    
    // Load customers when customers tab is clicked
    const customersTab = document.querySelector('[data-tab="customers"]');
    if (customersTab) {
        customersTab.addEventListener('click', loadCustomers);
    }
    
    // Load reports when reports tab is clicked
    const reportsTab = document.querySelector('[data-tab="reports"]');
    if (reportsTab) {
        reportsTab.addEventListener('click', loadReportsAnalytics);
    }
});

function rejectReview(reviewId) {
    if (confirm('Are you sure you want to reject this review?')) {
        showAdminNotification('Review rejected successfully', 'warning');
        // In a real application, send API request here
    }
}

function deleteReview(reviewId) {
    if (confirm('Are you sure you want to delete this review? This action cannot be undone.')) {
        showAdminNotification('Review deleted successfully', 'success');
        // In a real application, send API request here
    }
}

function updateCustomer() {
    const form = document.getElementById('editCustomerForm');
    if (!form) return;

    showAdminNotification('Customer updated successfully', 'success');
    closeModal('editCustomerModal');
}

function editCustomer(customerId) {
    showAdminNotification('Edit customer functionality coming soon', 'info');
    console.log('editCustomer called with ID:', customerId);
    // In a real application, load customer data here
    console.log('Editing customer:', customerId);
    
    // For demo purposes, we'll just open the modal
    // In a real app, you would fetch customer data and populate the form
    openModal('editCustomerModal');
}

// Notification System for Admin
function showAdminNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `admin-notification admin-notification-${type}`;
    notification.innerHTML = `
        <div class="admin-notification-content">
            <i class="fas fa-${getNotificationIcon(type)}"></i>
            <span>${message}</span>
            <button class="admin-notification-close" onclick="this.parentElement.parentElement.remove()">
                <i class="fas fa-times"></i>
            </button>
        </div>
    `;

    // Add styles
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        background: ${getNotificationColor(type)};
        color: white;
        padding: 15px 20px;
        border-radius: 10px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        z-index: 2000;
        max-width: 400px;
        animation: slideInRight 0.3s ease;
    `;

    document.body.appendChild(notification);

    // Auto remove after 4 seconds
    setTimeout(() => {
        if (notification.parentElement) {
            notification.remove();
        }
    }, 4000);
}

function getNotificationIcon(type) {
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        warning: 'exclamation-triangle',
        info: 'info-circle'
    };
    return icons[type] || 'info-circle';
}

function getNotificationColor(type) {
    const colors = {
        success: '#10b981',
        error: '#ef4444',
        warning: '#f59e0b',
        info: '#3b82f6'
    };
    return colors[type] || '#3b82f6';
}

// Table filtering and search
document.addEventListener('DOMContentLoaded', function() {
 

    // Customer search
    const customerSearch = document.querySelector('#customers .search-input');
    if (customerSearch) {
        customerSearch.addEventListener('input', searchCustomers);
    }

    // Report filter
    const reportFilter = document.querySelector('#reports .filter-select');
    if (reportFilter) {
        reportFilter.addEventListener('change', filterReports);
    }
});


function searchCustomers() {
    const searchTerm = document.querySelector('#customers .search-input').value.toLowerCase();
    const rows = document.querySelectorAll('#customersTable tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

function filterReports() {
    const filterValue = document.querySelector('#reports .filter-select').value;
    console.log('Filtering reports by:', filterValue);
    showAdminNotification(`Reports filtered by ${filterValue}`, 'info');
}

// Export functionality
function exportReport() {
    console.log('Exporting report...');
    showAdminNotification('Report exported successfully', 'success');

    // In a real application, this would generate and download a file
    // For demo purposes, we'll simulate the download
    setTimeout(() => {
        const link = document.createElement('a');
        link.href = 'data:text/csv;charset=utf-8,Report,Data\nSample,Data';
        link.download = 'transport_report.csv';
        link.click();
    }, 1000);
}

// Add export functionality to export button
document.addEventListener('DOMContentLoaded', function() {
    const exportBtn = document.querySelector('#reports .btn-primary');
    if (exportBtn) {
        exportBtn.addEventListener('click', exportReport);
    }
});

// Simulated data refresh functions
function refreshVehicleTable() {
    console.log('Refreshing vehicle table...');
    // In a real application, this would fetch new data from the API
    showAdminNotification('Vehicle table refreshed', 'info');
}

function refreshBookingTable() {
    console.log('Refreshing booking table...');
    // In a real application, this would fetch new data from the API
    showAdminNotification('Booking table refreshed', 'info');
}

// Dashboard statistics animation removed - stats should remain static

// Form validation helpers
function validateForm(formId) {
    const form = document.getElementById(formId);
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;

    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.style.borderColor = '#ef4444';
            isValid = false;
        } else {
            field.style.borderColor = '#e5e7eb';
        }
    });

    return isValid;
}

// File upload handling
function handleFileUpload(input, callback) {
    const file = input.files[0];
    if (file) {
        // Validate file type and size
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        const maxSize = 5 * 1024 * 1024; // 5MB

        if (!allowedTypes.includes(file.type)) {
            showAdminNotification('Please select a valid image file (JPEG, PNG, GIF)', 'error');
            input.value = '';
            return;
        }

        if (file.size > maxSize) {
            showAdminNotification('File size must be less than 5MB', 'error');
            input.value = '';
            return;
        }

        // Process the file
        const reader = new FileReader();
        reader.onload = function(e) {
            if (callback) {
                callback(e.target.result);
            }
        };
        reader.readAsDataURL(file);
    }
}

// Add file upload handling to vehicle image input
document.addEventListener('DOMContentLoaded', function() {
    const vehicleImageInput = document.getElementById('vehicleImage');
    if (vehicleImageInput) {
        vehicleImageInput.addEventListener('change', function() {
            handleFileUpload(this, function(imageData) {
                console.log('Image uploaded:', imageData);
                showAdminNotification('Image uploaded successfully', 'success');
            });
        });
    }
});

// Responsive sidebar toggle for mobile
function toggleSidebar() {
    const sidebar = document.querySelector('.admin-sidebar');
    sidebar.classList.toggle('active');
}

// Add mobile menu toggle if needed
document.addEventListener('DOMContentLoaded', function() {
    // Add mobile menu toggle button if screen is small
    if (window.innerWidth <= 768) {
        const navContainer = document.querySelector('.nav-container');
        const toggleBtn = document.createElement('button');
        toggleBtn.className = 'sidebar-toggle';
        toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
        toggleBtn.onclick = toggleSidebar;
        navContainer.appendChild(toggleBtn);
    }
});

// Add CSS for admin notifications
const adminStyle = document.createElement('style');
adminStyle.textContent = `
    .admin-notification-content {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .admin-notification-close {
        background: none;
        border: none;
        color: white;
        cursor: pointer;
        margin-left: auto;
    }

    .sidebar-toggle {
        display: none;
        background: none;
        border: none;
        color: white;
        font-size: 20px;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .sidebar-toggle {
            display: block;
        }
    }
`;
document.head.appendChild(adminStyle);
