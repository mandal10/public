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
                        <form action="" method="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Coupon Code*</label>
                                        <input type="text" name="coupon" id="coupon" placeholder="Coupon Code">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Discounts (in %)* </label>
                                        <input type="text" name="discounts" id="discounts" placeholder="Discounts">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Valid at*</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input class="btnCal-click" type="date" name="date" id="date"
                                                    placeholder="To Date">
                                            </div>
                                            <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}"
                                                alt="date icon">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Expiry at*</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input class="btnCal-click" type="date" name="date" id="date"
                                                    placeholder="To Date">
                                            </div>
                                            <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}"
                                                alt="date icon">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-6 col-sm-6 right_btn_box">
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

@endsection
