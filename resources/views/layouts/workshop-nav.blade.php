<nav class="main-header navbar navbar-expand navbar-dark">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <!-- Notifications Dropdown Menu -->
       
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                <i class="fas fa-expand-arrows-alt"></i>
            </a>
        </li>
        @if (Auth::guard('workshop')->check())
            <li class="nav-item"><a href="{{ route('workshop.logout') }}" class="nav-link">Logout</a></li>
        @endif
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
       

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
           with font-awesome or any other icon font library -->
                <li class="nav-item menu-open">
                    <a href="{{ url('workshop/dashboard') }}" class="nav-link @if ($pageTitle == 'dashboard') {{'bg-gold'}} @endif">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>

                </li>
                    <li class="nav-item @if ($pageTitle == 'jobcard' || $pageTitle == 'location' || $pageTitle == 'agent' || $pageTitle == 'seller' || $pageTitle == 'staff') {{ 'menu-is-opening menu-open' }} @endif">
                        <a href="#" class="nav-link @if ($pageTitle == 'jobcard' || $pageTitle == 'location' || $pageTitle == 'agent' || $pageTitle == 'seller' || $pageTitle == 'staff') {{ 'bg-gold' }} @endif">
                            <i class="nav-icon fas fa-table"></i>
                            <p>
                                Manage Job Card
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            
                            <li class="nav-item">
                                <a href="{{ url('workshop/jobcard') }}" class="nav-link @if ($pageTitle == 'jobcard') {{'active'}} @endif">
                                    <i class="far fa-circle nav-icon "></i>
                                    
                                    <p>Add New Job Card</p>
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a href="{{ url('workshop/manage-job-card') }}" class="nav-link @if ($pageTitle == 'manage job card') {{'active'}} @endif">
                                    <i class="far fa-circle nav-icon "></i>
                                    <p>Manage Job Card</p>
                                </a>
                            </li>

                           
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="{{ url('workshop/invoice') }}" class="nav-link @if ($pageTitle == 'invoice') {{'active'}} @endif">
                            <i class="fas fa-file-invoice nav-icon"></i>
                            <p>Invoice</p>
                        </a>
                    </li>
                    <li class="nav-item @if ($pageTitle == 'report') {{ 'menu-is-opening menu-open' }} @endif">
                        <a href="#" class="nav-link @if ($pageTitle == 'report') {{ 'bg-gold' }} @endif">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>
                                Report
                                <i class="fas fa-angle-left right"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            
                            <li class="nav-item">
                                <a href="{{ url('workshop/jobcard_report') }}" class="nav-link @if ($pageTitle == 'jobcard report') {{'active'}} @endif">
                                    <i class="far fa-circle nav-icon "></i>
                                    
                                    <p>Jobcard Report</p>
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a href="{{ url('workshop/invoice_report') }}" class="nav-link @if ($pageTitle == 'invoice report') {{'active'}} @endif">
                                    <i class="far fa-circle nav-icon "></i>
                                    <p>Invoice Report</p>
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
