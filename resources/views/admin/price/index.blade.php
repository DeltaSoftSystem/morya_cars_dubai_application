@extends('layouts.admin-app')
@section('title','Location')

@section('content')
@php
  $pageTitle = 'price';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Car Pricing</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{ route('price.create') }}" class="btn bg-gold"><i class="fas fa-plus-circle"></i> Add Car Pricing</a>
              </li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
      <?php
      $carNameMap = array();
      $carModel=array();
      $carRegNoMap = array();
      foreach ($cars as $key => $value) { 
        $carNameMap[$value->id] = $value->brand.'-'.$value->variant;
        $carModel[$value->id] = $value->model;
        $carRegNoMap[$value->id] = $value->id;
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
                    <th>Car</th>
                    <th>Model</th>
                    <th>Unique Id.</th>
                    <th>Purchase Price</th>
                    <th>Selling Price</th>
                    <th>Discount Price</th>
                    <th>Action</th>
                  </tr>
                  </thead>
                  <tbody>
                    @foreach($pricing as $p)
                      <tr>

                        <td>@isset($carNameMap[$p->carId]) {{ $carNameMap[$p->carId] }}@endisset</td>
                        <td>@isset($carModel[$p->carId]) {{ $carModel[$p->carId] }}@endisset</td>
                        <td>@isset($carRegNoMap[$p->carId])
                          {{ $carRegNoMap[$p->carId] }}
                        @endisset</td>
                        <td>{{number_format((float)$p->purchasePrice, 2, '.', '');}}</td>
                        <td>{{number_format((float)$p->sellingPrice, 2, '.', '');}}</td>
                        <td>{{number_format((float)$p->discountPrice, 2, '.', '');}}</td>
                        <td>
                          <a href="price/{{$p->id}}/"><i class="fas fa-eye"></i></a>
                          <a href="price/{{$p->id}}/edit"><i class="fas fa-edit" data-bs-toggle="tooltip" data-bs-placement="top" title="Edit"></i></a>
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
