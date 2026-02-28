@extends('layouts.admin-app')
@section('title', 'Upload Car Images')
<link href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.0.1/min/dropzone.min.css" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="{{ asset('dist/css/dropzone.css') }}">
<link href="https://code.jquery.com/ui/1.12.1/themes/ui-lightness/jquery-ui.css" rel="stylesheet" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/4.2.0/min/dropzone.min.js"></script>
<style>
    .container {
        margin-top: 50px;
        padding: 10px;
    }

    ul,
    ol,
    li {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .reorder_link {
        color: #3675B4;
        border: solid 2px #3675B4;
        border-radius: 3px;
        text-transform: uppercase;
        background: #fff;
        font-size: 18px;
        padding: 10px 20px;
        margin: 15px 15px 15px 0px;
        font-weight: bold;
        text-decoration: none;
        transition: all 0.35s;
        -moz-transition: all 0.35s;
        -webkit-transition: all 0.35s;
        -o-transition: all 0.35s;
        white-space: nowrap;
    }

    .reorder_link:hover {
        color: #fff;
        border: solid 2px #3675B4;
        background: #3675B4;
        box-shadow: none;
    }

    #reorder-helper {
        margin: 18px 10px;
        padding: 10px;
    }

    .light_box {
        background: #1e353b;
        padding: 20px;
        margin: 15px 0;
        text-align: left;
        font-size: 1.2em;
    }

    /* image gallery */
    .gallery {
        width: 100%;
        float: left;
        margin-top: 15px;
    }

    .gallery ul {
        margin: 0;
        padding: 0;
        list-style-type: none;
    }

    .gallery ul li {
        padding: 7px;
        border: 2px solid #ccc;
        float: left;
        margin: 10px 7px;
        background: none;
        width: auto;
        height: auto;
    }

    .gallery img {
        width: 110px;
    }

    /* notice box */
    .notice,
    .notice a {
        color: #fff !important;
    }

    .notice {
        z-index: 8888;
        padding: 10px;
        margin-top: 20px;
    }

    .notice a {
        font-weight: bold;
    }

    .notice_error {
        background: #E46360;
    }

    .notice_success {
        background: #657E3F;
    }

</style>
@section('content')
    @php
    $pageTitle = 'carImage';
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
                            <form action="{{ route('car.image.store') }}" class="dropzone" id="dropzonewidget"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" value="{{ $id }}" name="carId">
                            </form>
                        </div>
                        <div class="card card-primary">
                            <div class="card-header">
                                <h4 class="card-title">Car Images</h4>
                                {{-- <h4 class="card-title" style="float:right;">Click on 'Check' button to keep as main
                                    image. </h4> --}}
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="container">
                                        <a href="javascript:void(0);" class="reorder_link" id="saveReorder">reorder
                                            photos</a>
                                        <div id="reorderHelper" class="light_box" style="display:none;">1. Drag photos
                                            to reorder.<br>2. Click 'Save Reordering' when finished.</div>
                                        <div class="gallery">
                                            <ul class="reorder_ul reorder-photos-list">
                                                @php
                                                    // $j = 0;
                                                @endphp
                                                @foreach ($images as $i)
                                                    @php
                                                        // $j++;
                                                        $words = preg_replace('/[0-9]+/', '', $i->images);
                                                    @endphp
                                                    <li id="image_li_{{ $i->id }}" class="ui-sortable-handle">
                                                        {{-- <a href="javascript:void(0);" style="float:none;" class="image_link"> --}}
                                                            <a href="{{ url('admin/car/'.$i->id.'/destroy') }}" class="btn btn-danger btn-xs" style="float: right"><i class="fas fa-window-close"></i></a>
                                                            <a href="{{ asset('upload/car_images') . '/' . $i->images }}"
                                                            data-toggle="lightbox" data-title="{{ $words }}"
                                                            data-gallery="gallery" class="image_link">
                                                            <img src="{{ asset('upload/car_images') . '/' . $i->images }}"
                                                                alt="">
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer ">
                                <a href="{{ url('admin/car/') }}" class="text-primary"><i class="fa fa-arrow-left"></i>
                                    Back</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="{{ url('plugins/jquery/jquery.min.js') }}"></script>
        <script src="https://ajax.googleapis.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('.reorder_link').on('click', function() {
                    console.log('ass');
                    $("ul.reorder-photos-list").sortable({
                        tolerance: 'pointer'
                    });
                    $('.reorder_link').html('save reordering');
                    $('.reorder_link').attr("id", "saveReorder");
                    $('#reorderHelper').slideDown('slow');
                    $('.image_link').attr("href", "javascript:void(0);");
                    $('.image_link').css("cursor", "move");

                    $("#saveReorder").click(function(e) {
                        if (!$("#saveReorder i").length) {
                            $(this).html('').prepend('<span>please wait!</spam>');
                            $("ul.reorder-photos-list").sortable('destroy');
                            $("#reorderHelper").html(
                                "Reordering Photos - This could take a moment. Please don't navigate away from this page."
                            ).removeClass('light_box').addClass('notice notice_error');

                            var h = [];
                            $("ul.reorder-photos-list li").each(function() {
                                h.push($(this).attr('id').substr(9));
                            });


                            $.ajaxSetup({
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                }
                            });

                            $.ajax({
                                type: "POST",
                                url: "{{ route('car.image.mainImage') }}",
                                data: {
                                    ids: " " + h + "",
                                    carId: "{{ $id }}"
                                },
                                success: function() {
                                    window.location.reload();
                                }
                            });
                            return false;
                        }
                        e.preventDefault();
                    });
                });
            });
        </script>
    @endsection
