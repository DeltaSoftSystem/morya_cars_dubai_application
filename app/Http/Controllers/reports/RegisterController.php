<?php

namespace App\Http\Controllers\reports;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\car_image;
use App\Models\cars;
use Svg\Tag\Rect;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CarExport;
// use Excel;

class RegisterController extends Controller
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
        return view('reports.register.index', compact('cars'));
    }
    public function registerReport(Request $request)
{
    // Check if the export button was clicked
    if ($request->has('export')) {
        $brand = $request->brand;
        $variant = $request->variant;
        $fuelType = $request->fuelType;
        $fromDate = $request->fromDate;
        $toDate = $request->toDate;
        $status = $request->status == 1 ? 1 : 0;

        // Export the data to an Excel file
        return Excel::download(new CarExport($brand, $variant, $fuelType, $fromDate, $toDate, $status), 'car_register_report.xlsx');
    }

    // Query to filter cars based on request parameters
    $cars = DB::table('cars');

    if ($request->brand) {
        $cars = $cars->where('brand', "=", $request->brand);
    }
    if ($request->model) {
        $cars = $cars->where('model', '=', $request->model);
    }
    if ($request->fuelType) {
        $cars = $cars->where('fuelType', '=', $request->fuelType);
    }

    $status = $request->status;
    if ($status !== '1' && $status !== '0') {
        $status = null; // If status is not 1 or 0, ignore it
    }

    // Apply status filter only if a valid status is provided
    if ($status !== null) {
        $cars = $cars->where('status', '=', $status);
    }

    // Apply date range filter
    if ($request->fromDate && $request->toDate) {
        $cars = $cars->whereBetween('created_at', [$request->fromDate, $request->toDate]);
    }
    
    // Paginate the results
    $cars = $cars->paginate(50);
    
    // Return the view with the filtered data
    return view('reports.register.index', compact('cars'));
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
