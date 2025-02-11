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
                        <form action="" method="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Coupon Code*</label>
                                        <input class="disabled_input" disabled  type="text" name="coupon" id="coupon" placeholder="MFD20242">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">User Id*</label>
                                        <input type="text" name="user" id="user" placeholder="User Id">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Credit Amount*</label>
                                        <input type="text" name="amount" id="amount" placeholder="Credit Amount">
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

@endsection
