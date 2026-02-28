<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
</head>
<style type="text/css">
    body{
        font-family: 'Roboto Condensed', sans-serif;
    }
    .m-0{
        margin: 0px;
    }
    .p-0{
        padding: 0px;
    }
    .pt-5{
        padding-top:5px;
    }
    .mt-10{
        margin-top:10px;
    }
    .text-center{
        text-align:center !important;
    }
    .w-100{
        width: 100%;
    }
    .w-50{
        width:50%;   
    }
    .w-85{
        width:85%;   
    }
    .w-15{
        width:15%;   
    }
    

    .logo img{
        width:45px;
        height:45px;
        padding-top:30px;
    }
    .logo span{
        top:60px;
        position: absolute;
        font-weight: bold;
        font-size:20px;

    }
    .gray-color{
        color:#5D5D5D;
    }
    .text-bold{
        font-weight: bold;
    }
    .border{
        border:1px solid black;
    }
    table tr,th,td{
        border: 1px solid #d2d2d2;
        border-collapse:collapse;
        padding:7px 8px;
    }
    table tr th{
        background: #F4F4F4;
        font-size:15px;
    }
    table tr td{
        font-size:13px;
    }
    table{
        border-collapse:collapse;
    }
    .box-text p{
        line-height:10px;
    }
    .float-left{
        float:left;
    }
    .total-part{
        font-size:16px;
        line-height:12px;
    }
    .total-right p{
        padding-right:20px;
    }
    .ml-150{
        margin-left: 150px;
    }
    .border{
        border: solid 1px grey;
    }
    .ml-80{
        margin-left: 80px;
    }
    .w-35{
        width: 35%;
    }
    .w-30{
        width: 30%;
    }
    .p-10{
        padding: 10px;
    }
    .border-bottom{
        border-bottom: 2px solid #d2d2d2;
    }
    .m-5{
        margin:5px;
    }
    .text-right{
        text-align: right;
    }
</style>
<body class="border">
<!-- <div class="head-title">
    <h1 class="text-center m-0 p-0">Invoice</h1>
</div> -->
<div class="add-detail p-10" style="background:black;">
    <div class="w-50 float-left logo" style="margin-top: -40px;">
        <img src="{{public_path('dist/img/morya_car_care_logo.png')}}" style="width:350px; height: 130px;"> 
    </div>
    <div class="w-50 float-left text-center" style="color:#FFD700">
        <p class="m-0 pt-5 w-100">GSTN NO : 27ABWFM6224B1Z4</p>
        <p class="m-0 pt-5 w-100">GSTN Type : REGULAR</p>
        <p class="m-0 pt-5 w-100">PAN No : ABWFM6224B</p>
        <h1 class="m-0 pt-5 pb-0">INVOICE</h1>
    </div>

    <!-- <div class="w-50 float-left ml-150">
        <p class="m-0 pt-5 text-bold w-100">Date : {{date('d/m/Y', strtotime($invoice->date))}}<span class="gray-color"></span></p>
        <p class="m-0 pt-5 text-bold w-100">Invoice No : {{ $invoice->invoice_no }}<span class="gray-color"></span></p>
         
    </div> -->
    <div style="clear: both;"></div>
</div>
<!--<div class="add-detail text-center border">
    <table style="margin:0; width: 100%; text-align: center;">
        <tr>
            <td>Copany Details</td>
            <td>Date<br>{{date('d/m/Y', strtotime($invoice->date))}}</td>
            <td>INVOICE NUMBER<br>{{ $invoice->invoice_no }}</td>
            <td>TAX INVOICE</td>
        </tr>
    </table>
  
</div>-->
<div class="container">
    <div class="w-40 float-left border p-10" style="padding-bottom: 12px;">
        <p class="m-0 pt-5 w-100 text-center" style="font-size:12px">CHOKSI COMPOUND<br>SURVEY NO 38/3<br>NEXT TO ICC CHAMBERS SAKI VIHAR ROAD<br>ANDHERI EAST<br>MUMBAI 400072<span class="gray-color"></span></p><span class="gray-color"></span></p>
        <br>
    </div>
    <div class=" float-left border" style="width:60%; padding-left:0px;">
        
        <p class="m-0 text-center border-bottom">Customer Details</p>
        <div style="padding-left:10px">
        <p class="m-0">Customer Name: {{$jobcard->customer_name}}</p>
        <p class="m-0">PAN/Adhar No: {{$invoice->pan_adhar_no}}</p>
        <p class="m-0">Customer GST No: {{$invoice->gst_no}}</p>
        <p class="m-0">Mobile No: {{$jobcard->customer_number}}</p>
        </div>
        <br>
    </div>
    <div style="clear: both;"></div>
</div>
<div class="table-section bill-tbl w-100 border">
    <div class="float-left border text-center" style="width:25%">
        <p class="m-0" style="padding:7px;background: black; color:#FFD700;
        font-size:15px; font-weight: bold;">Vehicle Details</p>
        <div class="border text-center">
            <p class="m-5">Make:<br>{{strtoupper($jobcard->brand)}}</p>
        </div>
        <div class="border text-center">
            <p class="m-5">Model:<br>{{strtoupper($jobcard->model)}}</p>
        </div>
        {{-- <div class="border text-center">
            <p class="m-5">Reg No:<br>{{strtoupper($jobcard->reg_no)}}</p>
        </div> --}}
        <div class="border text-center">
            <p class="m-0" style="background: black;color:#FFD700;">Scan To Pay:<p>
            <img src="{{public_path('dist/img/qr_bank.png')}}" class="w-100" style="margin-top:-15px">
        </div>
        
    </div>
    <table class="table float-left" style="width: 74.4%;">
        <tr style="color:#FFD700;">
            <th class="w-100" style="background: black; ">Work Description</th>
            <th class="w-50" style="background: black; ">Unit Price</th>
            <th class="w-30" style="background: black;">Qty</th>
            <th class="w-30" style="background: black;">Labour</th>
            <th class="w-50" style="background: black;">Amount</th>
        </tr>
        @foreach($invoiceItem as $i) 
        <tr align="center">
            
            <td>{{ucwords($i->part_description)}}</td>
            <td>{{$i->unit_price}}</td>
            <td>{{$i->qty}}</td>
            <td>{{$i->labour_charges}}</td>
            <td>{{$i->amount}}</td>

        </tr>
        @endforeach
        
        <tr>
            <td rowspan="5" class="p-0">
                
            </td>
            <td></td>
            <td colspan="2" class="text-right"><b>Total:</b></td>
            <td class="text-center"><b>{{$invoice->sub_total}}</b></td>
        </tr>
        @if($invoice->gst_amount)
        <tr>
            <td></td>
            <td colspan="2" class="text-right"><b>SGST 9%:</b></td>
            <td class="text-center"><b>{{$invoice->gst_amount/2}}</b></td>
        </tr>
        <tr>
            <td></td>
            <td colspan="2" class="text-right"><b>CGST 9%:</b></td>
            <td class="text-center"><b>{{$invoice->gst_amount/2}}</b></td>
        </tr>

          @endif
          <tr>
              <td></td>
              <td colspan="2" class="text-right"><b>Discount:</b></td>
             <td class="text-center"><b>{{$invoice->discount}}</b></td> 
          </tr>
            <tr>
                
                <td colspan="3" class="text-right"><b>Payable Amount:</b></td>
                <td class="text-center"><b>{{$invoice->total}}</b></td>
            </tr>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
        </tr>
            
    </table>
    <div class="border" style="font-size:10px padding:4px">
        <p><span style="text-decoration:underline; color:red">DISCLAIMER:</span><br>Morya Luxury Car Care is not responsible for any damage or loss that may occur to your vehicle or its contents during or after the repair service.</p>
        <p><span style="text-decoration:underline; color:red">WARRANTY DISCLAIMER:</span><br>Morya Luxury Car Care makes no warranties, express or implied, concerning the repair service.</p>
    </div>

    <div style="clear: both;"></div>
    
    <div class="border text-center">
        <div class="float-left border" style="width:25%">
            <p class="m-0" style="font-size:14px; padding: 5px 10px;">TOTAL AMOUNT IN WORDS: </p>
        </div>
        <div class="float-left">
            <p class="m-0" style="font-size: 14px; padding: 5px 10px;"><b>RUPEES: {{$totAmtWord}}</b> Only</p>
        </div>
        
    </div>
    <div style="clear: both;"></div>
    <div class="border">
        <p class="m-0" style="padding:5px 10px">Remarks:</p>
        <p></p>
    </div>
    <div class="">
        <div class="w-50 float-left">
            <div class="" style="padding-left:5px">
                <p class="m-0"><u>Bank Details</u></p>
                <p style="margin-bottom: 0; font-size:14px;">
                    Federal Bank <br>
                    Branch: Andheri East
                    <br>
                    Bank A/c No: 18290200004635<br>
                    IFSC: FDRL0001829 
                </p>
            </div>
        </div>
        <div class="w-50 float-left text-right" style="border-left:solid 1px grey;">
            <p class="m-0 text-bold" style="margin-right:10px">For Morya Luxury Car Care </p> 
            <p></p>
            <p></p>
            <br>
            <p style="font-size: 12px; margin-right:10px" class="m-0">(Authorised Signatory)</p>   
        </div>
    </div>

    
    <div style="clear: both;"></div>

</div>
</html>