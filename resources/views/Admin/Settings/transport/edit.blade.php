@extends('layouts.main')
@section('title', 'Add Measurement Time')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('transport') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Edit Transport</h1>
                        <form action="{{route('update-transport',$data->slug)}}" method="POST" enctype="multipart/form-data" id="transport_form">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                    </div>
                                </div>
                                <input type="hidden" name="slug" id="slug" value="{{isset($data) ? $data->slug : ''}}">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Name<sup>*<sup></label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input type="text"  name="name" id="name" value="{{isset($data) ? $data->name : ''}}" placeholder="Transport Name">
                                                @if ($errors->has('name'))
                                                <p class="arror_text">{{ $errors->first('name') }}</p>
                                            @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Email</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input type="email"  name="email" id="email" value="{{isset($data) ? $data->email : ''}}" placeholder="Email">
                                                @if ($errors->has('email'))
                                                <p class="arror_text">{{ $errors->first('email') }}</p>
                                            @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Contact</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input type="tel" maxlength="10"  name="contact" id="contact" value="{{isset($data) ? $data->contact : ''}}" placeholder="Contact">
                                                @if ($errors->has('contact'))
                                                <p class="arror_text">{{ $errors->first('contact') }}</p>
                                            @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Address</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <textarea type="text"  name="address" id="address"  placeholder="Address">{{isset($data) ? $data->address : ''}}</textarea>
                                                @if ($errors->has('address'))
                                                <p class="arror_text">{{ $errors->first('address') }}</p>
                                            @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                             
                               
                                <div class="col-lg-12 col-md-12 col-sm-12 right_btn_box">
                                    <button class="save_btn FormSubmitBtn" type="submit">Update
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
            $('#transport_form').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
