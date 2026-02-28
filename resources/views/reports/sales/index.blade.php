@extends('layouts.admin-app')
@section('title', 'Sales Report')

@section('content')
@php
  $pageTitle = 'Sales Report';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <?php
    $brandArr=brand_list(); //inside helper 
    $fuelType=fuel_type(); //inside helper 
    $bookFlag = [
        '1' => 'Not Booked',
        '2' => 'Booked',
    ];
    $imageMap = [];
   
    ?>
    <div class="container-fluid col-12 col-sm-12">
        <div class="container">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="flash-message">
                @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                    @if (Session::has('alert-' . $msg))
                        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                                class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    @endif
                @endforeach
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Sales Report</div>
                        <div class="car-body p-4">
                            <form action="{{ url('admin/sales-report/search') }}" method="GET">
                                <div class="row">
                                   
                                    <div class="form-group">
                                        <label>From Date</label>
                                        <input type="date" name="from" class="form-control form-control-sm">
                                    </div>
                                    <div class="form-group">
                                        <label>To Date</label>
                                        <input type="date" name="to" class="form-control form-control-sm">
                                    </div>

                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        <input type="submit" name="search" value="Search"
                                            class="btn btn-secondary btn-sm btn-gold">
                                    </div>
                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        <button type="submit" class="btn btn-secondary btn-sm btn-gold" name="export"
                                            value="export"><i class="fas fa-file-excel"
                                                aria-hidden="true"></i>Export</button>
                                    </div>
                                </div>
                            </form>
                            <table class="table" border="1">
                                <tr>
                                    <th>Brand</th>
                                    <th>Model</th>
                                    <th>Variant</th>
                                    <th>Unique Id.</th>
                                    <th>Price</th>
                                    <th>Paid Amount</th>
                                    <th></th>
                                </tr>
                                @foreach ($cars as $c)
                                    <tr>
                                        <td>{{ $c->brand }}</td>
                                        <td>{{ $c->model }}</td>
                                        <td>{{ $c->variant }}</td>
                                        <td>{{ $c->id }}</td>
                                        <td>{{$c->sellingPrice}}</td>
                                        <td>{{$c->amountPaid}}</td>
                                        <td><span
                                                class="badge {{ $c->bookFlag == 2 ? 'bg-success' : 'bg-warning' }}">{{ $bookFlag[$c->bookFlag] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                    {{ $cars->appends(request()->except('page'))->links() }}
                </div>
                
            </div>
        </div>

    @endsection
