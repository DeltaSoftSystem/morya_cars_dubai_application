@extends('layouts.admin-app')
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
                            <form action="{{ route('car.basic_details') }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                <?php
                                   $brandArr=brand_list(); //inside helper
                                   $fuelType=fuel_type(); //inside helper

                                ?>
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Car Details -----</div>

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Unique Id</label>
                                            <input type="text" name="id" value="{{ $cc}}" class="form-control form-control-sm col-lg-8 text-uppercase" readonly>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Brand <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm col-lg-8 text-uppercase" name="brand">
                                                <option value="0">Select Brand</option>
                                              @foreach ($brandArr as $brand)
                                                    <option value="{{ $brand['id'] }}"
                                                        {{ old('brand', $cars['brand'] ?? '') == $brand['id'] ? 'selected' : '' }}>
                                                        {{ $brand['name'] }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Model <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="model" class="form-control form-control-sm col-lg-8 text-uppercase"
                                                placeholder="Enter Model" autocomplete="off"
                                                value="{{ old('model',$cars['model'] ?? '') }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Variant <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="variant" class="form-control form-control-sm col-lg-8 text-uppercase"
                                                placeholder="Enter Variant" autocomplete="off"
                                                value="{{ old('variant',$cars['variant'] ?? '') }}">
                                        </div>
                                        {{-- <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Year of Manufacture  <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="mfgDate"
                                                class="form-control form-control-sm col-lg-8" value="{{ old('mfgDate', $cars['mfgDate'] ?? '') }}">
                                        </div> --}}
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">
                                                Year of Manufacture <span class="text-danger">*</span>
                                            </label>
                                            <select name="mfgDate" class="form-control form-control-sm col-lg-8 text-uppercase">
                                                <option value="">Select Year</option>
                                                <?php
                                                    $currentYear = date('Y');
                                                    $earliestYear = $currentYear - 15;
                                                    for ($year = $currentYear; $year >= $earliestYear; $year--) {
                                                        echo "<option value='{$year}'" . (old('mfgDate', $cars['mfgDate'] ?? '') == $year ? "selected" : "") . ">{$year}</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>


                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Regional Spec <span
                                                    class="text-danger">*</span></label>
                                           <select name="regional_speck" id="speck" class="form-control form-control-sm col-lg-8 text-uppercase">
                                                <option value="">Select Spec</option>
                                                <option value="GCC" {{ old('regional_speck', $cars['regional_speck'] ?? '') == 'GCC' ? 'selected' : '' }}>GCC</option>
                                                <option value="American" {{ old('regional_speck', $cars['regional_speck'] ?? '') == 'American' ? 'selected' : '' }}>American</option>
                                                <option value="Japanese" {{ old('regional_speck', $cars['regional_speck'] ?? '') == 'Japanese' ? 'selected' : '' }}>Japanese</option>
                                                <option value="korean" {{ old('regional_speck', $cars['regional_speck'] ?? '') == 'Korian' ? 'selected' : '' }}>Korian</option>
                                                <option value="Others" {{ old('regional_speck', $cars['regional_speck'] ?? '') == 'Others' ? 'selected' : '' }}>Others</option>
                                            </select>

                                        </div>
                                        {{-- <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Reg. Date <span
                                                    class="text-danger">*</span></label>
                                            <input type="month" name="regDate"
                                                class="form-control form-control-sm col-lg-8" value="{{ old('regDate',$cars['regDate'] ?? '') }}">
                                        </div> --}}
                                        {{-- <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Reg. No <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="regNo" class="form-control form-control-sm col-lg-8"
                                                placeholder="Registration No" value="{{ old('regNo',$cars['regNo'] ?? '') }}">
                                        </div> --}}
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Color <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="color" class="form-control form-control-sm col-lg-8 text-uppercase"
                                                placeholder="Enter Color" value="{{ old('color',$cars['color'] ?? '') }}">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Fuel Type <span
                                                    class="text-danger">*</span></label>
                                            <select name="fuelType" class="form-control form-control-sm col-lg-8 text-uppercase">
                                                <option value="0" >Select Fuel Type</option>
                                                @foreach($fuelType as $key => $fuel)
                                                    <option value="{{$key}}" {{ old('fuelType', $cars['fuelType'] ?? '') == $key ? 'selected' : '' }}>
                                                    {{$fuel}}
                                                </option>
                                                @endforeach
                                            </select>
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">KM Driven <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="usedKm" class="form-control form-control-sm col-lg-8 text-uppercase" placeholder="Kilometers Driven" value="{{ old('usedKm',$cars['usedKm'] ?? '') }}">
                                        </div>
                                         {{--<!-- <div class="form-row">
                                            <label class="col-lg-4 col-form-label text-uppercase">Vin No<span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="vinNo" class="form-control form-control-sm col-lg-8 text-uppercase" placeholder="Vin Number" value="{{ old('vinNo',$cars['vinNo'] ?? '') }}">
                                        </div> --> --}}

                                        <div class="form-row">
                                            {{-- <label class="col-lg-4 col-form-label">Engine No</label> --}}
                                            <label class="col-lg-4 col-form-label text-uppercase">Engine Size</label>
                                            <input type="text" name="engineNo" class="form-control form-control-sm col-lg-8 text-uppercase" placeholder="Engine Number" value="{{ old('engineNo',$cars['engineNo'] ?? '') }}">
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
                            <a href="{{url('admin/car')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endsection
