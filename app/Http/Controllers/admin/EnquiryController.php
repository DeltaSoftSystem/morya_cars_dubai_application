<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\Branch;

class EnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branch=Branch::find(Auth()->user()->branch_id);
        $data = Enquiry::where('branch','=',$branch->location)->get();
        return view('admin.enquiry.index ', compact('data','branch'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $branch=Branch::select('id','location')->get();
        return view('admin.enquiry.create',compact('branch'));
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
            'name' => 'required',
            'mobileNo' => 'required|digits:10',
            'emailId' => 'required',
            'branch'=>'required',
            'brandName' => 'required',
            'modelName' => 'required'
        ]);
        $enquiry = new Enquiry();
        $enquiry->name = $request->name;
        $enquiry->mobileNo = $request->mobileNo;
        $enquiry->emailId = $request->emailId;
        $enquiry->branch=$request->branch;
        $enquiry->brandName = $request->brandName;
        $enquiry->modelName = $request->modelName;
        $enquiry->status = $request->status;
        $enquiry->remark = $request->remark;
        $enquiry->save();
        $request->session()->flash('alert-success', 'New Enquiry added successfully!');
        return redirect('admin/enquiry');


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // dd($id);
        $enquiry = Enquiry::find($id);
        return view('admin.enquiry.show ', compact('enquiry'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $enquiry = Enquiry::find($id);
        $branch=Branch::select('id','location')->get();
        return view('admin.enquiry.edit', compact('enquiry','branch'));   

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
            'name' => 'required',
            'mobileNo' => 'required|digits:10',
            'emailId' => 'required',
            'branch' => 'required',
            'brandName' => 'required',
            'modelName' => 'required'
        ]);
        $enquiry = Enquiry::find($id);
        $enquiry->name = $request->name;
        $enquiry->mobileNo = $request->mobileNo;
        $enquiry->emailId = $request->emailId;
        $enquiry->branch= $request->branch;
        $enquiry->brandName = $request->brandName;
        $enquiry->modelName = $request->modelName;
        $enquiry->status = $request->status;
        $enquiry->remark = $request->remark;
        $enquiry->save();
        $request->session()->flash('alert-success', 'Enquiry updated successfully!');
        return redirect('admin/enquiry');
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
