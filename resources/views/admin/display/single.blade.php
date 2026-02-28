@extends('layouts.admin-app')
@section('title', 'Car Display')

@section('content')
    @php
    $pageTitle = 'display';
    $pageTitle = 'single';
    $imageMap = [];
    foreach ($image as $key => $value) {
        $imageMap[$key] = $value;
    }
    @endphp

    <!-- Content Header (Page header) -->
    {{-- <section class="content-header">
        <!-- /.container-fluid -->
    </section> --}}
    <!-- /.content-header -->
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/css/swiper.min.css'>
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
                        <div class="card-header bg-gold">Car Display Single</div>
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
                                        <button type="submit" name="search" value="listSearch"
                                            class="btn btn-secondary btn-sm gold"><i
                                                class="fas fa-bars"></i></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="container1">
                            <div class="swiper-container">
                                <!-- Additional required wrapper-->
                                <div class="swiper-wrapper">
                                    <!-- Slides-->
                                    @foreach ($cars as $c)
                                        <div class="swiper-slide">
                                            <div class="card1">
                                                <div class="card__body">
                                                    <h1 class="card-title1">&nbsp;</h1>
                                                    <div class="card-meta">
                                                        <div class="card-meta__quantity">&nbsp; {{ $c->brand  }}-{{ $c->model }}-{{ $c->variant }}</div>
                                                        <div class="card-meta__quantity1">&nbsp; @isset($locationIdMap[$c->locationId]) <i class="fas fa-map-marker-alt text-gold"></i> {{ $locationIdMap[$c->locationId]  }} @endisset </div>
                                                    </div>
                                                    <div class="card-tags">
                                                        <a href="{{ url('admin/car/'.$c->id.'/specSheet') }}" target="_blank" class="btn btn-gold"> <i class="fas fa-print"></i>Spec Sheet</a>
                                                        <a href="{{ url('admin/car/'.$c->id.'/show') }}" class="btn btn-info"><i class="fas fa-eye"></i> Details </a>
                                                        @if($c->bookFlag == 2)
                                                        <span class="btn btn-success"><i class="fas fa-check"></i> Sold Car </span>
                                                        @else
                                                <a href="{{ url('admin/car/booking').'/'.$c->id }}" class="btn btn-gold"><i
                                                        class="fas fa-chevron-circle-right"></i> Book Now</a>
                                                        @endif
                                                      </div>
                                                </div>
                                                <img src="@foreach($imageMap as $key => $value)
                                                @isset($value[$c->id])
                                                    @if($value[$c->id]['mainImage'] == 1)
                                                        {{ asset('upload/car_images').'/'.$value[$c->id]['carImage'] }}
                                                    @endif
                                                @endisset
                                            @endforeach" alt=""
                                                    class="card__image">
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<script src='https://ajax.googleapis.com/ajax/libs/jquery/3.1.0/jquery.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/Swiper/3.3.1/js/swiper.jquery.min.js'></script>
<script>
    "use strict";
    $(document).ready(function() {
        new Swiper(".swiper-container", {
            initialSlide: 1,
            spaceBetween: 100,
            speed: 600,
            loop: !1,
            effect: "coverflow",
            coverflow: {
                rotate: 0,
                stretch: 500,
                depth: 300,
                modifier: 1,
                slideShadows: !1
            },
            slidesPerView: 1,
            slideToClickedSlide: !0,
            pagination: ".swiper-pagination",
            nextButton: ".swiper-button-next",
            prevButton: ".swiper-button-prev",
            breakpoints: {
                320: {
                    slidesPerView: 1,
                    spaceBetween: 0
                }
            }
        })
    });
</script>
@section('script')
<script src="{{url('js/model_list.js')}}"></script>
@endsection
</body>

</html>
