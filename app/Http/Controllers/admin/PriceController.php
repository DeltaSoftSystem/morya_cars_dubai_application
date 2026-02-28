<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pricing;
use App\Models\cars;
use Illuminate\Support\Facades\Hash;

class PriceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cars = cars::all();
        $pricing = Pricing::all();
        
        return view('admin.price.index', compact('pricing','cars'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $carsId=Pricing::select('carId')->pluck('carId')->toArray();;
        $cars=cars::whereNotIn('id',$carsId)->get();
        return view('admin.price.create', compact('cars'));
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
            'carId' => 'required|not_in:0|unique:pricings',
            'purchasePrice' => 'required',
            'sellingPrice' => 'required',
            'discountPrice' => 'required',
            'noRegretPrice' => 'required'
        ]);
        // dd('hi');
        $branch = new Pricing();
        $branch->carId = $request->get('carId');
        $branch->purchasePrice = $request->get('purchasePrice');
        $branch->sellingPrice = $request->get('sellingPrice');
        $branch->discountPrice = $request->get('discountPrice');
        $branch->noRegretPrice = $request->get('noRegretPrice');
        $branch->save();
        $request->session()->flash('alert-success', 'New Price added successfully!');
        return redirect('admin/price');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $pricing = Pricing::find($id);
        $cars = cars::all();
        return view('admin.price.show', compact('pricing', 'cars'));   
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pricing = Pricing::find($id);
        $cars = cars::all();
        return view('admin.price.edit', compact('pricing', 'cars'));   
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
            'carId' => 'required|not_in:0',
            'purchasePrice' => 'required',
            'sellingPrice' => 'required',
            'discountPrice' => 'required',
            'noRegretPrice' => 'required'
        ]);

        $pricing = Pricing::find($id);
        $pricing->carId = $request->get('carId');
        $pricing->purchasePrice = $request->get('purchasePrice');
        $pricing->sellingPrice = $request->get('sellingPrice');
        $pricing->discountPrice = $request->get('discountPrice');
        $pricing->noRegretPrice = $request->get('noRegretPrice');
        $pricing->save();
        $request->session()->flash('alert-success', 'Price updated successfully!');
        return redirect('admin/price');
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
