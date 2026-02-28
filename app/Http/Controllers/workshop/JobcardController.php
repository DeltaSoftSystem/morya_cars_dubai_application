<?php

namespace App\Http\Controllers\workshop;

use App\Http\Controllers\Controller;
use App\Models\cars;
use App\Models\jobcard;
use App\Models\Location;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\jobs;
use App\Models\jobImage;
use PDF;


class JobcardController extends Controller
{
  
    public function index()
    {
        $loc = strtolower('workshop');
        $string ='';
        $locationId = [];
        $location_id = Location::where('id', '=', 2)->get('id')->toArray();
        $location = Location::all();
        $jobcard=jobcard::select('id')->where('status','=','1')->get();
        $cars = cars::where('status', 1)->whereIn('locationId', $location_id)->whereNotIn('id',$jobcard)->get();
        
        return view('workshop.jobcard.index', compact('cars','location'));
    }

    
    public function create()
    {
        $job_card  = new jobcard();
        $job_card_details = $job_card->select('id', 'job_card_id')->orderBy('id', 'desc')->first();
         
        $job_card_id = 0;
        if (!empty($job_card_details)) {
            $job_card_id = $job_card_details->job_card_id;
         }
        
        return view('workshop.jobcard.create', compact('job_card_id'));
    }

    public function CreateJobCardView($id)
    {
        $job_card  = new jobcard();
        $seller_details  = new Seller();
        $job_card_details = $job_card->select('id', 'job_card_id')->orderBy('id', 'desc')->first();
         
        $job_card_id = 0;
        if (!empty($job_card_details)) {
            $job_card_id = $job_card_details->job_card_id;
         }

         $cars_data = cars::where('status', 1)->where('id', $id)->first();
         $seller_data = $seller_details->where('id', '=', $cars_data->sellerId)->first();
        return view('workshop/jobcard/add-jobcard', compact('job_card_id', 'cars_data', 'seller_data'));
    }

    public function ManageJobCardView()
    {
        $job_card  = new jobcard();
        $data = $job_card->orderBy('id', 'desc')->get();
        return view('workshop/jobcard/manage-job-card', compact('data'));
    }


    
    public function store(Request $request)
    {
        // return $request;
        $request->validate([
            'job_date'              => 'required',
            'date_in'               => 'required',
            'customer_name'         => 'required',
            'customer_number'       => 'required',
            // 'id'                => 'required',
            'brand'                 => 'required',
            'model'                 => 'required',
            'vin_no'                => 'required',
        ], [
            'job_date.required'             => 'Please enter job date',
            'date_in.required'              => 'Please enter in date.',
            'date_out.required'             => 'Please enter out date.',
            'customer_name.required'        => 'Please enter customer name.',
            'customer_number.required'      => 'Please enter customer number.',
            // 'id.required'               => 'Please enter Unique Id.',
            'brand.required'                => 'Please enter brand.',
            'model.required'                => 'Please enter model.',
            'vin_no.required'               => 'Please enter VIN.',
        ]);

        $jobcard  = new jobcard();
        $job_card_details = $jobcard->select('id', 'job_card_id')->orderBy('id', 'desc')->first();
                 
        $job_card_id = 0;
        if (!empty($job_card_details)) {
            $job_card_id = $job_card_details->job_card_id;
         }
    


        $jobcard->job_card_id = $job_card_id+1;
        $jobcard->job_date = $request->job_date;
        $jobcard->date_in = $request->date_in;
        $jobcard->date_out = $request->date_out;
        $jobcard->customer_name = $request->customer_name;
        $jobcard->customer_number = $request->customer_number;
        $jobcard->customer_email_id = $request->customer_email_id;
        // $jobcard->id = $request->id;
        $jobcard->year = $request->year;
        $jobcard->mileage = $request->mileage;
        $jobcard->brand = $request->brand;
        $jobcard->model = $request->model;
        $jobcard->vin_no = $request->vin_no;
        $jobcard->date_re_in = $request->date_re_in;
        $jobcard->date_re_out = $request->date_re_out;
        $jobcard->status = 1;
        $jobcardSave = $jobcard->save();
        if ($jobcardSave) {
            session()->flash('alert-success', 'New Jobcard created successfully.');
            return view('workshop/jobcard/create', compact('job_card_id'));
        } else {
            session()->flash('alert-danger', 'Issue while Jobcard created.');
            return view('workshop/jobcard/create', compact('job_card_id'));
        }
    }

   
    public function show($id)
    {
        //
    }

    
    public function edit($id)
    {
        $jobcard=jobcard::find($id);

        
        return view('workshop.jobcard.edit',compact('jobcard'));
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'job_date'              => 'required',
            'date_in'               => 'required',
            'customer_name'         => 'required',
            'customer_number'       => 'required',
            'reg_no'                => 'required',
            'brand'                 => 'required',
            'model'                 => 'required',
            'vin_no'                => 'required',
        ], [
            'job_date.required'             => 'Please enter job date',
            'date_in.required'              => 'Please enter in date.',
            'date_out.required'             => 'Please enter out date.',
            'customer_name.required'        => 'Please enter customer name.',
            'customer_number.required'      => 'Please enter customer number.',
            'reg_no.required'               => 'Please enter Reg No.',
            'brand.required'                => 'Please enter brand.',
            'model.required'                => 'Please enter model.',
            'vin_no.required'               => 'Please enter VIN.',
        ]);
        
        $jobcard=jobcard::where('job_card_id',$id)->first();
        $jobcard->job_date = $request->job_date;
        $jobcard->date_in = $request->date_in;
        $jobcard->date_out = $request->date_out;
        $jobcard->customer_name = $request->customer_name;
        $jobcard->customer_number = $request->customer_number;
        $jobcard->customer_email_id = $request->customer_email_id;
        $jobcard->reg_no = $request->reg_no;
        $jobcard->year = $request->year;
        $jobcard->mileage = $request->mileage;
        $jobcard->brand = $request->brand;
        $jobcard->model = $request->model;
        $jobcard->vin_no = $request->vin_no;
        $jobcard->date_re_in = $request->date_re_in;
        $jobcard->date_re_out = $request->date_re_out;
        $jobcard->status = 1;
        $jobcardSave = $jobcard->save();

        session()->flash('alert-success', 'Jobcard updated successfully.');
        return redirect('workshop/manage-job-card');
    }

    public function print($id)
    {
        $jobcard=jobcard::find($id);
        $jobs=jobs::where('job_no',$jobcard->job_card_id)->get();
        $job_img=jobImage::where('job_no',$jobcard->job_card_id)->get();
        //return view('workshop.jobcard.print',compact('jobcard','jobs','job_img'));
        
         $pdf = PDF::loadView('workshop.jobcard.print',compact('jobcard','jobs','job_img'));
        return $pdf->stream('my.pdf', array('Attachment' => 0));
    }
    
    public function destroy($id)
    {
        //
    }
}
