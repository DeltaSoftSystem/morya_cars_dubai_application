@extends('layouts.user-app')
@section('title','Location')

@section('content')
@php
  $pageTitle = 'pendingPayment';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2"> 
          <div class="col-sm-6">
            <h1>Print Receipt</h1>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
      <?php
        $carIdMap =[];
        // print_r($cars);
        foreach ($cars as $key => $c) {
            $carIdMap[$c->id] = [
            'brand'   => $c->brand,
            'model'   => $c->model,
            'variant' => $c->variant,
            'id'   => $c->id,
            ];
        }

        $paymentStatus = [
        '1' => 'Pending',
        '2' => 'Paid',
    ];

      ?>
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
                    <th>Receipt No</th> 
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Variant</th>
                    {{-- <th>Unique Id.</th> --}}
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                      @foreach($add_dues as $key => $a)
                      <tr>
                        <td>RCPT-{{ sprintf("%03d", $a->id) }}</td>
                        <td>{{ $carIdMap[$booking->carId]['brand'] }}</td>
                        <td>{{ $carIdMap[$booking->carId]['model'] }}</td>
                        <td>{{ $carIdMap[$booking->carId]['variant'] }}</td>
                        {{-- <td>{{ $carIdMap[$booking->carId]['id'] }}</td> --}}
                        {{-- <td>{{ $c->id }}</td> --}}
                        <td>{{ date('d/m/Y', strtotime($a->date)) }}</td>
                        <td>
                          <a href="{{ url('user/bookingManage/receipt/'.$a->id) }}" target="_blank" class="btn btn-xs btn-info"><i class="fas fa-print"></i> Receipt</a>
                        </td>
                      </tr>
                      @endforeach
                  </tbody>
                </table>
              </div>
              <div class="card-footer mt-4">
                <a href="{{url('user/bookingManage/pendingPayment')}}" class="text-primary"><i class="fa fa-arrow-left"></i>Back</a>  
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
