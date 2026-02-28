@extends('layouts.admin-app')
@section('title', 'Car Registered List')

@section('content')
    @php
    $pageTitle = 'car';
    $statusMap = [
        '0' => 'Inactive',
        '1' => 'Active',
    ];
    $brandArr=brand_list(); //inside helper
    $fuelType=fuel_type(); //inside helper
    $statusArr = [
        '0' => 'Inactive',
        '1' => 'Active',
    ];
    @endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Cars Register </h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">
                            <a href="{{ route('car.basic_details') }}" class="btn bg-gold"><i
                                    class="fas fa-plus-circle"></i> Add New Car</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    {{ session()->flash('cars') }}
    <div class="container-fluid">
        <div class="flash-message">
            @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                @if (Session::has('alert-' . $msg))
                    <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                            class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                @endif
            @endforeach
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex p-0">
                        <h3 class="card-title p-3"></h3>
                        <ul class="nav nav-pills  p-2">
                            <li class="nav-item"><a class="nav-link active" href="{{ url('admin/car') }}">Registered Cars</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ url('admin/sold-car') }}" >Sold
                                    Cars</a></li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content">
                            <div class="tab-pane active" id="tab_1">
                                <form action="{{ url('admin/car') }}" method="GET">
                                    <div class="row">
                                        <?php
                                        $brandSearch = '';
                                        $fuelSearch = '';
                                        $statusSearch = '';
                                        $regNoSearch = '';
                                        if (isset($_GET['brand'])) {
                                            $brandSearch = $_GET['brand'];
                                        }
                                        if (isset($_GET['fuelType'])) {
                                            $fuelSearch = $_GET['fuelType'];
                                        }
                                        if (isset($_GET['status'])) {
                                            $statusSearch = $_GET['status'];
                                        }
                                        if (isset($_GET['regNo'])) {
                                            $regNoSearch = $_GET['regNo'];
                                        }

                                        ?>
                                        <div class="col-lg-2">
                                            <label>Brand Name</label>
                                            <select class="form-control form-control-sm col-lg-12" name="brand" id="brand">
                                                <option value="0">Select Brand</option>
                                               {{--  @foreach ($brandArr as $brand)
                                                        <option value="{{ $brand }}"
                                                             @if ($brand == $brandSearch) selected="selected" @endif>
                                                            {{ $brand }}
                                                        </option>
                                                    @endforeach--}}

                                                  @foreach ($brandArr as $brand)
                                                    <option value="{{ $brand['name'] }}"
                                                        @if ($brand['name'] == $brandSearch) selected @endif>
                                                        {{ $brand['name'] }}
                                                    </option>
                                                @endforeach
                                            </select><br>
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Model</label>
                                           <select class="form-control form-control-sm" name="model" id="model">
                                                <option value="">Select Model</option>
                                            </select>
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
                                            <label>Status</label>
                                            {{-- <input type="text" name="address" class="form-control form-control-sm"
                                        placeholder="Fuel Type"> --}}
                                            <select name="status" class="form-control form-control-sm col-lg-12">
                                                <option value="" selected>Select Status</option>
                                                @foreach ($statusArr as $key => $st)
                                                    <option value="{{ $key }}"
                                                        @if ($key == $statusSearch && $statusSearch != '') selected="selected" @endif>
                                                        {{ $st }} </option>
                                                @endforeach
                                            </select><br>
                                        </div>
                                        <div class="col-lg-2">
                                            <label>Unique Id.</label>
                                            <select name="regNo" id="regNo" class="form-control form-control-sm col-lg-12 selectpicker" data-live-search="true">
                                                <option value="0">Select Unique Id.</option>
                                                @foreach ($carRegNo as $car)
                                                    <option value="{{ $car->id }}" @if($regNoSearch == $car->id) selected="selected" @endif>{{ $car->id }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        {{-- <div class="col-lg-2">
                                            <label>From Date</label>
                                            <input type="date" name="fromDate" class="form-control form-control-sm"
                                                placeholder="From Date" value="{{ request()->fromDate }}">
                                        </div>
                                        <div class="col-lg-2">
                                            <label>To Date</label>
                                            <input type="date" name="toDate" class="form-control form-control-sm"
                                                placeholder="To Date" value="{{ request()->toDate }}">
                                        </div> --}}
                                        <div class="col-lg-1">
                                            <label class="col-lg-12">&nbsp;</label>
                                            <input type="submit" name="search" value="Search"
                                                class="btn btn-secondary btn-sm btn-gold">
                                        </div>
                                    </div>
                                </form>

                                <table class="table table-sm" border="1">
                                    <thead>
                                        <tr>
                                            <th>Brand</th>
                                            <th>Model</th>
                                            <th>Variant</th>
                                            {{-- <th>Reg No.</th> --}}
                                            <th>Color</th>
                                            <th>Docket</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cars as $c)
                                            <tr>
                                                <td>{{ $c->brand }}</td>
                                                <td>{{ $c->model }}</td>
                                                <td>{{ $c->variant }}</td>
                                                {{-- <td>{{ $c->regNo }}</td> --}}
                                                <td>{{ $c->color }}</td>
                                                <td>{{$c->docket_no}}</td>
                                                <td>
                                                    <span
                                                        class="badge {{ $c->status == 1 ? 'bg-success' : 'bg-warning' }}">{{ $statusMap[$c->status] }}</span>
                                                </td>
                                                <td>
                                                    <a href="car/{{ $c->id }}/show"><i class="fas fa-eye"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Show"></i></a>
                                                    <a href="car/{{ $c->id }}/editStepOne"><i class="fas fa-edit"
                                                            data-bs-toggle="tooltip" data-bs-placement="top"
                                                            title="Edit"></i></a>
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-success btn-xs "><i
                                                                class="fas fa-upload"></i>Upload</button>
                                                        <button type="button" class="btn btn-success dropdown-toggle btn-xs"
                                                            data-toggle="dropdown" aria-expanded="false">
                                                            <span class="sr-only">Toggle Dropdown</span>
                                                        </button>
                                                        <div class="dropdown-menu" role="menu" >
                                                            <a class="dropdown-item"
                                                                href="car/{{ $c->id }}/image"><i
                                                                    class="fas fa-image"></i> Upload Image</a>
                                                            <a class="dropdown-item"
                                                                href="car/{{ $c->id }}/document"><i
                                                                    class="fas fa-file"></i> Upload Document</a>
                                                        </div>
                                                    </div>
                                                    <a href="car/{{ $c->id }}/vehicleDescription"
                                                        class="btn btn-xs btn-info"><i class="fas fa-print"></i> Vehicle
                                                        Discription</a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                {{-- {{ $cars->appends(request()->except('page'))->links() }} --}}
                            </div>

                        </div>
                    </div>
                    <!-- /.card-body -->
                </div>

                <!-- /.card -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
    <!-- /.content -->
@endsection
@section('script')
<script src="{{url('js/model_list.js')}}"></script>
@endsection
