@extends('layouts.workshop-app')
@section('title','Invoice')

@section('content')
@php
  $pageTitle = 'Invoice';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Invoice</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item active">
                <a href="{{ route('invoice.create') }}" class="btn bg-gold btn-sm"><i class="fas fa-plus-circle"></i> Create Invoice</a>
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
                
                <div class="table-responsive">
                <table class="table table-sm table-bordered table-hover dataTable dtr-inline" id="mytable">
                  <thead>
                  <tr>
                    <th></th>
                    <th>Invoice No</th>
                    <th>Date</th>
                    <th>Customer Name</th>
                    {{-- <th>Vehicle Unique Id</th>  --}}
                    <th>Sub Total</th>
                    <th>GST Amount</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th></th>
                    
                  </tr>
                  </thead>
                  <tbody>
                      @foreach($invoice as  $i)  
                        <tr>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-light " type="button" data-toggle="dropdown"
                                        aria-haspopup="true">
                                        <i class="fa fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                            <a class="dropdown-item" href="{{ route('invoice.show', $i->id) }}">View</a>
                                            <a class="dropdown-item" href="{{ route('invoice.edit', $i->id) }}">Edit</a>
                                            
                                           

                                    </div>
                                </div>
                            </td>
                          <td>{{ $i->invoice_no }}</td>
                          <td>{{ $i->date }}</td>
                          <td>{{ ucfirst($i->customer_name) }}</td>
                          {{-- <td>{{ strtoupper($i->reg_no) }}</td> --}}
                          <td>{{ $i->sub_total }}</td>
                          <td>{{ $i->gst_amount }}</td>
                          <td>{{$i->discount}}</td>
                          <td>{{$i->total}}</td>
                          <td><a href="{{route('workshop.invoice.print',$i->invoice_no)}}" target="_blank"><i class="fas fa-print text-warning"></i></a></td>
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
