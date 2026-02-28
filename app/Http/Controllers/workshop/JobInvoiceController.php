<?php

namespace App\Http\Controllers\workshop;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\jobcard;
use App\Models\workshopInvoice;
use App\Models\workshopInvoiceItems;
use App\Models\jobs;
use Response;
use DB;
use PDF;

class JobInvoiceController extends Controller
{
    
    public function index()
    {
        /*$jobcard=jobcard::orderBy('id','desc')->get();
        return view('workshop.invoice.index',compact('jobcard'));*/

        // $invoice=workshopInvoice::select('workshop_invoice.id','workshop_invoice.invoice_no','workshop_invoice.date','workshop_invoice.jobcard_no','workshop_invoice.technician_name','workshop_invoice.sub_total','workshop_invoice.gst_amount','workshop_invoice.discount','workshop_invoice.total','jobcards.customer_name','jobcards.reg_no')->join('jobcards','job_card_id','jobcard_no')->orderBy('workshop_invoice.id','desc')->get();
        $invoice=workshopInvoice::select('workshop_invoice.id','workshop_invoice.invoice_no','workshop_invoice.date','workshop_invoice.jobcard_no','workshop_invoice.technician_name','workshop_invoice.sub_total','workshop_invoice.gst_amount','workshop_invoice.discount','workshop_invoice.total','jobcards.customer_name')->join('jobcards','job_card_id','jobcard_no')->orderBy('workshop_invoice.id','desc')->get();
        
        return view('workshop.invoice.index',compact('invoice'));
    }

    
    public function getjobcard(Request $request)
    {
        $jobcard=jobcard::where('job_card_id',$request->job_id)->first();
        $jobs=jobs::where('job_no',$jobcard->job_card_id)->get();
        $jc=[];
        $jc['jobcard']=$jobcard;
        $jc['jobs']=$jobs;

        return Response::json($jc);
    }

    
    public function create()
    {
        $invoice_no = DB::select("select ifnull( (select lpad(id+1,4,'0') as id from workshop_invoice order by id desc limit 1) ,'0001') as id");
        $winv=workshopInvoice::select('jobcard_no')->get();
        // $jobcard=jobcard::select('job_card_id','reg_no')->where('status',1)->whereNotIn('job_card_id',$winv)->get();
        $jobcard=jobcard::select('job_card_id')->where('status',1)->whereNotIn('job_card_id',$winv)->get();
            
        return view('workshop.invoice.create',compact('jobcard','invoice_no'));
    }

   
    public function store(Request $request)
    {
         $data=request()->validate([
            'invoice_no'=>'required',
            'invoice_date'=>'required',
            'reg_no'=>'required|not_in:0',
            'customer_name'=>'required',
            'part_desc'=>'required',
            'amount'=>'required',
            'technician_name'=>'required',
        ]);    

         $invoice=new workshopInvoice();
         $invoice->invoice_no=$request->invoice_no;
         $invoice->date=$request->invoice_date;
         $invoice->jobcard_no=$request->reg_no;  // reg_no containing job_id
         $invoice->technician_name=$request->technician_name;
         $invoice->sub_total=$request->sub_total;
         $invoice->gst_amount=$request->gstamount;
         $invoice->discount=$request->discount;
         $invoice->total=$request->total_amount;
         $invoice->gst_percent=$request->percent;
         $invoice->gst_no=$request->gst_no;
         $invoice->pan_adhar_no=$request->pan_adhar_no;
         $invoice->remark=$request->remark;
         if($invoice->save())
         {
            for($i=0; $i<count($request->amount); $i++)
            {
                $invoiceItem=new workshopInvoiceItems();
                $invoiceItem->invoice_no=$request->invoice_no;
                $invoiceItem->part_no=$request->part_no[$i];
                $invoiceItem->vendor=$request->vendor[$i];
                $invoiceItem->part_description=$request->part_desc[$i];
                $invoiceItem->qty=$request->qty[$i];
                $invoiceItem->unit_price=$request->unit_price[$i];
                $invoiceItem->amount=$request->amount[$i];
                $invoiceItem->labour_charges=$request->labour[$i];
                $invoiceItem->save();
            }

         }
        $request->session()->flash('alert-success', 'Invoice created successfully!');
        return redirect('/workshop/invoice');
    }

    
    public function show($id)
    {
        $invoice=workshopInvoice::find($id);
        // return $invoice;
        $jobcard=jobcard::where('job_card_id',$invoice->jobcard_no)->first();
        $items=workshopInvoiceItems::where('invoice_no',$invoice->invoice_no)->get();
        return view('workshop.invoice.show',compact('invoice','items','jobcard'));
    }

    
    public function edit($id)
    {
        $invoice=workshopInvoice::find($id);
        $jobcards=jobcard::where('job_card_id',$invoice->jobcard_no)->first();
        $items=workshopInvoiceItems::where('invoice_no',$invoice->invoice_no)->get();
        // $jobcard=jobcard::select('job_card_id','reg_no')->where('status',1)->get();
        $jobcard=jobcard::select('job_card_id','id')->where('status',1)->get();

        return view('workshop.invoice.edit',compact('invoice','items','jobcard','jobcards'));
    }

    
    public function update(Request $request, $id)
    {
         $data=request()->validate([
            'invoice_no'=>'required',
            'invoice_date'=>'required',
            'reg_no'=>'required|not_in:0',
            'customer_name'=>'required',
            'part_desc'=>'required',
            'amount'=>'required',
            'technician_name'=>'required',
        ]);    

         $invoice=workshopInvoice::find($id);
         $invoice->invoice_no=$request->invoice_no;
         $invoice->date=$request->invoice_date;
         $invoice->jobcard_no=$request->reg_no;  // reg_no containing job_id
         $invoice->technician_name=$request->technician_name;
         $invoice->sub_total=$request->sub_total;
         $invoice->gst_amount=$request->gst_amount;
         $invoice->discount=$request->discount;
         $invoice->total=$request->total_amount;
         $invoice->gst_percent=$request->percent;
         $invoice->gst_no=$request->gst_no;
         $invoice->pan_adhar_no=$request->pan_adhar_no;
         $invoice->remark=$request->remark;
         if($invoice->save())
         {
          if($request->item_id)
          {
           for($i=0; $i<count($request->item_id); $i++)
            {
                
                $invoiceItem= workshopInvoiceItems::find($request->item_id[$i]);
                $invoiceItem->invoice_no=$request->invoice_no;
                $invoiceItem->part_no=$request->part_no[$i];
                $invoiceItem->part_description=$request->part_desc[$i];
                $invoiceItem->vendor=$request->vendor[$i];
                $invoiceItem->qty=$request->qty[$i];
                $invoiceItem->unit_price=$request->unit_price[$i];
                $invoiceItem->amount=$request->amount[$i];
                $invoiceItem->labour_charges=$request->labour[$i];
                $invoiceItem->save();
            }
          }
          else
          {
               for($i=0; $i<count($request->amount); $i++)
                {
                    $invoiceItem=new workshopInvoiceItems();
                    $invoiceItem->invoice_no=$request->invoice_no;
                    $invoiceItem->part_no=$request->part_no[$i];
                    $invoiceItem->vendor=$request->vendor[$i];
                    $invoiceItem->part_description=$request->part_desc[$i];
                    $invoiceItem->qty=$request->qty[$i];
                    $invoiceItem->unit_price=$request->unit_price[$i];
                    $invoiceItem->amount=$request->amount[$i];
                    $invoiceItem->labour_charges=$request->labour[$i];
                    $invoiceItem->save();
                }
          }

         }
        $request->session()->flash('alert-success', 'Invoice updated successfully!');
        return redirect('/workshop/invoice');
    }

    public function invoice_print($id)
    {
        
        $invoice = workshopInvoice::where('invoice_no',$id)->first();
        $jobcard=jobcard::where('job_card_id',$invoice->jobcard_no)->first();
        $invoiceItem=workshopInvoiceItems::where('invoice_no',$invoice->invoice_no)->get();
        $totAmtWord = $this->numberTowords($invoice->total);
        $pdf = PDF::loadView('workshop.invoice.print',compact('invoice','invoiceItem','jobcard','totAmtWord'));
        return $pdf->stream('my.pdf', array('Attachment' => 0));
    }

     function numberTowords(float $amount)
    {
        $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;
        // Check if there is any number after decimal
        $amt_hundred = null;
        $count_length = strlen($num);
        $x = 0;
        $string = array();
        $change_words = array(
            0 => '', 1 => 'One', 2 => 'Two',
            3 => 'Three', 4 => 'Four', 5 => 'Five', 6 => 'Six',
            7 => 'Seven', 8 => 'Eight', 9 => 'Nine',
            10 => 'Ten', 11 => 'Eleven', 12 => 'Twelve',
            13 => 'Thirteen', 14 => 'Fourteen', 15 => 'Fifteen',
            16 => 'Sixteen', 17 => 'Seventeen', 18 => 'Eighteen',
            19 => 'Nineteen', 20 => 'Twenty', 30 => 'Thirty',
            40 => 'Forty', 50 => 'Fifty', 60 => 'Sixty',
            70 => 'Seventy', 80 => 'Eighty', 90 => 'Ninety'
        );
        $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
        while ($x < $count_length) {
            $get_divider = ($x == 2) ? 10 : 100;
            $amount = floor($num % $get_divider);
            $num = floor($num / $get_divider);
            $x += $get_divider == 10 ? 1 : 2;
            if ($amount) {
                $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;
                $amt_hundred = ($counter == 1 && $string[0]) ? ' and ' : null;
                $string[] = ($amount < 21) ? $change_words[$amount] . ' ' . $here_digits[$counter] . $add_plural . ' 
             ' . $amt_hundred : $change_words[floor($amount / 10) * 10] . ' ' . $change_words[$amount % 10] . ' 
             ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
            } else $string[] = null;
        }
        $implode_to_Rupees = implode('', array_reverse($string));
        $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 
       " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';
        return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
    }


    public function destroy($id)
    {
        //
    }
}
