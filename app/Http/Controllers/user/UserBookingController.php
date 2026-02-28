<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\add_due;
use App\Models\Agent;
use App\Models\booking;
use App\Models\Branch;
use App\Models\car_image;
use App\Models\cars;
use App\Models\Location;
use App\Models\Pricing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF;

class UserBookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index($id)
    {
        $cars = cars::find($id);
        $carImage = car_image::where('carId', $id)->first();
        $pricing = Pricing::where('carId', $id)->first();
        // dd("Hui");
        return view('user.booking', compact('cars', 'carImage'));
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

        $cars = cars::find($id);
        $carImage = car_image::where('carId', $id)->first();
        $pricing = Pricing::where('carId', $id)->first();
        $agents = Agent::all();
        $soldCar = booking::where('carId', $id)->first();

        return view('user.booking.show', compact('cars', 'carImage', 'pricing', 'agents', 'soldCar'));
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

        $carPrice = Pricing::where('carId',$request->carId)->first();
        $paymentStatus = 1;
        if($request->amountPaid < $carPrice->sellingPrice){
            $paymentStatus = 2;
        }
        $branchId = Auth::guard('web')->user()->branch_id;
        $userBranchName = Branch::where('id', $branchId)->first();
        $carBranchName = Branch::where('id', $request->locationId)->first();
        
        // $location = Location::where('id', $request->locationId)->first();
        if ($request->locationId != $branchId) {
            $request->session()->flash('alert-danger', 'Car current branch is '.$carBranchName->branch_name.'-'.$carBranchName->location.', and your branch is '.$userBranchName->branch_name.'-'.$userBranchName->location);
            return redirect()->to('user/booking/' . $request->carId);
        }
        $data = request()->validate([
            'buyerName'         => 'required',
            'mobileNo'          => 'required|digits:10|numeric',
            'aadharNo'          => 'required|digits:12|numeric',
            'address'           => 'required',
            'paymentType'       => 'required|not_in:0',
            'amountPaid'        => 'required|numeric',
            'agentId'           => 'required|not_in:0',
        ]);
        //paymentStatus
        $lastInvoiceNo = 0;
        $lastDate = booking::latest('id')->first();
        if(isset($lastDate->invoiceNo)){
            $lastInvoiceNo = $lastDate->invoiceNo;
        }else{
            $lastInvoiceNo = 1;
        }

        $invoiceNo = $lastInvoiceNo + 1;
        $curDate= date('Y-m-d');
        $booking = new booking();
        $booking->buyerName = $request->buyerName;
        $booking->mobileNo = $request->mobileNo;
        $booking->emailId = $request->emailId;
        $booking->address = $request->address;
        $booking->paymentType = $request->paymentType;
        $booking->transactionId = $request->transactionId;
        $booking->amountPaid = $request->amountPaid;
        $booking->agentId = $request->agentId;
        $booking->remark = $request->remark;
        $booking->carId = $request->carId;
        $booking->bookDate = $curDate;
        $booking->invoiceNo = $invoiceNo;
        $booking->aadharNo = $request->aadharNo;
        $booking->panNo = $request->panNo;
        $booking->gstin = $request->gstin;
        $booking->rtoCharge	= $request->rtoCharge;
        $booking->insuranceAmt = $request->insuranceAmt;
        $booking->paymentStatus = $paymentStatus;
        $booking->save();
        $carEdit = cars::find($request->carId);
        $booked = 2;
        $carEdit->bookDate = $curDate;
        $carEdit->bookFlag = $booked;
        $carEdit->save();
        $bookingId = $booking->id;
        if ($paymentStatus == 2) {
            $add_due = new add_due();
            $add_due->bookingId = $bookingId;
            $add_due->carId = $request->carId;
            $add_due->sellingPrice = $carPrice->sellingPrice;
            $add_due->dueAmt = $carPrice->sellingPrice;
            $add_due->addDueAmt = $request->amountPaid;
            $add_due->date = date('Y-m-d');
            $add_due-> save();
        }
        $request->session()->flash('alert-success', 'Car has been booked successfully!');
        return redirect('user/display');
    }

    public function bookingInvoice($id)
    {
        $cars = cars::find($id);
        $carImage = car_image::where('carId', $id)->first();
        $pricing = Pricing::where('carId', $id)->first();
        $agents = Agent::all();
        $soldCar = booking::where('carId', $id)->first();
        $amt = $soldCar->amountPaid;
        $sellingPrice = $pricing->sellingPrice;
        $tcsPec = (0.1 / 100) * $amt;
        // $totAmt = $soldCar->amountPaid+$soldCar->rtoCharge+$soldCar->insuranceAmt+$tcsPec;
        $totAmt = $sellingPrice+$soldCar->rtoCharge+$soldCar->insuranceAmt+$tcsPec;

        $digit = $this->numberTowords($totAmt);
        $pdf = PDF::loadView('user.booking.bookingInvoice', compact('cars', 'pricing', 'agents', 'soldCar','digit', 'tcsPec', 'totAmt'));

        //return $pdf->download('nicesnippets.pdf');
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
