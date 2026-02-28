@extends('layouts.admin-app')
@section('title','Edit Branch')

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
              <div class="card-header bg-gold">Show Branch</div>
             <div class="car-body p-4">
               <form action="{{route('branch.update',$branch->id)}}" method="post">
               @csrf
                @method('PUT')
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Branch Details -----</div>
                     
                    <div class="form-row">
                      <label class="col-lg-4">Branch Name</label>
                      {{$branch->branch_name}}
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4">Location</label>
                      {{ $branch->location }}
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4">Currency</label>
                      {{$branch->currency == '₹' ? 'Rupees ₹': 'Dirham AED'}}
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4">Country</label>
                      {{ $branch->country }}
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4">Address</label>
                      {{ $branch->address }}
                    </div>
                    <div class="row mt-2">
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