<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use App\Models\Branch;
use App\Models\car_document;
use App\Models\car_image;
use App\Models\cars;
use App\Models\Location;
use App\Models\Pricing;
use App\Models\Seller;
use Illuminate\Http\Request;
use Auth;

class UserCarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $cars = cars::all();
        return view('user.car.index', compact('cars'));
    }



    public function editStepOne($id)
    {
        $data = cars::find($id);
        $agents = Agent::all();
        $seller = Seller::all();
        $branch = Branch::all();
        $location = Location::all();
        return view('user.car.editStepOne', compact('data', 'agents', 'seller', 'branch', 'location', 'data'));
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
            // 'vinNo'    => 'required',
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
         if($Cars->save())
        {
            cars_trig($Cars->id, Auth::user()->id,'updated');
        }
        $request->session()->flash('alert-success', 'Car basic details updated successfully!');
        return redirect()->to('user/car/'.$request->id.'/editStepOne');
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
        $carEdit->noOfOwner=$request->noOfOwner;
        $carEdit->secondKey=$request->secondKey;
        $carEdit->hayaza = $request->hayaza;
        $carEdit->mulkiya = $request->mulkiya;
        $carEdit->vcc = $request->vcc;
        $carEdit->semistry = $request->semistry;
        $carEdit->agentId=$request->agentId;
        $carEdit->sellerId=$request->sellerId;
        $carEdit->branchId=$request->branchId;
        $carEdit->locationId=$request->locationId;
        $carEdit->status=$request->status;
        $carEdit->remark=$request->remark;
        if($carEdit->save())
        {
            cars_trig($carEdit->id, Auth::user()->id,'updated');
        }
        $request->session()->flash('alert-success', 'Car document details updated successfully!');
        return redirect('user/car/');
    }

    public function createStepOne(Request $request)
    {
        $cars = $request->session()->get('cars');
        return view('user.car.basic_details', compact('cars'));
    }

    public function postCreateStepOne(Request $request)
    {
        $data = request()->validate([
            'brand'     => 'required|not_in:0',
            'model'     => 'required',
            'variant'   => 'required',
            'mfgDate'   => 'required',
            // 'regDate'   => 'required',
            // 'regNo'     => 'required|unique:cars',
            'regional_speck' => 'required',
            'color'     => 'required',
            'fuelType'  => 'required|not_in:0',
            'usedKm'    => 'required',
            // 'vinNo'     => 'required',
            'engineNo'  => 'nullable',
        ]);

        if (empty($request->session()->get('cars'))) {
            $cars = new cars();
            $cars->fill($data);
            $request->session()->put('cars', $cars);
        } else {
            $cars = $request->session()->get('cars');
            $cars->fill($data);
            $request->session()->put('cars', $request->input());
        }
        return redirect()->route('user.car.document_details');
    }
    public function createStepTwo(Request $request)
    {
        $agents = Agent::all();
        $seller = Seller::all();
        $branch = Branch::all();
        $location = Location::all();
        $cars = $request->session()->get('cars');
        return view('user.car.document_details', compact('cars', 'agents', 'seller', 'branch', 'location'));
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
        $cars->brand=session('cars.brand');
        $cars->model=session('cars.model');
        $cars->variant=session('cars.variant');
        $cars->mfgDate=session('cars.mfgDate');
        $cars->regional_speck = session('cars.regional_speck');
        // $cars->regDate=session('cars.regDate');
        // $cars->regNo=session('cars.regNo');
        $cars->color=session('cars.color');
        $cars->fuelType=session('cars.fuelType');
        $cars->usedKm=session('cars.usedKm');
        $cars->vinNo=session('cars.vinNo') ?? null;
        $cars->engineNo=session('cars.engineNo');
        $cars->noOfOwner=$request->noOfOwner;
        $cars->hayaza = $request->hayaza;
        $cars->mulkiya = $request->mulkiya;
        $cars->vcc = $request->vcc;
        $cars->semistry = $request->semistry;
        // $cars->insurance=$request->insurance;
        // $cars->insuranceValidity=$request->insuranceValidity;
        // $cars->rc=$request->rc;
        // $cars->tto=$request->tto;
        $cars->secondKey=$request->secondKey;
        // $cars->pan=$request->pan;
        // $cars->aadhar=$request->aadhar;
        // $cars->bankNoc=$request->bankNoc;
        $cars->agentId=$request->agentId;
        $cars->sellerId=$request->sellerId;
        $cars->branchId=$request->branchId;
        $cars->locationId=$request->locationId;
        $cars->remark=$request->remark;
        $cars->created_at=$currDate;

        $request->session()->put('cars', $cars);
        $cars = $request->session()->get('cars', $cars);
        if($cars->save())
        {
            cars_trig($cars->id, Auth::user()->id,'inserted');
        }
        $request->session()->flush('cars');
        $request->session()->flash('alert-success', 'New Car registered successfully!');
        return redirect('user/car');
    }
    public function show($id)
    {
        $cars = cars::find($id);
        $carPrice = Pricing::where('carId', $id)->first();
        $carImage = car_image::where('carId', $id)->where('main_image',1)->first();
        $carDoc = car_document::where('carId', $id)->get();

        return view('user.car.show', compact('id','cars','carPrice','carImage','carDoc'));
    }
    public function vehicleDescription($id){
        $cars = cars::find($id);
        $sellerId = $cars->sellerId;
        $seller = Seller::where('id', $sellerId)->first();
        // dd($seller);
        $carPrice = Pricing::where('carId', $id)->get();
        $carImage = car_image::where('carId', $id)->orderBy('id', 'DESC')->first();
        $carDoc = car_document::where('carId', $id)->get();

        return view('user.car.vehicleDescription', compact('id','cars','carPrice','carImage','carDoc', 'seller'));
    }

}
