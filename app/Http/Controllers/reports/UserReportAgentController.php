<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AgentExport;


class UserReportAgentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $agent = Agent::all();
        $cars  = DB::table('cars')->paginate(50);
        return view('user.reports.agent-report.index', compact('cars', 'agent'));
    }
    public function agentReport(Request $request)
    {
        if ($request->export) {
            $agent = $request->agent;
            $bookFlag = $request->bookFlag;
            return Excel::download(new AgentExport($agent, $bookFlag), 'Agent report.xlsx');


        }
        $agent = $request->agent;
        //$bookFlag = $request->bookFlag;

        $cars = DB::table('cars');
        if ($request->agent) {
            $cars = $cars->where('agentId', '=', $request->agent);
        }
        if ($request->bookFlag == 1) {
            $cars = $cars->where('bookFlag', '=', 1);
        }
        if ($request->bookFlag == 2) {
            $cars = $cars->where('bookFlag', '=', 2);
        }
        $agent = Agent::all();
        // dd($cars);
        $cars = $cars->paginate(50);
        return view('user.reports.agent-report.index', compact('cars', 'agent'));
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
        //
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
        //
    }
}
