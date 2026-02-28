@extends('layouts.workshop-app')

@section('content')
@php
    $pageTitle = 'report';
@endphp
 <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Jobcard Report</div>
                        <div class="car-body p-4">
                            <form action="{{ url('workshop/jobcard-report/search') }}" method="GET">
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
                                         <th>Jobcard No</th>
                                    <th>Date</th>
                                    <th>Date In</th>
                                    <th>Date Out</th>
                                    <th>Customer Name</th>
                                    <th>Customer No</th>
                                    <th>Customer Email</th>
                                    <th>Unique Id</th>
                                    <th>Year</th>
                                    <th>Mileage</th>
                                    <th>Brand</th>
                                    <th>Model</th>
                                    <th>Vin No</th>
                                    <th>Date Re-In</th>
                                    <th>Date Re-Out</th>
                                    <th>Status</th>
                                    </tr>
                                     @foreach($jobcard as $j)
                                    <tr>
                                        <td>{{$j->job_card_id}}</td>
                                        <td>{{$j->job_date}}</td>
                                        <td>{{$j->date_in}}</td>
                                        <td>{{$j->date_out}}</td>
                                        <td>{{ucwords($j->customer_name)}}</td>
                                        <td>{{$j->customer_number}}</td>
                                        <td>{{$j->customer_email_id}}</td>
                                        <td>{{$j->id}}</td>
                                        <td>{{$j->year}}</td>
                                        <td>{{$j->mileage}}</td>
                                        <td>{{$j->brand}}</td>
                                        <td>{{$j->model}}</td>
                                        <td>{{$j->vin_no}}</td>
                                        <td>{{$j->date_re_in}}</td>
                                        <td>{{$j->date_re_out}}</td>
                                        <td>{{$j->status}}</td>
                                    </tr>
                                @endforeach
                                </table>
                            </div>
                        </div>
                        {{ $jobcard->links() }}
                    </div>
                    
                </div>
                
            </div>
        </div>
@endsection
