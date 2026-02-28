<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\cars;
use App\Models\booking;
use App\Models\add_due;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalesExport;

class salesReportController extends Controller
{
    public function index()
    {
        $cars=cars::where('bookFlag','=','2');
        $cars=$cars->join('pricings','cars.id','=','pricings.carId');
        $cars=$cars->join('bookings','cars.id','=','bookings.carId')->paginate(50);
        return view('reports.sales.index',compact('cars'));
    }
    public function search(Request $request)
    {
        if ($request->export) {
        return Excel::download(new SalesExport($request->from, $request->to), 'sales report.xlsx');
        
        }
        $cars=cars::where('bookFlag','=','2');
        $cars=$cars->join('pricings','cars.id','=','pricings.carId');
        $cars=$cars->join('bookings','cars.id','=','bookings.carId');
        $cars=$cars->whereBetween('cars.bookDate', [$request->from, $request->to]);
        $cars=$cars->paginate(50);
        return view('reports.sales.index',compact('cars'));
    }
}

