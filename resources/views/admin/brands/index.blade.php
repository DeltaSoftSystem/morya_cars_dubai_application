@extends('layouts.admin-app')
@section('title','Car Brands')

@section('content')
@php
  $pageTitle = 'Car Brands';
@endphp
 <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Car Brands</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{url('/admin/cars/brands/create')}}" class="btn bg-gold"><i class="fas fa-plus-circle"></i> Add New Brand</a>
              </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->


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
                    <th>Sr No.</th>
                    <th>Car Brands</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($brands as $brand)
                      <tr>

                        <td>{{$brand['id']}}</td>
                        <td>{{$brand['name']}}</td>
                        <td>
                          <a href="{{ route('cars.show.brands', $brand['id']) }}"><i class="fas fa-eye"></i></a>
                          <a href="{{ route('cars.edit.brands', $brand['id']) }}"><i class="fas fa-edit"></i></a>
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
