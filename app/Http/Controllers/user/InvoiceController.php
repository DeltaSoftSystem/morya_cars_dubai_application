<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\add_due;
use App\Models\booking;
use App\Models\cars;
use App\Models\Pricing;
use Illuminate\Http\Request;
use PDF;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $booking = booking::all();
        $cars = cars::all();
        return view('user.bookingManage.index', compact('booking', 'cars'));
    }
    // public function index()
    // {
    //     $booking = booking::all();
    //     $cars = cars::all();
    //     return view('admin.bookingManage.index', compact('booking', 'cars'));
    // }

    public function addPayment($id)
    {
        
        $booking = booking::where('id',$id)->first();
        $carId = $booking->carId;
        $carDetails = cars::find($carId);
        $carPrice = Pricing::where('carId', $carId)->first();
        return view('user.bookingManage.addPayment', compact('booking','carDetails', 'carPrice'));
    }

    public function addPaymentPost(Request $request)
    {
        $bookingId = $request->bookingId;
        $data = request()->validate([
            'dueAmt'        => 'required|not_in:0'
        ]);
        $sellingPrice = $request->sellingPrice;
        $paidAmt = $request->paidAmt;
        $dueAmt = $request->dueAmt;
        $totPaidAmt = $paidAmt+$dueAmt;
        if($totPaidAmt > $sellingPrice){
           $request->session()->flash('alert-danger', 'Oh! Enter Amount is over then Due Amount');
           return redirect()->to('admin/bookingManage/addPayment/'.$bookingId);
        }
        // dd($request);
        $add_due = new add_due();
        $add_due->bookingId = $bookingId;
        $add_due->carId = $request->carId;
        $add_due->sellingPrice = $request->sellingPrice;
        $add_due->dueAmt = $request->oldDueAmt;
        $add_due->addDueAmt = $request->dueAmt;
        $add_due->date = date('Y-m-d');
        $paymentStatus = 2;
        if($request->oldDueAmt == 0){
            $paymentStatus = 1;
        }
        $add_due-> save();
        $dueId = $add_due->id;
        $bookingEdit = booking::find($bookingId);
        $bookingEdit->amountPaid = $totPaidAmt;
        $bookingEdit->paymentStatus = $paymentStatus;
        $bookingEdit->save();
        if($request->print){
            return redirect('user/bookingManage/receipt/'.$dueId);
        }
        $request->session()->flash('alert-success', 'Due Amount Added Successfully!');
        return redirect('user/bookingManage/pendingPayment');



    }
    public function printDueReceipt($id)
    {
        // dd("hi");
        $add_dues = add_due::where('id', $id)->first();
        $carId = $add_dues->carId;
        $bookingId = $add_dues->bookingId;
        $booking = booking::find($bookingId)->first();
        $totDue = $add_dues->dueAmt-$add_dues->addDueAmt;
        $totDueWord = $this->numberTowords($totDue);
        $cars = cars::find($carId)->first();
        $pdf = PDF::loadView('user.bookingManage.reciept', compact('add_dues', 'booking', 'cars', 'add_dues', 'totDueWord'));
        return $pdf->stream('my.pdf', array('Attachment' => 0));
    }
    public function viewReceipt ($id)
    {
        $cars = cars::all();
        $add_dues = add_due::where('bookingId', $id)->get();
        $booking = booking::where('id',$id)->first();
        // dd($booking);
        return view('user.bookingManage.viewReceipt', compact('add_dues', 'cars','booking'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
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
        $cars = cars::all();
        $booking = booking::where('paymentStatus', 2)->get();
        // dd( $booking);
        return view('user.bookingManage.pendingPayment', compact('booking', 'cars'));

    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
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

}
