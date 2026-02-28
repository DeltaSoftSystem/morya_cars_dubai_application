@extends('layouts.admin-app')

@section('content')
@php
  $pageTitle = 'staff';
@endphp
<div class="container">
    <div class="container-fluid col-12 col-sm-6">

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
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-gold">{{ __('Register Staff') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ url('admin/staff') }}">
                        @csrf
                        {{method_field('POST') }}
        
                        <div class="form-row">
                            <label for="name" class="col-lg-4 col-form-label">{{ __('Name') }} <span class="text-danger">*</span></label>

                            <div class="col-lg-8">
                                <input id="name" type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required autocomplete="off" autofocus="" placeholder="Enter Name">

                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <label for="email" class="col-lg-4 col-form-label">{{ __('Email Address') }} <span class="text-danger">*</span></label>

                            <div class="col-lg-8">
                                <input id="email" type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="Enter Email">

                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <label for="password" class="col-lg-4 col-form-label text-md-end">{{ __('Password') }} <span class="text-danger">*</span></label>

                            <div class="col-lg-8">
                                <input id="password" type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Enter Password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <label for="password-confirm" class="col-lg-4 col-form-label text-md-end">{{ __('Confirm Password') }} <span class="text-danger">*</span></label>

                            <div class="col-lg-8">
                                <input id="password-confirm" type="password" class="form-control form-control-sm" name="password_confirmation" required autocomplete="new-password" placeholder="Re-Enter Password">
                            </div>
                        </div>
                        <div class="form-row">
                            <label for="branch" class="col-lg-4 col-form-label text-md-end">{{ __('Branch') }} <span class="text-danger">*</span></label>

                            <div class="col-lg-8">
                                <select name="branch" class="form-control form-control-sm">
                                    <option value="0" selected disabled>Select Branch</option>
                                    @foreach($branch as $b)

                                    <option value="{{ $b->id }}" @if(old('branch') == $b->id) {{ 'selected' }} @endif>{{ $b->branch_name }} - {{ $b->location }}</option>
                                    
                                    @endforeach
                                </select>

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <input type="submit" name="" value="Save" class="btn bg-gold">
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-footer mt-4">
                    <a href="{{url('admin/staff')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
                  </div>
            </div>
        </div>
    </div>
</div>
@endsection
