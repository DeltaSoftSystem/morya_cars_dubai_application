<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\cars;
use App\Models\car_image;
use App\Models\Pricing;
use PDF;
/*use Dompdf\Dompdf;
use Dompdf\Options;*/


class CatalogController extends Controller
{
    public function index()
    {

        $cars = cars::where('bookFlag', 1)
            ->where('status', 1)
            ->get();
        
        return view('catalog.index', compact('cars'));
    }

    public function getShowcaseImages($id)
    {
        
        $showcaseImages = car_image::where('carId', $id)
                               ->get();
    
    $html = '<div class="row">';
    foreach ($showcaseImages as $image) {
        $imageUrl = asset('upload/car_images/' . $image->images);
        $html .= '
                    <div class="col-md-2 mb-3">
                    <label><input type="checkbox" name="showcase_image" class="custom-checkbox" value="' . $image->id . '" style="">' . $image->name . '</label>';
        $html .= '<img src="' . $imageUrl . '" alt="' . $image->name . '" class="img-fluid"> </div>';
    }
    $html.='</div>';
    return $html;
    }

public function generateCatelogPDF(Request $request)
{
      $selectedData = $request->input('selectedImages');

        if ($selectedData === null) {
            return redirect()->back()->with('error', 'No data selected.');
        }

        $selectedData = json_decode($selectedData, true);

        // Prepare an array to store car details and their corresponding images
        $carsData = [];
        
        foreach ($selectedData as $carId => $imageIds) {
            // Fetch car details from the database
            $car = cars::find($carId);

            if($car) {
                
                $images = car_image::whereIn('id', $imageIds)->get();
                $price=Pricing::where('carId',$carId)->first();
                $carsData[] = [
                    'car' => $car,
                    'images' => $images,
                    'price'=>$price
                ];
            }
        }

        
        set_time_limit(512);

        $pdf = PDF::loadView('catalog.pdf', compact('carsData'));
        $pdf->setPaper([0, 0, 720, 540]);

        return $pdf->stream('catalog.pdf', array('Attachment' => 0));
}


}
