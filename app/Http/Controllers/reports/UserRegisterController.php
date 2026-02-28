<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\car_image;
use App\Models\cars;
use Svg\Tag\Rect;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CarExport;
use Illuminate\Support\Facades\DB;

class UserRegisterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cars  = DB::table('cars')->paginate(50);
        // $cars = cars::all();
        // $cars = $cars->paginate();
        return view('user.reports.register.index', compact('cars'));
    }
    public function registerReport(Request $request)
    {
        if ($request->export) {
        $brand = $request->brand;
        $variant = $request->variant;
        $fuelType = $request->fuelType;
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        


        return Excel::download(new CarExport($brand, $variant, $fuelType, $fromDate, $toDate), 'car register report.xlsx');
        
        }

        $cars = DB::table('cars');
        if ($request->brand) {
            $cars = $cars->where('brand', 'LIKE', "%" . $request->brand . "%");
        }
        if ($request->variant) {
            $cars = $cars->where('variant', 'LIKE', "%" . $request->variant . "%");
        }
        if ($request->fuelType) {
            $cars = $cars->where('fuelType', 'LIKE', "%" . $request->fuelType . "%");
        }
        if ($request->fromDate && $request->toDate) {
            $cars = $cars->where('created_at', '>=', $request->fromDate)
                ->where('created_at', '<=', $request->toDate);
        }
        $cars = $cars->paginate(50);
        return view('user.reports.register.index', compact('cars'));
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
