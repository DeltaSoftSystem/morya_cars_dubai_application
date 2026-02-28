@extends('layouts.workshop-app')
@section('title', 'Jobs')
<!-- Latest compiled and minified CSS -->

@section('content')
@php
$pageTitle = 'Jobs';
@endphp
<!-- Content Header (Page header) -->
<section class="content-header">
    <!-- /.container-fluid -->
</section>
<!-- /.content-header -->
<div class="container-fluid col-12 col-sm-12">
    <div class="container">
        {{-- @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif --}}
        <div class="flash-message">
            @foreach (['danger', 'warning', 'success', 'info'] as $msg)
            @if (Session::has('alert-' . $msg))
            <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                @endif
                @endforeach
            </div>
        </div>
        <?php
        $locationIdMap = [];
        $today = date('Y-m-d');
        ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Jobs Details</div>
                        
                        <table class="table">
                            <tr>
                                <td><p class="text-white">Job Card No: {{$jobcard->job_card_id}}</p></td>
                                <td><p class="text-white">Car Reg. No: {{$jobcard->reg_no}}</p></td>
                                <td><p class="text-white">Make: {{$jobcard->brand}}</p></td>
                                <td><p class="text-white">Model: {{$jobcard->model}}</p></td>
                                <td><p class="text-white">Customer: {{$jobcard->customer_name}}</p></td>
                            </tr>
                        </table>
                          <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Job Details -----</div>

                        @if(sizeof($jobs))
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <table class="table table-sm table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Work</th>
                                            <th>Approved</th>
                                            <th>Done</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($jobs as $j)
                                        <tr>
                                            <td>{{strtoupper($j->work)}}</td>
                                            <td>{{$j->approved==1 ? 'Yes':'No'}}</td>
                                            <td>{{$j->done==1 ? 'Yes':'No'}}</td>
                                        </tr>
                                    @endforeach
                                  
                                    </tbody>
                                </table>

                                  @foreach($jobimage as $ji)
                                       <img src="{{url('/jobcard/'.$ji->img)}}" width="100">
                                    @endforeach

                            </div>
                        </div>
                        @else
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <p>No jobs found, please add jobs to click on below button</p>
                                
                                <a href="{{ route('workshop.jobs', $jobcard->id) }}" class="btn btn-gold">Add Job</a>
                            </div>
                        </div>
                        @endif


                        <div class="card-footer mt-4">
                            <a href="{{ url('workshop/manage-job-card') }}" class="text-primary"><i
                                class="fa fa-arrow-left"></i>
                            Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>

@endsection
@section('script')
<script type="text/javascript">
    $(document).on('click','#add_row',function(){
        $("#table").last().append(`<tr>
            <td><input type="text" name="jobworks[]" class="form-control form-control-sm" required></td>
            <td class="text-center">
            <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" name="approve[]">
            </div>
            </td>
            <td class="text-center">
            <div class="form-check">
            <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" name="done[]">
            </div>
            </td>
            <td>
            <a type="button" class="text-danger" id="remove"><i class="fas fa-times-circle"></i></a>
            </td>
            </tr>`);
    });

    $("#table").on('click','#remove', function(event) {
        $(this).parent().parent().remove();
    });
</script>
@endsection