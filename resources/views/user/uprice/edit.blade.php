@extends('layouts.user-app')
@section('title','Add Car Pricing')

@section('content')
@php
  $pageTitle = 'price';
@endphp
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <!-- /.container-fluid -->
    </section>
    <!-- /.content-header -->
 <div class="container-fluid col-12 col-sm-6">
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
            @if(Session::has('alert-' . $msg))

            <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }} <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a></p>
            @endif
            @endforeach
          </div>
      </div>

    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
           <div class="card">
              <div class="card-header bg-gold">Edit Car Pricing</div>
             <div class="car-body p-4">
               <form action="{{ route('uprice.update', $pricing->id) }}" method="post">
                {{csrf_field()}}
                {{method_field('PUT') }}
                <div class="row">
                  <div class="col-lg-11">
                    <div style="font-size: 12px" class="mb-2 text-center text-muted">----- Pricing Details -----</div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Select Car <span class="text-danger">*</span></label>
                        <select name="carId" class="form-control form-control-sm col-lg-8">
                          <option value="0">Select Car</option>
                          @foreach($cars as $c)
                          <option value="{{ $c->id }}" {{ ($c->id == $pricing->carId) ? 'selected' : '' ; }}  >{{ $c->brand }} - {{ $c->variant }}</option>
                          @endforeach
                        </select>
                    </div>
                     
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Purchase Price <span class="text-danger">*</span></label>
                      <input type="text" name="purchasePrice" class="form-control form-control-sm col-lg-8" placeholder="Enter Purchase Price" autocomplete="off" value="{{old('purchasePrice', $pricing->purchasePrice)}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">Selling Price <span class="text-danger">*</span></label>
                      <input type="text" name="sellingPrice" placeholder="Enter Selling Price" class="form-control form-control-sm col-lg-8" value="{{old('sellingPrice', $pricing->sellingPrice)}}">
                    </div>

                     <div class="form-row">
                      <label class="col-lg-4 col-form-label">Discounted Price <span class="text-danger">*</span></label>
                      <input type="text" name="discountPrice" class="form-control form-control-sm col-lg-8" placeholder="Enter Discounted Price" value="{{old('discountPrice', $pricing->discountPrice)}}">
                    </div>
                    <div class="form-row">
                      <label class="col-lg-4 col-form-label">No-regret Price <span class="text-danger">*</span></label>
                      <input type="text" name="noRegretPrice" class="form-control form-control-sm col-lg-8" placeholder="Enter No Regret Price" value="{{old('noRegretPrice', $pricing->noRegretPrice)}}">
                    </div>
                     
                    
                    <div class="row mt-2">
                    <div class="col-md-4 offset-4">
                      <input type="submit" name="" value="Save" class="btn bg-gold">  
                    </div>
                  </div>

                </div>
                  
                </div>
              </form>
             </div>
             <div class="card-footer mt-4">
              <a href="{{url('user/uprice')}}" class="text-primary"><i class="fa fa-arrow-left"></i> Back</a>  
            </div>
           </div>
        </div>
      </div>
    </div>

@endsection