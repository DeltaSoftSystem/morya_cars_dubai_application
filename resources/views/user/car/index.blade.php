@extends('layouts.user-app')
@section('title','Location')

@section('content')
@php
  $pageTitle = 'car';
  $statusMap = [
    '0' => 'Inactive',
    '1' => 'Active'
  ];

  
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Cars Register</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{ route('user.car.basic_details') }}" class="btn bg-gold"><i class="fas fa-plus-circle"></i> Add New Car</a>
              </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
{{ session()->flash('cars') }}
      <div class="container-fluid">
         <div class="flash-message">
          @foreach (['danger', 'warning', 'success', 'info'] as $msg)
          @if(Session::has('alert-' . $msg))
          <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
          @endif
          @endforeach
        </div>
        <div class="row">
          <div class="col-12">
          	 <div class="card">
              <div class="card-body">
                <table id="mytable" class="table table-sm table-bordered table-hover dataTable dtr-inline">
                  <thead>
                  <tr>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Variant</th>
                    <th>Unique Id.</th>
                    <th>Color</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($cars as $c)
                      <tr>

                        <td>{{$c->brand}}</td>
                        <td>{{$c->model}}</td>
                        <td>{{$c->variant}}</td>
                        <td>{{$c->id}}</td>
                        <td>{{$c->color}}</td>
                        <td><span class="badge {{ $c->status == 1 ? 'bg-success' : 'bg-warning' }}">{{ $statusMap[$c->status] }}</span></td>
                        <td>
                          <a href="car/{{$c->id}}/show"><i class="fas fa-eye" data-bs-toggle="tooltip" data-bs-placement="top" title="Show"></i></a>
                          <a href="car/{{$c->id}}/editStepOne"><i class="fas fa-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"></i></a>
                          <div class="btn-group">
                            <button type="button" class="btn btn-success btn-xs "><i class="fas fa-upload"></i>Upload</button>
                            <button type="button" class="btn btn-success dropdown-toggle btn-xs" data-toggle="dropdown" aria-expanded="false">
                            <span class="sr-only">Toggle Dropdown</span>
                            </button>
                            <div class="dropdown-menu" role="menu" style="">
                            <a class="dropdown-item" href="car/{{$c->id}}/image"><i class="fas fa-image"></i> Upload Image</a>
                            <a class="dropdown-item" href="car/{{$c->id}}/document"><i class="fas fa-file"></i> Upload Document</a>
                            </div>
                            </div>
                            <a href="car/{{$c->id}}/vehicleDescription" class="btn btn-xs btn-info"><i class="fas fa-print"></i> Vehicle Discription</a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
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
