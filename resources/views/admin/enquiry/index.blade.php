@extends('layouts.admin-app')
@section('title','Location')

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
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Enquiry</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{ route('enquiry.create') }}" class="btn bg-gold"><i class="fas fa-plus-circle"></i> Add New Enquiry</a>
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
                    <th>Mobile No.</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Remarks</th>
                    <th>status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($data as $d)
                      <tr>

                        {{-- <td>{{ $carNameMap[$p->carId] }}</td> --}}
                        <td>{{ $d->name }}</td>
                        <td>{{ $d->mobileNo }}</td>
                        <td>{{ $d->brandName }}</td>
                        <td>{{ $d->modelName }}</td>
                        <td>{{ $d->remark }}</td>
                        <td>{{ $statusArr[$d->status] }}</td>
                        
                        <td>
                          <a href="enquiry/{{$d->id}}/"><i class="fas fa-eye"></i></a>
                          <a href="enquiry/{{$d->id}}/edit"><i class="fas fa-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"></i></a>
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
