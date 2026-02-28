<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Agent;

class AgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agents = Agent::all();
        return view('admin.agent.index', compact('agents'));

    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.agent.create');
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
            'mobile'    => 'required|digits:10',
            'city'      => 'required'
        ]);

        $agent = new Agent();
        $agent->agent_name = $request->get('name');
        $agent->mobile_no = $request->get('mobile');
        $agent->city = $request->get('city');
        $agent->save();
        $request->session()->flash('alert-success', 'New Agent added successfully!');
        return redirect('admin/agent');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $agent = Agent::find($id);
        return view('admin.agent.show',compact('agent'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $agent = Agent::find($id);
        return view('admin.agent.edit',compact('agent'));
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
            'mobile'    => 'required|digits:10',
            'city'      => 'required'
        ]);
        $agent = Agent::find($id);
        $agent->agent_name = $request->get('name');
        $agent->mobile_no = $request->get('mobile');
        $agent->city = $request->get('city');
        $agent->save();
        $request->session()->flash('alert-success', 'Agent updated successfully!');
        return redirect('admin/agent');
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
