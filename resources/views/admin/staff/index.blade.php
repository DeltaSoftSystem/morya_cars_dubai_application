@extends('layouts.admin-app')
@section('title', 'staff')

@section('content')
@php
  $pageTitle = 'staff';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Sales Staffs</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item active">
                            <a href="{{ url('admin/staff/create') }}" class="btn bg-gold"><i class="fas fa-plus-circle"></i> Add
                                New Staff</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div><!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->

    <div class="container-fluid">
        <div class="flash-message">
            @foreach (['danger', 'warning', 'success', 'info'] as $msg)
                @if (Session::has('alert-' . $msg))

                    <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#"
                            class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
                @endif
            @endforeach
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <table id="mytable" class="table table-sm table-bordered table-hover dataTable dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email Address</th>
                                    <th>Branch</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php 
                                $branchCodeMapArr = array();
                                foreach ($branch as  $value) {
                                    $branchCodeMapArr[$value->id] = $value->branch_name.'-'.$value->location;
                                };
                            ?>
                                {{-- {{ $branch }} --}}

                                @foreach ($staff as $s)
                                    <tr>
                                        <td>{{ $s->name }}</td>
                                        <td>{{ $s->email }}</td>
                                        <td>@isset($branchCodeMapArr[$s->branch_id]) {{ $branchCodeMapArr[$s->branch_id] }} @endisset</td>
                                        <td>
                                            <a href="staff/{{ $s->id }}/"><i class="fas fa-eye"></i></a>
                                            <a href="staff/{{ $s->id }}/edit"><i class="fas fa-edit"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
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
