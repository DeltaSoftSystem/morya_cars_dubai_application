@extends('layouts.admin-app')

@section('content')
@php
  $pageTitle = 'dashboard';
@endphp
    <?php
    $imageMap = array();
    foreach ($image as $key => $value) {
      $imageMap[$value->id][$value->carId] = [
            'carImage'   =>  $value->images,
            'mainImage'   =>  $value->main_image,
      ];
    }
    ?>
    <div class="container card">
        <div class="container mt-2">
            <div class="row">
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3>{{ $currentSoldCarQty }}</h3>
                            <p>Current Month Sold Cars</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-bag"></i>
                        </div>
                        <a href="#" class="">&nbsp;</a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>₹ {{ number_format($totSoldAmt) }}</h3>
                            <p>Total Sales</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-stats-bars"></i>
                        </div>
                        <a href="#" class="">&nbsp;</a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-danger">
                        <div class="inner">
                            <h3>{{ $cars }}</h3>
                            <p>Total Listed Cars</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-pie-graph"></i>
                        </div>
                        <a href="{{ url('admin/car') }}" class="small-box-footer">More info <i
                                class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-6">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $soldCarQty }}</h3>
                            <p>Total Sold Cars</p>
                        </div>
                        <div class="icon">
                            <i class="ion ion-person-add"></i>
                        </div>
                        <a href="{{ url('admin/sold-car') }}" class="small-box-footer">More info <i
                            class="fas fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title"><i class="fa fa-exclamation-triangle"
                                                aria-hidden="true"></i> Car not sold from last month!
                                        </h3>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool btn-warning"
                                                data-card-widget="collapse">
                                                <i class="fas fa-minus"></i>
                                            </button>
                                        </div>

                                    </div>

                                    <div class="card-body" style="display: block; padding: 0 !important;">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>Brand</th>
                                                    <th>Model</th>
                                                    <th>Variant</th>
                                                    <th>Unique Id.</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($lastMonthCar as $l)
                                                    <tr>
                                                        <td>{{ $l->brand }}</td>
                                                        <td>{{$l->model}}</td>
                                                        <td>{{ $l->variant }}</td>
                                                        <td>{{ $l->id }}</td>
                                                        <td><a href="{{ url('admin/car/' . $l->id . '/show') }}" class="btn btn-sm btn-warning"><i
                                                                    class="fas fa-eye"></i> Show</a></td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="card-header">
                            <h3 class="card-title"><i class="fa fa-car" aria-hidden="true"></i> Latest Listings
                            </h3>
                        </div>
                        {{-- {{ $latestCar }} --}}
                        <div class="row">
                            @foreach ($latestCar as $lc)
                                <div class="col-lg-3 col-6">
                                    <div class="small-box bg-image"
                                        style="background-image: url('@foreach($imageMap as $key => $value)@isset($value[$lc->id]) @if($value[$lc->id]['mainImage'] == 1) {{ asset('upload/car_images').'/'.$value[$lc->id]['carImage'] }}@endif @endisset @endforeach'); background-size: cover;">
                                        <div class="inner">
                                            <h5>{{ $lc->brand }}</h5>
                                            <p>{{ mb_substr($lc->variant, 0, 9); }}</p>
                                        </div>
                                        <div class="icon">
                                            <i class="ion ion-pie-graph"></i>
                                        </div>
                                        <a href="{{ url('admin/car/' . $lc->id . '/show') }}" class="small-box-footer bg-dark">More
                                            info <i class="fas fa-arrow-circle-right"></i></a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fa fa-id-card" aria-hidden="true"></i> Last Registered
                                Agents</h3>
                        </div>

                        <div class="card-body p-0">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>City</th>
                                        <th>Mobile No.</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agent as $a)
                                        <tr>
                                            <td>{{ $a->agent_name }}</td>
                                            <td>{{ $a->city }}</td>
                                            <td>{{ $a->mobile_no }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
