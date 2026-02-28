<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/css/swiper.min.css'>
    <!-- Google Font: Source Sans Pro -->
<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
<!-- Font Awesome Icons -->
<link rel="stylesheet" href="{{url('plugins/fontawesome-free/css/all.min.css')}}">
<!-- overlayScrollbars -->
<link rel="stylesheet" href="{{url('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
<link rel="stylesheet" href="{{url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
<link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/ekko-lightbox/ekko-lightbox.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/css/bootstrap-select.min.css">

<!-- Theme style -->
<link rel="stylesheet" href="{{url('dist/css/adminlte.min.css')}}">
<link href="{{ asset('css/style.css') }}" rel="stylesheet">
<link href="{{ asset('css/singleStyle.css') }}" rel="stylesheet">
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
</head>
<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
 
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
                                                @foreach ($carPrice as $car)
                                                    {{ 'AED ' . number_format($car->sellingPrice) }}
                                                @endforeach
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
                                            <th>Registration No</th>
                                            <td>{{ $cars->regNo }}</td>
                                        </tr>
                                        <tr>
                                            <th>Registration Date</th>
                                            <td>{{ date_create_from_format('yy-m', $cars->regDate)->format('Y-M') }}
                                            </td>


                                        </tr>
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
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        <tr>
                                            <th>Insurance</th>
                                            <td>{{ $cars->insurance }}</td>
                                        </tr>
                                        <tr>
                                            <th>Insurance Validity</th>
                                            <td>{{ date('d/m/Y', strtotime($cars->insuranceValidity)) }}</td>
                                        </tr>

                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-sm">
                                        {{-- <tr><th>Documents</th><td>RC,OTT,Second Key, Pan, Adhar, Bank NOC</td></tr> --}}
                                        <tr>
                                            <th>Second Key</th>
                                            <td>{{ $cars->secondKey == 1 ? 'Yes' : 'No' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Documents</th>
                                            <td><a href="{{ url('admin/carDocument/' . $id) }}" target="_blank">Car
                                                    Document</a>
                                            </td>
                                        </tr>
                                    </table>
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
                                                class="btn btn-gold"><i class="fas fa-chevron-circle-right"></i> Sale
                                                Now</a>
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
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js'></script>
<script src="{{url('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{url('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="https://adminlte.io/themes/v3/plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/js/bootstrap-select.min.js"></script>

<!-- (Optional) Latest compiled and minified JavaScript translation files -->
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/js/i18n/defaults.min.js"></script> --}}
</body>
</html>