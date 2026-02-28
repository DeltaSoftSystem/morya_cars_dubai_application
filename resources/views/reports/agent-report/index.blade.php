@extends('layouts.admin-app')
@section('title', 'Car Display')

@section('content')
@php
  $pageTitle = 'agentReport';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <?php
    $brandArr = [
        'Audi' => 'Audi',
        'BMW' => 'BMW',
        'Jaguar' => 'Jaguar',
        'Land Rover' => 'Land Rover',
        'Nissan' => 'Nissan',
        'Toyota' => 'Toyota',
        'Volvo' => 'Volvo',
        'Mazda' => 'Mazda',
        'Mercedes Benz' => 'Mercedes Benz',
        'Lotus' => 'Lotus',
    ];
    $bookFlag = [
        '1' => 'Not Booked',
        '2' => 'Booked',
    ];
    $imageMap = [];
    $agentIdMap = [];
    foreach ($agent as $a) {
        $agentIdMap[$a->id] = $a->agent_name;
    }
    ?>
    <div class="container-fluid col-12 col-sm-12">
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
                        <div class="card-header bg-gold">Agent Report</div>
                        <div class="car-body p-4">
                            <form action="{{ url('admin/agentSearch') }}" method="GET">
                                <div class="row">
                                    <?php
                                    $agentSearch = '';
                                    $bookFlagSearch = '';
                                    if (isset($_GET['agent'])) {
                                        $agentSearch = $_GET['agent'];
                                    }
                                    if (isset($_GET['bookFlag'])) {
                                        $bookFlagSearch = $_GET['bookFlag'];
                                    }
                                    
                                    ?>
                                    <div class="col-lg-3">
                                        <label>Agent Name</label>
                                        {{-- <input type="text" name="brand" class="form-control form-control-sm"
                                            placeholder="Car's Name"> --}}
                                        <select class="form-control form-control-sm col-lg-12" name="agent">
                                            <option value="0">Select Agent</option>
                                            @foreach ($agent as $a)
                                                <option value="{{ $a->id }}"
                                                    @if ($a->id == $agentSearch) selected="selected" @endif>
                                                    {{ $a->agent_name }} </option>
                                            @endforeach
                                        </select><br>
                                    </div>
                                    <div class="col-lg-3">
                                        <label>Booking Status</label>
                                        <select name="bookFlag" class="form-control form-control-sm col-lg-12">
                                            <option value="0" {{  ($bookFlagSearch == 0) ? 'selected':'' }}>Select Booking Status</option>
                                            <option value="1" {{  ($bookFlagSearch == 1) ? 'selected':'' }}> Not Booked </option>
                                            <option value="2" {{  ($bookFlagSearch == 2) ? 'selected':'' }}> Booked </option>
                                            {{-- @endforeach --}}
                                        </select><br>
                                    </div>

                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        <input type="submit" name="search" value="Search"
                                            class="btn btn-secondary btn-sm btn-gold">
                                    </div>
                                    <div class="col-lg-1">
                                        <label class="col-lg-12">&nbsp;</label>
                                        <button type="submit" class="btn btn-secondary btn-sm btn-gold" name="export"
                                            value="export"><i class="fas fa-file-excel"
                                                aria-hidden="true"></i>Export</button>
                                    </div>
                                </div>
                            </form>
                            <table class="table" border="1">
                                <tr>
                                    <th>Brand</th>
                                    <th>Model</th>
                                    <th>Variant</th>
                                    <th>Unique Id.</th>
                                    <th>By Agent</th>
                                    <th>Booking Status</th>
                                </tr>
                                @foreach ($cars as $c)
                                    <tr>
                                        <td>{{ $c->brand }}</td>
                                        <td>{{ $c->model }}</td>
                                        <td>{{ $c->variant }}</td>
                                        <td>{{ $c->id }}</td>
                                        <td>@if(isset($agentIdMap[$c->agentId])) {{ $agentIdMap[$c->agentId] }} @endif</td>
                                        <td><span
                                                class="badge {{ $c->bookFlag == 2 ? 'bg-success' : 'bg-warning' }}">{{ $bookFlag[$c->bookFlag] }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </div>
                    </div>
                    {{ $cars->appends(request()->except('page'))->links() }}
                </div>
                

            </div>
        </div>

    @endsection
