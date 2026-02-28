@extends('layouts.admin-app')

@section('content')
    @php
    $pageTitle = 'staff';

    $branchIdMap = [];
    foreach ($branch as $b) {
        $branchIdMap[$b->id] = $b->branch_name.'-'.$b->location;
    }
    @endphp
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-gold">{{ __('Show Staff') }}</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('staff.update', $staff->id) }}">
                            {{ csrf_field() }}
                            {{ method_field('PUT') }}

                            <div class="form-row">
                                <label for="name" class="col-lg-4 col-form-label">{{ __('Name') }}</label>

                                <div class="col-lg-8">
                                    {{ $staff->name }}
                                </div>
                            </div>

                            <div class="form-row">
                                <label for="email" class="col-lg-4 col-form-label">{{ __('Email Address') }}</label>

                                <div class="col-lg-8">
                                    {{ $staff->email }}
                                </div>
                            </div>


                            <div class="form-row">
                                <label for="branch" class="col-lg-4 col-form-label text-md-end">{{ __('Branch') }}</label>

                                <div class="col-lg-8">
                                    @isset($branchIdMap[$staff->branch_id])
                                    {{ $branchIdMap[$staff->branch_id] }}
                                    @endisset

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                </div>
                            </div>
                    </div>
                    </form>
                    <div class="card-footer mt-4">
                        <a href="{{ url('admin/staff') }}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
