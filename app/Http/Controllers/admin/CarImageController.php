<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\car_image;
use App\Models\cars;
use Maatwebsite\Excel\Concerns\ToArray;

class CarImageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $images = car_image::where('carId', $id)->orderBy('main_image', 'asc')->get();
        
        return view('admin.car.image.index', compact('id','images'));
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
        $priority = 1;
        $setMainImage = car_image::where('carId',  $request->carId)->orderBy('main_image', 'desc')->first();

        if($setMainImage != null || $setMainImage != ''){
            $priority = $setMainImage->main_image+1;
        }
        $imageUplaod = new car_image();
        $image = $request->file('file');
        $inputFile = $request->file('file')->getClientOriginalName();
        $fileName = time() . $inputFile;
        $image->move(public_path('upload/car_images'), $fileName);
        $imageUplaod->carId = $request->get('carId');
        $imageUplaod->images = $fileName;
        $imageUplaod->main_image = $priority;
        $imageUplaod->save();
        
        // dd($setMainImage);
        // if($setMainImage->isEmpty()){
        //     $setPriority = car_image::find($imageUplaod->id);
        //     $setPriority->main_image = 1;
        //     $setPriority->save();
        // }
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
       $image = car_image::find($id);
       unlink('upload/car_images/'.$image->images);
       $image->delete();
       return redirect()->to('admin/car/'.$image->carId.'/image');
    }
    public function mainImage(Request $request)
    {
        // dd($request);
        $carId = $request->carId;
        // Get images id and generate ids array 
        $idArray = explode(",", $request->ids); 
        // dd($idArray);
        $count = 1; 
        foreach ($idArray as $key => $id) {
            $setPriority = car_image::find($id);
            $setPriority->main_image = $count;
            $setPriority->save();
            $count++;
        }
        return response()->json(['success'=>'Reorder images successfull!']);
    }
}
