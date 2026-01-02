<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOfferRequest;
use App\Models\Offer;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'offers' => Offer::latest()->get(),
        ]);
    }

    public function store(StoreOfferRequest $request): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('offers', 'public');
        }

        $offer = Offer::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Offer added successfully',
            'offer' => $offer,
        ], 201);
    }

    public function show(Offer $offer = null): JsonResponse
    {
        if (!$offer) {
            return response()->json([
                'success' => false,
                'message' => 'Offer not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'offer' => $offer,
        ]);
    }

    public function update(StoreOfferRequest $request, Offer $offer): JsonResponse
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($offer->image) {
                Storage::disk('public')->delete($offer->image);
            }
            $data['image'] = $request->file('image')->store('offers', 'public');
        }

        $offer->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Offer updated successfully',
            'offer' => $offer,
        ]);
    }

    public function destroy(Offer $offer): JsonResponse
    {
        if ($offer->image) {
            Storage::disk('public')->delete($offer->image);
        }

        $offer->delete();

        return response()->json([
            'success' => true,
            'message' => 'Offer deleted successfully',
        ]);
    }
}
