@extends('layouts.admin-app')
@section('title','Add New Seller')

@section('content')
@php
  $pageTitle = 'seller';
@endphp
      <!-- /.container-fluid -->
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
        <div class="col-md-12">
           <div class="card">
              <div class="card-header bg-gold">Edit Seller</div>
             <div class="car-body p-4">
               <form action="{{route('seller.update',$seller->id)}}" method="post">
                {{csrf_field()}}
                {{method_field('PUT') }}
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Seller Details -----</div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Seller Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" class="form-control form-control-sm col-lg-8" placeholder="Enter Seller Name" autocomplete="off" value="{{old('name',$seller->seller_name)}}">
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Mobile <span class="text-danger">*</span></label>
                      <input type="text" name="mobile" class="form-control form-control-sm col-lg-8" placeholder="Enter Mobile No" autocomplete="off" rows="4" value="{{old('mobile',$seller->mobile_no)}}">
                    </div>
                    <div class="form-row mb-2">
                      <label class="col-lg-4 col-form-label">Address <span class="text-danger">*</span></label>
                      <textarea type="text" name="address" class="form-control form-control-sm col-lg-8" placeholder="Enter Address" autocomplete="off" rows="4">{{old('address',$seller->address)}}</textarea>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Email <span class="text-danger">*</span></label>
                      <input type="email" name="email" class="form-control form-control-sm col-lg-8" placeholder="Enter Email" autocomplete="off" value="{{old('email',$seller->email_id)}}">
                    </div>    
                    {{-- <div class="form-row">
                      <label class="col-lg-4 col-form-label">Aadhar No <span class="text-danger">*</span></label>
                      <input type="text" name="aadhar" class="form-control form-control-sm col-lg-8" placeholder="Enter Aadhar Number" autocomplete="off" value="{{old('aadhar',$seller->aadhar_no)}}">
                    </div> --}}
                    <div class="row mt-2">
                    <div class="col-md-4 offset-4">
                      <input type="submit" name="" value="Save" class="btn bg-gold">  
                    </div>
                  </div>
                </div>
              </form>
             </div>
             <div class="card-footer mt-4">
              <a href="{{url('admin/seller')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
            </div>
           </div>
        </div>
      </div>
    </div>

@endsection 