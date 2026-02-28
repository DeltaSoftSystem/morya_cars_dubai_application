@extends('layouts.user-app')
@section('title', 'Upload Car Images')
<link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('dist/css/dropzone.css') }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
@section('content')
@php
  $pageTitle = 'car';
@endphp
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
                    @if (Session::has('alert-' . $msg))

                        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                                class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Upload Car Images</div>
                        <div class="car-body p-4">
                            {{-- {{ $images }} --}}
                            <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Drag Image File to Upload
                                -----</div>
                            <form action="{{ route('user.image.store') }}" class="dropzone" id="dropzonewidget"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" value="{{ $id }}" name="carId">
                            </form>
                        </div>
                        <div class="card card-primary">
                            <div class="card-header">
                                <h4 class="card-title">Car Images</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                        @foreach($images as $i)
                                        <?php 
                                            $words = preg_replace('/[0-9]+/', '', $i->images);
                                        ?>                                        
                                        <div class="col-sm-2">
                                            <a href="{{ url('user/car/'.$i->id.'/destroy') }}" type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true" style="color: rgb(255, 102, 0)">×</span></a>
                                            <a href="{{ asset('upload/car_images').'/'.$i->images }}" data-toggle="lightbox"
                                                data-title="{{ $words }}" data-gallery="gallery">
                                                <img src="{{ asset('upload/car_images').'/'.$i->images }}" style="height: 100px !important; width:100% !important;" class="img-fluid mb-2"
                                                    alt="">
                                            </a>
                                        </div>
                                        @endforeach
                                </div>
                            </div>
                            <div class="card-footer ">
                                <a href="{{url('user/car/')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
