@extends('layouts.main')
@section('title', 'Credit Coupon Add')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('credit-coupon') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Credit Coupon - Add</h1>
                        <form action="" method="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Coupon Code*</label>
                                        <input type="text" name="coupon_code" id="coupon_code" placeholder="Credit Coupon">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer Id*</label>
                                         <select name="customer_id" id="customer_id">
                                         <option value="">Please select customer</option>
                                         @if(isset($customers) && !empty($customers) && count($customers) > 0)
                                            @foreach ($customers as $item)  
                                            <option value="{{$item->customer_id}}">{{$item->customer_id}}-{{$item->name}} -- {{$item->contact}}</option>
                                            @endforeach
                                         @endif
                                     </select>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Credit Amount*</label>
                                        <input type="number" min="0" oninput="validity.valid||(value='');" name="credit_amount" id="credit_amount" placeholder="Credit Amount">
                                    </div>
                                </div>
                                
                                <div class="col-lg-12 col-md-6 col-sm-6 right_btn_box">
                                    <button class="save_btn" type="submit">Save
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
@endsection
