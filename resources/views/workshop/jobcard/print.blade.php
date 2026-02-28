<!DOCTYPE html>
<html>
<head>
    <title>Job Card</title>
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
        padding-top:30px;
        margin-left: 150px;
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
<div class="add-detail p-10">
    <div class="w-40 float-left logo" style="margin-top: -40px;">
        <img src="{{public_path('dist/img/workshop_logo.png')}}" style="width:150px; height: 100px"> 
    </div>
    <div class="w-60 float-left" style="margin-left: 20px;">
        <h1 class="m-0 pt-5 w-100">BAPPA MORYA</h1>
        <p class="m-0">LUXURY CAR CARE PVT. LTD.</p>
    </div>

  
    <div style="clear: both;"></div>
</div>
<div class="add-detail text-center border">
    <table style="margin:0; width: 100%;">
        <tr style="color:grey">
            <td>Job No</td>
            <td>Job Date</td>
            <td>Car Unique Id</td>
            <td>Year</td>
            <td>Mileage</td>
        </tr>
        <tr>
            <td>{{$jobcard->job_card_id}}</td>
            <td>{{$jobcard->job_date}}</td>
            <td>{{$jobcard->id}}</td>
            <td>{{$jobcard->year}}</td>
            <td>{{$jobcard->mileage}}</td>
        </tr>
        <tr><td colspan="5"></td></tr>
        <tr style="color:grey">
            <td>Date/Time In</td>
            <td>Date/Time Out</td>
            <td>Car Make</td>
            <td>Car Model</td>
            <td></td>
        </tr>
        <tr>
            <td>{{$jobcard->date_in}}</td>
            <td>{{$jobcard->date_out}}</td>
            <td>{{$jobcard->brand}}</td>
            <td>{{$jobcard->model}}</td>
            <td></td>
        </tr>
        <tr><td colspan="5"></td></tr>
        <tr style="color:grey">
            <td>Customer Name</td>
            <td>Customer Contact No</td>
            <td>Customer Email Id</td>
            <td>Engine Size</td>
            <td>Vin No</td>
            
        </tr>
        <tr>
            <td>{{$jobcard->customer_name}}</td>
            <td>{{$jobcard->customer_number}}</td>
            <td>{{$jobcard->customer_email_id}}</td>
            <td></td>
            <td>{{$jobcard->vin_no}}</td>
        </tr>
      
    </table>
  
</div>
<div class="container" style="margin-top:20px">
    <div class="w-50 float-left border">
        <table style="width:100%">
            <tr>
                <td style="color:grey;">Approved job work</td>
            </tr>
            @foreach($jobs as $j)
            <tr><td class="m-0">{{$j->approved==1 ? $j->work:''}}</td></tr>
            @endforeach
        </table>
        <table style="width:100%; margin-top:5px">
            <tr><td style="color:grey;">Completed job work</td></tr>
             @foreach($jobs as $j)
            <tr><td class="m-0">{{$j->done==1 ? $j->work:''}}</td></tr>
            @endforeach
        </table>
    </div>
    <div class="w-50 float-left">
        
        @foreach($job_img as $i)
            
            <img src="{{public_path('jobcard/'.$i->img)}}" style="width:50%">
        @endforeach
    </div>
    <div style="clear: both;"></div>
</div>
<!-- <div class="table-section bill-tbl w-100 border">
    <div class="float-left border text-center" style="width:25%">
        <p class="m-0" style="padding:7px;background: #F4F4F4;
        font-size:15px; font-weight: bold;">Vehicle Details</p>
        <div class="border text-center">
            <p class="m-5">Make:<br>{{strtoupper($jobcard->brand)}}</p>
        </div>
        <div class="border text-center">
            <p class="m-5">Model:<br>{{strtoupper($jobcard->model)}}</p>
        </div>
        <div class="border text-center">
            <p class="m-5">Reg No:<br>{{strtoupper($jobcard->reg_no)}}</p>
        </div>
        <div class="border text-center">
            <p class="m-5">Scan To Pay:<br> <img src="{{public_path('dist/img/qr_bank.jpg')}}" style="width:100px ;height: 100px;"></p>
        </div>
        
    </div>
    <table class="table float-left" style="width: 74.4%;">
        <tr>
            <th class="w-100">Work Description</th>
            <th class="w-50">Unit Price</th>
            <th class="w-30">Qty</th>
            <th class="w-30">Labour</th>
            <th class="w-50">Amount</th>
        </tr>
       <tr></tr>
        
        <tr>
            <td rowspan="5" class="p-0">
                <div class="">
                <p class="m-0"><u>Bank Details</u></p>
                <p style="margin-bottom: 0;">
                    Federal Bank <br>
                    Branch: Ulhasnagar
                    <br>
                    Bank A/c No: 16160200005647<br>
                    IFSC: FDRL0001616 
                </p>
            </div>
            </td>
            <td></td>
            <td colspan="2" class="text-right"><b>Total:</b></td>
        </tr>
       
        
    </table>

    <div style="clear: both;"></div>
    
    <div class="border text-center">
        <div class="w-50 float-left"></div>
        <div class="w-50 float-left border">
            <p class="m-0 text-bold">For Bappa Morya Luxury Car Care Pvt. Ltd. </p> 
            <p></p>
            <p></p>
            <br>
            <p style="font-size: 12px;" class="m-0">(Authorised Signatory)</p>   
        </div>
    </div>

    
    <div style="clear: both;"></div>

</div> -->
</html>