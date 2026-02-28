@extends('layouts.workshop-app')

@section('content')
@php
    $pageTitle = 'report';
@endphp
 <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Invoice Report</div>
                        <div class="car-body p-4">
                            <form action="{{ url('workshop/invoice-report/search') }}" method="GET">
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
                            <div class="table-responsive">
                                <table class="table" border="1">
                                    <tr>
                                    <th>Invoice No</th>
                                    <th>Date</th>
                                    <th>Technician Name</th>
                                    <th>Sub Total</th>
                                    <th>GST Amount</th>
                                    <th>Discount</th>
                                    <th>Total</th>
                                    <th>GST Percent</th>
                                    <th>GST No</th>
                                    <th>PAN Adhar No</th>
                                    <th>Remark</th>
                                    
                                     @foreach($invoice as $i)
                                    <tr>
                                        <td>{{$i->invoice_no}}</td>
                                        <td>{{$i->date}}</td>
                                        <td>{{$i->technician_name}}</td>
                                        <td>{{$i->sub_total}}</td>
                                        <td>{{$i->gst_amount}}</td>
                                        <td>{{$i->discount}}</td>
                                        <td>{{$i->total}}</td>
                                        <td>{{$i->gst_percent}}</td>
                                        <td>{{$i->gst_no}}</td>
                                        <td>{{$i->pan_adhar_no}}</td>
                                        <td>{{$i->remark}}</td>
                                        
                                    </tr>
                                @endforeach
                                </table>
                            </div>
                        </div>
                        {{ $invoice->links() }}
                    </div>
                    
                </div>
                
            </div>
        </div>
@endsection
