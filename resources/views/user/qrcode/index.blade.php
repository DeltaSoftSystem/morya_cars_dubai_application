@extends('layouts.user-app')
@section('title', 'Car Shift')
<!-- Latest compiled and minified CSS -->
<style>
    #logo{
        display: none;
    }
    
</style>

@section('content')
@php
  $pageTitle = 'qrcode';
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
        <?php
        $locationIdMap = [];
        foreach ($location as $l) {
            $locationIdMap[$l->id] = $l->location_name;
        }
        ?>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-gold">Qr-Code Generate</div>
                        <div class="car-body p-4">
                            <form action="{{ url('user/qrcode') }}" method="post">
                                {{ csrf_field() }}
                                {{ method_field('post') }}
                                {{-- {{ $location }} --}}
                                {{-- {{ $carId }} --}}
                                <?php
                                
                                ?>
                                <div class="row">
                                    <div class="col-lg-11">
                                        <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Search Car
                                            -----</div>

                                        <div class="form-row">
                                            <label class="col-lg-3 ">Car Reg. No <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-control form-control-sm col-lg-6 selectpicker" name="regNo"
                                                id="regNo" data-live-search="true">
                                                <option value="0">Search Car By Reg No</option>
                                                @foreach ($cars as $c)
                                                    <option qty="@isset($locationIdMap[$c->locationId]) {{ $locationIdMap[$c->locationId] }} @endisset"
                                                        value="{{ $c->id }}"
                                                        @isset($carId) {{ $c->id == $carId ? 'selected' : '' }} @endisset>
                                                        {{ $c->regNo }}</option>
                                                @endforeach
                                            </select>

                                            <div class="col-md-2">
                                                <input type="submit" name="" value="Generate Qr-Code"
                                                    class="btn bg-gold btn-sm">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="col-md-8 offset-lg-3 mt-4">
                                                @if (!empty($carId))
                                                    {{-- {{ $carId }} --}}
                                                    <?php
                                                    $data = 'https://app.moryacars.in/carDetails/' . $carId;
                                                    /*$url = 'https://chart.googleapis.com/chart?cht=qr&chs=400x400&chl=' . $data . '&choe=UTF-8&chof=.svg';*/
                                                    $url='https://quickchart.io/qr?cht=qr&size=400x400&text='.$data.'&dark=FFD700&light=000&ecLevel=Q&format=svg';
                                                    $qrCode['img'] = $url;
                                                    ?>
                                                    {{-- {{ $qrCode->img }} --}}
                                                    <div class="row" id="print">
                                                        <div class="col-md-12" id="logo">
                                                            <center><img src="{{ asset('upload/Logo2.png')}}" width="400px" height="200px"></center>
                                                        </div>
                                                        <img src="{{ $qrCode['img'] }}" alt="QR code"
                                                            class="img-responsive" />
                                                        <div style="background: black; margin-top: -20px; width: 400px;" class="text-center pb-1">Scan to get car details.</div>
                                                    </div>
                                                    <div class="row bg-dark mt-2">
                                                        
                                                        <a type="button" onclick="PrintDiv();" target="_blank"
                                                            class="btn btn-gold m-auto" value="Print"><i
                                                                class="fa fa-print" aria-hidden="true"></i>Print</a>
                                                    </div>
                                                    {{-- {{ $data='http://127.0.0.1:8000/carDetails/'.$carId  }} --}}
                                                @else
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                        <div class="card-footer mt-4">
                            <a href="{{ url('user/car/') }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <p><br></p>


    @endsection

    <script type="text/javascript">

        function PrintDiv() {
            document.getElementById("logo").style.display = "block";
            var divContents = document.getElementById("print").innerHTML;
            var printWindow = window.open('', '', '');
            printWindow.document.write('<html><head><title></title>');
            printWindow.document.write('</head><body style="border: 1px solid black;"><center>');
            printWindow.document.write(divContents);
            printWindow.document.write('<h3>Scan this Qr code to get details of this car</h3></center></body></html>');
            printWindow.document.close();
            printWindow.print();
            window.location.reload(true);
        }
    </script>
