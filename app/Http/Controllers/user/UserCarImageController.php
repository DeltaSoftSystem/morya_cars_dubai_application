<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\car_image;
use Illuminate\Http\Request;

class UserCarImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $images = car_image::where('carId', $id)->get();
        
        return view('user.car.image.index', compact('id','images'));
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
        
        $imageUplaod = new car_image();
        $image = $request->file('file');
        $inputFile = $request->file('file')->getClientOriginalName();
        $fileName = time() . $inputFile;
        $image->move(public_path('upload/car_images'), $fileName);
        $imageUplaod->carId = $request->get('carId');
        $imageUplaod->images = $fileName;
        $imageUplaod->save();
        return response()->json(['success' => $image]);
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
        // dd("hi");
       $image = car_image::find($id);
       unlink('upload/car_images/'.$image->images);
       $image->delete();
       return redirect()->to('user/car/'.$image->carId.'/image');
    }
}
