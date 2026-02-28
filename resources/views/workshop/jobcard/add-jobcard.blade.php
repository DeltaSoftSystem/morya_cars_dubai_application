@extends('layouts.workshop-app')
@section('title', 'Car Shift')
<!-- Latest compiled and minified CSS -->

@section('content')
    @php
    $pageTitle = 'jobcard';
    @endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <div class="container-fluid col-12 col-sm-12">
        <div class="container">
            {{-- @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif --}}
            <div class="flash-message">
                @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                    @if (Session::has('alert-' . $msg))
                        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                                class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    @endif
                @endforeach
            </div>
        </div>
        <?php
        $locationIdMap = [];
        $today = date('Y-m-d');
        ?>
        {{-- {{ $cars_data }} --}}
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Job Card</div>
                        <div class="car-body p-4">
                            <form action="{{ url('/') }}/workshop/jobcard" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                {{-- {{ $location }} --}}
                               
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Jobcard Number</label>
                                                    <input type="text" name="job_card_id" id="job_card_id"
                                                        class="form-control form-control-sm"
                                                        value="MCPL-{{ sprintf('%04d', $job_card_id+1) }}"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Job Date</label>
                                                    <input type="date" name="job_date" id="job_date"
                                                        class="form-control form-control-sm" value="{{ $today }}">
                                                        <span class="text-danger">
                                                            @error('job_date')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Registration No. <span class="text-danger">*</span></label>
                                                    <input type="text" name="reg_no"
                                                        class="form-control form-control-sm" value="{{ old('reg_no', $cars_data->regNo) }}"
                                                        placeholder="xx-xx-xxxx" style="text-transform: uppercase">
                                                        <span class="text-danger">
                                                            @error('reg_no')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="row">
                                                    <div class="col-md-4 col-4">
                                                        <div class="form-group">
                                                            <label>Year</label>
                                                            <input type="text" name="year" id="year"
                                                                class="form-control form-control-sm" value="{{ old('year', substr($cars_data->mfgDate, 0, -3)) }}"
                                                                placeholder="----">
                                                                <span class="text-danger">
                                                                    @error('year')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-8 col-8">
                                                        <div class="form-group">
                                                            <label>Mileage</label>
                                                            <input type="text" name="mileage" id="mileage"
                                                                class="form-control form-control-sm" value="{{ old('mileage') }}"
                                                                placeholder="">
                                                                <span class="text-danger">
                                                                    @error('mileage')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date In <span class="text-danger">*</span></label>
                                                    <input type="date" name="date_in" id="date_in"
                                                        class="form-control form-control-sm" value="{{ old('date_in') }}">
                                                        <span class="text-danger">
                                                            @error('date_in')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Date Out</label>
                                                    <input type="date" name="date_out" id="date_out"
                                                        class="form-control form-control-sm" value="{{ old('date_out') }}">
                                                        <span class="text-danger">
                                                            @error('date_out')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>

                                             <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Car Make <span class="text-danger">*</span></label>
                                                    <input type="text" name="brand" id="brand"
                                                        class="form-control form-control-sm" value="{{ old('brand', $cars_data->brand) }}">
                                                        <span class="text-danger">
                                                            @error('brand')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Car Model <span class="text-danger">*</span></label>
                                                    <input type="text" name="model" id="model"
                                                        class="form-control form-control-sm" value="{{ old('model', $cars_data->model) }}"
                                                        placeholder="model">
                                                        <span class="text-danger">
                                                            @error('model')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Customer Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="customer_name" id="customer_name"
                                                        class="form-control form-control-sm"
                                                        value="{{ old('customer_name', $seller_data->seller_name) }}" placeholder="Customer Name">
                                                        <span class="text-danger">
                                                            @error('customer_name')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Customer Number <span class="text-danger">*</span></label>
                                                    <input type="text" name="customer_number" id="customer_number"
                                                        class="form-control form-control-sm"
                                                        value="{{ old('customer_number', $seller_data->mobile_no) }}" placeholder="Customer Number">
                                                        <span class="text-danger">
                                                            @error('customer_number')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>VIN No. <span class="text-danger">*</span></label>
                                                    <input type="text" name="vin_no" id="vin_no"
                                                        class="form-control form-control-sm" value="{{ old('vin_no', $cars_data->vinNo) }}">
                                                        <span class="text-danger">
                                                            @error('vin_no')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Customer Email ID</label>
                                                    <input type="email" name="customer_email_id" id="customer_email_id"
                                                        class="form-control form-control-sm"
                                                        value="{{ old('customer_email_id', $seller_data->email_id) }}" placeholder="">
                                                        <span class="text-danger">
                                                            @error('customer_email_id')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                             <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Re In Date</label>
                                                    <input type="date" name="date_re_in" id="date_re_in"
                                                        class="form-control form-control-sm"
                                                        value="{{ old('date_re_in') }}">
                                                        <span class="text-danger">
                                                            @error('date_re_in')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Re Out Date</label>
                                                    <input type="date" name="date_re_out" id="date_re_out"
                                                        class="form-control form-control-sm"
                                                        value="{{ old('date_re_out') }}">
                                                        <span class="text-danger">
                                                            @error('date_re_out')
                                                                {{ $message }}
                                                            @enderror
                                                        </span>
                                                </div>
                                            </div>
                                        </div>
                                   
                                    <div class="row">
                                        <div class="col-md-4 offset-4 mt-4  text-center">
                                            <button type="submit" class="btn btn-gold">Save </button>
                                        </div>
                                    </div>
                                   

                            </form>
                        </div>
                        <div class="card-footer mt-4">
                            <a href="{{ url('workshop/jobcard') }}" class="text-primary"><i
                                    class="fa fa-arrow-left"></i>
                                Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    @endsection
