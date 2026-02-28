@extends('layouts.admin-app')
@section('title','Add Car Document Details')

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
            @if(Session::has('alert-' . $msg))

            <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
            @endif
            @endforeach
          </div>
      </div>

    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
           <div class="card">
              <div class="card-header bg-gold">Add Car Document Details</div>
             <div class="car-body p-4">
               <form action="{{ route('car.document_details') }}" method="post">
                {{csrf_field()}}
                {{method_field('POST') }}
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Document Details -----</div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">No. of Owner <span class="text-danger">*</span></label>
                      <input type="number" name="noOfOwner" min="1" max="5" class="form-control form-control-sm col-lg-8 text-uppercase" value="1">
                    </div>
                     
                    {{-- <div class="form-row">
                      <label class="col-lg-4 col-form-label">Insurance </label>
                      <input type="text" name="insurance" class="form-control form-control-sm col-lg-8" placeholder="Enter Insurance" autocomplete="off" value="{{old('insurance')}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Insurance Valid </label>
                      <input type="date" name="insuranceValidity" class="form-control form-control-sm col-lg-8" value="{{ old('insuranceValidity') }}">
                    </div> --}}

                     <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">Check Document</label>
                      <div class="col-lg-8 form-row">
                      {{-- <div class="form-check m-2">
                          <input class="form-check-input" value="1" type="checkbox" name="rc" id="rc" {{ old('rc') ? 'checked' : '' }}>

                          <label class="form-check-label" for="rc">
                              RC
                          </label>
                      </div>
                       <div class="form-check m-2">
                          <input class="form-check-input" value="1" type="checkbox" name="tto" id="tto" {{ old('tto') ? 'checked' : '' }}>

                          <label class="form-check-label" for="tto">
                              TTO
                          </label>
                      </div> --}}
                       <div class="form-check m-2">
                          <input class="form-check-input" value="1" type="checkbox" name="secondKey" id="second_key" {{ old('second_key') ? 'checked' : '' }}>

                          <label class="form-check-label text-uppercase" for="second_key">
                              Second Key
                          </label>
                      </div>
                      <div class="form-check m-2">
                        <input class="form-check-input" value="1" type="checkbox" name="hayaza" id="hayaza" {{ old('hayaza') ? 'checked' : '' }}>

                        <label class="form-check-label text-uppercase" for="hayaza">
                          Hayaza
                        </label>
                    </div>
                      <div class="form-check m-2">
                        <input class="form-check-input" value="1" type="checkbox" name="mulkiya" id="mulkiya" {{ old('mulkiya') ? 'checked' : '' }}>

                        <label class="form-check-label text-uppercase" for="mulkiya">
                          Mulkiya
                        </label>
                    </div>
                      <div class="form-check m-2">
                        <input class="form-check-input" value="1" type="checkbox" name="vcc" id="vcc" {{ old('vcc') ? 'checked' : '' }}>

                        <label class="form-check-label text-uppercase" for="vcc">
                          VCC
                        </label>
                    </div>
                      <div class="form-check m-2">
                        <input class="form-check-input" value="1" type="checkbox" name="semistry" id="semistry" {{ old('semistry') ? 'checked' : '' }}>

                        <label class="form-check-label text-uppercase" for="semistry">
                          Service History
                        </label>
                    </div>
                      {{-- <div class="form-check m-2">
                          <input class="form-check-input" value="1" type="checkbox" name="pan" id="pan" {{ old('pan') ? 'checked' : '' }}>

                          <label class="form-check-label" for="pan">
                              PAN
                          </label>
                      </div>
                      <div class="form-check m-2">
                          <input class="form-check-input" value="1" type="checkbox" name="aadhar" id="aadhar" {{ old('aadhar') ? 'checked' : '' }}>

                          <label class="form-check-label" for="aadhar">
                              Adhar
                          </label>
                      </div>
                       <div class="form-check m-2">
                          <input class="form-check-input" value="1" type="checkbox" name="bankNoc" id="bankNoc" {{ old('bankNoc') ? 'checked' : '' }}>

                          <label class="form-check-label" for="bankNoc">
                              Bank NOC
                          </label>
                      </div> --}}

                    </div>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">Purchaser <span class="text-danger">*</span></label>
                      <select name="agentId" class="form-control form-control-sm col-lg-8 text-uppercase selectpicker" data-live-search="true">
                        <option value="0">SELECT PURCHASE</option>
                        @foreach($agents as $a)
                        <option value="{{ $a->id }}" {{ old('agentId') ==  $a->id ? 'selected':''}} {{ $a->agent_name == 'SELF' ? 'selected':'' }}>{{ $a->agent_name }}</option>                          
                        @endforeach
                      </select>
                    </div>
                     <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">Seller <span class="text-danger">*</span></label>
                      <select name="sellerId" class="form-control form-control-sm col-lg-8 text-uppercase selectpicker" data-live-search="true">
                        <option value="">SELECT SELLER</option>
                        @foreach($seller as $s)
                        <option value="{{ $s->id }}" {{ old('sellerId') ==  $s->id ? 'selected':''}} {{ $a->agent_name == 'Self' ? 'selected':'' }}>{{ $s->seller_name }}</option>                          
                        @endforeach
                      </select>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">Your Branch <span class="text-danger">*</span></label>
                      <select name="branchId" class="form-control form-control-sm col-lg-8 text-uppercase">
                        <option value="">Select Your Branch</option>
                        @foreach($branch as $b)
                        <option value="{{ $b->id }}" {{ old('branchId') ==  $b->id ? 'selected':''}}>{{ $b->branch_name }} - {{ $b->location }}</option>                          
                        @endforeach
                      </select>
                    </div>
                     <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">Car Location <span class="text-danger">*</span></label>
                      <select name="locationId" class="form-control form-control-sm col-lg-8 text-uppercase">
                        <option value="">Select Location</option>
                        {{-- <option value="2">Workshop </option>
                        <option value="1">Forcourt </option> --}}
                        @foreach($location as $l)
                        <option value="{{ $l->id }}" {{ old('locationId') ==  $l->id ? 'selected':''}}>{{ $l->location_name }}</option>                          
                        @endforeach
                      </select>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">Docket No</label>
                      <input type="text" name="docket_no" class="form-control form-control-sm col-lg-8 text-uppercase" placeholder="Docket No" value="{{old('docket_no')}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label text-uppercase">Remark</label>
                      <textarea name="remark" class="form-control form-control-sm col-lg-8 text-uppercase" placeholder="Remark">{{ old('remark') }}</textarea>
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
              <a href="{{ route('car.basic_details') }}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
            </div>
           </div>
        </div>
      </div>
    </div>

@endsection