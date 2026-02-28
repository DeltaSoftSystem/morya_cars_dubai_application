@include('layouts.admin-header')
{{-- @include('layouts.admin-nav') --}}

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
   

<!-- Main content -->
<section class="content">
  <div class="container-fluid">
    <!-- Info boxes -->
     <main class="py-4">
            @yield('content')
        </main>

<!-- Main row -->

</div><!--/. container-fluid -->
</section>
<!-- /.content -->
</div>
<!-- /.content-wrapper -->


@include('layouts.admin-footer')