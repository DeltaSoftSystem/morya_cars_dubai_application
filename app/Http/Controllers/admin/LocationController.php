<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use Illuminate\Http\Request;
use App\Models\Location;


class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $location = Location::all();
        $branch = Branch::all();
        return view('admin.location.index', compact('location','branch'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $branch = Branch::all();
        return view('admin.location.create', compact('branch'));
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
            // 'branchName' => 'required|not_in:0',
            'location_name' => 'required',
            'address'       => 'required'
        ]);

        $location = new Location();
        // $location->branchId = $request->get('branchName');
        $location->location_name = $request->get('location_name');
        $location->address = $request->get('address');
        $location->save();
        $request->session()->flash('alert-success', 'New Location added successfully!');
        return redirect('admin/location');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $location = Location::find($id);
        $branchId =  $location->branchId;
        $branch = Branch::where('id', $branchId)->first();
        return view('admin.location.show', compact('location','branch'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $location = Location::find($id);
        $branch = Branch::all();
        return view('admin.location.edit', compact('location','branch'));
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
            // 'branchName' => 'required|not_in:0',
            'location_name' => 'required',
            'address'       => 'required'
        ]);
        
        $location = Location::find($id);
        // $location->branchId = $request->get('branchName');
        $location->location_name = $request->get('location_name');
        $location->address = $request->get('address');
        // dd($request);
        $location->save();
        $request->session()->flash('alert-success', 'Location updated successfully!');
        return redirect('admin/location');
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
