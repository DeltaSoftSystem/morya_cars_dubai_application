@extends('layouts.admin-app')
@section('title', 'Add Car Pricing')

@section('content')
@php
  $pageTitle = 'price';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <?php
    $carNameMap = [];
    $carRegNoMap = [];
    foreach ($cars as $key => $value) {
        $carNameMap[$value->id] = $value->brand . '-' . $value->variant;
        $carRegNoMap[$value->id] = $value->id;

    }
    ?>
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
                        <div class="card-header bg-gold">Show Car Pricing</div>
                        <div class="car-body p-4">
                            <form action="/price" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Pricing
                                            Details -----</div>

                                        <div class="form-row">
                                            <label class="col-lg-4">Car </label>
                                            <div class="col-lg-8">{{ $carNameMap[$pricing->carId] }}</div>   
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4">Unique Id. </label>
                                            <div class="col-lg-8">{{ $carRegNoMap[$pricing->carId] }}</div>   
                                        </div>

                                        <div class="form-row">
                                            <label class="col-lg-4">Purchase Price</label>
                                            <div class="col-lg-8">
                                                {{ number_format((float) $pricing->purchasePrice, 2, '.', '') }}</div>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4">Selling Price</label>
                                            <div class="col-lg-4">
                                                {{ number_format((float) $pricing->sellingPrice, 2, '.', '') }}</div>
                                        </div>

                                        <div class="form-row">
                                            <label class="col-lg-4">Discounted Price</label>
                                            <div class="col-lg-8">
                                                {{ number_format((float) $pricing->discountPrice, 2, '.', '') }}</div>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4">No-regret Price</label>
                                            <div class="col-lg-8">
                                                {{ number_format((float) $pricing->noRegretPrice, 2, '.', '') }}</ </div>


                                                <div class="row mt-2">
                                                    <div class="col-md-4 offset-4">
                                                        {{-- <input type="submit" name="" value="Save" class="btn bg-gold"> --}}
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                            </form>
                        </div>
                        <div class="card-footer mt-4">
                            <a href="{{ url('admin/price') }}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
