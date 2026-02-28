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
                            <form action="{{route('invoice.store')}}" method="post" id="form">
                                {{ csrf_field() }}
                                {{ method_field('POST') }}
                           
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Invoice No <span class="text-danger">*</span></label>
                                        <input type="text" name="invoice_no" class="form-control form-control-sm" value="{{$invoice_no[0]->id}}" readonly>
                                        <span class="text-danger">
                                            @error('invoice_no')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                 <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Invoice Date <span class="text-danger">*</span></label>
                                        <input type="date" name="invoice_date" class="form-control form-control-sm" value="{{Carbon\Carbon::today()->toDateString()}}" required data-parsley-required-message="Invoice date is required">
                                        <span class="text-danger">
                                            @error('invoice_date')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Reg. No. <span class="text-danger">*</span></label>
                                        <select name="reg_no" class="form-control form-control-sm" id="reg_no" required data-parsley-required-message="Registration no is required">
                                            <option value="">Select Registration No</option>
                                            @foreach($jobcard as $j)
                                                <option value="{{$j->job_card_id}}">{{strtoupper($j->reg_no)}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">
                                            @error('reg_no')
                                            {{ $message }}
                                            @enderror
                                        </span>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label>Customer Name <span class="text-danger">*</span></label>
                                        <input type="text" name="customer_name" id="customer_name" value="" class="form-control form-control-sm" required data-parsley-required-message="Customer name field is required">
                                        <span class="text-danger">
                                            @error('customer_name')
                                            {{ $message }}
                                            @enderror
                                        </span>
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
                                        <input type="email" name="email" id="email" value="" class="form-control form-control-sm">
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col table-responsive">
                                    <table class="table table-sm table-bordered" id="table">
                                        <thead>
                                            <tr class="d-flex">
                                                <th class="col-1">Part No</th>
                                                <th class="col-3">Part Description</th>
                                                <th class="col-2">Vendor</th>
                                                <th class="col-1">Qty</th>
                                                <th class="col-1">Unit Price</th>
                                                <th class="col-1">Labour</th>
                                                <th class="col-2">Amount</th>
                                                <th class="col-1"><button type="button" class="btn btn-xs btn-gold" id="add_row"><i class="fas fa-plus-circle"></i> Add Row</button></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- <tr class="d-flex">
                                                <td class="col-1">

                                                    <input type="text" name="part_no[]" class="form-control form-control-sm"></td>
                                                <td class="col-3"><input type="text" name="part_desc[]" class="form-control form-control-sm" required data-parsley-required-message="Part description is required"></td>
                                                <td class="col-2">
                                                    <input type="text" name="vendor[]" class="form-control form-control-sm">
                                                </td>
                                                 <td class="col-1"><input type="number" name="qty[]" class="form-control form-control-sm qty" value="1"></td>
                                                <td class="col-1"><input type="text" name="unit_price[]" class="form-control form-control-sm unit_price"></td>
                                                <td class="col-1"><input type="text" name="labour[]" class="form-control form-control-sm labour"></td> 
                                                <td class="col-2"><input type="text" name="amount[]" class="form-control form-control-sm amount" readonly></td>
                                            </tr> -->
                                        </tbody>
                                        <tfoot>
                                            <tr class="d-flex">
                                                <td class="col-6"></td>
                                                
                                                <th class="col-3">Sub Total: </th>
                                               
                                                <td class="col-2"><input type="text" name="sub_total" id="sub_total" class="form-control form-control-sm" placeholder="0.00" readonly></td>
                                            </tr>
                                            <tr class="d-flex">
                                                <td class="col-6"></td>
                                                
                                                <th class="col-3">GST: &nbsp; &nbsp;<span class="badge bg-gold"><input type="checkbox" name="" id="gst_check"> (Include GST)</span> 

                                                    <select name="percent" id="percent">
                                                        <option value="18">18%</option>
                                                        <option value="28">28%</option>
                                                    </select>
                                                    <div id="kyc" style="display: none;">
                                                    <div class="input-group mt-1">
                                                      <span class="input-group-text p-0">GST No</span>
                                                      <input type="text" name="gst_no" class="form-control form-control-sm" placeholder="GST No">
                                                    </div>
                                                    <div class="input-group mt-1">
                                                      <span class="input-group-text p-0">PAN / Adhar No</span>
                                                      <input type="text" name="pan_adhar_no" class="form-control form-control-sm" placeholder="PAN or Adhar No">
                                                    </div>
                                                </div>
                                                </th>
                                                <td class="col-2"><input type="text" name="gstamount" id="gstamount" class="form-control form-control-sm" value="0.00" readonly></td>
                                            </tr>
                                            <tr class="d-flex">
                                                <td class="col-6"></td>
                                                <td class="col-3">Discount:</td>
                                                <td class="col-2">
                                                    <input type="text" name="discount" id="discount" class="form-control form-control-sm" placeholder="0.00" value="{{old('discount')}}">
                                                     <span class="text-danger">
                                                        @error('discount')
                                                        {{ $message }}
                                                        @enderror
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr class="d-flex">
                                                <td class="col-md-3">
                                                    <div class="form-group">
                                                        <label>Technician Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="technician_name" class="form-control form-control-sm" required data-parsley-required-message="Technician name field is required">
                                                        <span class="text-danger">
                                                            @error('technician_name')
                                                            {{ $message }}
                                                            @enderror
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="col-3"></td>
                                                
                                                <th class="col-3">Total: </th>
                                                <td class="col-2"><input type="text" name="total_amount" class="form-control form-control-sm" id="total_amount" placeholder="0.00" readonly></td>
                                            </tr>
                                            <tr class="d-flex">
                                                <td class="col-11">
                                                    <div class="form-group">
                                                    <label>Remark</label>
                                                    <textarea name="remark" class="form-control form-control-sm"></textarea>
                                                    </div>
                                                </td>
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
                <a href="{{ url('workshop/invoice') }}" class="text-primary"><i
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
$(function () {
  $('#form').parsley().on('field:validated', function() {
    var ok = $('.parsley-error').length === 0;
    $('.bs-callout-info').toggleClass('hidden', !ok);
    $('.bs-callout-warning').toggleClass('hidden', ok);
  })
  .on('form:submit', function() {
    return true; // Don't submit form for this demo
  });
});

    $(document).ready(function(){
        $('#reg_no').change(function(){
            var job_id=$(this).val();
            $.ajax({
                url : "{{ url('workshop/getjobcard') }}",
                data : {'job_id' : job_id},
                type : 'GET',
                dataType : 'json',
                success : function(data){
                    $('#customer_name').val(data['jobcard']['customer_name']);
                    $('#customer_number').val(data['jobcard']['customer_number']);
                    $('#email').val(data['jobcard']['customer_email_id']);
                    //alert(data['customer_name']);

                     for (var i=0; i<data['jobs'].length; i++) {
                        var row = $('<tr><td>' + data['jobs'][i].work+ '</td></tr>');
                        var row='<tr class="d-flex"><td class="col-1"><input type="text" name="part_no[]" class="form-control form-control-sm"></td>\
                        <td class="col-3"><input type="text" name="part_desc[]" class="form-control form-control-sm" required data-parsley-required-message="Part description is required" value="'+ data['jobs'][i].work+'"></td>\
                        <td class="col-2"><input type="text" name="vendor[]" class="form-control form-control-sm"></td>\
                         <td class="col-1"><input type="number" name="qty[]" class="form-control form-control-sm qty" value="1"></td>\
                        <td class="col-1"><input type="text" name="unit_price[]" class="form-control form-control-sm unit_price"></td>\
                        <td class="col-1"><input type="text" name="labour[]" class="form-control form-control-sm labour"></td> \
                        <td class="col-2"><input type="text" name="amount[]" class="form-control form-control-sm amount" readonly></td>\
                        <td class="col-1"><a type="button" class="text-danger" id="remove"><i class="fas fa-times-circle"></i></a></td>\
                        </tr>'
                        $('#table').append(row);
                    }

                }
            });
        });

    $(document).on('click','#add_row',function(){

        $("#table").last().append(`<tr class="d-flex">
             <td class="col-1"><input type="text" name="part_no[]" class="form-control form-control-sm"></td>
             <td class="col-3"><input type="text" name="part_desc[]" class="form-control form-control-sm" required data-parsley-required-message="Part description is required"></td>
              <td class="col-2"><input type="text" name="vendor[]" class="form-control form-control-sm"></td>
             <td class="col-1"><input type="number" name="qty[]" class="form-control form-control-sm qty" value="1"></td>
            <td class="col-1"><input type="text" name="unit_price[]" class="form-control form-control-sm unit_price"></td>
            <td class="col-1"><input type="text" name="labour[]" class="form-control form-control-sm labour"></td> 
            <td class="col-2"><input type="text" name="amount[]" class="form-control form-control-sm amount" readonly></td>
            <td class="col-1">
            <a type="button" class="text-danger" id="remove"><i class="fas fa-times-circle"></i></a>
            </td>
            </tr>`);
    });

    $("#table").on('click','#remove', function(event) {
        $(this).parent().parent().remove();
        calculatetotal();
        calculategrandtotal()
    });


    $('#gst_check').change(function(){
        if(this.checked)
        {
            calculategrandtotal();
            $('#kyc').show();

        }
        else
        {
            calculategrandtotal();
            $('#kyc').hide();
        }
    });

$('#percent').change(function(){
    calculatetotal();
    calculategrandtotal()
});

$('table').on('change','.qty', function(e){
    e.preventDefault();
    calculateprice();
    calculatetotal();
    calculategrandtotal()
});
$('table').on('keyup','.unit_price', function(e){
    e.preventDefault();
    calculateprice();
    calculatetotal();
    calculategrandtotal()
});
$('table').on('keyup','.labour', function(e){
    e.preventDefault();
    calculateprice();
    calculatetotal();
    calculategrandtotal()
});

$('table').on('keyup','#discount', function(e){
    e.preventDefault();
    calculateprice();
    calculatetotal();
    calculategrandtotal()
});

function calculateprice()
{
    var qty=0;
    var unit_price=0;
    var labour=0;
    var amount=0;
     $('tbody tr').each(function(i) {
          qty = parseFloat($('td', this).eq(3).find('.qty').val()); 
          unit_price = parseFloat($('td', this).eq(4).find('.unit_price').val()); 
          labour = parseFloat($('td', this).eq(5).find('.labour').val()); 
          if(labour>0)
          {
              amount = (qty*unit_price)+labour; 
          }
          else
          {
            amount=qty*unit_price;
          }
          
          $('td', this).eq(6).find('.amount').val(amount);
          
      });

}

function calculatetotal()
{
    var subtotal = 0;
   
      $('tbody tr').each(function(i) {
          subtotal+= parseFloat($('td', this).eq(6).find('.amount').val()); 
      });
    
    $('#sub_total').val(subtotal);
}
    
});

function calculategrandtotal()
{
    var gtotal=0;
    var gst=0;
    var percent=parseFloat($('#percent').val());
    var discount=parseFloat($('#discount').val());
    var subtotal=parseFloat($('#sub_total').val());
    
    if($('#gst_check').is(':checked'))
    {
        gst=(subtotal*percent)/100;
        gtotal=subtotal+gst;

    }
    else
    {
        gtotal=subtotal;
    }
    if(discount>0)
    {
        gtotal-=discount;
    }
    $('#gstamount').val(gst);
    $('#total_amount').val(gtotal);

}



</script>
@endsection


