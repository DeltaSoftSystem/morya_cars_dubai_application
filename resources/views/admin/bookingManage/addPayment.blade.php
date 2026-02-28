@extends('layouts.admin-app')
@section('title','Add Car Pricing')

@section('content')
@php
  $pageTitle = 'pendingPayment';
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
              <div class="card-header bg-gold">Add Due Payment</div>
             <div class="car-body p-4">
               <form action="{{ url('admin/bookingManage/addPayment/') }}" method="post">
                {{csrf_field()}}
                {{method_field('POST') }}
                <input type="text" hidden value="{{ $booking->id }}" name="bookingId">
                <input type="text" hidden value="@if($booking->calcWithDiscount == 1){{ $carPrice->discountPrice }}@else {{ $carPrice->sellingPrice }} @endif" name="sellingPrice">
                <input type="text" hidden value="{{ $booking->amountPaid }}" name="paidAmt">
                <input type="text" hidden value="{{ $carDetails->id }}" name="carId">
                <input type="text" hidden value="@if($booking->calcWithDiscount == 1) {{ $carPrice->discountPrice-$booking->amountPaid }} @else {{ $carPrice->sellingPrice-$booking->amountPaid }} @endif" name="oldDueAmt">
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Add Due Payment -----</div>
                    <div class="form-row">
                        <label class="col-lg-3 col-form-label">Invoice No.</label>
                        <span class="col-lg-3 col-form-label">MCPL-{{ sprintf("%03d", $booking->invoiceNo) }}</span>
                        <label class="col-lg-2 col-form-label">Date</label>
                        <span class="col-lg-3 col-form-label">{{ date('d/m/Y', strtotime($booking->bookDate)) }}</span>
                      </div> 
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Customer Details</label>
                      <span class="col-lg-8 col-form-label">{{ $booking->buyerName  }} - {{ $booking->mobileNo }}</span>
                    </div>
                    <div class="form-row">
                        <label class="col-lg-4 col-form-label">Car Details</label>
                      <span class="col-lg-8 col-form-label">{{ $carDetails->brand }} - {{ $carDetails->model }} {{ $carDetails->variant }}</span>         
                      </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Selling Price</label>
                      <span class="col-lg-8 col-form-label">@if($booking->calcWithDiscount == 1) {{ number_format($carPrice->discountPrice) }} @else {{ number_format($carPrice->sellingPrice) }} @endif</span>
                      
                    </div>
                     <div class="form-row">
                      <label class="col-lg-4 col-form-label">Paid Amount</label>
                      <span class="col-lg-8 col-form-label">{{ number_format($booking->amountPaid) }}</span>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Due Amount</label>
                      <span class="col-lg-8 col-form-label">@if($booking->calcWithDiscount == 1) {{ number_format($carPrice->discountPrice-$booking->amountPaid) }} @else {{ number_format($carPrice->sellingPrice-$booking->amountPaid) }}@endif</span>
                    </div>
                    <div class="form-row">
                        <label class="col-lg-4 col-form-label">Add Due Amount <span class="text-danger">*</span></label>
                        <input type="text" name="dueAmt" class="form-control form-control-sm col-lg-8" placeholder="Add Due Amount" value="{{ old('dueAmt') }}">
                      </div>
                    <div class="row mt-2">
                    <div class="col-md-4 offset-2">
                      <input type="submit" name="submit" value="Save" class="btn bg-gold">  
                    </div>
                    <div class="col-md-4">
                      <input type="submit" name="print" value="Save & Print Receipt" class="btn bg-info">  
                    </div>
                  </div>

                </div>
                  
                </div>
              </form>
             </div>
             <div class="card-footer mt-4">
              <a href="{{url('admin/bookingManage/pendingPayment')}}" class="text-primary"><i class="fa fa-arrow-left"></i>Back</a>  
            </div>
           </div>
        </div>
      </div>
    </div>

@endsection