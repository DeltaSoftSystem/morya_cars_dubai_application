@extends('layouts.admin-app')
@section('title','Car Booking')

@section('content')
@php
  $pageTitle = 'booking';
@endphp
<!-- Content Header (Page header) -->
<section class="content-header">
  <!-- /.container-fluid -->
</section>
<!-- /.content-header -->

<div class="container-fluid col-12 col-sm-10">
{{-- {{ $cars }} --}}
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
        
      <div class="card p-2">
        <div class="row">
          <div class="col-md-4">
            <img src="@if($carImage !='')
              {{ asset('upload/car_images').'/'.$carImage->images }}
            @endif" class="img-thumbnail car-list">
          </div>
          <div class="col-md-8">
            <h4 class="text-gold">{{ $cars->brand }} {{ $cars->model }} {{ $cars->variant }}</h4>
            <table class="table table-sm">
              <tr>
                <th>Unique Id</th>
                <th>KMS</th>
                <th>Fuel Type</th>
              </tr>
              <tr>
                {{-- <td>{{ substr($cars->regDate, 0, -3) }}</td> --}}
                <td>{{$cars->id}}</td>
                <td>{{ $cars->usedKm }}</td>
                <td>{{ ucfirst($cars->fuelType); }}</td>
              </tr>
            </table>
            <div class="row">
              <div class="col-6">
                <h5 class="text-gold">
                 {{ 'ADE ' . number_format($pricing->sellingPrice) }}
                </h5>
              </div>
              
              <div class="col-6 text-right">
                <a href="{{url('admin/car/'.$cars->id.'/show')}}" class="mr-2"><i class="fas fa-eye"></i> Details </a> 
               
              </div>
            </div>
          </div>
        </div>
      </div>
      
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

      <div class="card">
      <div class="card-body p-4">
               <form action="" method="post">
                {{csrf_field()}}
                {{method_field('PUT') }}
                {{-- {{ $soldCar }} --}}
                
                <input type="hidden" name="carId" value="{{ $cars->id }}">
                <input type="hidden" name="locationId" value="{{ $cars->branchId }}">
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Buyer Details -----</div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Buyer Name <span class="text-danger">*</span></label>
                       <input type="text" name="buyerName" class="form-control form-control-sm col-lg-8" placeholder="Enter Buyer Name" autocomplete="off" value="{{old('buyerName')}}">
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Mobile <span class="text-danger">*</span></label>
                      <input type="text" name="mobileNo" class="form-control form-control-sm col-lg-8" placeholder="Enter mobile No" autocomplete="off" rows="4" value="{{old('mobileNo')}}">
                    </div>

                    <div class="form-row">
                      <label class="col-lg-4 col-form-label" for="driving_licence">Driving Licence <span class="text-danger">*</span></label>
                      <input type="text" name="driving_licence" id="driving_licence" class="form-control form-control-sm col-lg-8" placeholder="Enter Driving Licence No" autocomplete="off" rows="4" value="{{old('aadharNo')}}">
                    </div>
                    
                    {{-- <div class="form-row">
                      <label class="col-lg-4 col-form-label">Pan No</label>
                      <input type="text" name="panNo" class="form-control form-control-sm col-lg-8" placeholder="Enter Pan No" autocomplete="off" rows="4" value="{{old('panNo')}}">
                    </div>
                                        
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">GSTIN</label>
                      <input type="text" name="gstin" class="form-control form-control-sm col-lg-8" placeholder="Enter GSTIN" autocomplete="off" rows="4" value="{{old('gstin')}}">
                    </div> --}}

                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Email </label>
                      <input type="email" name="emailId" class="form-control form-control-sm col-lg-8" placeholder="Enter email" autocomplete="off" value="{{old('emailId')}}">
                    </div>
                     <div class="form-row">
                      <label class="col-lg-4 col-form-label">Address <span class="text-danger">*</span></label>
                      <textarea name="address" class="form-control form-control-sm col-lg-8" placeholder="Enter Address">{{old('address')}}</textarea>
                    </div>

                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Payment Details -----</div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Invoice No.<span class="text-danger">*</span></label>
                      <input type="text" name="mcpl" class="form-control form-control-sm col-lg-1" autocomplete="off" value="MCPL-" readonly>
                      <input type="text" name="invoiceNo" class="form-control form-control-sm col-lg-2" placeholder="01" autocomplete="off" value="{{old('invoiceNo')}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Payment Type<span class="text-danger">*</span></label>
                      <select name="paymentType" class="form-control form-control-sm col-lg-8">
                        <option value="0">Select Payment Type</option>
                        <option value="Cash" {{old('paymentType') ==  'Cash' ? 'selected': ''}}>Cash</option>
                        <option value="Online" {{old('paymentType') ==  'Online' ? 'selected': ''}}>Online</option>
                      </select>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Transaction Id</label>
                      <input type="text" name="transactionId" class="form-control form-control-sm col-lg-8" placeholder="Enter Transaction Id" autocomplete="off" value="{{old('transactionId')}}">
                    </div>
                    {{-- <div class="form-row">
                      <label class="col-lg-4 col-form-label">Discounted Price </label>
                      <input type="text" name="discountedPrice" class="form-control form-control-sm col-lg-4" placeholder="Discounted Price" autocomplete="off" value="{{old('discountedPrice')}}">
                      <input type="checkbox" name="calcWithDiscount" style="margin-left: 10px; margin-top:10px;"> <small style="margin-left: 10px; margin-top:5px;" class="text-danger" >Check for discounted price calculation.</small>
                    </div> --}}
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Amount Paid<span class="text-danger">*</span></label>
                      <input type="text" name="amountPaid" class="form-control form-control-sm col-lg-8" placeholder="Enter Amount Paid" autocomplete="off" value="{{old('amountPaid')}}">
                      
                      <div class="col-lg-8 offset-4 mb-2 text-danger">
                          <input type="checkbox" name="calcWithDiscount" value="1" style="margin-left: 10px; margin-top:10px;"> <small style="margin-left: 10px; margin-top:5px; color: #ffffff;">It's important to calculate from the discounted price.</small>
                          <br/><b>No Regret Price: {{ 'ADE ' . number_format($pricing->noRegretPrice) }}
                          </b>
                          <input type="hidden" name="noRegretPrice" value="{{ $pricing->noRegretPrice }}">
                        </div>
                    </div>
                    {{-- <div class="form-row">
                      <label class="col-lg-4 col-form-label">Payment Status<span class="text-danger">*</span></label>
                      <select name="paymentStatus" id="paymentStatus" class="form-control form-control-sm col-lg-8">
                      <option value="1" {{old('paymentStatus') ==  '1' ? 'selected': ''}}>Paid</option>
                      <option value="2" {{old('paymentStatus') ==  '2' ? 'selected': ''}}>Unpaid</option>
                      </select>
                    </div> --}}
                    
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">RTO Charges</label>
                      <input type="text" name="rtoCharge" class="form-control form-control-sm col-lg-8" placeholder="Enter RTO Charges" autocomplete="off" value="{{old('rtoCharge')}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Insurance Amount</label>
                      <input type="text" name="insuranceAmt" class="form-control form-control-sm col-lg-8" placeholder="Enter Insurance Amount" autocomplete="off" value="{{old('insuranceAmt')}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Agent<span class="text-danger">*</span></label>
                      <select name="agentId" class="form-control form-control-sm col-lg-8 selectpicker" data-live-search="true">
                        <option value="0">Select Agent</option>
                        @foreach($agents as $agent)
                        <option value="{{$agent->id}}" {{old('agentId') ==  $agent->id ? 'selected': ''}}>{{ $agent->agent_name }}</option>
                        @endforeach
                      </select>
                    </div>
                     <div class="form-row">
                      <label class="col-lg-4 col-form-label">Remarks</label>
                     <textarea name="remark" class="form-control form-control-sm col-lg-8">{{old('remark')}}</textarea>
                    </div>
                      <input type="submit" name="" value="Booking Confirm" class="btn bg-gold">  
                    </div>
                  </div>
                </div>
              </form>
             </div>
      

    </div>

@endsection