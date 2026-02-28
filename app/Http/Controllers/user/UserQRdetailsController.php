<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\car_image;
use App\Models\cars;
use App\Models\Location;
use App\Models\Pricing;
use Illuminate\Http\Request;

class UserQRdetailsController extends Controller
{
    public function showData($id)
    {
        // dd($id);
        $cars = cars::find($id);
        $carPrice = Pricing::where('carId', $id)->get();
        $carImage = car_image::where('carId', $id)->first();
        // $carDoc = car_document::where('carId', $id)->get();        
        return view('carDetails', compact('id','cars','carPrice','carImage'));
    }
    public function index()
    {
        $cars = cars::all();
        $location = Location::all();
        return view('user.qrcode.index', compact('cars','location'));
        
    }
    public function store(Request $request)
    {
        $cars = cars::all();
        $location = Location::all();
        $carId = $request->regNo;
        return view('user.qrcode.index', compact('carId', 'location', 'cars'));
    }
}
