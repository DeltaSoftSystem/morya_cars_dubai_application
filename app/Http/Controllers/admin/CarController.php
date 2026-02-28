<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\cars;
use App\Models\Agent;
use App\Models\Branch;
use App\Models\Location;
use App\Models\Seller;
use App\Models\Pricing;
use App\Models\car_document;
use App\Models\car_image;
use Illuminate\Support\Facades\DB;
use App\Models\workshopInvoice;
use App\Models\jobcard;
use App\Models\booking_cancel;
use QrCode;
use DateTime;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;


use Laravel\Ui\Presets\React;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $cars = DB::table('cars');
        if ($request->brand) {
            $cars = $cars->where('brand', 'LIKE', "%" . $request->brand . "%");
        }
        if ($request->model) {
            $cars = $cars->where('model', 'LIKE', "%" . $request->model . "%");
        }
        if ($request->fuelType) {
            $cars = $cars->where('fuelType', 'LIKE', "%" . $request->fuelType . "%");
        }
        if ($request->status != '') {
            if ($request->status == 0) {
                $cars = $cars->where('status', '=', 0);
            }
            if ($request->status == 1) {
                $cars = $cars->where('status', '=', $request->status);
            }
        }
        $cars = $cars->where('bookFlag', '!=', 2);
        if ($request->regNo) {
            $cars = $cars->where('id', 'LIKE', "%" . $request->id . "%");
        }
        $cars = $cars->orderBy('brand', 'asc')->orderBy('model', 'asc')->get();
        // $carRegNo = cars::select('id', 'regNo')->where('bookFlag', '!=', 2)->orderBy('brand', 'asc')->orderBy('model', 'asc')->get();
        $carRegNo = cars::select('id')->where('bookFlag', '!=', 2)->orderBy('brand', 'asc')->orderBy('model', 'asc')->get();
        // dd($cars->count());
        return view('admin.car.index', compact('cars', 'carRegNo'));
    }

    public function soldCars(Request $request)
    {
        $cars = DB::table('cars');
        if ($request->brand) {
            $cars = $cars->where('brand', 'LIKE', "%" . $request->brand . "%");
        }
        if ($request->model) {
            $cars = $cars->where('model', 'LIKE', "%" . $request->model . "%");
        }
        if ($request->fuelType) {
            $cars = $cars->where('fuelType', 'LIKE', "%" . $request->fuelType . "%");
        }
        $cars = $cars->where('bookFlag', '=', 2);
        if ($request->regNo) {
            $cars = $cars->where('id', 'LIKE', "%" . $request->id . "%");
        }
        $cars = $cars->orderBy('brand', 'asc')->orderBy('model', 'asc')->get();
        // $carRegNo = cars::select('id', 'regNo')->where('bookFlag', '=', 2)->get();
        $carRegNo = cars::select('id')->where('bookFlag', '=', 2)->get();
        return view('admin.car.sold-car', compact('cars', 'carRegNo'));
    }



    public function editStepOne($id)
    {
        $data = cars::find($id);
        $agents = Agent::all();
        $seller = Seller::all();
        $branch = Branch::all();
        $location = Location::all();
        return view('admin.car.editStepOne', compact('data', 'agents', 'seller', 'branch', 'location', 'data'));
    }

    public function postEditStepOne(Request $request)
    {
        $data = request()->validate([
            'brand'     => 'required|not_in:0',
            'model'     => 'required',
            'variant'   => 'required',
            'mfgDate'   => 'required',
            'regional_speck' => 'required',
            'color'     => 'required',
            'fuelType'  => 'required|not_in:0',
            'usedKm'    => 'required',
        ]);


        $Cars = cars::find($request->id);
        $Cars->brand = $request->get('brand');
        $Cars->model = $request->get('model');
        $Cars->variant = $request->get('variant');
        $Cars->mfgDate = $request->get('mfgDate');
        $Cars->regional_speck = $request->get('regional_speck');

        $Cars->color = $request->get('color');
        $Cars->fuelType = $request->get('fuelType');
        $Cars->usedKm = $request->get('usedKm');
        $Cars->vinNo = $request->get('vinNo') ?? null;
        $Cars->engineNo = $request->get('engineNo');
        if ($Cars->save()) {
            cars_trig($Cars->id, Auth::user()->id, 'updated');
        }
        $request->session()->flash('alert-success', 'Car basic details updated successfully!');
        return redirect()->to('admin/car/' . $request->id . '/editStepOne');
    }


    public function postEditStepTwo(Request $request)
    {
        $data = request()->validate([
            'noOfOwner'         => 'required',
            'secondKey'         => '',
            'hayaza'            => '',
            'mulkiya'           => '',
            'vcc'               => '',
            'semistry'          => '',
            'agentId'           => 'required',
            'sellerId'          => 'required',
            'branchId'          => 'required',
            'locationId'        => 'required',
            'remark'            => '',
        ]);

        $carEdit = cars::find($request->id);
        $carEdit->noOfOwner = $request->noOfOwner;
        $carEdit->secondKey = $request->secondKey;
        $carEdit->hayaza = $request->hayaza;
        $carEdit->mulkiya = $request->mulkiya;
        $carEdit->vcc = $request->vcc;
        $carEdit->semistry = $request->semistry;
        $carEdit->agentId = $request->agentId;
        $carEdit->sellerId = $request->sellerId;
        $carEdit->branchId = $request->branchId;
        $carEdit->locationId = $request->locationId;
        $carEdit->docket_no = $request->docket_no;
        $carEdit->status = $request->status;
        $carEdit->remark = $request->remark;
        if ($carEdit->save()) {
            cars_trig($carEdit->id, Auth::user()->id, 'updated');
        }
        $request->session()->flash('alert-success', 'Car document details updated successfully!');
        return redirect('admin/car/');
    }

    public function createStepOne(Request $request)
    {
        $cars = $request->session()->get('cars');
        $cc = DB::table('cars')->select('id')->count() + 1;
        return view('admin.car.basic_details', compact('cars','cc'));
    }

    public function postCreateStepOne(Request $request)
{
    $data = $request->validate([
        'brand'     => 'required|not_in:0',
        'model'     => 'required',
        'variant'   => 'required',
        'mfgDate'   => 'required',
        'regional_speck' => 'required',
        'color'     => 'required',
        'fuelType'  => 'required|not_in:0',
        'usedKm'    => 'required|numeric',
        // 'vinNo'     => 'required',
        'engineNo'  => 'nullable',
    ]);

    // Check if the 'cars' object exists in the session
    if (empty($request->session()->get('cars'))) {
        // If not, create a new instance of the Cars model
        $cars = new cars();
        $cars->fill($data); // Fill with validated data
        $request->session()->put('cars', $cars); // Store the model object in the session
    } else {
        // If it exists, retrieve it from the session and cast it back to the model object
        $cars = $request->session()->get('cars');

        // Ensure it's converted back into an object of the Cars model if it isn't already
        if (is_array($cars)) {
            $cars = new cars($cars); // Create a new Cars model instance with the session data
        }

        $cars->fill($data); // Fill the model with the new validated data
        $request->session()->put('cars', $cars); // Update the session with the updated model
    }

    return redirect()->route('car.document_details');
}

    public function createStepTwo(Request $request)
    {
        $agents = Agent::all();
        $seller = Seller::all();
        $branch = Branch::all();
        $location = Location::all();
        $cars = $request->session()->get('cars');
        return view('admin.car.document_details', compact('cars', 'agents', 'seller', 'branch', 'location'));
    }
    public function postCreateStepTwo(Request $request)
    {
        $data = request()->validate([
            'noOfOwner'         => 'required',
            'secondKey'         => '',
            'hayaza'            => '',
            'mulkiya'           => '',
            'vcc'               => '',
            'semistry'          => '',
            'agentId'           => 'required',
            'branchId'          => 'required',
            'remark'            => '',
            'sellerId'          => 'required',
            'locationId'        => 'required',

        ]);
        $currDate = date("Y-m-d");
        $sessionCarData = $request->session()->get('cars');
        $cars = new cars();
        $cars->brand = session('cars.brand');
        $cars->model = session('cars.model');
        $cars->variant = session('cars.variant');
        $cars->mfgDate = session('cars.mfgDate');
        $cars->regional_speck = session('cars.regional_speck');
        // $cars->regDate = session('cars.regDate');
        // $cars->regNo = session('cars.regNo');
        $cars->color = session('cars.color');
        $cars->fuelType = session('cars.fuelType');
        $cars->usedKm = session('cars.usedKm');
        $cars->vinNo = session('cars.vinNo') ?? null;
        $cars->engineNo = session('cars.engineNo');
        $cars->noOfOwner = $request->noOfOwner;
        $cars->hayaza = $request->hayaza;
        $cars->mulkiya = $request->mulkiya;
        $cars->vcc = $request->vcc;
        $cars->semistry = $request->semistry;
        // $cars->insurance = $request->insurance;
        // $cars->insuranceValidity = $request->insuranceValidity;
        // $cars->rc = $request->rc;
        // $cars->tto = $request->tto;
        $cars->secondKey = $request->secondKey;
        // $cars->pan = $request->pan;
        // $cars->aadhar = $request->aadhar;
        // $cars->bankNoc = $request->bankNoc;
        $cars->agentId = $request->agentId;
        $cars->sellerId = $request->sellerId;
        $cars->branchId = $request->branchId;
        $cars->locationId = $request->locationId;
        $cars->docket_no = $request->docket_no;
        $cars->remark = $request->remark;
        $cars->created_at = $currDate;

        $request->session()->put('cars', $cars);
        $cars = $request->session()->get('cars', $cars);
        if ($cars->save()) {
            cars_trig($cars->id, Auth::user()->id, 'inserted');
        }

        // $request->session()->flush('cars');
        $request->session()->flash('alert-success', 'New Car registered successfully!');
        return redirect('admin/car/');
    }
    public function show($id)
    {
        $cars = cars::find($id);
        $carPrice = Pricing::where('carId', $id)->first();
        $carImage = car_image::where('carId', $id)->where('main_image', 1)->first();
        $carDoc = car_document::where('carId', $id)->get();
        $carMultiImage = car_image::where('carId', $id)->orderBy('main_image', 'asc')->get();
        $location = Location::select('location_name')->find($cars->locationId);

        //ctc calculation
        $jobcards = jobcard::select('job_card_id')->where('id', $cars->id)->get();
        // $jobcards = jobcard::select('job_card_id')->where('reg_no', $cars->regNo)->get();
        $totalWorkshopInvoice = 0;

        foreach ($jobcards as $jobcard) {
            $workshopInvoiceTotal = workshopInvoice::where('jobcard_no', $jobcard->job_card_id)->sum('total');
            $totalWorkshopInvoice += $workshopInvoiceTotal;
        }

        // Default values
        $ctc = 0;
        $ctcDetails = [
            'purchasePrice' => 0,
            'purchasedate' => null,
            'currentdate' => (new DateTime())->format('d-m-Y'),
            'interval' => 0,
            'interest' => 0,
            'parking' => 0,
            'wit' => $totalWorkshopInvoice,
            'ctc' => 0
        ];

        if ($carPrice) {
            $ctc = $carPrice->purchasePrice;

            $purchasedate = new DateTime($cars->created_at);
            $currentdate = new DateTime();
            $interval = $purchasedate->diff($currentdate);
            $days = $interval->format('%a');

            // per day interest is 0.05%
            $interest = $days * ($carPrice->purchasePrice * 0.05 / 100);
            // parking charges is 167 per day
            $parking = $days * 167;

            // ctc calculation end
            $ctc += $totalWorkshopInvoice + $interest + $parking;

            $ctcDetails = [
                'purchasePrice' => $carPrice->purchasePrice,
                'purchasedate' => $purchasedate->format('d-m-Y'),
                'currentdate' => $currentdate->format('d-m-Y'),
                'interval' => $days,
                'interest' => $interest,
                'parking' => $parking,
                'wit' => $totalWorkshopInvoice,
                'ctc' => $ctc
            ];
        }

        return view('admin.car.show', compact('id', 'cars', 'carPrice', 'carImage', 'carDoc', 'carMultiImage', 'location', 'ctc', 'ctcDetails'));
    }


    public function vehicleDescription($id)
    {
        $cars = cars::find($id);
        $sellerId = $cars->sellerId;
        $seller = Seller::where('id', $sellerId)->first();
        $carPrice = Pricing::where('carId', $id)->get();
        $carImage = car_image::where('carId', $id)->where('main_image', 1)->first();
        $carDoc = car_document::where('carId', $id)->get();

        return view('admin.car.vehicleDescription', compact('id', 'cars', 'carPrice', 'carImage', 'carDoc', 'seller'));
    }

    public function booking_cancel($id)
    {

        $cars = cars::find($id);
        $carImage = car_image::where('carId', $id)->where('main_image', 1)->first();
        return view('admin.car.cancel', compact('cars', 'carImage'));
    }

    public function booking_cancel_confirm(Request $request)
    {

        $data = request()->validate([
            'reason' => 'required'
        ]);

        $cancel = new booking_cancel();
        $cancel->car_id = $request->id;
        $cancel->reason = $request->reason;
        $cancel->cancel_date = Carbon::now()->toDateTimeString();
        $cancel->cancel_by_id = Auth::user()->id;
        $cancel->cancel_by_name = Auth::user()->name;
        if ($cancel->save()) {
            $cars = cars::find($request->id);
            $cars->bookFlag = 1;
            $cars->status = 0;
            $cars->save();
        }
        $request->session()->flash('alert-success', 'Car Booking has been canceled!');
        return redirect('admin/car/');
    }

    public function getBrands(){

        $brands = brand_list();
        // dd($brands);
        // return $brands;
        return view('admin.brands.index', compact('brands'));
    }

    public function createBrands(){

        $brands = brand_list();
        $latestBrandId = $brands ? max(array_column($brands, 'id')) : 1;
        $editPage = 'No';
        return view('admin.brands.create', compact('latestBrandId', 'editPage'));
    }

    public function storeBrands(Request $request){

        $request->validate([
            'name' => 'required|string'
        ]);
        try {
            add_branch($request->name);   // helper call
             $request->session()->flash('alert-success', 'New Car Brand added successfully!');
            return back();
        } catch (\Exception $e) {

        $request->session()->flash('alert-danger',  $e->getMessage());
            return back();
        }

        // dd('hello from store controller');
    }

    public function editBrands($id){
        $brands = brand_list();

        $brand_to_edit  = null;

        foreach($brands as $brand){
            if($brand['id'] == $id){
                $brand_to_edit = $brand;
                break;
            }
        }

         if (!$brand_to_edit) {
                request()->session()->flash('alert-danger',  'Brand Not Found');
                return back();
          }
          $editPage = 'Yes';
        // return $brand_to_edit;
         return view('admin.brands.create', compact('brand_to_edit', 'editPage'));
    }

    public function updateBrands(Request $request){
        $request->validate([
            'name' => 'required|string'
        ]);
        $id = $request->id;
        $newName = $request->name;

        try{
            update_branch($id, $newName);
            $request->session()->flash('alert-success', 'Brand Got Updated Successfully');
            return back();
        } catch(\Exception $e){
            $request->session()->flash('aleri-danger', $e->getMessage());
            return back();
        }
    }

    public function showBrands($id){
        $brands = brand_list();

        $brand_to_show  = null;

        foreach($brands as $brand){
            if($brand['id'] == $id){
                $brand_to_show = $brand;
                break;
            }
        }

         if (!$brand_to_show) {
                request()->session()->flash('alert-danger',  'Brand Not Found');
                return back();
          }
        // return $brand_to_edit;
         return view('admin.brands.show', compact('brand_to_show', ));
    }

    public function DeleteInactiveCarDetails(){
        $inactiveCars = cars::with('carsImages')->where('status', 0)->get();
        
        foreach($inactiveCars as $car){

            foreach($car->carsImages as $image){
                if(Storage::disk('public')->exists($image->image_path)){
                    Storage::disk('public')->delete($image->image_path);
                    }
                    $image->delete();
            }
            $car->delete();
        }
        return 'Inactive car details cleanup completed successfully!'; ;
    }
}
