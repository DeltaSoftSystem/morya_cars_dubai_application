@extends('layouts.admin-app')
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
    $brandArr=brand_list(); //inside helper
    $fuelType=fuel_type(); //inside helper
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
                            <form action="{{ url('admin/registerSearch') }}" method="GET">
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

                                            <select class="form-control form-control-sm col-lg-12" name="brand" id="brand">
                                              <option value="">Select Brand</option>
                                              @foreach($brandArr as $brand)
                                                  <option value="{{ $brand['name'] }}"  @if($brand['name'] == $brandSearch) selected="selected" @endif>{{ $brand['name'] }} </option>
                                              @endforeach
                                          </select><br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Model</label>
                                        <select class="form-control form-control-sm" name="model" id="model">
                                            <option value="">Select Model</option>
                                        </select>
                                        <br>
                                    </div>
                                    <div class="col-lg-1">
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
                                    <div class="col-lg-1">
                                        <label>Status</label>
                                        <select name="status" class="form-control form-control-sm">
                                            <option>Select Status</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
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
                                    <th>Status</th>
                                </tr>
                                @foreach ($cars as $c)
                                    <tr>
                                        <td>{{ $c->brand }}</td>
                                        <td>{{ $c->model }}</td>
                                        <td>{{ $c->variant }}</td>
                                        <td>{{ $c->id }}</td>
                                        <td>{{ $c->color }}</td>
                                        <td>{{ $c->fuelType }}</td>
                                        <td>{{$c->status==1 ? 'Active':'Inactive'}}</td>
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
@section('script')
<script src="{{url('js/model_list.js')}}"></script>
@endsection
