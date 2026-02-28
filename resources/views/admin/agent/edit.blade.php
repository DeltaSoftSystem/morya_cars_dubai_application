@extends('layouts.admin-app')
@section('title', 'Add Location')

@section('content')
@php
  $pageTitle = 'agent';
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

        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Edit Agent</div>
                        <div class="car-body p-4">
                            <form action="{{ route('agent.update', $agent->id) }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('PUT') }}
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Agent Details
                                            -----</div>

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Agent Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter Agent Name" autocomplete="off"
                                                value="{{ old('name', $agent->agent_name) }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Mobile <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="mobile" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter Mobile" autocomplete="off"
                                                value="{{ old('mobile', $agent->mobile_no) }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">City <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="city" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter City Name" autocomplete="off" rows="4"
                                                value="{{ old('city', $agent->city) }}">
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
                            <a href="{{ url('admin/agent') }}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
