@extends('layouts.workshop-app')
@section('title','Location')

@section('content')
@php
  $pageTitle = 'jobcard';
@endphp
    <!-- Content Header (Page header) -->
    <section class="pl-1">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Manage Job Card</h1>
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
    //    $locationIdMap = array();
    //     foreach ($location as $l) {
    //       $locationIdMap[$l->id] = $l->location_name;
    //     } 
        ?>
        <div class="row">
          <div class="col-12">
          	 <div class="card">
                {{-- <div class="col-lg-8">
                    <ul class="nav nav-pills ml-auto p-2">
                        <li class="nav-item">
                            <a class="nav-link active"
                                href="{{ url('/') }}/active-customer">Active
                                Customer<span class="badge bg-danger ml-2">1</span>
                            </a>
                        </li>
                         <li class="nav-item"><a class="nav-link "
                                href="{{ url('/') }}/draft-customer">Draft
                                Customer</a>
                        </li>
                       
                    </ul>
                </div> --}}
              <div class="card-body">
                
                <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover dataTable dtr-inline" id="mytable">
                  <thead>
                  <tr>
                    <th></th>
                    <th>Job Card No</th>
                    <th>Job Card Date</th>
                    <th>Make</th>
                    <th>model</th>
                    <th>Customer Name</th>
                    <th>Customer Number</th>
                    <th>Car Unique Id.</th>
                    <th>Status</th>
                    <th>Print</th>
                  </tr>
                  </thead>
                  <tbody>
                      @foreach($data as  $item)  
                        <tr>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-light " type="button" data-toggle="dropdown"
                                        aria-haspopup="true">
                                        <i class="fa fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{ route('jobcard.edit', $item->id) }}">Edit Jobcard</a>
                                            <a class="dropdown-item" href="{{ route('workshop.jobs', $item->id) }}">Add Job</a>
                                            <a class="dropdown-item" href="{{ route('workshop.jobs.show', $item->id) }}">View Job</a>
                                            <a class="dropdown-item" href="{{ route('workshop.jobs', $item->id)}}/edit">Edit Job</a>
                                           

                                    </div>
                                </div>
                            </td>
                          <td>{{ $item->job_card_id }}</td>
                          <td>{{ $item->job_date }}</td>
                          <td>{{ $item->brand }}</td>
                          <td>{{ $item->model }}</td>
                          <td>{{ $item->customer_name }}</td>
                          <td>{{ $item->customer_number }}</td>
                          <td>{{ strtoupper($item->id) }}</td>
                          <td><span class="badge badge-success"> {{$item->status==1 ? 'Job Aded':''}}</span></td>
                          <td><a href="{{url('workshop/jobcard/print',$item->id)}}" target="_blank"><i class="fas fa-print"></i></a></td>
                        </tr>
                        @endforeach
                  </tbody>
                </table>
                </div>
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
