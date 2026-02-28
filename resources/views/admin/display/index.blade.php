@extends('layouts.admin-app')
@section('title', 'Car Display')

@section('content')
@php
  $pageTitle = 'display';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    {{-- {{ $image }} --}}
    <?php
    $brandArr=brand_list();//inside helper
    $fuelType=fuel_type(); //inside helper
    $imageMap = array();
    foreach ($image as $key => $value) {
      $imageMap[$value->id][$value->carId] = [
            'carImage'   =>  $value->images,
            'mainImage'   =>  $value->main_image,
      ];
    }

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
        {{-- {{ $cars }} --}}
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Car Display</div>
                        <div class="car-body p-4">
                            {{-- <form action="" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div class="form-row">
                                            <input type="text" name="reg_no" class="form-control form-control-sm"
                                                placeholder="Search Car">
                                        </div>
                                    </div>
                                </div>
                            </form> --}}
                            <form action="{{ route('searchCarDisplay') }}" method="GET">
                                <div class="row">
                                  <?php
                                  $brandSearch ='';
                                  $fuelSearch ='';
                                  if(isset($_GET['brand'])){
                                    $brandSearch = $_GET['brand'];
                                  }
                                  if(isset($_GET['fuelType'])){
                                    $fuelSearch = $_GET['fuelType'];
                                  }

                                  ?>
                                    <div class="col-lg-2">
                                        <label>Brand Name</label>

                                            <select class="form-control form-control-sm col-lg-12" name="brand" id="brand">
                                              <option value="">Select Brand</option>
                                              @foreach($brandArr as $brand)
                                                  <option value="{{ $brand['name'] }}"  @if($brand['name'] == $brandSearch) selected="selected" @endif>{{ $brand['name'] }} </option>
                                              @endforeach
                                          </select><br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Model</label>
                                        <select class="form-control form-control-sm" name="model" id="model">
                                            <option value="">Select Model</option>
                                        </select>
                                        <br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Fuel Type</label>
                                            <select name="fuelType" class="form-control form-control-sm col-lg-12">
                                              <option value="" >Select Fuel Type</option>
                                              @foreach($fuelType as $key => $fuel)
                                                  <option value="{{ $key }}" @if( $key == $fuelSearch) selected="selected" @endif>{{ $fuel }} </option>
                                              @endforeach
                                          </select><br>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Range of Price</label>
                                        <div class="input-group">
                                            <input type="text" name="min_price" class="form-control form-control-sm"
                                                placeholder="Start Price" value="{{ request()->min_price }}">
                                            <input type="text" name="max_price" class="form-control form-control-sm"
                                                placeholder="End of Price" value="{{ request()->max_price }}">
                                        </div>
                                    </div>
                                    <div class="col-lg-1 col-6">
                                        <label class="col-lg-12"></label>
                                        <input type="submit" value="Search" class="btn btn-secondary btn-sm gold m-2">
                                    </div>
                                    <div class="col-lg-1 col-6">
                                        <label class="col-lg-12"></label>
                                        <button type="submit" name="search" value="gridSearch" class="btn btn-secondary btn-sm gold m-2"><i class="fas fa-th-large"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        @foreach ($cars as $c)
                            <div class="card p-2">
                                <div class="row">
                                    <div class="col-md-3">
                                      {{-- {{ $c->id }} --}}

                                      <a href="{{ url('admin/car/'.$c->id.'/show') }}">
                                        <img src="
                                        @foreach($imageMap as $key => $value)
                                            @isset($value[$c->id])
                                                @if($value[$c->id]['mainImage'] == 1)

                                                    {{ asset('upload/car_images').'/'.$value[$c->id]['carImage'] }}
                                                @endif
                                            @endisset
                                        @endforeach
                                        " class="img-thumbnail car-list" style="width:250px; height: 200px;">
                                    </a>
                                    </div>
                                    <div class="col-md-9">
                                        <div class="row">
                                            <div class="col-md-10">
                                                <h4 class="text-gold">{{ $c->brand }} {{ $c->model }} {{ $c->variant }}</h4>
                                            </div>
                                            <div class="col-md-2 text-right">
                                                <div class="badge {{$c->status==1 ? 'badge-success':'badge-danger'}}">{{$c->status==1 ? 'OPEN':'CLOSE'}}</div>
                                            </div>
                                        </div>
                                        <table class="table table-sm">
                                            <tr>
                                                {{-- <th>Reg. Year</th> --}}
                                                <th>KMS</th>
                                                <th>Fuel Type</th>
                                                <th>Location</th>
                                            </tr>



                                            <tr>
                                                {{-- <td>{{ substr($c->regDate, 0, -3) }}</td> --}}
                                                <td>{{ $c->usedKm }}</td>
                                                <td>{{ ucfirst($c->fuelType); }}</td>
                                                {{-- <td><a href="{{ url('admin/car/'.$c->id.'/show') }}" class="pull-right"><i
                                                    class="fas fa-file"></i> Spect Sheet </a></td> --}}
                                                <td>
                                                 <div class="text-success"><b><i class="fas fa-map-marker-alt"></i>
                                                    @foreach($location as $l)
                                                    @if($c->locationId==$l->id) {{$l->location_name}} @endif
                                                    @endforeach
                                                    </b></div>
                                                </td>
                                            </tr>
                                        </table>
                                        <div class="row">
                                            <div class="col-md-10">
                                                <div class="row">
                                                    <div class="col-4 text-left">
                                                        @if(!empty($c->sellingPrice))
                                                        <h5 class="text-gold">{{ 'AED ' .  str_replace( ',', '', number_format($c->sellingPrice)) }}</h5>
                                                        @endif
                                                    </div>
                                                    <div class="col-4 text-right p-0">
                                                        <a href="{{ url('admin/car/'.$c->id.'/specSheet') }}" target="_blank" class="mr-2"><i
                                                            class="fas fa-print"></i> Spec Sheet </a>
                                                    </div>
                                                     <div class="col-4 text-center ">
                                                        <a href="{{ url('admin/car/'.$c->id.'/show') }}" class="mr-0"><i
                                                        class="fas fa-eye"></i> Details </a>

                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                 @if($c->bookFlag == 2)
                                                        <button class="btn btn-success btn-block"><i class="fas fa-check"></i> Sold Car </button>
                                                        @else
                                                <a href="{{ url('admin/car/booking').'/'.$c->id }}" class="btn btn-gold btn-block"><i
                                                        class="fas fa-chevron-circle-right"></i> Book Now</a>
                                                        @endif
                                            </div>


                                        </div>
                                        <div class="row">
                                            <div class="col-md-2">
                                                <a href="#exampleModal" data-book-id="{{$c->id}}" class="btn btn-xs btn-dark" data-toggle="modal" data-target="#exampleModal">Share <i class="fas fa-share-alt"></i></a>

                                            </div>
                                            <!-- <div class="col-lg-2">
                                                <a href="#exampleModal1" data-book-id="{{$c->id}}" class="btn btn-xs btn-dark"  data-toggle="modal" data-target="#exampleModal1">QR <i class="fas fa-share-square"></i></a>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        <div class="card-footer ">
                            {{-- <a href="{{URL::previous()}}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                Back</a> --}}
                        </div>
                    </div>
                    {{ $cars->appends(request()->except('page'))->links() }}



                </div>
            </div>
<!-- Button trigger modal -->


<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fab fa-whatsapp"></i> Share Link on WhatsApp</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="myForm">
      <div class="modal-body">
            <input type="hidden" value="" id="car_id">
            <div class="form-group">
                <label>Enter Mobile No<span class="text-danger">*</span></label>
                <input type="text" name="mobile" id="mobile" class="form-control form-control-sm"  pattern="[0-9]{10}" required>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Send</button>
      </div>
    </form>
    </div>
  </div>
</div>

<!-- <div class="modal fade" id="exampleModal1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fab fa-whatsapp"></i> Share QR code on WhatsApp</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="myForm1">
      <div class="modal-body">
            <input type="hidden" value="" id="car_id1">
            <div class="form-group">
                <label>Enter Mobile No<span class="text-danger">*</span></label>
                <input type="text" name="mobile" id="mobile1" class="form-control form-control-sm"  pattern="[0-9]{10}" required>
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Send</button>
      </div>
    </form>
    </div>
  </div>
</div> -->
@endsection
@section('script')
<script src="{{url('js/model_list.js')}}"></script>
<script>
    $('#exampleModal').on('show.bs.modal', function(e) {
        var car_id = $(e.relatedTarget).data('book-id');
        $(e.currentTarget).find('#car_id').val(car_id);
    });
    $('#myForm').on('submit', function(event) {
        event.preventDefault();
        $('#exampleModal').modal('hide');
        var mobile= $('#mobile').val();
        var car_id=$('#car_id').val();
        var win = window.open(`https://wa.me/91${mobile}?text=https://app.moryacars.in/customer/${car_id}/show`, '_blank');
    });

    /*$('#exampleModal1').on('show.bs.modal', function(e) {
        var car_id = $(e.relatedTarget).data('book-id');
        $(e.currentTarget).find('#car_id1').val(car_id);
    });
    $('#myForm1').on('submit', function(event) {
        event.preventDefault();
        var mobile= $('#mobile1').val();
        var car_id=$('#car_id1').val();
        var url='https://chart.googleapis.com/chart?cht=qr&chl=https://app.moryacars.in/customer/'+car_id+'/show&chs=160x160&chld=L|0';
        alert(url);
        var win = window.open(`https://wa.me/91${mobile}?text=${url}`, '_blank');

    });
*/
</script>
@endsection
