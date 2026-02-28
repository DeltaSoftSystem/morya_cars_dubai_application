@extends('layouts.workshop-app')
@section('title', 'Invoice')

@section('content')
    @php
        $pageTitle = 'Invoice';
    @endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6 offset-md-2">
                    <div class="row">
                        <div class="col-md-6">
                            <h1>Invoice Details</h1>
                        </div>
                        <div class="col-md-6 text-right">
                            <a href="{{ route('workshop.invoice.print', $invoice->invoice_no) }}" target="_blank"
                                class="btn btn-gold"><i class="fas fa-print"></i> Print</a>
                        </div>
                    </div>
                </div>

            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->

    <div class="container-fluid">
        <div class="flash-message">
            @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                @if (Session::has('alert-' . $msg))
                    <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                            class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                @endif
            @endforeach
        </div>


        <div class="row">
            <div class="col-6 offset-md-2">
                <div class="card">
                    <div class="card-body">

                        <table class="table table-sm table-bordered table-hover dtr-inline" id="mytable">
                            <tbody>
                                <tr>
                                    <td>Invoice No </td>
                                    <td>{{ $invoice->invoice_no }}</td>
                                </tr>
                                <tr>
                                    <td>Date </td>
                                    <td>{{ $invoice->date }}</td>
                                </tr>
                                <tr>
                                    <td>Customer Name </td>
                                    <td>{{ $jobcard->customer_name }}</td>
                                </tr>
                                <tr>
                                    <td>Technician Name</td>
                                    <td>{{ $invoice->technician_name }}</td>
                                </tr>
                                {{-- <tr>
                     <td>Vehicle Reg. No </td><td>{{strtoupper($jobcard->reg_no)}}</td>
                  </tr> --}}
                                @if ($invoice->gst_amount)
                                    <tr>
                                        <td>GST No </td>
                                        <td>{{ $invoice->gst_no }}</td>
                                    </tr>
                                    <tr>
                                        <td>PAN / Adhar No </td>
                                        <td>{{ $invoice->pan_adhar_no }}</td>
                                    </tr>
                                    <tr>
                                        <td>GST {{ $invoice->gst_percent }} </td>
                                        <td>{{ $invoice->gst_amount }}</td>
                                    </tr>
                                @endif
                                <tr>
                                    <td>Sub Total </td>
                                    <td>{{ $invoice->sub_total }}</td>
                                </tr>


                                <tr>
                                    <td>Discount </td>
                                    <td>{{ $invoice->discount }}</td>
                                </tr>
                                <tr>
                                    <th>Total </th>
                                    <th>{{ $invoice->total }}</th>
                                </tr>
                            </tbody>

                        </table>

                        <div class="text-gold text-center" style="font-size:12px;">--- Part Details ---</div>
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Part No</th>
                                    <th>Part Description</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Amount</th>
                                    <th>Labour Charge</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $i)
                                    <tr>
                                        <td>{{ $i->part_no }}</td>
                                        <td>{{ $i->part_description }}</td>
                                        <td>{{ $i->qty }}</td>
                                        <td>{{ $i->unit_price }}</td>
                                        <td>{{ $i->amount }}</td>
                                        <td>{{ $i->labour_charges }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4 pt-0">
                        Remark:{{ $invoice->remark }}
                    </div>

                    <!-- /.card-body -->
                    <div class="card-footer mt-4">
                        <a href="{{ url('workshop/invoice') }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                            Back</a>
                    </div>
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
