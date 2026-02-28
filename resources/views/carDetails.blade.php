<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Car Details</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ url('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ url('plugins/overlayScrollbars/css/OverlayScrollbars.min.css') }}">
    <link rel="stylesheet" href="{{ url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/ekko-lightbox/ekko-lightbox.css">

    <!-- Theme style -->
    <link rel="stylesheet" href="{{ url('dist/css/adminlte.min.css') }}">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>

<body class="dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed sidebar-collapse">
    <section class="content">
        <div class="container-fluid" style="height: 600px">
            <div class="col-md-4 offset-md-4">
                <div class="card card-widget widget-user">

                    <div class="widget-user-header bg-gold">
                        <h3 class="widget-user-username">{{ $cars->brand }}</h3>
                        <h5 class="widget-user-desc">{{ $cars->model }} {{ $cars->variant }}</h5>
                    </div>
                    <div class="widget-user-image">
                        <img class="img-circle elevation-2 dark-mode" src="{{ asset('dist/img/g_logo.png') }}"
                            alt="User Avatar">
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Model Year</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ substr($cars->mfgDate, 0, -3) }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Fuel Type</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ ucfirst($cars->fuelType) }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">KM Driven</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ $cars->usedKm }}
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Registration No</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ $cars->regNo }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Registration Date</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ date_create_from_format('yy-m', $cars->regDate)->format('Y-M'); }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Manufacturing Date</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ date_create_from_format('yy-m', $cars->mfgDate)->format('Y-M'); }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Color</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ $cars->color }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">No of Owner</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ $cars->noOfOwner }}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Insurance</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ $cars->insurance }}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    <label class="col-lg-6 offset-md-1">Insurance Validity</label>
                                </div>
                            </div>
                            <div class="col-sm-5 offset-sm-1 col-6">
                                <div class="form-row">
                                    {{ date('jS F Y', strtotime($cars->insuranceValidity)) }}
                                </div>
                            </div>
                        </div>
                        <div class="row border-top pt-2">
                            <div class="col-12">
                                <img src="@if ($carImage != null) {{ asset('upload/car_images') . '/' . $carImage->images }} @endif"
                                                class="img-fluid img-rounded">
                            </div>
                        </div>

                    </div>

                </div>
            </div>

        </div>
        </div>
    </section>
</body>

</html>
