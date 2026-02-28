<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cars;
use App\Models\Pricing;
use App\Models\car_image;
use App\Models\Location;

class QRdetailsController extends Controller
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
        return view('admin.qrcode.index', compact('cars','location'));
        
    }
    public function store(Request $request)
    {
        $cars = cars::all();
        $location = Location::all();
        $carId = $request->regNo;
        return view('admin.qrcode.index', compact('carId', 'location', 'cars'));
    }
}
