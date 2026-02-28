@extends('layouts.admin-app')
@section('title','Add Location')

@section('content')
@php
  $pageTitle = 'location';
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
              <div class="card-header bg-gold">Edit Location</div>
             <div class="car-body p-4">
               <form action="{{route('location.update',$location->id)}}" method="post">
                {{csrf_field()}}
                {{ method_field('PUT') }}
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Location Details -----</div>
                    {{-- <div class="form-row">
                      <label class="col-lg-4 col-form-label">Your Branch <span class="text-danger">*</span></label>
                      <select name="branchName" class="form-control form-control-sm col-lg-8">
                        <option value="">Select Your Branch</option>
                        @foreach($branch as $b)
                        <option value="{{ $b->id }}" {{ ($location->branchId == $b->id)? 'Selected':'' ; }}>{{ $b->branch_name }} - {{ $b->location }}</option>                          
                        @endforeach
                      </select>
                    </div> --}}
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Location Name <span class="text-danger">*</span></label>
                      <input type="text" name="location_name" class="form-control form-control-sm col-lg-8" placeholder="Enter Location Name" autocomplete="off" value="{{old('location_name',$location->location_name)}}">
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Address <span class="text-danger">*</span></label>
                      {{-- <input type="text" name="address" class="form-control form-control-sm col-lg-8" placeholder="Enter Address" autocomplete="off" value="{{old('address',$location->address)}}"> --}}
                      <textarea name="address" class="form-control form-control-sm col-lg-8" placeholder="Enter Address" autocomplete="off">{{old('address',$location->address)}}</textarea>
                      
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
              <a href="{{url('admin/location')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
            </div>
           </div>
        </div>
      </div>
    </div>

@endsection