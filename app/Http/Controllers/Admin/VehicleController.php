<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVehicleRequest;
use App\Models\Vehicle;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class VehicleController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'vehicles' => Vehicle::latest()->get(),
        ]);
    }

    public function store(StoreVehicleRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('vehicles', 'public');
        }

        if ($request->hasFile('icon')) {
            $data['icon'] = $request->file('icon')->store('vehicles', 'public');
        }

        $vehicle = Vehicle::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle added successfully',
            'vehicle' => $vehicle,
        ], 201);
    }
    // show the record
   public function show(Vehicle $vehicle = null): JsonResponse
    {
        if (!$vehicle) {
            return response()->json([
                'success' => false,
                'message' => 'Vehicle not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'vehicle' => $vehicle,
        ]);
    }

     // UPDATE ✅
   public function update(StoreVehicleRequest $request, Vehicle $vehicle): JsonResponse
{
    $data = $request->validated();

    if ($request->hasFile('image')) {
        if ($vehicle->image) {
            Storage::disk('public')->delete($vehicle->image);
        }
        $data['image'] = $request->file('image')->store('vehicles', 'public');
    }

    if ($request->hasFile('icon')) {
        if ($vehicle->icon) {
            Storage::disk('public')->delete($vehicle->icon);
        }
        $data['icon'] = $request->file('icon')->store('vehicles', 'public');
    }

    $vehicle->update($data);

    return response()->json([
        'success' => true,
        'message' => 'Vehicle updated successfully',
        'vehicle' => $vehicle,
    ]);
}

    // DELETE ✅
    public function destroy(Vehicle $vehicle): JsonResponse
    {
        $vehicle->delete();

        return response()->json([
            'success' => true,
            'message' => 'Vehicle deleted successfully',
        ]);
    }
}
?>
