<!DOCTYPE html>
<html>
<head>
    <title>Due Receipt</title>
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
        top:50px;
        position: absolute;
        font-weight: bold;
        font-size:25px;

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
    .p-10{
        padding: 10px;
    }
</style>
<body class="border p-10">
<div class="head-title">
    <h1 class="text-center m-0 p-0">Receipt</h1>
</div>
<div class="add-detail mt-10">
    <div class="w-50 float-left logo mt-10">
        <span>MORYA CARS PVT. LTD.</span>
         <p>Near Suvarna Mandir, Main JVKR Road,
            Punchkutir, Powai Mumbai 400076</p>     
    </div>
    <div class="w-50 float-left mt-10 ml-150">
        <p class="m-0 pt-5 text-bold w-100">Date : <span class="gray-color">{{ date('d/m/Y', strtotime($add_dues->date)) }}</span></p>
        <p class="m-0 pt-5 text-bold w-100">Bill No : <span class="gray-color">MCPL-{{ sprintf("%03d", $booking->invoiceNo) }}</span></p>
        <p class="m-0 pt-5 text-bold w-100">Receipt No : <span class="gray-color">RCPT-{{ sprintf("%03d", $add_dues->id) }}</span></p>
         
    </div>
    <div style="clear: both;"></div>
</div>
<div class="table-section bill-tbl w-50 mt-10">
    <h4>To,</h4>
    <p class="m-0">M/S.   {{ucwords($booking->buyerName)}}</p>
    <p class="m-0"> {{ucwords($booking->address)}}</p>
</div>
<div class="table-section bill-tbl w-100 mt-10">
    <table class="table w-100 mt-10">
        <tr>
            <th class="w-50">Make</th>
            <th class="w-100">Model & variant</th>
            <th class="w-50">Unique Id.</th>
            <th class="w-50">Price</th>
        </tr>
        <tr align="center">
            <td>{{ $cars->brand }}</td>
            <td>{{ $cars->model.''.$cars->variant}}</td>
            {{-- <td>{{ $unique }}</td> --}}
            <td>{{ $cars->carId }}</td>
            <td>{{ number_format($add_dues->sellingPrice) }}</td>
        </tr>
       
        <tr>
            <td colspan="4">
                <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                <br/>
                <div class="total-part">
                    <div class="total-left w-85 float-left" align="right">
                        <p>Total Amount</p>
                        <p>Paid Amount</p>
                        --------------------------
                        <p>Total Due Amount</p>

                    </div>
                    <div class="total-right w-15 float-left text-bold" align="right">
                        <p>&nbsp;{{ number_format($add_dues->dueAmt) }}</p>
                        <p>&nbsp; {{ number_format($add_dues->addDueAmt) }}</p>
                        -------------------
                        <p>{{ ($add_dues->dueAmt-$add_dues->addDueAmt == 0) ? 'Nil':number_format($add_dues->dueAmt-$add_dues->addDueAmt) }}</p>
                    </div>
                    <div style="clear: both;"></div>
                </div> 
            </td>
        </tr>
    </table>
    <p class="m-0" style="font-size: 14px;"><br/><b>RUPEES:</b> {{ $totDueWord }} Only</p>
    <br>
    <div class="w-50 float-left mt-10">
        <p class="m-0">Thanking You,</p>
        <p class="m-0">Yours truly,</p>
        <p class="m-0 text-bold">For MORYA CARS PVT. LTD. </p>
        <p></p>
        <p></p>
        <p style="font-size: 12px;">(Authorised Signatory)</p>
    </div>
    {{-- <div class="w-35 float-left mt-10 border ml-80 p-10">
        <p class="m-0">Please pay this bill Amount To</p>
        <p></p>
        <p class="m-0">IFSC CODE:</p>
        <p class="m-0">ACCOUNT NO:</p>
        <p class="m-0">MICR CODE:</p>
    </div> --}}
    <div style="clear: both;"></div>

    <hr>
    <br/>
    {{-- <div class="w-100">
        <p class="m-0">Note: Payment shall be made within 3 days from the date of submission.</p>
        <p class="m-0">GST. No. <b>27AWPPS9415E2ZZ</b></p>
        <p class="m-0">PAN NO. <b>AWPPS9415E</b></p>
        <p class="m-0">Email Id: chetan_vakra_bl@yahoo.com</p>
    </div> --}}

</div>
</html>