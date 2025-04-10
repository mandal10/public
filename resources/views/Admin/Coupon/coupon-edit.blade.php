@extends('layouts.main')
@section('title', 'Coupon Code Edit')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('coupon-code') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Coupon Code - Edit</h1>
                        <form action="{{route('coupon-update',['id' => $coupon->slug])}}" method="POST" enctype="multipart/form-data" id="update_coupon">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Coupon Code*</label>
                                        <input type="text" name="coupon_code" id="coupon_code" placeholder="Coupon Code" value="{{ old('coupon_code',isset($coupon) ? $coupon->coupon_code : '' )}}" readonly class="disabled_input">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Discounts (in %)* </label>
                                        <input type="number"
                                        min="1"
                                        step="1"
                                       onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                       title="Numbers only" name="discount_percentage" id="discount_percentage" placeholder="Discounts" value="{{ old('discount_percentage',isset($coupon) ? $coupon->discount_percentage : '' )}}">
                                        @if ($errors->has('discount_percentage'))
                                        <p class="arror_text">{{ $errors->first('discount_percentage') }}</p>
                                       @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Valid till*</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input class="btnCal-click" type="date" name="end_at" id="end_at"
                                                    placeholder="To Date" value="{{ old('end_at',isset($coupon) ? $coupon->end_at : '' )}}">
                                                    @if ($errors->has('end_at'))
                                                    <p class="arror_text">{{ $errors->first('end_at') }}</p>
                                                   @endif
                                            </div>
                                            <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}"
                                                alt="date icon">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 right_btn_box">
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
    <script>
        $(function() {
            $('#update_coupon').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
