@extends('layouts.admin-app')
@section('title','Branch')

@section('content')
@php
  $pageTitle = 'branch';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Branch</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{url('admin/branch/create')}}" class="btn bg-gold"><i class="fas fa-plus-circle"></i> Add New Branch</a>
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
                    <th>Name</th>
                    <th>Location</th>
                    <th>Currency</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($branches as $b)
                      <tr>

                        <td>{{$b->branch_name}}</td>
                        <td>{{$b->location}}</td>
                        <td>{{$b->currency}}</td>
                        <td>
                          <a href="branch/{{$b->id}}/"><i class="fas fa-eye"></i></a>
                          <a href="branch/{{$b->id}}/edit"><i class="fas fa-edit"></i></a>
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
