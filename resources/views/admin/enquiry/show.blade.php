@extends('layouts.admin-app')
@section('title','Add New Enquiry')

@section('content')
@php
  $pageTitle = 'enquiry';
  $statusArr = [
    '0' => '',
    '1' => 'Close',
    '2' => 'Open',
    '3' => 'Hold',
    '4' => 'Business Done',
];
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
              <div class="card-header bg-gold">Show Enquiry</div>
              {{-- {{ $enquiry }} --}}
             <div class="car-body p-4">
               <form action="{{route('enquiry.update',$enquiry->id)}}" method="post">
                {{csrf_field()}}
                {{method_field('PUT') }}
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Enquiry Personal Details -----</div>
                     
                    <div class="form-row">
                        <label class="col-lg-4">Name</label>
                        <div  class="col-lg-8">{{$enquiry->name}}</div>
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4">Mobile</label>
                      <div  class="col-lg-8">{{$enquiry->mobileNo}}</div>
                    </div>

                    <div class="form-row">
                      <label class="col-lg-4">Email</label>
                      <div  class="col-lg-8">{{$enquiry->emailId}}</div>
                    </div>    
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Car Details -----</div>

                    <div class="form-row">
                      <label class="col-lg-4">Brand Name</label>
                      <div  class="col-lg-8">{{$enquiry->brandName}}</div>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4">Model Name</label>
                      <div  class="col-lg-8">{{$enquiry->modelName}}</div>
                    </div>
                     <div class="form-row">
                     <label class="col-lg-4">Remarks</label>
                     <div  class="col-lg-8">{{$enquiry->remark}}</div>
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4">Status</label>
                      <div  class="col-lg-8">{{$statusArr[$enquiry->status]}}</div>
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