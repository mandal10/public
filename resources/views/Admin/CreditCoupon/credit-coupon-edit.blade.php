@extends('layouts.main')
@section('title', 'Credit Coupon Edit')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('credit-coupon') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Credit Coupon - Edit</h1>
                        <form action="{{route('update-credit-coupon',['id' => $creditCoupon->slug])}}" method="POST" id="edit_credit_coupon" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Coupon Code*</label>
                                        <input class="disabled_input" disabled  type="text" name="coupon" id="coupon" placeholder="MFD20242" value="{{isset($creditCoupon) ? $creditCoupon->coupon_code : ''}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer Id*</label> 
                                        <select name="customer_id" id="customer_id" class="input_box">
                                            <option value="">Please select customer</option>
                                            @if(isset($customers) && !empty($customers) && count($customers) > 0)
                                               @foreach ($customers as $item)  
                                               <option value="{{$item->id}}" {{$item->id == (isset($creditCoupon->getCustomer) ? $creditCoupon->getCustomer->id : '') ? 'selected' : ''}}>{{$item->customer_id}}-{{$item->name}} -- {{$item->contact}}</option>
                                               @endforeach
                                            @endif
                                        </select>
                                        @if ($errors->has('customer_id'))
                                        <p class="arror_text">{{ $errors->first('customer_id') }}</p>
                                       @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Credit Amount*</label>
                                        <input type="number"
                                        min="1"
                                        step="1"
                                       onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                       title="Numbers only"  name="credit_amount" id="credit_amount" value="{{isset($creditCoupon) ? $creditCoupon->credit_amount : ''}}" placeholder="Credit Amount">
                                        @if ($errors->has('credit_amount'))
                                        <p class="arror_text">{{ $errors->first('credit_amount') }}</p>
                                       @endif
                                    </div>
                                </div>
                                
                                <div class="col-lg-12 col-md-6 col-sm-6 right_btn_box">
                                    <button class="save_btn FormSubmitBtn" type="submit">Save
                                        <div class="spinner-border" id="loader" style="display: none;" role="status">
                                            <span class="sr-only">Loading...</span>
                                          </div>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
    <script>
        $(document).ready(function() {
      $('select').selectize({
        sortField: 'text'
      });
    });
    </script>
    <script>
        $(function() {
            $('#edit_credit_coupon').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
