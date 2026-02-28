@extends('layouts.workshop-app')
@section('title', 'GST Invoice')
<!-- Latest compiled and minified CSS -->

@section('content')
@php
$pageTitle = 'GST Invoice';
@endphp
<!-- Content Header (Page header) -->
<section class="content-header">
    <!-- /.container-fluid -->
</section>
<!-- /.content-header -->
<div class="container-fluid col-12 col-sm-12">
    <div class="container">
        {{-- @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif --}}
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
                        <div class="card-header bg-gold">GST Invoice</div>
                        <div class="car-body p-4">
                            <form action="{{ url('/') }}/workshop/jobcard" method="post">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Reg. No.</label>
                                        <select name="reg_no" class="form-control form-control-sm" id="reg_no">
                                            <option>Select Registration No</option>
                                            @foreach($jobcard as $j)
                                                <option value="{{$j->reg_no}}">{{strtoupper($j->reg_no)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Customer Name</label>
                                        <input type="text" name="customer_name" id="customer_name" value="" class="form-control form-control-sm">

                                    </div>
                                </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Customer Contact No</label>
                                        <input type="text" name="customer_no" id="customer_number" value="" class="form-control form-control-sm">
                                        
                                    </div>
                                </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Customer Email</label>
                                        <input type="text" name="email" id="email" value="" class="form-control form-control-sm">
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <table class="table table-sm table-bordered" id="table">
                                        <thead>
                                            <tr>
                                                <th>Part No</th>
                                                <th>Part Description</th>
                                                <th>Qty</th>
                                                <th>Unit Price</th>
                                                <th>Labour</th>
                                                <th>Amount</th>
                                                <th style="width:100px"><button type="button" class="btn btn-sm btn-gold" id="add_row"><i class="fas fa-plus-circle"></i> Add Row</button></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><input type="text" name="part_no[]" class="form-control form-control-sm"></td>
                                                <td><input type="text" name="part_desc[]" class="form-control form-control-sm"></td>
                                                 <td><input type="text" name="qty[]" class="form-control form-control-sm qty"></td>
                                                <td><input type="text" name="unit_price[]" class="form-control form-control-sm unit_price"></td>
                                                <td><input type="text" name="labour[]" class="form-control form-control-sm labour"></td> 
                                                <td><input type="text" name="amount[]" class="form-control form-control-sm amount"></td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="4"></td>
                                                
                                                <th>Sub Total: </th>
                                               
                                                <td><input type="text" name="sub_total" id="sub_total" class="form-control form-control-sm" placeholder="0.00"></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="4"></td>
                                                
                                                <th>GST: &nbsp; &nbsp;<span class="badge bg-gold"><input type="checkbox" name="" id="gst_check"> (Include GST)</span></th>
                                                <td><input type="text" name="gstamount" id="gstamount" class="form-control form-control-sm"></td>
                                                <td></td>
                                            </tr>
                                            <tr>
                                                <td colspan="4"></td>
                                                
                                                <th>Total: </th>
                                                <td><input type="text" name="total_amount" class="form-control form-control-sm" id="total_amount" placeholder="0.00"></td>
                                                <td></td>
                                            </tr>


                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 offset-4 mt-4 text-center">
                                    <button type="submit" class="btn btn-gold">Save </button>
                                </div>
                            </div>

                    </div>
                </form>
            </div>
            <div class="card-footer mt-4">
                <a href="{{ url('workshop/jobcard') }}" class="text-primary"><i
                    class="fa fa-arrow-left"></i>
                Back</a>
            </div>
        </div>
    </div>
</div>
</div>


@endsection
@section('script')
<script type="text/javascript">
    $(document).ready(function(){
        $('#reg_no').change(function(){
            var reg_no=$(this).val();
            $.ajax({
                url : "{{ url('workshop/getjobcard') }}",
                data : {'reg_no' : reg_no},
                type : 'GET',
                dataType : 'json',
                success : function(data){
                    $('#customer_name').val(data['customer_name']);
                    $('#customer_number').val(data['customer_number']);
                    $('#email').val(data['customer_email_id']);
                    //alert(data['customer_name']);

                }
            });
        });

    $(document).on('click','#add_row',function(){

        $("#table").last().append(`<tr>
             <td><input type="text" name="part_no[]" class="form-control form-control-sm"></td>
             <td><input type="text" name="part_desc[]" class="form-control form-control-sm"></td>
             <td><input type="text" name="qty[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="unit_price[]" class="form-control form-control-sm"></td>
            <td><input type="text" name="labour[]" class="form-control form-control-sm"></td> 
            <td><input type="text" name="amount[]" class="form-control form-control-sm"></td>
            <td>
            <a type="button" class="text-danger" id="remove"><i class="fas fa-times-circle"></i></a>
            </td>
            </tr>`);
    });

    $("#table").on('click','#remove', function(event) {
        $(this).parent().parent().remove();
    });


    $('#gst_check').change(function(){
        if(this.checked)
        {
            $('#gstamount').val(18);
        }
        else
        {
            $('#gstamount').val('');
        }
    });
});
</script>
@endsection


