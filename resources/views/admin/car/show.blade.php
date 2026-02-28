@extends('layouts.admin-app')
@section('title', 'Car Details')

@section('content')
    <style>
        .img-size {
            /* 	padding: 0;
            margin: 0; */
            height: 450px;
            width: 650px;
            background-size: cover;
            overflow: hidden;
        }

        .modal-content {
            margin-left: -20%;
            width: 650px;
            border: none;
        }

        .modal-body {
            padding: 0;
        }

        .carousel-control-prev-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23009be1' viewBox='0 0 8 8'%3E%3Cpath d='M5.25 0l-4 4 4 4 1.5-1.5-2.5-2.5 2.5-2.5-1.5-1.5z'/%3E%3C/svg%3E");
            width: 30px;
            height: 48px;
        }

        .carousel-control-next-icon {
            background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23009be1' viewBox='0 0 8 8'%3E%3Cpath d='M2.75 0l-1.5 1.5 2.5 2.5-2.5 2.5 1.5 1.5 4-4-4-4z'/%3E%3C/svg%3E");
            width: 30px;
            height: 48px;
        }

    </style>
    @php
    $pageTitle = 'car';
    @endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <div class="container-fluid col-12 col-sm-10">
        <div class="container">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error) 
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="flash-message">
                @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                    @if (Session::has('alert-' . $msg))
                        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                                class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Car Details: {{ $cars->brand }} {{ $cars->model }}
                            {{ $cars->variant }}</div>
                        <div class="car-body p-4">
                            <div class="row">
                                <div class="col-md-4">
                                    @if ($carImage != null)
                                        @if($cars->bookFlag==2)
                                        <h4 class="m-0"><span class="badge badge-warning" style="position: absolute;">Sold</span></h4>
                                        @endif


                                        <a href="#" class="btn btn-lg btn-primary" data-toggle="modal" data-target="#largeModal">

                                            <img src="@if ($carImage != null) {{ asset('upload/car_images') . '/' . $carImage->images }} @endif"
                                                class="img-fluid img-rounded">
                                        </a>
                                    @endif
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h1 class="text-gold"> {{ $cars->brand }} {{ $cars->model }}
                                                {{ $cars->variant }}</h1>
                                        </div>
                                    </div>

                                    <table class="table table-sm">
                                        <tr>
                                            <th>Price </th>
                                            <td class="text-gold">
                                                @if(isset($carPrice->sellingPrice))
                                                    {{ 'AED ' . str_replace( ',', '', number_format($carPrice->sellingPrice)) }}
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Model Year</th>
                                            <td>{{ substr($cars->mfgDate, 0, -3) }}</td>
                                        </tr>
                                        <tr>
                                            <th>KM Driven</th>
                                            <td>{{ $cars->usedKm }}</td>
                                        </tr>
                                        <tr>
                                            <th>Fuel Type</th>
                                            <td>{{ ucfirst($cars->fuelType) }}</td>
                                        </tr>

                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Unique Id.</th>
                                            <td>{{ $cars->id }}</td>
                                        </tr>
                                        <tr>
                                            <th>Manufacturing Year</th>
                                            {{-- <td>{{ date_create_from_format('yy-m', $cars->mfgDate)->format('Y-M') }} --}}
                                                <td>{{$cars->mfgDate}}</td>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Variant</th>
                                            <td>{{ $cars->variant }}</td>
                                        </tr>
                                        <tr>
                                            <th>Color</th>
                                            <td>{{ $cars->color }}</td>
                                        </tr>
                                        <tr>
                                            <th>No of Owner</th>
                                            <td>{{ $cars->noOfOwner }}</td>
                                        </tr>
                                    </table>
                                </div>

                            </div>
                            <div class="row">
                                {{-- <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Insurance</th>
                                            <td>{{ $cars->insurance }}</td>
                                        </tr>
                                        <tr>
                                            <th>Insurance Validity</th>
                                           <td>@if($cars->insuranceValidity!=NULL){{ date('d/m/Y', strtotime($cars->insuranceValidity)) }}@endif</td>
                                        </tr>

                                    </table>
                                </div> --}}
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        {{-- <tr><th>Documents</th><td>RC,OTT,Second Key, Pan, Adhar, Bank NOC</td></tr> --}}
                                        <tr>
                                            <th>Second Key</th>
                                            <td>{{ $cars->secondKey == 1 ? 'Yes' : 'No' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Hayaza</td>
                                            <td>{{ $cars->hayaza == 1 ? 'Yes' : 'No' }}</td>
                                        </tr>
                                        <tr>
                                            <td>Mulkiya</td>
                                            <td>{{ $cars->mulkiya == 1 ? 'Yes' : 'No' }}</td>
                                        </tr>
                                        <tr>
                                            <td>VCC</td>
                                            <td>{{ $cars->vcc == 1 ? 'Yes' : 'No' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Docket No</th>
                                            <th>{{$cars->docket_no}}</th>
                                        </tr>
                                        <tr>
                                            <th>Documents</th>
                                            <td><a href="{{ url('admin/carDocument/' . $id) }}" target="_blank">Car Document</a>
                                            </td>
                                        </tr>
                                        <tr>
                                            
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <p><b>Remark:</b> {{$cars->remark}}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col text-warning">
                                    @if($carPrice)
                                    <div class="row">
                                        <div class="col"><h4>MRP:</h4></div>
                                        <div class="col"><h4>{{$carPrice->sellingPrice}}</h4></div>
                                    </div>
                                   
                                    
                                    <div class="row">
                                        <div class="col"><h4>Discount:</h4></div>
                                        <div class="col"><h4>{{$carPrice->discountPrice}}</h4></div>
                                    </div>
                                     @endif
                                    @if(isset($carPrice->noRegretPrice))
                                    <div class="row">
                                        <div class="col"><h4>NRP:</h4></div>
                                        <div class="col"><h4>{{$carPrice->noRegretPrice}}</h4></div>
                                    </div>
                                     @endif
                                     @if(Auth::user()->role=='2')
                                    <div class="row">
                                        <div class="col"><h4> CTC:</h4></div>
                                        <div class="col">
                                            <h4>
                                            {{$ctc}} <span></span>
                                        </h4>
                                        </div>

                                    </div>
                                    <div class="mb-2">
                                        <button class="btn  btn-xs btn-gold" data-toggle="modal" data-target="#ctcbreakup">CTC Breakup</button>
                                    </div>
                                     <div class="">
                                        <button class="btn  btn-xs btn-gold" data-toggle="modal" data-target="#interestparking">Get Interest & Parking Cost</button>
                                    </div>

                                    @endif
                                    
                                   
                                    

                                </div>
                                <div class="col text-right">
                                     <div style="color:#50e772"><b><i class="fas fa-map-marker-alt"></i> @if(isset($location->location_name)){{$location->location_name}} @endif</b></div>
                                </div>
                            </div>
                          
                        </div>
                        <div class="card-footer ">
                            {{-- <a href="{{ URL::previous() }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                Back</a> --}}
                            <div class="row">
                                <div class="col-md-8 hidden-print">
                                    <a href="{{ URL::previous() }}" class="text-primary"><i
                                            class="fa fa-arrow-left"></i>
                                        Back</a>
                                </div>
                                <div class="col-md-4">
                                    @if (stripos(URL::previous(), 'admin/car/display') !== false)

                                        @if ($cars->bookFlag == 2)
                                            <span class="btn btn-success"><i class="fas fa-check"></i> Sold Car </span>
                                        @else
                                            <a href="{{ url('admin/car/booking') . '/' . $cars->id }}"
                                                class="btn btn-gold"><i class="fas fa-chevron-circle-right"></i> Book Now</a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- modal -->
                    <div class="modal fade" id="largeModal" tabindex="-1" role="dialog" aria-labelledby="basicModal"
                        aria-hidden="true">
                        <div class="modal-dialog modal-sm">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <!-- carousel -->
                                    <div id='carouselExampleIndicators' class='carousel slide' data-ride='carousel'>
                                        <div class='carousel-inner'>
                                            {{-- <div class='carousel-item active'>
                                                <img class="img-size"
                                                    src="@if ($carImage != null) {{ asset('upload/car_images') . '/' . $carImage->images }} @endif"
                                                    alt="Second slide" />
                                            </div> --}}
                                            @foreach ($carMultiImage as $key => $multiImg)
                                                <div class='carousel-item @if($multiImg->main_image == 1) active @endif'>
                                                    <img class="img-size"
                                                        src="{{ asset('upload/car_images') . '/' . $multiImg->images }}"
                                                        alt="as" />
                                                </div>
                                            @endforeach
                                        </div>
                                        <a class='carousel-control-prev' href='#carouselExampleIndicators' role='button'
                                            data-slide='prev'>
                                            <span class='carousel-control-prev-icon' aria-hidden='true'></span>
                                            <span class='sr-only'>Previous</span>
                                        </a>
                                        <a class='carousel-control-next' href='#carouselExampleIndicators' role='button'
                                            data-slide='next'>
                                            <span class='carousel-control-next-icon' aria-hidden='true'></span>
                                            <span class='sr-only'>Next</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

<div class="modal fade" id="ctcbreakup" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">CTC Breakup</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <table class="table table-sm">
    <thead class="bg-gold">
        <tr>
            <th>Detail</th>
            <th>Value</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Purchase Price</td>
            <td>{{ $ctcDetails['purchasePrice'] }}</td>
        </tr>
        <tr>
            <td>Workshop Invoice Total</td>
            <td>{{ $ctcDetails['wit'] }}</td>
        </tr>
        <tr>
            <td>TOTAL</td>
            <td>{{ $ctcDetails['purchasePrice'] + $ctcDetails['wit'] }}</td>
        </tr>
    </tbody>
</table>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="interestparking" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Interest & Parking Details</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body p-4">
        <table class="table table-sm">
    <thead class="bg-gold">
        <tr>
            <th>Detail</th>
            <th>Value</th>
        </tr>
    </thead>
    <tbody>
       
        <tr>
            <td>Purchase Date</td>
            <td>{{ $ctcDetails['purchasedate'] }}</td>
        </tr>
       
        <tr>
            <td>Interval</td>
            <td>{{ $ctcDetails['interval'] }} Days</td>
        </tr>
        <tr>
            <td>Interest</td>
            <td>{{ $ctcDetails['interest'] }}</td>
        </tr>
        <tr>
            <td>Parking</td>
            <td>{{ $ctcDetails['parking'] }}</td>
        </tr>
        
        <tr>
            <td>TOTAL</td>
            <td>{{$ctcDetails['interest']+$ctcDetails['parking']}}</td>
        </tr> 
    </tbody>
</table>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection
