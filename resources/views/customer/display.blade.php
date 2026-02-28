<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Car display</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/css/swiper.min.css'>
      <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="{{url('plugins/fontawesome-free/css/all.min.css')}}">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="{{url('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
  <link rel="stylesheet" href="{{url('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css')}}">
  <link rel="stylesheet" href="https://adminlte.io/themes/v3/plugins/ekko-lightbox/ekko-lightbox.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/css/bootstrap-select.min.css">
 
  <!-- Theme style -->
  <link rel="stylesheet" href="{{url('dist/css/adminlte.min.css')}}">
  <link href="{{ asset('css/style.css') }}" rel="stylesheet">
  <link href="{{ asset('css/singleStyle.css') }}" rel="stylesheet">
  <style>

    .img-size{
        width: 100%;
        height: auto;
        
    }

    .carousel-control-prev-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23009be1' viewBox='0 0 8 8'%3E%3Cpath d='M5.25 0l-4 4 4 4 1.5-1.5-2.5-2.5 2.5-2.5-1.5-1.5z'/%3E%3C/svg%3E");
        width: 30px;
        height: 48px;
    }

    .carousel-control-next-icon {
        background-image: url("data:image/svg+xml;charset=utf8,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23009be1' viewBox='0 0 8 8'%3E%3Cpath d='M2.75 0l-1.5 1.5 2.5 2.5-2.5 2.5 1.5 1.5 4-4-4-4z'/%3E%3C/svg%3E");
        width: 30px;
        height: 48px;
    }
    .modal-dialog-full-width {
        width: 100% !important;
        height: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        max-width:none !important;

    }

    .modal-content-full-width  {
        height: auto !important;
        min-height: 100% !important;
        border-radius: 0 !important;
        background-color: #ececec !important 
    }

    .modal-header-full-width  {
        border-bottom: 1px solid #9ea2a2 !important;
    }

    .modal-footer-full-width  {
        border-top: 1px solid #9ea2a2 !important;
    }
  
    @media only screen and (max-width:1100px){
        .carousel-inner1  img{
            margin-left: 0px;
        }
    }
    @media only screen and (max-width:1000px){
        .carousel-inner1  img{
            margin-left: 10px;
        }
    }
    @media only screen and (max-width:900px){
        .carousel-inner1  img{
            margin-left: 10px;
        }
    }
    @media only screen and (max-width:800px){
        .carousel-inner1  img{
            margin-left: 10px;
        }
    }
    /* @media only screen and (max-width:600px){
        .carousel-inner1  img{
            margin-left: 200px;
        } */
    }
</style>
</head>
<body class="hold-transition dark-mode sidebar-mini layout-fixed layout-navbar-fixed layout-footer-fixed">
    
    <?php
    $url = URL::current();
    $arr = explode("/", $url);
    $brandString = end($arr);

     $brandArr=brand_list(); //inside helper 
   $fuelType=fuel_type(); //inside helper 
    $imageMap = array();
    foreach ($image as $key => $value) {
      $imageMap[$value->id][$value->carId] = [
            'carImage'   =>  $value->images,
            'mainImage'   =>  $value->main_image,
      ];
    }
    $locationIdMap = [];
    foreach ($location as $id => $l) {
        $locationIdMap[$id] = $l->location_name;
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
                        <div class="row">
                            <div class="col-md-12 text-center text-gold">
                                {{-- <h1><b>Welcome To</b></h1> --}}<br/>
                                {{-- C:\xampp\htdocs\morya_car\public\dist\img\Logo2.png --}}
                                <img src="{{ asset('upload/Logo2.png')}}" style="width:300px;">
                            </div>
                        </div>
                        <br>
                        <div class="card-header bg-gold"><div style="float: left;">Car Display</div> 
                            <div style="float: right;">
                                <a href="{{ route('customer.brand') }}" class="text-primary">
                                    <i class="fa fa-arrow-left"></i>Back
                                </a>
                            </div>
                        </div>
                        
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
                            <form action="{{ route('customer.displaySearch') }}" method="GET">
                                <div class="row">
                                    <?php
                                    $brandSearch = '';
                                    $fuelSearch = '';
                                    if (isset($_GET['brand'])) {
                                        $brandSearch = $_GET['brand'];
                                    }
                                    if (isset($_GET['fuelType'])) {
                                        $fuelSearch = $_GET['fuelType'];
                                    }
                                    
                                    ?>
                                    <div class="col-lg-2">
                                        <label>Brand Name</label>
                                        {{-- <input type="text" name="brand" class="form-control form-control-sm"
                                            placeholder="Car's Name"> --}}
                                        <select class="form-control form-control-sm col-lg-12" name="brand" id="brand">
                                            <option value="">Select Brand</option>
                                            @foreach ($brandArr as $brand)
                                                <option value="{{ $brand }}"
                                                    @if ($brand == $brandSearch || $brand == $brandString) selected="selected" @endif>
                                                    {{ $brand }} </option>
                                            @endforeach
                                        </select><br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Model</label>
                                         <select class="form-control form-control-sm" name="model" id="model">
                                            <option value="">Select Model</option>
                                        </select><br>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Fuel Type</label>
                                        {{-- <input type="text" name="address" class="form-control form-control-sm"
                                            placeholder="Fuel Type"> --}}
                                        <select name="fuelType" class="form-control form-control-sm col-lg-12">
                                            <option value="">Select Fuel Type</option>
                                            @foreach ($fuelType as $key => $fuel)
                                                <option value="{{ $key }}"
                                                    @if ($key == $fuelSearch) selected="selected" @endif>
                                                    {{ $fuel }} </option>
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
                                            <input type="text" hidden name="search" value="@isset($_GET['search']){{ $_GET['search'] }}@endisset">
                                        </div>
                                    </div>
                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        <input type="submit" value="Search" class="btn btn-secondary btn-sm gold">
                                    </div>
                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        {{-- <button type="submit" name="search" value="listSearch"
                                            class="btn btn-secondary btn-sm gold"><i
                                                class="fas fa-bars"></i></i></button> --}}
                                    </div>
                                </div>
                            </form>
                        </div>
                      
                        @forelse ($cars as $c)
                        <div class="card p-2">
                            <div class="row">
                                <div class="col-md-3">
                                  {{-- {{ $c->id }} --}}
                                  <a id="modalActivate" data-id="{{ $c->id }}" type="button" class="" data-toggle="modal" data-target="#exampleModalPreview1">
                                    <img src=" 
                                    @foreach($imageMap as $key => $value)
                                        @isset($value[$c->id])
                                            @if($value[$c->id]['mainImage'] == 1)
                                                {{ asset('upload/car_images').'/'.$value[$c->id]['carImage'] }}
                                            @endif
                                        @endisset
                                    @endforeach   
                                    " class="img-thumbnail car-list" style="width: 250px !important; height: 200px !important;">
                                  </a>
                                </div>
                                <div class="col-md-8">
                                    <h4 class="text-gold">{{ $c->brand }} {{ $c->model }} {{ $c->variant }}</h4>
                                    <table class="table table-sm">
                                        <tr class="row">
                                            <th class="col">Model</th>
                                            <th class="col">Variant</th>
                                            {{-- <th class="col">Reg. Year</th> --}}
                                            <th class="col">KMS</th>
                                            <th class="col">Fuel Type</th>
                                            <th class="col">No of Owner</th>
                                        </tr>
                                        <tr class="row">
                                            <td class="col">{{ $c->model }}</td>
                                            <td class="col">{{ $c->variant }}</td>
                                            {{-- <td class="col">{{ substr($c->regDate, 0, -3) }}</td> --}}
                                            <td class="col">{{ $c->usedKm }}</td>
                                            <td class="col">{{ ucfirst($c->fuelType) }}</td>
                                            <td class="col">{{$c->noOfOwner}}</td>
                                            {{-- <td><a href="{{ url('admin/car/'.$c->id.'/show') }}" class="pull-right"><i
                                                class="fas fa-file"></i> Spect Sheet </a></td> --}}
                                        </tr>
                                    </table>
                                    <div class="row">
                                        <div class="col-4 text-left">
                                            <h5 class="text-gold">{{ 'AED ' . str_replace( ',', '', number_format($c->sellingPrice)) }}</h5>
                                        </div>
                                        <div class="col-6">
                                            <!-- <a href="{{ url('admin/carDocument/'.$c->id.'') }}" target="_blank" class="mr-2 btn btn-sm btn-gold"><i
                                                class="fas fa-print"></i> Documents </a> -->
                                                {{-- <h4 class="text-gold">{{substr_replace($c->regNo,' XX ',4,5)}} </h4> --}}
                                                <h4>Car Id : {{ $c->id }}</h4>
                                        </div>
                                        {{--
                                        <div class="col-3 text-right ">
                                             <a href="{{ url('customer/'.$c->id.'/show') }}" class="mr-2 btn btn-sm btn-gold"><i
                                                    class="fas fa-eye"></i> Details </a> 
                                                   
                                        </div>
                                        --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                             
                             <div class="row">
                                <div class="col-md-6 offset-md-3">
                             <div class="alert alert-light alert-dismissible fade show" role="alert">
                                 <strong>Visit us soon for this brand.</strong>
                                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                  </button>
                            </div>
                        </div>
                    </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- model -->
<div class="modal fade" id="exampleModalPreview" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
    
      <div class="modal-body">
        <div id='carouselExampleIndicators' class='carousel slide ' data-ride='carousel'>
                    <div class='carousel-inner carousel-inner1 ' id="setImage" >
                           </div>
                    {{-- http://app.moryacars.in/upload/car_images/ --}}
                    <a class='carousel-control-prev' href='#carouselExampleIndicators' role='button'
                        data-slide='prev'>
                        <span class='carousel-control-prev-icon' aria-hidden='true'></span>
                        <span class='sr-only'>Previous</span>
                    </a>
                    <a class='carousel-control-next' href='#carouselExampleIndicators' role='button'
                        data-slide='next'>
                        <span class='carousel-control-next-icon' aria-hidden='true'></span>
                        <span class='sr-only'>Next</span>
                    </a>
                </div>
      </div>
      <div class="modal-footer">
        
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    
    </div>
  </div>
</div>

  
    

</div>
{{-- @endsection --}}
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js'></script>
<script src="{{url('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<script src="{{url('plugins/datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{url('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js')}}"></script>
<script src="{{url('plugins/datatables-responsive/js/dataTables.responsive.min.js')}}"></script>
<script src="{{url('plugins/datatables-buttons/js/dataTables.buttons.min.js')}}"></script>
<script src="https://adminlte.io/themes/v3/plugins/ekko-lightbox/ekko-lightbox.min.js"></script>
<!-- Latest compiled and minified JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/js/bootstrap-select.min.js"></script>

<!-- (Optional) Latest compiled and minified JavaScript translation files -->
{{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.13.18/dist/js/i18n/defaults.min.js"></script> --}}
</body>
</html>
{{-- <script src='https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/js/swiper.jquery.min.js'></script>
--}}
<script>
    "use strict";
    $(document).ready(function() {
        $('body').on('click', '#modalActivate', function(event) {
        event.preventDefault();
        var id = $(this).data('id');
        console.log(id)
        $.get(id + '/getmultimg', function(data) {

        // console.log(data);

        $.each(data, function(i, item) {
            $.each(item, function(j, image) {
                var imgHtml = '';
                // console.log(image.main_image);
                imgHtml ="<div class='carousel-item"+(image.main_image == 1 ? ' active':'') +"'>"+"<img class='img-size' class='img-fluid'   src='http://app.moryacars.in/upload/car_images/"+image.images+"' alt='as'/>"+"</div>";
                // console.log(imgHtml);
                $("#setImage").append(imgHtml);
            });
        });
        $('#exampleModalPreview').modal('show');
    })
    });
    });
    
     $('#exampleModalPreview').on('hidden.bs.modal', function (e) {
        // Reload the page
        location.reload();
    });
</script>

<script src="{{url('js/model_list.js')}}"></script>

</body>
</html> 