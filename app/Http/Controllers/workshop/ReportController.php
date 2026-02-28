<?php

namespace App\Http\Controllers\workshop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\jobcard;
use App\Models\workshopInvoice;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\JobcardsExport;
use App\Exports\WorkshopInvoiceExport;


class ReportController extends Controller
{
    public function jobcard_report()
    {
        $jobcard=jobcard::paginate(50);
        return view('workshop.report.jobcard_report',compact('jobcard'));
    }

    public function jobcard_search(Request $request)
    {
         if ($request->export) {
        return Excel::download(new JobcardsExport($request->from, $request->to), 'jobcard report.xlsx');
        
        }
         
         $jobcard=jobcard::whereBetween('jobcards.job_date', [$request->from, $request->to]);
         
        $jobcard=$jobcard->paginate(50);
        return view('workshop.report.jobcard_report',compact('jobcard'));
    }

    public function invoice_report()
    {
        $invoice=workshopInvoice::paginate(50);
        return view('workshop.report.invoice_report',compact('invoice'));
    }
    public function invoice_search(Request $request)
    {

        if ($request->export) {
           return Excel::download(new WorkshopInvoiceExport($request->from, $request->to), 'invoice-report.xlsx');        
        }
         

         $invoice=workshopInvoice::whereBetween('date', [$request->from, $request->to]);
         
        $invoice=$invoice->paginate(50);
        return view('workshop.report.invoice_report',compact('invoice'));
        
    }
}
