<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;

class BranchController extends Controller
{

    public function index()
    {
        $branches = Branch::all();
        return view('admin.branch.index', compact('branches'));
    }


    public function create()
    {
        return view('admin.branch.create');
    }


    public function store(Request $request)
    {
        $data = request()->validate([
            'branch_name' => 'required',
            'location' => 'required',
            'currency' => 'required|not_in:0',
            'country'  => 'required|not_in:0',
             
        ]);

        $branch = new Branch();
        $branch->branch_name = $request->get('branch_name');
        $branch->location = $request->get('location');
        $branch->currency = $request->get('currency');
        $branch->country = $request->get('country');
        $branch->address = $request->get('address');
        $branch->save();
        $request->session()->flash('alert-success', 'New Branch added successfully!');
        return redirect('admin/branch');
    }

    public function show($id)
    {
        // echo "hello from controller show";
        $branch = Branch::find($id);
        return view('admin.branch.show', compact('branch'));
    }

    public function edit($id)
    {
        $branch = Branch::find($id);
        return view('admin.branch.edit', compact('branch'));
    }


    public function update(Request $request, $id)
    {
        $data = request()->validate([
            'branch_name'   => 'required',
            'location'      => 'required',
            'currency'      => 'required|not_in:0',
            'country'       => 'required|not_in:0',
        ]);

        $branch = Branch::find($id);
        $branch->branch_name = $request->get('branch_name');
        $branch->location = $request->get('location');
        $branch->currency = $request->get('currency');
        $branch->country = $request->get('country');
        $branch->address = $request->get('address');
        $branch->save();
        $request->session()->flash('alert-success', 'Branch updated successfully!');
        return redirect('admin/branch');
    }

    public function destroy($id)
    {
        echo "hello from controller destroy";
        //dd($id);
    }
}
