<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $branch = Branch::all();
        $staff = User::where('role',3)->get();
        return view('admin.staff.index', compact('staff', 'branch'));
    }

   
    public function create()
    {
        $branch = Branch::all();
        return view('admin.staff.create', compact('branch'));
    }

   
    public function store(Request $request)
    {
        // dd(Hash::make('sandesh@123'));
        $data = request()->validate([
            'name'                  => 'required',
            'email'                 => 'required|unique:users',
            'password'              => 'required',
            'password_confirmation' => 'required|same:password',
            'branch'                => 'required|not_in:0',
        ]);

        $staff = new User();
        $staff->name = $request->get('name');
        $staff->email = $request->get('email');
        $staff->password = Hash::make($request->get('password'));
        $staff->branch_id = $request->get('branch');
        $staff->role=3; //3-sales staff
        $staff->save();
        $request->session()->flash('alert-success', 'New staff added successfully!');
        return redirect('admin/staff');
    }

   
    public function show($id)
    {
        $branch = Branch::all();
        $staff = User::find($id);
        return view('admin.staff.show', compact('staff', 'branch'));
    }

   
    public function edit($id)
    {
        $branch = Branch::all();
        $staff = User::find($id);
        return view('admin.staff.edit', compact('staff', 'branch'));
    }

    
    public function update(Request $request, $id)
    {
        $data = request()->validate([
            'name'      => 'required',
            'email'     => 'required',
            'password'  => 'required',
            'branch'    => 'required|not_in:0',
        ]);

        $staff = User::find($id);
        $staff->name = $request->get('name');
        $staff->email = $request->get('email');
        $staff->password = Hash::make($request->get('password'));
        $staff->branch_id = $request->get('branch');
        $staff->save();
        $request->session()->flash('alert-success', 'Staff updated successfully!');
        return redirect('admin/staff');
    }

   
    public function destroy($id)
    {
        //
    }
}
