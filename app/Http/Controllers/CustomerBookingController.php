<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerBookingRequest;
use App\Models\CustomerBooking;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerBookingController extends Controller
{
    public function store(StoreCustomerBookingRequest $request): JsonResponse
    {
        try {
            // Log the incoming data
            \Log::info('Booking request data:', $request->validated());
            
            $booking = CustomerBooking::create($request->validated());
            
            // Log the created booking
            \Log::info('Booking created:', $booking->toArray());

            return response()->json([
                'success' => true,
                'message' => 'Booking submitted successfully! We will contact you soon.',
                'booking' => $booking,
            ], 201);
        } catch (\Exception $e) {
            // Log any errors
            \Log::error('Booking creation failed:', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to create booking: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function index(Request $request): JsonResponse
    {
        $query = CustomerBooking::latest();
        
        // Apply status filter if provided
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        return response()->json([
            'success' => true,
            'bookings' => $query->get(),
        ]);
    }

    public function show(CustomerBooking $booking): JsonResponse
    {
        return response()->json([
            'success' => true,
            'booking' => $booking,
        ]);
    }

    public function update(Request $request, CustomerBooking $booking): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,cancelled,completed'],
            'total_price' => ['nullable', 'numeric', 'min:0'],
        ]);

        $booking->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Booking updated successfully',
            'booking' => $booking,
        ]);
    }

    public function destroy(CustomerBooking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json([
            'success' => true,
            'message' => 'Booking deleted successfully',
        ]);
    }

    public function dashboardStats(): JsonResponse
    {
        $totalVehicles = Vehicle::count();
        $activeBookings = CustomerBooking::whereIn('status', ['pending', 'confirmed'])->count();
        $totalCustomers = CustomerBooking::distinct('customer_name')->count('customer_name');
        $monthlyRevenue = CustomerBooking::whereMonth('pickup_date', now()->month)
            ->whereYear('pickup_date', now()->year)
            ->whereNotNull('total_price')
            ->sum('total_price');

        // Vehicle status counts
        $availableVehicles = Vehicle::where('status', 'available')->count();
        $bookedVehicles = Vehicle::where('status', 'booked')->count();

        // Recent bookings (last 5)
        $recentBookings = CustomerBooking::latest()
            ->take(5)
            ->get(['id', 'customer_name', 'vehicle_type', 'pickup_date', 'status']);

        return response()->json([
            'success' => true,
            'stats' => [
                'total_vehicles' => $totalVehicles,
                'active_bookings' => $activeBookings,
                'total_customers' => $totalCustomers,
                'monthly_revenue' => $monthlyRevenue,
            ],
            'vehicle_status' => [
                'available' => $availableVehicles,
                'booked' => $bookedVehicles,
            ],
            'recent_bookings' => $recentBookings,
        ]);
    }

    public function reportsAnalytics(): JsonResponse
    {
        // Revenue Analytics - Monthly revenue for last 6 months
        $revenueData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenue = CustomerBooking::whereMonth('pickup_date', $month->month)
                ->whereYear('pickup_date', $month->year)
                ->whereNotNull('total_price')
                ->sum('total_price');
            $revenueData[] = [
                'month' => $month->format('M Y'),
                'revenue' => $revenue
            ];
        }

        // Booking Trends - Monthly booking counts for last 6 months
        $bookingData = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $bookings = CustomerBooking::whereMonth('pickup_date', $month->month)
                ->whereYear('pickup_date', $month->year)
                ->count();
            $bookingData[] = [
                'month' => $month->format('M Y'),
                'bookings' => $bookings
            ];
        }

        // Vehicle Utilization
        $totalVehicles = Vehicle::count();
        $availableVehicles = Vehicle::where('status', 'available')->count();
        $bookedVehicles = Vehicle::where('status', 'booked')->count();
        $maintenanceVehicles = Vehicle::where('status', 'maintenance')->count();

        $vehicleUtilization = [
            'available' => $totalVehicles > 0 ? ($availableVehicles / $totalVehicles) * 100 : 0,
            'booked' => $totalVehicles > 0 ? ($bookedVehicles / $totalVehicles) * 100 : 0,
            'maintenance' => $totalVehicles > 0 ? ($maintenanceVehicles / $totalVehicles) * 100 : 0,
        ];

        // Customer Satisfaction (mock data since we don't have reviews table)
        $satisfactionData = [
            '5_stars' => 85,
            '4_stars' => 12,
            '3_stars' => 3,
            '2_stars' => 0,
            '1_star' => 0,
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'revenue_analytics' => $revenueData,
                'booking_trends' => $bookingData,
                'vehicle_utilization' => $vehicleUtilization,
                'customer_satisfaction' => $satisfactionData,
            ]
        ]);
    }
}
