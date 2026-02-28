@extends('layouts.user-app')
@section('title','Location')

@section('content')
@php
  $pageTitle = 'shift';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Car Shift</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{ route('ushift.create') }}" class="btn bg-gold"><i class="fas fa-plus-circle"></i>Shift Car</a>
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

        <?php
        $locationIdMap = array();
        foreach ($location as $l) {
          $locationIdMap[$l->id] = $l->location_name;
        } 
        ?>
        <div class="row">
          <div class="col-12">
          	 <div class="card">
              <div class="card-body">
                <table id="mytable" class="table table-sm table-bordered table-hover dataTable dtr-inline">
                  <thead>
                  <tr>
                    <th>Car Unique Id</th>
                    <th>From Location</th>
                    <th>Shift To Location</th>
                    <th>User</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                      @foreach($carShift as  $cs)  
                      <tr>
                          <td>{{ $cs->id }}</td>
                          <td>{{ $locationIdMap[$cs->fromLocation] }}</td>
                          <td>{{ $locationIdMap[$cs->toLocation] }}</td>
                          <td>{{ $cs->staff }}</td>
                          <td>
                              <a href="ushift/{{ $cs->id }}"><i class="fas fa-eye"></i></a>
                              <a href="ushift/{{ $cs->id }}/edit"><i class="fas fa-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"></i></a>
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
