@extends('layouts.user-app')
@section('title', 'Car Details')

@section('content')
    @php
    $pageTitle = 'car';
    @endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
    <div class="container-fluid col-12 col-sm-10">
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
                    <div class="card" id="print">
                        <div class="container">
                            <div class="row">
                                <div class="col-12 text-center text-underline">
                                    <br>
                                    <br>
                                    <br>
                                    <h3><u>VEHICLE DISCRIPTION</u></h3>
                                    <hr>
                                    <br>
                                </div>
                            </div>
                            <div class="row border" style="font-size: 16px;">
                                <div class="col-6 border-right">
                                    <br>
                                    <div class="row">
                                        <div class="col-4">Name & Color :</div>
                                        <div class="col-7 border-bottom">{{ $cars->brand }}
                                            {{ $cars->model }} {{ $cars->variant }},
                                            {{ strtoupper($cars->color) }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Intro By :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Registration No :</div>
                                        <div class="col-7 border-bottom">{{ $cars->regNo }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Registration Date :</div>
                                        <div class="col-7 border-bottom">
                                            {{ date_create_from_format('yy-m', $cars->regDate)->format('Y-M') }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Model Year :</div>
                                        <div class="col-7 border-bottom">{{ substr($cars->mfgDate, 0, -3) }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Driven KM :</div>
                                        <div class="col-7 border-bottom">{{ $cars->usedKm }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Mfg. Year/Month :</div>
                                        <div class="col-7 border-bottom">
                                            {{ date_create_from_format('yy-m', $cars->mfgDate)->format('Y-M') }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Chasis No. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Vin No. :</div>
                                        <div class="col-7 border-bottom">{{ $cars->vinNo }}</div>
                                    </div>
                                    <br>
                                    <br>
                                    <br>
                                </div>
                                <div class="col-6">
                                    <br>
                                    <div class="row">
                                        <div class="col-5">Insurance Co. Name :</div>
                                        <div class="col-6 border-bottom">{{ $cars->insurance }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-5">Insurance Validity :</div>
                                        <div class="col-6 border-bottom">
                                            {{ date('d/m/Y', strtotime($cars->insuranceValidity)) }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-3">Document :</div>
                                        <div class="col-8 border-bottom">{{ $cars->rc != 0 ? 'RC' : '' }}
                                            {{ $cars->tto != 0 ? ', TTO' : '' }}{{ $cars->secondKey != 0 ? ', Second Key' : '' }}{{ $cars->pan != 0 ? ', Pan' : '' }}{{ $cars->aadhar != 0 ? ', Aadhar' : '' }}{{ $cars->bankNoc != 0 ? ', Bank Noc' : '' }}
                                        </div>
                                    </div>
                                    <br>
                                    <div class="row border-top">
                                        <div class="col-3">Remarks :</div>
                                        <div class="col-8 border-bottom">{{ $cars->remark }}</div>
                                    </div>

                                    <div class="row ">
                                        <div class="col-3">&nbsp;</div>
                                        <div class="col-8 border-bottom"></div>
                                    </div>

                                </div>
                            </div>
                            <div class="row border" style="font-size: 16px;">
                                <div class="col-6 border-right">
                                    <br>
                                    <div class="col-12 text-center text-underline">
                                        <h5><u>SELLER'S DETAILS</u></h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-6"></div>
                                        <div class="col-2">Date :</div>
                                        <div class="col-4 border-bottom"></div>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-4">Name :</div>
                                        <div class="col-7 border-bottom">@isset($seller->seller_name){{ $seller->seller_name }}@endisset</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Intro By :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Address :</div>
                                        <div class="col-7 border-bottom">@isset($seller->address) {{ $seller->address }} @endisset</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Mobile No. :</div>
                                        <div class="col-7 border-bottom">@isset($seller->mobile_no) {{ $seller->mobile_no }} @endisset</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Email Id. :</div>
                                        <div class="col-7 border-bottom">@isset($seller->email_id) {{ $seller->email_id }} @endisset</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Aadhar No. :</div>
                                        <div class="col-7 border-bottom">@isset($seller->aadhar_no) {{ $seller->aadhar_no }} @endisset</div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">PAN No. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Driving LIC No. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Price :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Comm. Amt. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Payment Details :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">&nbsp;</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <br>
                                </div>
                                <div class="col-6">
                                    <br>
                                    <div class="col-12 text-center text-underline">
                                        <h5><u>BUYER'S DETAILS</u></h5>
                                    </div>
                                    <div class="row">
                                        <div class="col-6"></div>
                                        <div class="col-2">Date :</div>
                                        <div class="col-4 border-bottom"></div>
                                    </div>
                                    <br>
                                    <div class="row">
                                        <div class="col-4">Name :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Intro By :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Address :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Mobile No. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Email Id. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Aadhar No. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">PAN No. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Driving LIC No. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Price :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Comm. Amt. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">Payment Details :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4">&nbsp;</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <br>
                                </div>
                            </div>
                            <div class="row border">
                                <div class="col-6">
                                    <br>
                                    <br>
                                    <div class="row">
                                        <div class="col-4">Net Profit Rs. :</div>
                                        <div class="col-7 border-bottom"></div>
                                    </div>
                                    <br>
                                </div>
                                <div class="col-6">
                                    <br>
                                    <br>
                                    <div class="row">
                                        <div class="col-3">Net Period </div>
                                        <div class="col-6 border-bottom"></div>
                                        <div class="col-3">Day/Months </div>
                                    </div>
                                    <br>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer no-print">
                        <div class="row">
                            <div class="col-md-8 hidden-print">
                                <a href="{{ url('user/car/') }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                    Back</a>
                            </div>
                            <div class="col-md-4">
                                <a type="button" onclick="PrintDiv();" target="_blank" class="btn-sm btn-gold mt-1"
                                    value="Print"><i class="fa fa-print" aria-hidden="true"></i> Print Vehicle
                                    Description</a>
                            </div>
                        </div>
                    </div>
                    <br>
                    <br>
                    <br>
                    <br>
                    <br>
                </div>


            </div>
        </div>

    @endsection
    {{-- <script type="text/javascript">
        function PrintDiv() {
            // document.getElementById("logo").style.display = "block";
            var divContents = document.getElementById("print").innerHTML;
            var printWindow = window.open('', '', '');
            printWindow.document.write('<html>');
            printWindow.document.write('<body>');
            printWindow.document.write(divContents);
            printWindow.document.write('</body></html>');
            printWindow.document.close();
            printWindow.print();
            window.location.reload(true);
        }
    </script> --}}
    <script>
        function PrintDiv() {
            var divContents = document.getElementById("print").innerHTML;
            var a = window.open('', '', '');
            a.document.write(
                '<html><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">'
            );
            a.document.write('<body >');
            a.document.write(divContents);
            a.document.write('</body></html>');
            a.document.close();
            a.print();
        }
    </script>
