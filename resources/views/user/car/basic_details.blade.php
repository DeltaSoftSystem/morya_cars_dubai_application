@extends('layouts.user-app')
@section('title', 'Add Car Basic Details')

@section('content')
@php
  $pageTitle = 'car';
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
                        <div class="card-header bg-gold">Add Car Basic Details</div>
                        <div class="car-body p-4">
                            <form action="{{ route('user.car.basic_details') }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                <?php
                                    $brandArr=brand_list(); //inside helper
                                   $fuelType=fuel_type(); //inside helper
                                ?>
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Car Details
                                            -----</div>

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Brand <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm col-lg-8" name="brand">
                                                <option value="0">Select Brand</option>
                                               @foreach ($brandArr as $brand)
                                                    <option value="{{ $brand['name'] }}">
                                                        {{ $brand['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Model <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="model" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter Model" autocomplete="off"
                                                value="{{ old('model',$cars->model ?? '') }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Variant <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="variant" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter Variant" autocomplete="off"
                                                value="{{ old('variant',$cars->variant ?? '') }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Year of Manufacture <span
                                                    class="text-danger">*</span></label>
                                            <input type="month" name="mfgDate"
                                                class="form-control form-control-sm col-lg-8" value="{{ old('mfgDate', $cars->mfgDate ?? '') }}">
                                        </div>
                                        {{-- <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Reg. Date <span
                                                    class="text-danger">*</span></label>
                                            <input type="month" name="regDate"
                                                class="form-control form-control-sm col-lg-8" value="{{ old('regDate',$cars->regDate ?? '') }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Reg. No <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="regNo" class="form-control form-control-sm col-lg-8"
                                                placeholder="Registration No" value="{{ old('regNo',$cars->regNo ?? '') }}">
                                        </div> --}}
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Regional Spec <span
                                                    class="text-danger">*</span></label>
                                            <select name="regional_speck" id="speck" class="form-control form-control-sm col-lg-8">
                                                <option value="">Select Speck</option>
                                                <option value="GCC">GCC</option>
                                                <option value="American">American</option>
                                                <option value="Japanese">Japanese</option>
                                                <option value="Korian">Korian</option>
                                                <option value="Others">Others</option>
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Color <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="color" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter Color" value="{{ old('color',$cars->color ?? '') }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Fuel Type <span
                                                    class="text-danger">*</span></label>
                                            <select name="fuelType" class="form-control form-control-sm col-lg-8">
                                                <option value="0" >Select Fuel Type</option>
                                                 @foreach($fuelType as $key => $fuel)
                                                    <option value="{{$key}}" {{old('fuelType')==$key ? 'selected':''}}>{{$fuel}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">KM Driven <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="usedKm" class="form-control form-control-sm col-lg-8" placeholder="Kilometers Driven" value="{{ old('usedKm',$cars->usedKm ?? '') }}">
                                        </div>
                                        <!-- <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Vin No<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="vinNo" class="form-control form-control-sm col-lg-8" placeholder="Vin Number" value="{{ old('vinNo',$cars->vinNo ?? '') }}">
                                        </div> -->

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Engine Size</label>
                                            <input type="text" name="engineNo" class="form-control form-control-sm col-lg-8" placeholder="Engine Number" value="{{ old('engineNo',$cars->engineNo ?? '') }}">
                                        </div>

                                        <div class="row mt-2">
                                            <div class="col-md-4 offset-4">
                                                <input type="submit" name="" value="Next" class="btn bg-gold">
                                            </div>
                                        </div>

                                    </div>

                                </div>
                            </form>
                        </div>
                        <div class="card-footer mt-4">
                            <a href="{{url('user/car')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
