<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Our Brands</title>
    @include('layouts.admin-header')

    <style>
.logogrid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
  grid-auto-rows: 75px;
  grid-gap: 4rem;
  padding-left: 0;
}
.logogrid__item {
  display: flex;
  align-items: center;
  justify-content: center;
}
.logogrid__img {
  -o-object-fit: cover;
     object-fit: cover;
  max-width: 150px;
  max-height: 75px;
  /* filter: grayscale(100%) contrast(25%); */
  transition: filter 0.3s ease;
}
.logogrid__img:hover {
    max-width: 170px;
    max-height: 85px;
    filter: grayscale(0) contrast(100%);
    transition: all 0.5s ease;
    cursor: pointer;
}

body {
  display: flex;
  flex-direction: column;
  justify-items: center;
  min-height: 100vh;
}

.container {
  width: 90%;
  max-width: 1000px;
  margin: auto;
}    
.section-header {
    position: relative;
    width: 100%;
    max-width: 700px;
    margin: 0 auto 45px auto;
    margin-top: 35px;
}

element.style {
}
.section-header p {
    display: inline-block;
    margin-bottom: 10px;
    padding-bottom: 5px;
    position: relative;
    font-size: 16px;
    font-weight: 700;
    letter-spacing: 4px;
    text-transform: uppercase;
    color: #eac240;
}
.section-header p::after {
    position: absolute;
    content: "";
    width: 50%;
    height: 2px;
    left: 25%;
    bottom: 0;
    background: #eac240;
}
</style>    
</head>
<body>
    <div class="container">
        <div class="col-md-12 text-center">
            {{-- <div class="text-center mb-2">
                <img src="{{asset('dist/img/logo.png')}}">
            </div> --}}
            {{-- <h1><b>Welcome To</b></h1> --}}
            <br>
            {{-- C:\xampp\htdocs\morya_car\public\dist\img\Logo2.png --}}
            <img src="{{ asset('upload/Logo2.png')}}" style="width:300px;">
        </div>
        <br>
        <div class="card bg-light">
            <div class="card-header "><div style="float: left;">Car Brands</div> 
                            <div style="float: right;">
                                <a href="{{ route('customer.index') }}" class="text-primary">
                                    <i class="fa fa-arrow-left"></i> Back
                                </a>
                                <a href="{{ url('/admin/car') }}" class="text-gold" style="margin-left:20px;">
                                    <i class="fa fa-user"></i> Car Register
                                </a>
                                
                            </div>
                        </div>
            <div class="section-header text-center">
                <p>Our Brands</p>
            </div>
            <ul class="logogrid">
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Mercedes Benz') }}">
                    <img src="{{ url('upload/brand/cust_mercedes.png')  }}" class="logogrid__img" alt="Mercedes Benz">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/BMW') }}">
                    <img src="{{ url('upload/brand/cust_bmw.png') }}" class="logogrid__img" alt="BMW">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Audi') }}">
                    <img src="{{ url('upload/brand/cust_audi.png') }}" class="logogrid__img" alt="Audi">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Jaguar') }}">
                    <img src="{{ url('upload/brand/cust_jaguar.png') }}" class="logogrid__img" alt="Jaguar">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Porsche') }}">
                    <img src="{{ url('upload/brand/cust_porsche.png')  }}" class="logogrid__img" alt="Porsche">
                </a>
            </li>
            
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Bentley') }}">
                    <img src="{{ url('upload/brand/cust_bently.png') }}" class="logogrid__img" alt="Bentley">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Nissan') }}">
                    <img src="{{ url('upload/brand/cust_nissan.png') }}" class="logogrid__img" alt="Nissan">
                </a>
            </li>
         
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Volvo') }}">
                    <img src="{{ url('upload/brand/cust_volvo.png')  }}" class="logogrid__img" alt="Volvo">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/Land Rover') }}">
                    <img src="{{ url('upload/brand/cust_landrover.png')  }}" class="logogrid__img" alt="Land Rover">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/rolls royce') }}">
                    <img src="{{ url('upload/brand/rolls-royce-logo.png')  }}" class="logogrid__img" alt="rolls royce">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/lexus') }}">
                    <img src="{{ url('upload/brand/lexus-logo.png')  }}" class="logogrid__img" alt="Lexus">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/mini') }}">
                    <img src="{{ url('upload/brand/mini-logo.png')  }}" class="logogrid__img" alt="mini">
                </a>
            </li>
              <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/volkswagen') }}">
                    <img src="{{ url('upload/brand/volkswagen.png')  }}" class="logogrid__img" alt="mini">
                </a>
            </li>
            <li class="logogrid__item">
                <a class="hexLink" href="{{ url('customer/display/aston martin') }}">
                    <img src="{{ url('upload/brand/aston_martin.png')  }}" class="logogrid__img" alt="mini">
                </a>
            </li>
            
            </ul>
        </div>
        <div class="container text-center">
            <br>
                {{-- <img src="{{url('dist/img/car.png')}}" class="img-thumbnail" style="background-color: #454d55 !important; border: 1px solid #454d55 !important;"> --}}
        </div>

        
    </div>
</body>
</html>