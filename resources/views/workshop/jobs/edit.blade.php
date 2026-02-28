@extends('layouts.workshop-app')
@section('title', 'Edit Jobs')
<!-- Latest compiled and minified CSS -->

@section('content')
@php
$pageTitle = 'Edit Jobs';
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

                        <div class="car-body p-4">
                            <div class="row">
                                <div class="col-md-7 offset-md-2">
                                    <form action="{{route('workshop.jobs.update')}}" method="post" enctype="multipart/form-data">
                                        {{ csrf_field() }}
                                        {{ method_field('POST') }}

                                        <input type="hidden" name="job_no" value="{{$jobcard->job_card_id}}">
                                        <table class="table table-sm table-bordered" id="table">
                                            <thead>
                                                <tr>
                                                    <th>Job Works</th>
                                                    <th>Approved</th>
                                                    <th>Done</th>
                                                    <th><button type="button" name="" class="btn btn-sm btn-gold" id="add_row"><i class="fas fa-plus"></i> Add Row</button></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($jobs as $j)
                                                <tr>
                                                    <td>
                                                        <input type="hidden" name="job_id[]" value="{{$j->id}}">
                                                        <input type="text" name="jobworks[]" class="form-control form-control-sm" required value="{{$j->work}}"></td>
                                                    <td class="text-center">
                                                        <div class="form-check">
                                                          <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" name="approve[]" {{$j->approved==1 ? 'checked':''}}>

                                                      </div>
                                                  </td>
                                                  <td class="text-center">
                                                    <div class="form-check">
                                                      <input class="form-check-input" type="checkbox" value="1" id="flexCheckDefault" name="done[]" {{$j->done==1 ? 'checked':''}}>

                                                  </div>
                                              </td>
                                              <td>
                                                  <a type="button" class="text-danger" id="remove"><i class="fas fa-times-circle"></i></a>
                                              </td>
                                              @endforeach
                                              
                                          </tr>
                                            </tbody>
                                        </table>
                                        <span class="text-danger">
                                           @error('jobworks'){{$message}} @enderror
                                         </span>

                                          <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Image File Upload-----</div>

                                          <div class="row">
                                          @foreach($jobimage as $ji)
                                            <div class="col-md-2">
                                                <img src="{{url('/jobcard/'.$ji->img)}}" width="100">
                                                <input type="hidden" name="img_id[]" value="{{$ji->id}}">
                                            </div>
                                          @endforeach
                                        </div>
                                          <label>Select Images (To Change your all images)</label>      
                                          <input type="file" name="img[]" class="form-control form-control-sm" multiple>
                                          <span class="text-danger">
                                           @error('img'){{$message}} @enderror
                                         </span>


                                            <div class="row">
                                                <div class="col-md-4 offset-4 mt-4 text-center">
                                                    <button type="submit" class="btn btn-gold">Update </button>
                                                </div>
                                            </div>

                                    </form>
                                </div>
                            </div>

                        </div>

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