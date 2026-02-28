<?php

namespace App\Http\Controllers\reports;

use App\Http\Controllers\Controller;
use App\Models\Agent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AgentExport;

class ReportAgentController extends Controller
{
    public function index()
    {
        $agent = Agent::all();
        $cars  = DB::table('cars')->paginate(50);
        return view('reports.agent-report.index', compact('cars', 'agent'));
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
        // dd($cars);
        $agent = Agent::all();
        // dd($cars);
        $cars = $cars->paginate(50);
        return view('reports.agent-report.index', compact('cars', 'agent'));
    }
}
