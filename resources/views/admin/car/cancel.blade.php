@extends('layouts.admin-app')
@section('content')
@php($pageTitle = 'Cancel Booking')

 <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Cancel Booking</h1>
                </div>
                <div class="col-sm-6">
                   
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
   
<div class="row">
    <div class="col-md-8 offset-md-2">
        @if ($errors->any())
          <div class="alert alert-danger">
              <ul>
                  @foreach ($errors->all() as $error)
                      <li>{{ $error }}</li>
                  @endforeach
              </ul>
          </div>
      @endif
        <div class="card">
            <div class="card-header">Cancel Booking</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <img src="{{ asset('upload/car_images').'/'.$carImage->images}}" class="img-thumbnail">
                    </div>
                    <div class="col-md-6">
                        <h3>{{$cars->brand}} {{$cars->model}} {{$cars->brand}}</h3>
                        <table class="table table-sm">
                            <tr>
                                <td>Reg No: {{$cars->regNo}}</td>
                            </tr>
                            <tr>
                                <td>Color: {{$cars->color}}</td>
                            </tr>
                            <tr>
                                <td>Vin No: {{$cars->vinNo}}</td>
                            </tr>
                            <tr>
                                <td>Status: <span class="badge {{$cars->status==1 ? 'bg-primary':''}}">{{$cars->status==1 ? 'Booked': ''}}</span></td>
                            </tr>
                        </table>
                        <form action="{{route('car.booking_cancel_confirm')}}" method="post"> 
                            @csrf
                            @method('POST')
                            <input type="hidden" name="id" value="{{$cars->id}}">
                            <div class="form-group">
                                <label>Cancellation Reason <span>*</span></label>
                                <textarea class="form-control form-control-sm" name="reason"></textarea>

                            </div>
                            <div class="">
                                <input type="submit" name="" value="Cancel Booking" class="btn btn-gold" onclick="return confirm('Are you sure you want to cancel this booking?');">
                            </div>
                        </form>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>

@endsection