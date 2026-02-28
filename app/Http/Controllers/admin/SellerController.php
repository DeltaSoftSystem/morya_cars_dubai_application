<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller;

class SellerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $seller = Seller::all();
        return view('admin.seller.index', compact('seller'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.seller.create');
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
            'name'      => 'required',
            'mobile'    => 'required|digits:10|numeric',
            'address'   => 'required',
            'email'     => 'required',
            // 'aadhar'    => 'required|digits:12|numeric'
        ]);

        $seller = new Seller();
        $seller->seller_name = $request->get('name');
        $seller->mobile_no = $request->get('mobile');
        $seller->address = $request->get('address');
        $seller->email_id = $request->get('email');
        // $seller->aadhar_no = $request->get('aadhar');
        $seller->save();
        $request->session()->flash('alert-success', 'New Seller added successfully!');
        return redirect('admin/seller');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $seller = Seller::find($id);
        return view('admin.seller.show', compact('seller'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $seller = Seller::find($id);
        return view('admin.seller.edit', compact('seller'));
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
            'name'      => 'required',
            'mobile'    => 'required|digits:10|numeric',
            'address'   => 'required',
            'email'     => 'required',
            // 'aadhar'    => 'required|digits:12|numeric'
        ]);

        $seller = Seller::find($id);
        $seller->seller_name = $request->get('name');
        $seller->mobile_no = $request->get('mobile');
        $seller->address = $request->get('address');
        $seller->email_id = $request->get('email');
        // $seller->aadhar_no = $request->get('aadhar');
        $seller->save();
        $request->session()->flash('alert-success', 'Seller update successfully!');
        return redirect('admin/seller');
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
