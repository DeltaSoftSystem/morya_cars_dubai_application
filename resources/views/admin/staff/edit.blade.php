@extends('layouts.admin-app')

@section('content')
@php
  $pageTitle = 'staff';
@endphp
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-gold">{{ __('Edit Staff') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{route('staff.update',$staff->id)}}">
                        {{csrf_field()}}
                        {{method_field('PUT') }}
        
                        <div class="form-row">
                            <label for="name" class="col-lg-4 col-form-label">{{ __('Name') }} <span class="text-danger">*</span></label>

                            <div class="col-lg-8">
                                <input id="name" type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" name="name" value="{{ old('name',$staff->name) }}" required autocomplete="off" autofocus="" placeholder="Enter Name">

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
                                <input id="email" type="email" class="form-control form-control-sm @error('email') is-invalid @enderror" name="email" value="{{ old('email',$staff->email) }}" required autocomplete="email" placeholder="Enter Email">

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
                                <input id="password" type="password" class="form-control form-control-sm @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" placeholder="Enter Password" value="{{ old('password') }}">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <label for="password-confirm" class="col-lg-4 col-form-label text-md-end">{{ __('Confirm Password') }}</label>

                            <div class="col-lg-8">
                                <input id="password-confirm" type="password" class="form-control form-control-sm" name="password_confirmation" required autocomplete="new-password" value="{{ old('password_confirmation') }}" placeholder="Re-Enter Password">
                            </div>
                        </div>
                        <div class="form-row">
                            <label for="branch" class="col-lg-4 col-form-label text-md-end">{{ __('Branch') }} <span class="text-danger">*</span></label>

                            <div class="col-lg-8">
                                <select name="branch" class="form-control form-control-sm">
                                    <option value="0" selected disabled>Select Branch</option>
                                    @foreach($branch as $b)

                                    <option value="{{ $b->id }}" {{$staff->branch_id==$b->id ? 'selected':''}}>{{ $b->branch_name }}-{{ $b->location }} </option>
                                    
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
                                <button type="submit" class="btn btn-gold">
                                    {{ __('Save') }}
                                </button>
                            </div>
                            </div>
                        </div>
                    </form>
                    <div class="card-footer mt-4">
                        <a href="{{url('admin/staff')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
