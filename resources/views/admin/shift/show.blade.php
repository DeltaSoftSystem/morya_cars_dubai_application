@extends('layouts.admin-app')
@section('title', 'Car Shift')
<!-- Latest compiled and minified CSS -->

@section('content')
@php
  $pageTitle = 'shift';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <div class="container-fluid col-12 col-sm-6">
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
        <?php
        $locationIdMap = [];
        $carIdMap = [];
        foreach ($location as $l) {
            $locationIdMap[$l->id] = $l->location_name;
        }

        foreach ($cars as $c) {
            $carIdMap[$c->id] = $c->brand.'-'.$c->variant;
        }
        ?>
    {{-- {{  }} --}}
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Car Shift to Another Location</div>
                        <div class="car-body p-4">
                            <form action="admin/car/shift" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Car</label>
                                            @isset($carIdMap[$carShift->carId])
                                            {{ $carIdMap[$carShift->carId] }}
                                            @endisset
                                        </div>

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Car Unique Id</label>
                                            {{ $carShift->id }}
                                        </div>
                                        
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Current Location</label>
                                        {{ $locationIdMap[$carShift->toLocation] }}    
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Shift From</label>
                                            {{ $locationIdMap[$carShift->fromLocation] }}
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">User</label>
                                            {{ $carShift->staff }}
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Time</label>
                                            {{ date("d/m/y H:i A", strtotime($carShift->created_at));   }}
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Remark</label>
                                            <span class="col-lg-8">{{ $carShift->remark }}</span>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                        <div class="card-footer mt-4">
                            <a href="{{ url('admin/car/shift') }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    @endsection
