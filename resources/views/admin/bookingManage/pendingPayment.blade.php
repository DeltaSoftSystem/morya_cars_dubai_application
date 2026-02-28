@extends('layouts.admin-app')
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
            <h1>Pending Payment</h1>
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
            'unique'   => $c->id,
            ];
        }

        $paymentStatus = [
        '1' => 'Paid',
        '2' => 'Pending',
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
                    <th>Invoice No</th>
                    <th>Customer Name</th>
                    <th>Mobile No.</th>
                    <th>Brand</th>
                    <th>Model</th>
                    <th>Variant</th>
                    <th>Unique Id.</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                      @foreach($booking as $key => $b)
                      <tr>
                        <td>MCPL-{{ sprintf("%03d", $b->invoiceNo) }}</td>
                        <td>{{ $b->buyerName}}</td>
                        <td>{{ $b->mobileNo}}</td>
                        <td>{{ $carIdMap[$b->carId]['brand'] }}</td>
                        <td>{{ $carIdMap[$b->carId]['model'] }}</td>
                        <td>{{ $carIdMap[$b->carId]['variant'] }}</td>
                        {{-- <td>{{ $carIdMap[$b->carId]['regNo'] }}</td> --}}
                        <td>{{$b->id}}</td>
                        <td>{{ date('d/m/Y', strtotime($b->bookDate)) }}</td>
                        <td><span
                          class="badge {{ $b->paymentStatus == 1 ? 'bg-success' : 'bg-warning' }}">{{ $paymentStatus[$b->paymentStatus] }}</span></td>
                        <td>
                          <a href="{{ url('admin/bookingManage/addPayment/'.$b->id) }}" class="btn btn-xs btn-info"><i class="fas fa-rupee-sign"></i></i> Add Payment</a>
                          <a href="{{ url('admin/bookingManage/viewReceipt/'.$b->id) }}" class="btn btn-xs btn-info"><i class="fas fa-print"></i> Receipt</a>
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
