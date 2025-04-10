@extends('layouts.main')
@section('title', 'Coupon Code Add')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('coupon-code') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Coupon Code - Add</h1>
                        <form action="{{route('coupon-store')}}" method="POST" enctype="multipart/form-data" id="add_coupon">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Coupon Code*</label>
                                        <input type="text" name="coupon_code" value="{{old('coupon_code')}}" id="coupon_code" placeholder="Coupon Code" required>
                                        @if ($errors->has('coupon_code'))
                                        <p class="arror_text">{{ $errors->first('coupon_code') }}</p>
                                       @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Discounts (in %)* </label>
                                        <input type="number"
                                        min="1"
                                        step="1"
                                       onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                       title="Numbers only" name="discount_percentage" value="{{old('discount_percentage')}}"  id="discount_percentage" placeholder="Discounts" required>
                                        @if ($errors->has('discount_percentage'))
                                        <p class="arror_text">{{ $errors->first('discount_percentage') }}</p>
                                       @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Start at*</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input class="btnCal-click" type="date" value="{{old('start_at')}}" name="start_at" id="start_at"
                                                    placeholder="To Date" required>
                                                    @if ($errors->has('start_at'))
                                                    <p class="arror_text">{{ $errors->first('start_at') }}</p>
                                                   @endif
                                            </div>
                                            <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}"
                                                alt="date icon">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Valid till*</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input class="btnCal-click" type="date" name="end_at" id="end_at"
                                                    placeholder="To Date" required value="{{old('end_at')}}">
                                                    @if ($errors->has('end_at'))
                                                    <p class="arror_text">{{ $errors->first('end_at') }}</p>
                                                   @endif
                                            </div>
                                            <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}"
                                                alt="date icon">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-6 col-sm-6 right_btn_box">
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
            $('#add_coupon').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
