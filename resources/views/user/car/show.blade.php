@extends('layouts.user-app')
@section('title', 'Car Details')

@section('content')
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
                                    <img src="@if ($carImage != null) {{ asset('upload/car_images') . '/' . $carImage->images }} @endif"
                                        class="img-fluid img-rounded">
                                </div>
                                <div class="col-md-8">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <h1 class="text-gold"> {{ $cars->brand }} {{ $cars->model }}
                                                {{ $cars->variant }}</h1>
                                        </div>
                                    </div>

                                    <table class="table table-sm">
                                        {{-- @if  --}}
                                        @isset($carPrice->sellingPrice)
                                            
                                        
                                        <tr>
                                            <th>Price </th>
                                            <td class="text-gold">
                                                
                                                {{ 'AED ' . str_replace(',', '', number_format($carPrice->sellingPrice)) }}
                                                
                                            </td>
                                        </tr>
                                        @endisset 
                                        {{-- @endif --}}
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
                                            <th>Unique Id</th>
                                            <td>{{ $cars->id }}</td>
                                        </tr>
                                        {{-- <tr>
                                            <th>Registration Date</th>
                                            <td>{{ date_create_from_format('yy-m', $cars->regDate)->format('Y-M') }}
                                            </td>


                                        </tr> --}}
                                        <tr>
                                            <th>Manufacturing Date</th>
                                            <td>{{ date_create_from_format('yy-m', $cars->mfgDate)->format('Y-M') }}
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
                                            <td>
                                                @if ($cars->insuranceValidity != null)
                                                    {{ date('d/m/Y', strtotime($cars->insuranceValidity)) }}
                                                @endif
                                            </td>
                                        </tr>

                                    </table>
                                </div> --}}
                                <div class="col-md-6">
                                    <table class="table table-sm"> 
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
                                            <td>{{ $cars->docket_no }}</td>
                                        </tr>
                                        <tr>
                                            <th>Documents</th>
                                            <td><a href="{{ url('user/carDocument/' . $id) }}" target="_blank">Car
                                                    Document</a>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <p><b>Remark:</b> {{ $cars->remark }}</p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-4 text-warning">
                                    @isset($carPrice->sellingPrice)
                                        
                                    <div class="row">
                                        <div class="col">
                                            <h4>MRP:</h4>
                                        </div>
                                        <div class="col">
                                            <h4>{{ $carPrice->sellingPrice }}</h4>
                                        </div>
                                    </div>
                                    @endisset
                                    @isset($carPrice->discountPrice)
                                        
                                    <div class="row">
                                        <div class="col">
                                            <h4>Discount:</h4>
                                        </div>
                                        <div class="col">
                                            <h4>{{ $carPrice->discountPrice }}</h4>
                                        </div>
                                    </div>
                                    @endisset

                                </div>

                            </div>
                        </div>
                        <div class="card-footer ">
                            {{-- <a href="{{ URL::previous() }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                Back</a> --}}
                            <div class="row">
                                <div class="col-md-8 hidden-print">
                                    <a href="{{ URL::previous() }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                        Back</a>
                                </div>
                                <div class="col-md-4">
                                    @if (stripos(URL::previous(), 'user/display') !== false)

                                        @if ($cars->bookFlag == 2)
                                            <span class="btn btn-success"><i class="fas fa-check"></i> Sold Car </span>
                                        @else
                                            <a href="{{ url('user/booking') . '/' . $cars->id }}" class="btn btn-gold"><i
                                                    class="fas fa-chevron-circle-right"></i> Book Now</a>
                                        @endif
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>

        @endsection
