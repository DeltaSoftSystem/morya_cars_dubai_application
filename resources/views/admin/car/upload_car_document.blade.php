@extends('layouts.admin-app')
@section('title','Upload Car Documents')
  <link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="{{asset('dist/css/dropzone.css')}}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
@section('content')
    
         <!-- Content Header (Page header) -->
    <section class="content-header">
      <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
 <div class="container-fluid col-12 col-sm-8">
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
            @if(Session::has('alert-' . $msg))

            <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
            @endif
            @endforeach
          </div>
      </div>

    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
           <div class="card">
              <div class="card-header bg-gold">Upload Car Documents</div>
             <div class="car-body p-4">
                <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Drag Document File to Upload -----</div>
            <form action="upload.php" class="dropzone" id="dropzonewidget">
                
            </form>  
            </div> 
        </div>
    </div>
</div>
</div>
@endsection