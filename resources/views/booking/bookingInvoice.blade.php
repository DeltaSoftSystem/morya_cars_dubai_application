<!DOCTYPE html>
<html>
<head>
    <title>Booking Invoice</title>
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
    .text-bold-2{
        font-weight: bold;
    }
    .border{
        border:1px solid grey;
    }
    .border-left{
        border-left:1px solid grey;
    }
    .border-right{
        border-right:1px solid grey;
    }
    .border-top{
        border-top:1px solid grey;
    }
    .border-bot{
        border-bottom:1px solid grey;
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
    .w-20{
        width: 20%;
    }
    .w-15{
        width: 15%;
    }
    .w-70{
        width: 70%;
    }
    .w-60{
        width: 60%;
    }
    .w-40{
        width: 40%;
    }
    .p-10{
        padding: 10px;
    }
    .p-5{
        padding: 5px;
    }
    .pull-left{
        float: left;
    }
    .pull-right{
        float: right;
    }
    .text-size{
        font-size: 12.5px;
    }
    .text-15{
        font-size: 15px;
    }
    .mt-61{
        margin-top: 61px;
    }
    .pl-5{
        padding-left: 5px;
    }
    .bill-add{
        min-height: 60px;
    }
    .text-14{
        font-size: 14px;
    }
    .bill-bot{
        min-height: 265px;
    }
    .text-20{
        font-size: 20px;

    }
</style>
<body class="border">
    <div class="">
        <div class="w-60 border-left border-top border-bot pull-left p-5">
            <img src="upload/logo1.png" class="img-style">
        </div>
        <div class="w-40 pull-right border-top border-bot border-right border-left p-5">
            <p class="m-0 text-bold">MORYA CARS PVT. LTD.</p>
            <p class="m-0 text-size">Near Suvarna Mandir, Main JVKR Road, Punchkutir, Powai Mumbai 400076</p>
        </div>
    </div>
    <table class="table w-100 mt-61">
        <tr align="center">
            <td class="w-100"><span class="text-bold">Company Details</span></td>
            <td class="w-50"><b>Date</b> <br>{{ date('d/m/Y', strtotime($soldCar->bookDate)) }}</td>
            <td class="w-50"><b>Invoice Number</b> <br> {{'MCPL-'. sprintf("%03d", $soldCar->invoiceNo) }}</td>
            <td class="w-50"><span class="text-bold text-20">Tax Invoice</span></td>
        </tr>
        <tr align="left">
            <td colspan="1">
                <span class="">
                    GSTIN NO. 27AALCM2135J1ZC<br><br>
                    GSTIN TYPE:  REGULAR<br><br>
                    PAN NO:. AALCM2135J
                </span>
            </td>
            <td colspan="3" class="col-height p-0">
                <div class="">
                    <b>&nbsp; Customer Details: </b>
                    <hr>
                    &nbsp; Customer Name: M/S {{ $soldCar->buyerName }} <br>
                    &nbsp; Customer Aadhaar No.:{{ ($soldCar->aadharNo != null) ? $soldCar->aadharNo : 'N.A.' }} <br>
                    &nbsp; Customer PAN No.: {{ ($soldCar->panNo != null) ?  $soldCar->panNo : 'N.A.' }} <br>
                    &nbsp; Mobile No.: {{ $soldCar->mobileNo }} <br>
                    &nbsp; Customer GSTIN No.: {{ ($soldCar->gstin != null) ?  $soldCar->gstin : 'N.A.' }} <br>
                </div>
            </td>
        </tr>
    </table>
    <div class="border pl-5">
        Billing Address:
    </div>
    <div class="border pl-5 text-15 bill-add">
        {{ $soldCar->address }}
    </div>
    <div class="border pl-5">
        Delivery Address:
    </div>
    <div class="border pl-5 text-15 bill-add">
        {{ $soldCar->address }} 
    </div>
    <table class="table w-100">
        <tr>
            <th class="text-14 w-30">Vehicle Details</th>
            <th class="text-14 w-15">Vehicle Cost</th>
            <th class="text-14 w-15">TCS 0.1%</th>
            <th class="text-14">RTO Charges</th>
            <th class="text-14">Insurance Amount</th>
            <th class="text-14 w-20">Total Amount</th>
        </tr>
        <tr valign="top" class="text-bold-2">
            <td>Make: {{ $cars->brand }}</td>
            <td rowspan="6 " align="center">
                @if($soldCar->calcWithDiscount == 1)
                    {{number_format($pricing->discountPrice) }}
                @else
                    {{number_format($pricing->sellingPrice) }}
                @endif
            </td>
            <td rowspan="6" align="center">{{number_format($tcsPec) }}</td>
            <td rowspan="6" align="center">{{number_format($soldCar->rtoCharge) }}</td>
            <td rowspan="6" align="center">{{number_format($soldCar->insuranceAmt) }}</td>
            <td rowspan="6" align="center">{{number_format($totAmt) }}</td>
        </tr>
        <tr class="text-bold-2">
            <td>Model: {{ $cars->model }}</td>
        </tr>
        {{-- <tr class="text-bold-2">
            <td>Year: {{ $cars->regDate}}</td>
        </tr> --}}
        <tr class="text-bold-2">
            <td>Chassis No.: <br> &nbsp;{{ $cars->vinNo }}</td>
        </tr>
        <tr class="text-bold-2">
            <td>Engine No.: {{ $cars->engineNo }}</td>
        </tr>
        <tr class="text-bold-2">
            <td>Unique Id.: {{ $cars->id }}</td>
        </tr>
    </table>
    <div class="border pl-5 text-15 bill-add">
        <b>Total Amount In Words:</b>  {{ $digit .'Only'}}
    </div>
    <div class="border pl-5 text-15 bill-add">
        <b>Remarks:</b>  {{ $soldCar->remark }}
    </div>
<div class="table-section bill-bot bill-tbl w-60 pull-left">

</div>
<div class="table-section bill-bot border bill-tbl w-40 pull-right">
    <div class="w-100 text-center text-bold">For Morya Cars Pvt. Ltd.</div>
    <br><br><br><br><br><br><br><br><br><br><br>
    <div class="w-100 text-center text-bold">Authorised Signatory</div>
</div>

</html>