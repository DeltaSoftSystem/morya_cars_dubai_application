@include('layouts.admin-header')

<style>
.wrap {
  height: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.button {
  min-width: 250px;
  min-height: 50px;
  font-family: 'Nunito', sans-serif;
  font-size: 22px;
  text-transform: uppercase;
  letter-spacing: 1.3px;
  font-weight: 700;
  color: #313133;
  background: #f0d25a;
background: linear-gradient(90deg, rgb(238, 230, 119) 0%, rgb(233, 188, 41) 100%);
  border: none;
  border-radius: 1000px;
  box-shadow: 12px 12px 24px rgba(210, 236, 57, 0.64);
  transition: all 0.3s ease-in-out 0s;
  cursor: pointer;
  outline: none;
  position: relative;
  padding: 10px;
  margin-top:30px;
  margin-bottom: 30px;
  }

  a::before {
content: '';
  border-radius: 1000px;
  min-width: calc(250px + 12px);
  min-height: calc(50px + 12px);
  /* border: 6px solid #d78d1b; */
  box-shadow: 0 0 60px rgba(229, 233, 9, 0.473);
  position: absolute;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  opacity: 0;
  transition: all .3s ease-in-out 0s;
}

.button:hover, .button:focus {
  color: #313133;
  transform: translateY(-6px);
}

a:hover::before, button:focus::before {
  opacity: 1;
}

a::after {
  content: '';
  width: 30px; height: 30px;
  border-radius: 100%;
  border: 6px solid #f0d25a;
  position: absolute;
  z-index: -1;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  animation: ring 1.5s infinite;
}

a:hover::after, button:focus::after {
  animation: none;
  display: none;
}

@keyframes ring {
  0% {
    width: 30px;
    height: 30px;
    opacity: 1;
  }
  100% {
    width: 300px;
    height: 300px;
    opacity: 0;
  }
}
</style>
<div class="container mt-4 pt-4">
    <div class="row justify-content-center">
         
        <div class="col-md-6 text-center">
            
            
            <img src="{{ asset('upload/Logo2.png')}}" style="width:300px;">
  
            <div class="m-4">
              
            <div class="wrap p-4">
                <a href='{{ route('customer.brand') }}' class="button">Continue</a>
              </div>
        </div>
    </div>
</div>

<div class="container text-center">
    <img src="{{url('dist/img/car.png')}}" class="img-thumbnail" style="background-color: #454d55 !important; border: 1px solid #454d55 !important; width:400px">
</div>


<!-- Main Footer -->
{{-- <footer class="main-footer ml-0">
    <strong>Copyright &copy; 2022 <a href="https://adminlte.io">MORYA CARS</a>.</strong>
    All rights reserved. Developed by <a href="https://deltasoftsys.in">DELTASOFT</a>
    <div class="float-right d-none d-sm-inline-block">
      <b>Version</b> 1.0
    </div>
</footer> --}}
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="{{url('plugins/jquery/jquery.min.js')}}"></script>
<!-- Bootstrap -->
<script src="{{url('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
<!-- overlayScrollbars -->
<script src="{{url('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<!-- AdminLTE App -->
<script src="{{url('dist/js/adminlte.js')}}"></script>

<!-- PAGE PLUGINS -->
<!-- jQuery Mapael -->
<script src="{{url('plugins/jquery-mousewheel/jquery.mousewheel.js')}}"></script>
<script src="{{url('plugins/raphael/raphael.min.js')}}"></script>
<script src="{{url('plugins/jquery-mapael/jquery.mapael.min.js')}}"></script>
<script src="{{url('plugins/jquery-mapael/maps/usa_states.min.js')}}"></script>
<!-- ChartJS -->
<script src="{{url('plugins/chart.js/Chart.min.js')}}"></script>

<!-- AdminLTE for demo purposes -->
<script src="{{url('dist/js/demo.js')}}"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="{{url('dist/js/pages/dashboard2.js')}}"></script>
</body>
</html>