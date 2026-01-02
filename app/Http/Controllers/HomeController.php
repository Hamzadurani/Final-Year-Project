<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;

class HomeController extends Controller
{
    public function home()
    {
        return view('index');
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function service()
    {
        return view('services');
    }

    public function fleet()
    {
        return view('ourfleets');
    }

    public function offer()
    {
        $specialTransportOffers = Offer::where('category', 'Special Transport Rental Offers')->get();
        $seasonalOffers = Offer::where('category', 'Seasonal & Festive Promotions')->get();
        $comboCorporateOffers = Offer::where('category', 'Combo & Corporate Offers')->get();

        return view('offers', compact('specialTransportOffers', 'seasonalOffers', 'comboCorporateOffers'));
    }
}
