@extends('layouts.workshop-app')
@section('title','Location')

@section('content')
@php
  $pageTitle = 'jobcard';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>New Job Card</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{ route('jobcard.create') }}" class="btn bg-gold"><i class="fas fa-plus-circle"></i>Add Job  Card</a>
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
      //  print_r($location);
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
                    <th>Car Unique No.</th>
                    <th>Make</th>
                    <th>model</th>
                    <th>Variant</th>
                    <th>Location</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                      @foreach($cars as  $c)  
                      <tr style="white-space: nowrap">
                          <td>{{ $c->id }}</td>
                          <td>{{ $c->brand }}</td>
                          <td>{{ $c->model }}</td>
                          <td>{{ $c->variant }}</td>
                          <td>{{ $locationIdMap[$c->locationId] }}</td>
                          <td>
                              <a href="create/{{ $c->id }}"><i class="fas fa-plus-circle">Add Job Card</i></a>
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
