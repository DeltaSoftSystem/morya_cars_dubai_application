<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\car_image;
use App\Models\cars;
use App\Models\Location;
use App\Models\Pricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF;

class UserDisplayController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
 
        $cars = DB::table('cars')
            ->join('pricings', 'pricings.carId', 'cars.id')->select('pricings.sellingPrice', 'cars.id', 'cars.brand', 'cars.model', 'cars.variant',  'cars.usedKm', 'cars.fuelType', 'cars.bookFlag', 'cars.locationId', 'cars.branchId');
        $cars = $cars->where('bookFlag', '=', '1');
        $cars = $cars->where('status', '=', '1');
        $cars = $cars->paginate(10);
        $image = car_image::distinct('carId')->pluck('images', 'carId');
        $location = Location::all();
        
        $branch = Branch::all();
        return view('user.display.index', compact('cars', 'image', 'location', 'branch'));
    }
    public function carDisplaySearch(Request $request)
    {

        $location = Location::all();
        $branch = Branch::all();
        $weekback = date('Y-m-d', time() + (60 * 60 * 24 * -7) );

        if ($request->search == 'gridSearch') {
            $cars = DB::table('cars')
                ->join('pricings', 'pricings.carId', 'cars.id')->select('pricings.sellingPrice', 'cars.id', 'cars.brand', 'cars.model', 'cars.variant','cars.usedKm', 'cars.fuelType', 'cars.bookFlag', 'cars.locationId', 'cars.branchId','cars.status');
           /* if ($request->brand) {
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
            }*/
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
            return view('user.display.single', compact('cars', 'image', 'location', 'branch'));
        }   
        $cars = DB::table('cars')
        ->select('pricings.sellingPrice', 'cars.id', 'cars.brand', 'cars.model', 'cars.variant', 'cars.usedKm', 'cars.fuelType', 'cars.bookFlag', 'cars.locationId', 'cars.branchId','bookdate','cars.status')->join('pricings','pricings.carId','cars.id');
       
       

        if( $request->brand){
            $cars = $cars->where('brand', '=', $request->brand);
        }
        if( $request->model){
            $cars = $cars->where('model', '=', $request->model);
        }
        if( $request->fuelType){
            $cars = $cars->where('fuelType', '=', $request->fuelType);
        }
        if( $request->min_price && $request->max_price ){
            $cars = $cars->where('sellingPrice', '>=', $request->min_price)
                         ->where('sellingPrice', '<=', $request->max_price);
        }
        $cars =$cars->where('bookFlag', '=', '1');
        $cars =$cars->where('status', '=', '1');
        $cars =$cars->orWhere('bookdate', '>', $weekback);
        $cars = $cars->paginate(10);
        $image = car_image::where('main_image', 1)->get();
        return view('user.display.index', compact('cars','image', 'location', 'branch'));
    }
    public function specSheet($id)
    {

        $cars = cars::find($id);
        $carPrice = Pricing::where('carId', $id)->first();
        $carImage = car_image::where('carId', $id)->first();

        // return view('user.display.specSheet', compact('cars','carPrice','carImage'));
        // $pdf = PDF::loadView('user.display.specSheet', compact('cars','carPrice','carImage'))->setOptions(['dpi' => 150, 'defaultFont' => 'sans-serif', ]);
        $pdf = PDF::loadView('user.display.specSheet', compact('cars', 'carPrice', 'carImage'));
        return $pdf->stream('my.pdf', array('Attachment' => 0));

        // return $pdf->download('myPDF.pdf');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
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
