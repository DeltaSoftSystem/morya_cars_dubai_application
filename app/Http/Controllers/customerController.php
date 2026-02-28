<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\car_document;
use App\Models\car_image;
use App\Models\cars;
use App\Models\Location;
use App\Models\Pricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class customerController extends Controller
{
    public function index()
    {
        return view('customer.index');
    }
    public function brand()
    {
        return view('customer.brand');
    }
    public function display($brand)
    {
        $location = Location::all();
        $branch = Branch::all();
        $weekback = date('Y-m-d', time() + (60 * 60 * 24 * -7) );
        // dd($brand);
        $cars = DB::table('cars')
        ->join('pricings', 'pricings.carId', 'cars.id')->select('pricings.sellingPrice', 'cars.id', 'cars.brand', 'cars.model', 'cars.variant', 'cars.usedKm', 'cars.fuelType',  'cars.bookFlag', 'cars.locationId', 'cars.branchId','cars.noOfOwner');
    if ($brand) {
        $cars = $cars->where('brand', 'LIKE', $brand);
    }
    $cars = $cars->where('bookFlag', '=', '1');
    $cars = $cars->where('status', '=', '1');
    $cars =$cars->orWhere('bookDate', '>', $weekback);
    if($brand){
     $cars = $cars->where('brand', 'LIKE', $brand);
    }
    $cars = $cars->get();
    $image = car_image::where('main_image', 1)->get();
    $carMultiImage = car_image::where('carId', 2)->OrderBy('main_image', 'asc')->get();
    return view('customer.display', compact('cars', 'image', 'location', 'branch', 'carMultiImage'));
    }

    public function displaySearch(Request $request)
    {
        $location = Location::all();
        $branch = Branch::all();
        $weekback = date('Y-m-d', time() + (60 * 60 * 24 * -7) );
        $cars = DB::table('cars')
                ->join('pricings', 'pricings.carId', 'cars.id')->select('pricings.sellingPrice', 'cars.id', 'cars.brand', 'cars.model', 'cars.variant',  'cars.usedKm', 'cars.fuelType',  'cars.bookFlag', 'cars.locationId', 'cars.branchId','cars.noOfOwner');
            if ($request->brand) {
                $cars = $cars->where('brand', 'LIKE', $request->brand);
            }
            if ($request->model) {
                $cars = $cars->where('model', 'LIKE', "%" . $request->model . "%");
            }
            if ($request->fuelType) {
                $cars = $cars->where('fuelType', 'LIKE', "%" . $request->fuelType . "%");
            }
            if ($request->min_price && $request->max_price) {
                $cars = $cars->where('sellingPrice', '>=', $request->min_price)
                    ->where('sellingPrice', '<=', $request->max_price);
            }
            $cars = $cars->where('bookFlag', '=', '1');
            $cars = $cars->where('status', '=', '1');
            $cars =$cars->orWhere('bookDate', '>', $weekback);
            if( $request->brand){
                $cars = $cars->where('brand', 'LIKE', $request->brand);
            }
            if( $request->model){
                $cars = $cars->where('model', 'LIKE', "%" . $request->model . "%");
            }
            if( $request->fuelType){
                $cars = $cars->where('fuelType', 'LIKE', "%" . $request->fuelType . "%");
            }
            if( $request->min_price && $request->max_price ){
                $cars = $cars->where('sellingPrice', '>=', $request->min_price)
                             ->where('sellingPrice', '<=', $request->max_price);
            }
            $cars = $cars->simplePaginate(100);

            $image = car_image::where('main_image', 1)->get();
            return view('customer.display', compact('cars', 'image', 'location', 'branch'));
    }
    public function show($id){
        $cars = cars::find($id);
        $carPrice = Pricing::where('carId', $id)->get();
        $carImage = car_image::where('carId', $id)->where('main_image', 1)->first();
        $carDoc = car_document::where('carId', $id)->get();
        $carMultiImage = car_image::where('carId', $id)->OrderBy('main_image', 'asc')->get();
        return view('customer.show', compact('id','cars','carPrice','carImage','carDoc', 'carMultiImage'));
    }
    
    public function getmultimg($id)
    {
        $carMultiImage = car_image::where('carId', $id)->OrderBy('main_image', 'asc')->get();
        return response()->json([
            'data' => $carMultiImage
          ]);
    }
}

