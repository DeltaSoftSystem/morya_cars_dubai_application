@extends('layouts.admin-app')
@section('title','Add New Branch')

@section('content')
@php
  $pageTitle = 'branch';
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
              <div class="card-header bg-gold">Add New Branch</div>
             <div class="car-body p-4">
               <form action="{{ url('admin/branch') }}" method="post">
                {{csrf_field()}}
                {{method_field('POST') }}
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Branch Details -----</div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Branch Name <span class="text-danger">*</span></label>
                      <input type="text" name="branch_name" class="form-control form-control-sm col-lg-8" placeholder="Enter Branch Name" autocomplete="off" value="{{old('branch_name')}}">
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Location <span class="text-danger">*</span></label>
                      <input type="text" name="location" class="form-control form-control-sm col-lg-8" placeholder="Enter location" autocomplete="off" value="{{old('location')}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Currency <span class="text-danger">*</span></label>
                      <select name="currency" class="form-control form-control-sm col-lg-8">
                        <option value="0" >Select Currency</option>
                        <option value="₹" {{old('currency') == '₹' ? 'selected': ''}}>Rupees ₹</option>
                        <option value="AED" {{old('currency') == 'AED' ? 'selected': ''}}>Dirham AED</option>
                      </select>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Country <span class="text-danger">*</span></label>
                      <select name="country" class="form-control form-control-sm col-lg-8">
                        <option value="0" >Select Country</option>
                        <option value="india" {{old('country') == 'india' ? 'selected': ''}}>India</option>
                        <option value="dubai" {{old('country') == 'dubai' ? 'selected': ''}}>Dubai</option>
                      </select>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Address</label>
                      <textarea name="address" class="form-control form-control-sm col-lg-8" placeholder="Address..."></textarea>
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
              <a href="{{URL::previous()}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
            </div>
           </div>
        </div>
      </div>
    </div>

@endsection