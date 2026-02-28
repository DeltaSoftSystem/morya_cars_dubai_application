<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\cars;
use App\Models\Agent;
use App\Models\Branch;
use App\Models\Location;
use App\Models\Seller;
use App\Models\Pricing;
use App\Models\car_document;
use App\Models\car_image;
use Illuminate\Support\Facades\DB;
use Sabberworm\CSS\Property\Selector;
use PDF;

class DisplayController extends Controller
{
    /** 
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cars  = DB::table('cars')->paginate(1);
        return view('admin.display.index', compact('cars'));
    }
    
  public function carDisplaySearch(Request $request)
{
    $location = Location::all();
    $branch = Branch::all();
    $weekback = date('Y-m-d', time() + (60 * 60 * 24 * -7));

    // Base query for all cars with necessary joins
    $cars = DB::table('cars')
        ->join('pricings', 'pricings.carId', '=', 'cars.id')
        ->select('pricings.sellingPrice', 'cars.id', 'cars.brand', 'cars.model', 'cars.variant','cars.usedKm', 'cars.fuelType', 'cars.bookFlag', 'cars.locationId', 'cars.branchId', 'cars.status', 'cars.bookDate');

    // Apply filters for grid search
    if ($request->search == 'gridSearch') {
        $cars = $cars->where(function($query) use ($weekback) {
            $query->where('bookFlag', '=', '1')
                  ->where('status', '=', '1')
                  ->orWhere('bookDate', '>', $weekback);
        });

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
            $cars = $cars->whereBetween('sellingPrice', [$request->min_price, $request->max_price]);
        }

        $cars = $cars->simplePaginate(100);
        $image = car_image::where('main_image', 1)->get();
        return view('admin.display.single', compact('cars', 'image', 'location', 'branch'));
    }

    // Apply filters for standard search
    if ($request->brand) {
        $cars = $cars->where('brand', '=', $request->brand);
    }
    if ($request->model) {
        $cars = $cars->where('model', '=', $request->model);
    }
    if ($request->fuelType) {
        $cars = $cars->where('fuelType', '=', $request->fuelType);
    }
    if ($request->min_price && $request->max_price) {
        $cars = $cars->whereBetween('sellingPrice', [$request->min_price, $request->max_price]);
    }

    $cars = $cars->where(function($query) use ($weekback) {
        $query->where('bookFlag', '=', '1')
              ->where('status', '=', '1')
              ->orWhere('bookDate', '>', $weekback);
    });

    $cars = $cars->paginate(10);
    $image = car_image::where('main_image', 1)->get();
    return view('admin.display.index', compact('cars', 'image', 'location', 'branch'));
}

    public function specSheet($id){
        
        $cars = cars::find($id);
        $carPrice = Pricing::where('carId', $id)->first();
        $carImage = car_image::where('carId', $id)->first();
        $pdf = PDF::loadView('admin.display.specSheet', compact('cars','carPrice','carImage'));
        
        return $pdf->stream('my.pdf',array('Attachment'=>0));
    }


    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        //
    }


    public function show($id)
    {
        //
    }


    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
