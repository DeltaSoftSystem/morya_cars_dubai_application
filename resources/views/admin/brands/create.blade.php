@extends('layouts.admin-app')
@section('title','Add Car Brands')

@section('content')
@php
    if($editPage === 'Yes'){
        $pageTitle = 'Edit Car Brand';
    }
  $pageTitle = 'Add Car Brands';
@endphp


    <div class="container-fluid">
        @foreach (['danger', 'warning', 'success', 'info'] as $msg)
        @if(Session::has('alert-' . $msg))
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="flash-message">
                        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    </div>
                </div>
            </div>
        @endif
        @endforeach

        <div class="row justify-content-center">
            @if($errors->any())
             <div class="bg-danger">
                @foreach ($errors as $error)
                <li>{{$error->message}}</li>
                @endforeach
             </div>
            @endif
          <div class="col-6">
          	 <!-- <div class="card">

                <div class="card-header bg-gold">Add New Car Brand</div>
              <div class="card-body"> -->
                @if($editPage === 'Yes')
                    <div class="card">
                        <div class="card-header bg-gold">Edit Car Brand</div>
                            <div class="card-body">
                                <form method="POST" action="{{url('admin/cars/brand/update')}}">
                                    @csrf
                                        <div class="form-row mb-3">
                                            <label for="id" class="col-lg-4 col-form-label">Car Brand Id</label>
                                            <input type="text" class="form-control form-control-sm col-8" id="id" name="id" value="{{ $brand_to_edit['id'] }}" readonly required>
                                        </div>
                                        <div class="form-row mb-3 ">
                                            <label for="name" class="col-lg-4 col-form-label">Car Brand Name</label>
                                            <input type="text" class="form-control form-control-sm col-8" id="name" name="name" value="{{ $brand_to_edit['name'] }}" placeholder="Enter Car Brand Name" required>
                                        </div>
                                        <div class="text-center mt-3">
                                            <button type="submit" class="btn bg-gold">Submit</button>
                                        </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                <div class="card">
                        <div class="card-header bg-gold">Add New Car Brand</div>
                            <div class="card-body">
                                <form method="POST" action="{{url('/admin/cars/brands/store')}}">
                                @csrf
                                <div class="form-row mb-3">
                                    <label for="id" class="col-lg-4 col-form-label">Car Brand Id</label>
                                    <input type="text" class="form-control form-control-sm col-8" id="id" name="id" value="{{ $latestBrandId + 1 }}" readonly required>
                                </div>
                                <div class="form-row mb-3 ">
                                    <label for="name" class="col-lg-4 col-form-label">Car Brand Name</label>
                                    <input type="text" class="form-control form-control-sm col-8" id="name" name="name" placeholder="Enter Car Brand Name" required>
                                </div>
                                <div class="text-center mt-3">
                                    <button type="submit" class="btn bg-gold">Submit</button>
                                </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif


              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
      <!-- /.container-fluid -->

    <!-- /.content -->
@endsection
