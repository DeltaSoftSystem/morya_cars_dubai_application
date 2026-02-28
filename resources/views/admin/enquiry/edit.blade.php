@extends('layouts.admin-app')
@section('title','Add New Enquiry')

@section('content')
@php
  $pageTitle = 'enquiry';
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
              <div class="card-header bg-gold">Edit Enquiry</div>
              {{-- {{ $enquiry }} --}}
             <div class="car-body p-4">
               <form action="{{route('enquiry.update',$enquiry->id)}}" method="post">
                {{csrf_field()}}
                {{method_field('PUT') }}
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Enquiry Personal Details -----</div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Name <span class="text-danger">*</span></label>
                      <input type="text" name="name" class="form-control form-control-sm col-lg-8" placeholder="Enter Enquiry Name" autocomplete="off" value="{{old('name',$enquiry->name)}}">
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Mobile <span class="text-danger">*</span></label>
                      <input type="text" name="mobileNo" class="form-control form-control-sm col-lg-8" placeholder="Enter Mobile No" autocomplete="off" rows="4" value="{{old('mobileNo',$enquiry->mobileNo)}}">
                    </div>

                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Email <span class="text-danger">*</span></label>
                      <input type="email" name="emailId" class="form-control form-control-sm col-lg-8" placeholder="Enter Email" autocomplete="off" value="{{old('emailId',$enquiry->emailId)}}">
                    </div>  
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Branch <span class="text-danger">*</span></label>
                      <select class="form-control form-control-sm col-lg-8" name="branch">
                        @foreach($branch as $b)
                          <option value="{{$b->location}}" {{$enquiry->branch==$b->id ? 'selected':''}}>{{$b->location}}</option>
                        @endforeach
                      </select>
                    </div>    
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Car Details -----</div>

                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Brand Name<span class="text-danger">*</span></label>
                      <input type="text" name="brandName" class="form-control form-control-sm col-lg-8" placeholder="Enter Car Looking For" autocomplete="off" value="{{old('brandName',$enquiry->brandName)}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Model Name<span class="text-danger">*</span></label>
                      <input type="text" name="modelName" class="form-control form-control-sm col-lg-8" placeholder="Enter Model Name" autocomplete="off" value="{{old('modelName',$enquiry->modelName)}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Status</label>
                      <select name="status" class="form-control form-control-sm col-lg-8">
                        <option value="0" {{ ($enquiry->status == 0) ? 'selected':'' }}>Select Status</option>
                        <option value="1" {{ ($enquiry->status == 1) ? 'selected':'' }}>Open</option>
                        <option value="2" {{ ($enquiry->status == 2) ? 'selected':'' }}>Close</option>
                        <option value="3" {{ ($enquiry->status == 3) ? 'selected':'' }}>Hold</option>
                        <option value="4" {{ ($enquiry->status == 4) ? 'selected':'' }}>Business Done</option>
                      </select>
                    </div>
                     <div class="form-row">
                      <label class="col-lg-4 col-form-label">Remarks</label>
                     <textarea name="remark" class="form-control form-control-sm col-lg-8" placeholder="Remarks">{{old('remark',$enquiry->remark)}}</textarea>
                    </div>

                  <div class="row mt-2">
                    <div class="col-md-4 offset-4">
                      <input type="submit" name="" value="Save" class="btn bg-gold">  
                    </div>
                  </div>
                </div>
              </form>
             </div>
             <div class="card-footer mt-4">
              <a href="{{url('admin/enquiry')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
            </div>
           </div>
        </div>
      </div>
    </div>

@endsection