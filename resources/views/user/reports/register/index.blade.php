@extends('layouts.user-app')
@section('title', 'Car Display')

@section('content')
@php
  $pageTitle = 'registerReport';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <?php
    $brandArr = [
        'Audi' => 'Audi',
        'BMW' => 'BMW',
        'Jaguar' => 'Jaguar',
        'Land Rover' => 'Land Rover',
        'Nissan' => 'Nissan',
        'Toyota' => 'Toyota',
        'Volvo' => 'Volvo',
        'Mazda' => 'Mazda',
        'Mercedes Benz' => 'Mercedes Benz',
        'Lotus' => 'Lotus',
    ];
    $fuelType = [
        'petrol' => 'Petrol',
        'diesel' => 'Diesel',
    ];
    $imageMap = [];
    // foreach ($image as $key => $value) {
    //   $imageMap[$key] = $value;
    // }
    // print_r($imageMap);
    ?>
    <div class="container-fluid col-12 col-sm-12">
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
                        <div class="card-header bg-gold">Car Register Report</div>
                        <div class="car-body p-4">
                            <form action="{{ url('user/registerSearch') }}" method="GET">
                                <div class="row">
                                    <?php
                                    $brandSearch = '';
                                    $fuelSearch = '';
                                    if (isset($_GET['brand'])) {
                                        $brandSearch = $_GET['brand'];
                                    }
                                    if (isset($_GET['fuelType'])) {
                                        $fuelSearch = $_GET['fuelType'];
                                    }
                                    
                                    ?>
                                    <div class="col-lg-2">
                                        <label>Brand Name</label>
                                        {{-- <input type="text" name="brand" class="form-control form-control-sm"
                                            placeholder="Car's Name"> --}}
                                        <select class="form-control form-control-sm col-lg-12" name="brand">
                                            <option value="0">Select Brand</option>
                                            @foreach ($brandArr as $brand)
                                                <option value="{{ $brand }}"
                                                    @if ($brand == $brandSearch) selected="selected" @endif>
                                                    {{ $brand }} </option>
                                            @endforeach
                                        </select><br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Variant</label>
                                        <input type="text" name="variant" class="form-control form-control-sm"
                                            placeholder="Variant" value="{{ request()->variant }}"><br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Fuel Type</label>
                                        {{-- <input type="text" name="address" class="form-control form-control-sm"
                                            placeholder="Fuel Type"> --}}
                                        <select name="fuelType" class="form-control form-control-sm col-lg-12">
                                            <option value="0">Select Fuel Type</option>
                                            @foreach ($fuelType as $key => $fuel)
                                                <option value="{{ $key }}"
                                                    @if ($key == $fuelSearch) selected="selected" @endif>
                                                    {{ $fuel }} </option>
                                            @endforeach
                                        </select><br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>From Date</label>
                                            <input type="date" name="fromDate" class="form-control form-control-sm"
                                                placeholder="From Date" value="{{ request()->fromDate }}">
                                    </div>
                                    <div class="col-lg-2">
                                        <label>To Date</label> 
                                        <input type="date" name="toDate" class="form-control form-control-sm"
                                                placeholder="To Date" value="{{ request()->toDate }}">
                                    </div>            
                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        <input type="submit" name="search" value="Search" class="btn btn-secondary btn-sm btn-gold">
                                    </div>
                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        <button type="submit" class="btn btn-secondary btn-sm btn-gold" name="export" value="export"><i class="fas fa-file-excel" aria-hidden="true"></i>Export</button>
                                    </div>
                                </div>
                            </form>
                            <table class="table" border="1">
                                <tr>
                                    <th>Brand</th>
                                    <th>Model</th>
                                    <th>Variant</th>
                                    <th>Unique Id.</th>
                                    <th>Color</th>
                                    <th>Fuel Type</th>
                                </tr>
                                @foreach ($cars as $c)
                                    <tr>
                                        <td>{{ $c->brand }}</td>
                                        <td>{{ $c->model }}</td>
                                        <td>{{ $c->variant }}</td>
                                        <td>{{ $c->id }}</td>
                                        <td>{{ $c->color }}</td>
                                        <td>{{ $c->fuelType }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                    {{ $cars->appends(request()->except('page'))->links() }}
                </div>

            </div>
        </div>

    @endsection
