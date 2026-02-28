<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\car_shift;
use App\Models\cars;
use App\Models\Location;
use Illuminate\Support\Facades\Auth;

class CarShiftController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $carShift = car_shift::all();
        $cars = cars::all();
        $location = Location::all();
        return view('admin.shift.index', compact('carShift', 'cars', 'location'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $cars = cars::all();
        $location = Location::all();
        return view('admin.shift.create', compact('cars','location'));

    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $data = request()->validate([
            'id'              => 'required|not_in:0',
            'currentLocation'    => 'required',
            'shiftLocation'      => 'required|not_in:0',
        ]);
        $user = Auth::User()->name;
        $cars = cars::find($request->id);
        $shift_car = new car_shift();
        $shift_car->carId = $request->id;
        $shift_car->regNo = $cars->id;
        $shift_car->fromLocation = $cars->locationId;
        $shift_car->toLocation = $request->shiftLocation;
        $shift_car->staff = $user;
        $shift_car->remark = $request->remark;
        $shift_car->save();
        $cars->locationId = $request->shiftLocation;
        $cars->save();
        $request->session()->flash('alert-success', 'Car shifted successfully!');
        return redirect('admin/car/shift');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $carShift = car_shift::find($id);
        $cars = cars::all();
        $location = Location::all();
        return view('admin.shift.show', compact('carShift', 'cars', 'location'));
        
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $cars = cars::all();
        $location = Location::all();
        $carShift = car_shift::find($id);
        return view('admin.shift.edit', compact('carShift', 'cars', 'location'));
        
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
        $data = request()->validate([
            // 'regNo'              => 'required|not_in:0',
            'currentLocation'    => 'required',
            'shiftLocation'      => 'required|not_in:0',
        ]);
        // $user = Auth::guard('admin')->user()->name;
        $user = Auth::user()->name;
        $cars = cars::find($request->id);
        $shift_car = car_shift::find($id);
        $shift_car->carId = $request->id;
        // $shift_car->regNo = $cars->regNo;p
        $shift_car->fromLocation = $cars->locationId;
        $shift_car->toLocation = $request->shiftLocation;
        $shift_car->staff = $user;
        $shift_car->remark = $request->remark;
        $shift_car->save();
        $cars->locationId = $request->shiftLocation;
        $cars->save();
        $request->session()->flash('alert-success', 'Car shifting update successfully!');
        return redirect('admin/car/shift');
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
