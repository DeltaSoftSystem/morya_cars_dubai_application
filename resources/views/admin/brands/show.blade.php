@extends('layouts.admin-app')
@section('title','Add Car Brands')

@section('content')
@php

  $pageTitle = 'Show Car Brand Details';
@endphp


    <div class="container-fluid">
        @foreach (['danger', 'warning', 'success', 'info'] as $msg)
        @if(Session::has('alert-' . $msg))
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="flash-message">
                        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                    </div>
                </div>
            </div>
        @endif
        @endforeach

        <div class="row justify-content-center">
          <div class="col-6">
                <div class="card">
                        <div class="card-header bg-gold">Show Car Brand Details</div>
                            <div class="card-body">
                                <div class="form-row align-items-center mb-3">
                                    <label for="id" class="col-lg-4 col-form-label">Car Brand Id</label>
                                    <p class=" col-8" id="id" >{{ $brand_to_show['id']  }}</p>
                                </div>
                                <div class="form-row mb-3 ">
                                    <label for="name" class="col-lg-4 col-form-label">Car Brand Name</label>
                                    <p class="col-8" id="name" name="name">{{ $brand_to_show['name'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
        </div>
        <!-- /.row -->
    </div>
      <!-- /.container-fluid -->

    <!-- /.content -->
@endsection
