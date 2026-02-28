<nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
       <!--  <li class="nav-item d-none d-sm-inline-block">
            <a href="index3.html" class="nav-link">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="#" class="nav-link">Contact</a>
        </li> -->

    </ul>
    <form action="{{url('admin/search_all')}}" method="get">
        @csrf

        <div class="input-group">
          <input type="text" name="search" class="form-control" placeholder="Search Car">
          <button type="submit" name="" class="btn btn-gold col-md-2"><i class="fas fa-search"></i></button>
        </div>
    </form>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
         @guest
            @if (Route::has('login'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('login') }}">{{ __('Login') }}</a>
                </li>
            @endif

            @if (Route::has('register'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('register') }}">{{ __('Register') }}</a>
                </li>
            @endif
        @else
            <li class="nav-item dropdown">
                {{-- <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                    {{ Auth::user()->name }}
                </a>

                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                    <a class="dropdown-item" href="{{ route('user.logout') }}"
                    onclick="event.preventDefault();
                                     document.getElementById('logout-form').submit();">
                        {{ __('Logout') }}
                    </a>

                    <form id="logout-form" action="{{ route('user.logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div> --}}
                <a class="nav-link" data-toggle="dropdown" href="#">
                  <h5>{{ Auth::user()->name }} <i class="right fas fa-angle-down"></i></h5>

                  <!--                            <i class="far fa-bell"></i>-->
                  <!--                            <span class="badge badge-warning navbar-badge">15</span>-->
              </a>

              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                  <!--                            <span class="dropdown-item dropdown-header">15 Notifications</span>-->

                  {{-- <div class="dropdown-divider"></div>
                  <a href="{{ url('/') }}/reset-password" class="dropdown-item">
                      <i class="fa fa-lock  mr-2"></i>Reset Password
                      <!--                                <span class="float-right text-muted text-sm">3 mins</span>-->
                  </a>

                  <div class="dropdown-divider"></div>
                  <a href="{{ url('/') }}/my-profile" class="dropdown-item">
                      <i class="fas fa-users mr-2"></i> My Profile

                  </a>
                  <div class="dropdown-divider"></div>
                  <a href="{{ url('/') }}/setting" class="dropdown-item">
                      <i class="fa fa-wrench mr-2"></i> Setting

                  </a> --}}
                  <div class="dropdown-divider"></div>

                  <a class="dropdown-item" href="{{ route('user.logout') }}"
                  onclick="event.preventDefault();
                                   document.getElementById('logout-form').submit();">
                     <i class="fas fa-share-square mr-2"></i> {{ __('Logout') }}
                  </a>

                  <form id="logout-form" action="{{ route('user.logout') }}" method="POST" class="d-none">
                      @csrf
                  </form>
            </li>
        @endguest

    </ul>
</nav>
<!-- /.navbar -->
<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-gold elevation-4">
    <!-- Brand Logo -->
    <a href="{{ URL::to('/admin/dashboard') }}" class="brand-link">
        <img src="{{ asset('dist/img/logo1.png') }}" alt="Morya CarLogo" class="" style="opacity: .8;">

    </a>
    <br>
    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <!-- SidebarSearch Form -->

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
           with font-awesome or any other icon font library -->
                <li class="nav-item menu-open">
                    <a href="{{ url('admin/dashboard') }}" class="nav-link @if ($pageTitle == 'dashboard') {{'bg-gold'}} @endif">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>

                </li>
                    <li class="nav-item @if ($pageTitle == 'branch' || $pageTitle == 'location' || $pageTitle == 'agent' || $pageTitle == 'seller' || $pageTitle == 'staff') {{ 'menu-is-opening menu-open' }} @endif">
                        <a href="#" class="nav-link @if ($pageTitle == 'branch' || $pageTitle == 'location' || $pageTitle == 'agent' || $pageTitle == 'seller' || $pageTitle == 'staff') {{ 'bg-gold' }} @endif">
                            <i class="nav-icon fas fa-users"></i>
                            <p>
                                Master
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">

                            <li class="nav-item">
                                <a href="{{ url('admin/branch') }}" class="nav-link @if ($pageTitle == 'branch') {{'active'}} @endif">
                                    <i class="fas fa-code-branch nav-icon"></i>
                                    <p>Branch</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ url('admin/location/') }}" class="nav-link @if ($pageTitle == 'location') {{'active'}} @endif">
                                    <i class="fas fa-map-marker-alt nav-icon"></i>
                                    <p>Location</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ url('admin/cars/brands/') }}" class="nav-link @if ($pageTitle == 'carBrands') {{'active'}} @endif">
                                    <i class="fas fa-car-alt nav-icon"></i>
                                    <p>Car Brands</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/agent/') }}" class="nav-link @if ($pageTitle == 'agent') {{'active'}} @endif">
                                    <i class="far fa-user nav-icon"></i>
                                    <p>Agent</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ url('admin/seller/') }}" class="nav-link @if ($pageTitle == 'seller') {{'active'}} @endif">
                                    <i class="far fa-user nav-icon"></i>
                                    <p>Seller</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ url('admin/staff/') }}" class="nav-link @if ($pageTitle == 'staff') {{'active'}} @endif">
                                    <i class="far fa-user nav-icon"></i>
                                    <p>Sales Staff</p>
                                </a>
                            </li>

                        </ul>
                    </li>
                <li class="nav-item @if ($pageTitle == 'car' || $pageTitle == 'price' || $pageTitle == 'carImage' || $pageTitle == 'qrcode') {{ 'menu-is-opening menu-open' }} @endif">
                    <a href="#" class="nav-link @if ($pageTitle == 'car' || $pageTitle == 'price' || $pageTitle == 'carImage' || $pageTitle == 'qrcode') {{ 'bg-gold' }} @endif">
                        <i class="nav-icon fas fa-car"></i>
                        <p>
                            Car Registration
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/car/') }}" class="nav-link @if ($pageTitle == 'car') {{'active'}} @endif">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Car Register</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/price/') }}" class="nav-link @if ($pageTitle == 'price') {{'active'}} @endif">
                                <i class="fas fa-tag nav-icon"></i>
                                <p>Car Pricing</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/qrcode/') }}" class="nav-link @if ($pageTitle == 'qrcode') {{'active'}} @endif">
                                <i class="fas fa-qrcode nav-icon"></i>
                                <p>Qr-Code Generate</p>
                            </a>
                        </li>
                        {{-- <li class="nav-item">
    <a href="{{url('car/image')}}" class="nav-link">
      <i class="far fa-circle nav-icon"></i>
      <p>Image Upload</p>
  </a>
</li>
<li class="nav-item">
    <a href="{{url('car/document/upload')}}" class="nav-link">
      <i class="far fa-circle nav-icon"></i>
      <p>Documents Upload</p>
  </a>
</li> --}}

                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/car/shift') }}" class="nav-link  @if ($pageTitle == 'shift') {{'bg-gold'}} @endif">
                        <i class="fas fa-car-side nav-icon"></i>
                        <p>Car Shift</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/car/display') }}" class="nav-link  @if ($pageTitle == 'display' || $pageTitle == 'booking' || $pageTitle == 'single') {{'bg-gold'}} @endif">
                        <i class="fas fa-car-alt nav-icon"></i>
                        <p>Car Display</p>
                    </a>
                </li>
                {{-- <li class="nav-item">
                    <a href="{{ url('admin/bookingManage') }}" class="nav-link  @if ($pageTitle == 'invoice') {{'bg-gold'}} @endif">
                        <i class="fas fa-print nav-icon"></i>
                        <p>Car Invoice Generate</p>
                    </a>
                </li> --}}
                <li class="nav-item @if ($pageTitle == 'invoice' || $pageTitle == 'pendingPayment') {{ 'menu-is-opening menu-open' }} @endif">
                    <a href="#" class="nav-link @if ($pageTitle == 'invoice' || $pageTitle == 'pendingPayment') {{ 'bg-gold' }} @endif">
                        &nbsp; <i class="fas fa-cog"></i>
                        <p>
                            &nbsp; Booking Manage
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/bookingManage/pendingPayment') }}" class="nav-link  @if ($pageTitle == 'pendingPayment') {{'active'}} @endif">
                                &nbsp; <i class="fas fa-receipt"></i>
                                <p> &nbsp; Pending Payment</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/bookingManage') }}" class="nav-link @if ($pageTitle == 'invoice') {{'active'}} @endif">
                                &nbsp; <i class="fas fa-file-invoice-dollar"></i>
                                &nbsp; <p>Generate Invoice</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="{{ url('admin/enquiry/') }}" class="nav-link  @if ($pageTitle == 'enquiry') {{'bg-gold'}} @endif">
                        <i class="fas fa-car-alt nav-icon"></i>
                        <p>Enquiry</p>
                    </a>
                </li>
                <li class="nav-item @if ($pageTitle == 'registerReport' || $pageTitle == 'agentReport') {{ 'menu-is-opening menu-open' }} @endif">
                    <a href="#" class="nav-link @if ($pageTitle == 'registerReport' || $pageTitle == 'agentReport') {{ 'bg-gold' }} @endif">
                        <i class="nav-icon fas fa-copy"></i>
                        <p>
                            Reports
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ url('admin/register') }}" class="nav-link  @if ($pageTitle == 'registerReport') {{'active'}} @endif">
                                <i class="fas fa-file nav-icon"></i>
                                <p>Register Report</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ url('admin/agent-report') }}" class="nav-link @if ($pageTitle == 'agentReport') {{'active'}} @endif">
                                <i class="fas fa-file nav-icon"></i>
                                <p>Agent Report</p>
                            </a>
                        </li>
                      <li class="nav-item">
                        <a href="{{ url('admin/sales-report') }}" class="nav-link">
                            <i class="fas fa-file nav-icon"></i>
                            <p>Sales Report</p>
                        </a>
                      </li>

                    </ul>
                </li>
            </ul>

        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
