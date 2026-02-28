   @php
         $brandArr = array(
            'Audi'           => 'upload/brand/audi.png',
            'BMW'            => 'upload/brand/bmw.png',
            'Jaguar'         => 'upload/brand/jaguar.png',
            'Land Rover'     => 'upload/brand/landRover.png',
            'Nissan'         => 'upload/brand/nissan.png',
            'Toyota'         => 'upload/brand/toyota.png',
            'Volvo'          => 'upload/brand/volvo.png',
            'Mazda'          => 'upload/brand/mazda.png',
            'Mercedes Benz'  => 'upload/brand/mercedes.png',
            'Lotus'          => 'upload/brand/lotus.png',
            'Bentley'        => 'upload/brand/bently.png',
            'Aston Martin'   => 'upload/brand/aston_martin.png',
            'Tesla'          => 'upload/brand/tesla.png',
            'Jeep'           => 'upload/brand/Jeep.jpg',
            'Hyundai'        => 'upload/brand/hyundai.png',
            'Honda'          => 'upload/brand/honda.png',
            'VolksWagen'     => 'upload/brand/volkswagen.png',
            'Lexus'          => 'upload/brand/lexus-logo.png',
            'Rolls Royce'    => 'upload/brand/rolls-royce-logo.png',
        );
   @endphp
   <!DOCTYPE html>
   <html lang="en">
   <head>
       <meta charset="UTF-8">
       <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
       <meta name="viewport" content="width=device-width, initial-scale=1.0">
       <meta http-equiv="X-UA-Compatible" content="ie=edge">
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
           integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
       <title>Spec Sheet</title>
       <style>
           .main-head {
               background-color: rgb(243, 142, 159);
               height: 220px;
           }

           .header {
               /* background-color: aqua; */
           }

           .img-style {
               width: 100%;
               height: 150px;
           }

           .pull1 {
               float: left;
               height: 300px;
           }

           .pull2 {
               color: #ffffff;
               float: right;
           }

           .border1{
               border:1px solid gray;
           }
           p.test2 {
               /* background-color: blue; */
               color: #ffffff;
               font-weight: bold;
               writing-mode: vertical-rl;
               -webkit-transform: rotate(90deg);
           }

           .pre {
               height: 200px;
           }
           .prc{
               border: 1px solid;
               border-color: #212529;
               border-radius: 10px;
               text-align: center;
           }

           p.text {
               margin-top: 100px;
           }

           .dark {
               background-color: rgb(243, 142, 159);
               height: 180px;
               color: #ffffff;
               padding: 10px;
               margin-right: 30px;
           }

           .sTag {
               font-weight: bolder;
               margin-left: 15%;
               margin-top: -5px;
           }

           .brand-style {
               width: 80px;
               height: 80px;
           }

           .price {
               font-weight: bold;
               color: black;
           }

           .table1 {
               width: 100%;
               margin-bottom: 1rem;
               color: #212529;
               background-color: transparent;
           }

           .table-borderless>tbody>tr>td,
           .table-borderless>tbody>tr>th,
           .table-borderless>tfoot>tr>td,
           .table-borderless>tfoot>tr>th,
           .table-borderless>thead>tr>td,
           .table-borderless>thead>tr>th {
               border: none;
           }


       </style>
   </head>
   <body class="border1">
       <div class="main-head">
           <div class="header">
               <div class="container-fluid">
                   <div class="row">
                       <div class="col-3 pre pull1">
                           <p class="test2 text">Pre-Owned Luxury Cars</p>
                       </div>
                       <div class="col-9 dark pull2">
                           <span class="bg-dark"><img src="upload/Logo2.png" class="img-style"></span>
                           <div class="bg-dark"><span class="sTag">ANDHERI</span><span
                                   class="sTag">POWAI</span><span class="sTag">DUBAI</span></div>
                           <div class="bg-dark"><span class="sTag">www.moryacars.in</span><span
                                   class="sTag">www.moryacarspvtltd.net</span></div>
                       </div>
                   </div>
               </div>
           </div>

       </div>
       <div class="container">
           <br>
           <div class="col-7 pull1 text-right">
               <span><img src="{{  $brandArr[$cars->brand] }}" class="brand-style"></span>
               {{-- <p>{{$brandArr[$cars->brand]}}</p> --}}
           </div>
           <div class="col-3 prc pull2 text-right">
            <span class="price"><p>
                AED. {{ number_format($carPrice->sellingPrice) }} /-</span>
           </div>
       </div>
       <div class="container-fluid">
           <br>
           <br>
           <br>
           <br>
           <div class="col-8">
               <table class="table table-borderless">
                   <tr>
                       <th>Make</th>
                       <td>{{ $cars->brand }}</td>
                   </tr>
                   <tr>
                       <th>Model</th>
                       <td>{{ $cars->model }}</td>
                   </tr>
                   <tr>
                       <th>Variant</th>
                       <td>{{ $cars->variant }}</td>
                   </tr>
                   <tr>
                       <th>Colour</th>
                       <td>{{ $cars->color }}</td>
                   </tr>
                   <tr>
                       <th>Km Run</th>
                       <td>{{ $cars->usedKm }}</td>
                   </tr>
                   <tr>
                       <th>Reg Type</th>
                       <td>---</td>
                   </tr>
                   <tr>
                       <th>Fuel</th>
                       <td>{{ $cars->fuelType }}</td>
                   </tr>
                   <tr>
                       <th>Reg No</th>
                       <td>{{ $cars->regNo }}</td>
                   </tr>
                   <tr>
                       <th>Owners</th>
                       <td>{{ $cars->noOfOwner }}</td>
                   </tr>
                   <tr>
                       <th>Insurance Type</th>
                       <td>{{ $cars->insurance }}</td>
                   </tr>
               </table>
               {{-- {{ $cars }} --}}
           </div>
       </div>
   </body>
   <body class="border1">
    <div class="main-head">
        <div class="header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-3 pre pull1">
                        <p class="test2 text">Pre-Owned Luxury Cars</p>
                    </div>
                    <div class="col-9 dark pull2">
                        <span class="bg-dark"><img src="upload/Logo2.png" class="img-style"></span>
                        <div class="bg-dark"><span class="sTag">ANDHERI</span><span
                                class="sTag">POWAI</span><span class="sTag">DUBAI</span></div>
                        <div class="bg-dark"><span class="sTag">www.moryacars.in</span><span
                                class="sTag">www.moryacarspvtltd.net</span></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <div class="container">
        <br>
        <div class="col-7 pull1 text-right">
            <span><img src="{{  $brandArr[$cars->brand] }}" class="brand-style"></span>
        </div>
        <div class="col-3 prc pull2 text-right">
         <span class="price"><p>
             Rs. {{ number_format($carPrice->sellingPrice) }} /-</span>
        </div>
    </div>
    <div class="container-fluid">
        <br>
        <br>
        <br>
        <br>
        <div class="col-8">
            <table class="table table-borderless">
                <tr>
                    <th>Make</th>
                    <td>{{ $cars->brand }}</td>
                </tr>
                <tr>
                    <th>Model</th>
                    <td>{{ $cars->model }}</td>
                </tr>
                <tr>
                    <th>Variant</th>
                    <td>{{ $cars->variant }}</td>
                </tr>
                <tr>
                    <th>Colour</th>
                    <td>{{ $cars->color }}</td>
                </tr>
                <tr>
                    <th>Km Run</th>
                    <td>{{ $cars->usedKm }}</td>
                </tr>
                <tr>
                    <th>Reg Type</th>
                    <td>---</td>
                </tr>
                <tr>
                    <th>Fuel</th>
                    <td>{{ $cars->fuelType }}</td>
                </tr>
                <tr>
                    <th>Reg No</th>
                    <td>{{ $cars->regNo }}</td>
                </tr>
                <tr>
                    <th>Owners</th>
                    <td>{{ $cars->noOfOwner }}</td>
                </tr>
                <tr>
                    <th>Insurance Type</th>
                    <td>{{ $cars->insurance }}</td>
                </tr>
            </table>
            {{-- {{ $cars }} --}}
        </div>
    </div>
</body>

   </html>
