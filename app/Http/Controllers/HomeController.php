<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Agent;
use App\Models\car_image;
use App\Models\cars;
use App\Models\Staff;
use App\Models\Location;
use App\Models\Branch;
use App\Models\User;
use App\Models\booking;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        
        /*$staff = Staff::all()->count();
        $cars = cars::all()->count();
        $agent = Agent::orderBy('id', 'desc')->take(5)->get();
        $latestCar = cars::orderBy('id', 'desc')->take(4)->get();
        $image = car_image::distinct('carId')->pluck('images','carId');
        $lastMonthCar = DB::table('cars');
        $lastMonthCar = $lastMonthCar->where('created_at', '<=', Carbon::now()->subDays(30)->toDateString())->get();*/
        $staff = User::all()->count();
        $cars = cars::select('id','regNo')->where('bookFlag', '!=', 2)->where('status', '=', 1)->count();
        $soldCarQty = booking::all()->count();
        $currentSoldCarQty = booking::whereMonth('bookDate',date('m'))->count();
        $agent = Agent::orderBy('id', 'desc')->take(5)->get();
        $latestCar = cars::orderBy('id', 'desc')->take(4)->get();
        $image = car_image::where('main_image', 1)->get();
        $lastMonthCar = DB::table('cars');
        $lastMonthCar = $lastMonthCar->where('created_at', '<=', Carbon::now()->subDays(30)->toDateString());
        $lastMonthCar = $lastMonthCar->where('bookFlag', '=', 1)->get();
        $totSoldAmt = booking::sum('amountPaid');
        return view('home', compact('staff', 'cars', 'agent', 'latestCar', 'image', 'lastMonthCar', 'totSoldAmt', 'soldCarQty', 'currentSoldCarQty'));
        //return view('home', compact('staff', 'cars', 'agent', 'latestCar', 'image', 'lastMonthCar')); 
    }

    public function search_all(Request $request)
    {
        $search=$request->search;
        $location = Location::all();
        $branch = Branch::all();
        $cars  = DB::table('cars')->where('brand', 'like', "%$search%")->orWhere('model', 'like', "%$search%")->orWhere('variant', 'like', "%$search%")->orWhere('regNo', 'like', "%$search%")->orWhere('fuelType', 'like', "%$search%")->orWhere('docket_no', '=', "%$search%")->paginate(10);

        $image = car_image::where('main_image', 1)->get();
        $carRegNo = cars::select('id','regNo')->where('bookFlag', '!=', 2)->orderBy('brand','asc')->orderBy('model','asc')->get();
        //return view('admin.display.index', compact('cars','image','location','branch'));
        return view('admin.car.index', compact('cars','carRegNo'));
        
    }
}
