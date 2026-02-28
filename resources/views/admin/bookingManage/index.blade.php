@extends('layouts.admin-app')
@section('title','Location')

@section('content')
@php
  $pageTitle = 'invoice';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Invoice Generate</h1>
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
            'variant'   => $c->variant,
            'id'   => $c->id,
            ];
        }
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
                        <td>{{ $carIdMap[$b->carId]['id'] }}</td>
                        {{-- <td>{{ $b->carId}}</td> --}}
                        <td>{{ date('d/m/Y', strtotime($b->bookDate)) }}</td>
                        <td>
                          <a href="{{ url('admin/car/booking/bookingInvoice/'.$b->carId) }}" target="_blank" class="btn btn-xs btn-info"><i class="fas fa-print"></i> Invoice Generate</a>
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
