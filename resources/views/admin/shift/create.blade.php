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
        foreach ($location as $l) {
            $locationIdMap[$l->id] = $l->location_name;
        }
        ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Car Shift to Another Location</div>
                        <div class="car-body p-4">
                            <form action="{{ url('admin/car/shift') }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                {{-- {{ $location }} --}}
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Select Car
                                            -----</div>

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Car Unique Id <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm col-lg-8 selectpicker" name="id"
                                                id="regNo" data-live-search="true">
                                                <option value="0">Search Car By Unique Id</option>
                                                @foreach ($cars as $c)
                                                    <option qty="@isset($locationIdMap[$c->locationId]) {{ $locationIdMap[$c->locationId] }} @endisset" lId="{{ $c->locationId }}" value="{{ $c->id }}" {{old('id') ==  $c->id ? 'selected': ''}}>
                                                        {{ $c->id }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Current Location <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="currentLocation" id="currentLocation"
                                                class="form-control form-control-sm col-lg-8" placeholder="Current Location"
                                                autocomplete="off" value="{{ old('currentLocation') }}" readonly>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Shift To <span
                                                    class="text-danger">*</span></label>
                                            <select name="shiftLocation" id="shiftLocation" class="form-control form-control-sm col-lg-8">
                                                <option value="">Select Location</option>
                                                {{-- <option value="2">Workshop </option>
                                                <option value="1">Forcourt </option> --}}
                                                @foreach ($location as $l)
                                                <option value="{{ $l->id }}">{{ $l->location_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Remark</label>
                                            <textarea name="remark" class="form-control form-control-sm col-lg-8" placeholder="Remark">{{old('remark')}}</textarea>
                                          </div>

                                        <div class="row mt-2">
                                            <div class="col-md-4 offset-4">
                                                <input type="submit" name="" value="Save" class="btn bg-gold">
                                            </div>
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
