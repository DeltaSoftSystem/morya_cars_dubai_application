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
<?php
   $brandArr=brand_list(); //inside helper
   $fuelType=fuel_type(); //inside helper
?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Edit Car Basic Details</div>
                        <div class="car-body p-4">
                            <form action="{{ route('user.car.editStepOne') }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                <input type="text" name="id" hidden value="{{ $data->id }}">
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Step One Car Details
                                            -----</div>

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Brand <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm col-lg-8" name="brand">
                                                <option value="0">Select Brand</option>
                                                @foreach($brandArr as $brand)
                                                    <option value="{{ $brand }}" <?php
                                                    if ($data != '') {
                                                        if($data['brand'] == $brand ) { echo 'selected'; }
                                                    }
                                                    ?>>{{ $brand }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Model <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="model" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter model" autocomplete="off"
                                                value="<?php
                                                if ($data != '') {
                                                    echo $data['model'];
                                                }?>">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Variant <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="variant" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter Variant" autocomplete="off"
                                                value="<?php
                                                if ($data != '') {
                                                    echo $data['variant'];
                                                }?>">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Mfg. Date <span
                                                    class="text-danger">*</span></label>
                                            <input type="month" name="mfgDate"
                                                class="form-control form-control-sm col-lg-8" value="<?php
                                                if ($data != '') {
                                                    echo $data['mfgDate'];
                                                }?>">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Reg. Date <span
                                                    class="text-danger">*</span></label>
                                            <input type="month" name="regDate"
                                                class="form-control form-control-sm col-lg-8" value="<?php
                                                if ($data != '') {
                                                    echo $data['regDate'];
                                                }?>">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Reg. No <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="regNo" class="form-control form-control-sm col-lg-8"
                                                placeholder="Registration No" value="<?php
                                                if ($data != '') {
                                                    echo $data['regNo'];
                                                }?>">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Color <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="color" class="form-control form-control-sm col-lg-8"
                                                placeholder="Enter Color" value="<?php
                                                if ($data != '') {
                                                    echo $data['color'];
                                                }?>">
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Fuel Type<span
                                                    class="text-danger">*</span></label>

                                            <select name="fuelType" class="form-control form-control-sm col-lg-8">
                                                <option value="0" >Select Fuel Type</option>
                                                @foreach($fuelType as $key => $fuel)
                                                    <option value="{{ $key }}" <?php
                                                    if ($data != '') {
                                                        if($data['fuelType'] == $key) { echo 'selected'; }
                                                    }
                                                    ?>>{{ $fuel }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">KM Driven <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="usedKm"
                                                class="form-control form-control-sm col-lg-8"
                                                placeholder="Kilometers Driven" value="@if($data != null) {{ $data->usedKm }} @endif">
                                        </div>
                                        <!-- <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Vin Number <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="vinNo"
                                                class="form-control form-control-sm col-lg-8"
                                                placeholder="Vin Number" value="@if($data != null){{$data->vinNo}}@endif">
                                        </div> -->

                                        <div class="form-row">
                                            <label class="col-lg-4 col-form-label">Engine No </label>
                                            <input type="text" name="engineNo"
                                                class="form-control form-control-sm col-lg-8"
                                                placeholder="Engine Number" value="@if($data != null){{$data->engineNo}}@endif">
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

                    </div>
                    <div class="card">
                        <div class="card-header bg-gold">Edit Car Document Details</div>
                       <div class="car-body p-4">
                         <form action="{{ route('user.car.editStepTwo') }}" method="post">
                          {{csrf_field()}}
                          {{method_field('POST') }}
                          <input type="text" name="id" hidden value="{{ $data->id }}">
                           <div class="row">
                            <div class="col-lg-11">
                              <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Step Two Car Document Details -----</div>

                              <div class="form-row">
                                <label class="col-lg-4 col-form-label">No. of Owner <span class="text-danger">*</span></label>
                                <input type="number" name="noOfOwner" min="1" max="5" class="form-control form-control-sm col-lg-8" value="{{ $data->noOfOwner }}">
                              </div>

                              <div class="form-row">
                                <label class="col-lg-4 col-form-label">Insurance </label>
                                <input type="text" name="insurance" class="form-control form-control-sm col-lg-8" placeholder="Enter Insurance" autocomplete="off" value="{{old('insurance', $data->insurance)}}">
                              </div>
                              <div class="form-row">
                                <label class="col-lg-4 col-form-label">Insurance Valid</label>
                                <input type="date" name="insuranceValidity" value="{{old('insuranceValidity', $data->insuranceValidity)}}" class="form-control form-control-sm col-lg-8">
                              </div>

                               <div class="form-row">
                                <label class="col-lg-4 col-form-label">Check Document</label>
                                <div class="col-lg-8 form-row">
                                <div class="form-check m-2">
                                    <input class="form-check-input" value="1" type="checkbox" name="rc" id="rc" {{ ($data->rc == 1) ? 'checked' : '' ;  }}>

                                    <label class="form-check-label" for="rc">
                                        RC
                                    </label>
                                </div>
                                 <div class="form-check m-2">
                                    <input class="form-check-input" value="1" type="checkbox" name="tto" id="tto" {{ ($data->tto == 1) ? 'checked' : '' ;  }}>

                                    <label class="form-check-label" for="tto">
                                        TTO
                                    </label>
                                </div>
                                 <div class="form-check m-2">
                                    <input class="form-check-input" value="1" type="checkbox" name="secondKey" id="second_key" {{ ($data->secondKey == 1) ? 'checked' : '' ;  }}>

                                    <label class="form-check-label" for="second_key">
                                        Second Key
                                    </label>
                                </div>
                                <div class="form-check m-2">
                                    <input class="form-check-input" value="1" type="checkbox" name="pan" id="pan" {{ ($data->pan == 1) ? 'checked' : '' ;  }}>

                                    <label class="form-check-label" for="pan">
                                        PAN
                                    </label>
                                </div>
                                <div class="form-check m-2">
                                    <input class="form-check-input" value="1" type="checkbox" name="aadhar" id="aadhar" {{ ($data->aadhar == 1) ? 'checked' : '' ;  }}>

                                    <label class="form-check-label" for="aadhar">
                                        Adhar
                                    </label>
                                </div>
                                 <div class="form-check m-2">
                                    <input class="form-check-input" value="1" type="checkbox" name="bankNoc" id="bankNoc" {{ ($data->bankNoc == 1) ? 'checked' : '' ;  }}>

                                    <label class="form-check-label" for="bankNoc">
                                        Bank NOC
                                    </label>
                                </div>

                              </div>
                              </div>
                              <div class="form-row">
                                <label class="col-lg-4 col-form-label">Agent <span class="text-danger">*</span></label>
                                <select name="agentId" class="form-control form-control-sm col-lg-8">
                                  <option value="0">Select Agent</option>
                                  @foreach($agents as $a)
                                  <option value="{{ $a->id }}" {{ ($data->agentId == $a->id)? 'Selected':'' ; }}>{{ $a->agent_name }}</option>
                                  @endforeach
                                </select>
                              </div>
                               <div class="form-row">
                                <label class="col-lg-4 col-form-label">Seller <span class="text-danger">*</span></label>
                                <select name="sellerId" class="form-control form-control-sm col-lg-8">
                                  <option value="">Select Seller</option>
                                  @foreach($seller as $s)
                                  <option value="{{ $s->id }}" {{ ($data->sellerId == $s->id)? 'Selected':'' ; }}>{{ $s->seller_name }}</option>
                                  @endforeach
                                </select>
                              </div>
                              <div class="form-row">
                                <label class="col-lg-4 col-form-label">Your Branch <span class="text-danger">*</span></label>
                                <select name="branchId" class="form-control form-control-sm col-lg-8">
                                  <option value="">Select Your Branch</option>
                                  @foreach($branch as $b)
                                  <option value="{{ $b->id }}" {{ ($data->branchId == $b->id)? 'Selected':'' ; }}>{{ $b->branch_name }} - {{ $b->location }}</option>
                                  @endforeach
                                </select>
                              </div>
                               <div class="form-row">
                                <label class="col-lg-4 col-form-label">Car Location <span class="text-danger">*</span></label>
                                <select name="locationId" class="form-control form-control-sm col-lg-8">
                                  <option value="">Select Location</option>
                                  @foreach($location as $l)
                                  <option value="{{ $l->id }}" {{ ($data->locationId == $l->id)? 'Selected':'' ; }}>{{ $l->location_name }}</option>
                                  @endforeach
                                </select>
                              </div>
                              <div class="form-row">
                                <label class="col-lg-4 col-form-label">Car Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control form-control-sm col-lg-8">
                                    <option value="0" {{ ($data->status == '0')? 'Selected':'' ; }}>Inactive</option>
                                    <option value="1" {{ ($data->status == '1')? 'Selected':'' ; }}>Active</option>
                                </select>
                              </div>
                              <div class="form-row">
                                <label class="col-lg-4 col-form-label">Remark</label>
                                <textarea name="remark" class="form-control form-control-sm col-lg-8" placeholder="Remark">{{old('remark', $data->remark)}}</textarea>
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
                        {{-- <a href="{{ route('products.create.step.one') }}" class="btn btn-danger pull-right">Previous</a> --}}
                        <a href="{{ url('user/car/') }}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>
                      </div>
                     </div>
                </div>
            </div>
        </div>

    @endsection
