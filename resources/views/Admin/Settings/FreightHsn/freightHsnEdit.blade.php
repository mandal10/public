@extends('layouts.main')
@section('title', 'Edit Freight Hsn')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('freight-hsn') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Edit Freight HSN</h1>
                        <form action="{{route('update-freight-hsn',['id' => $freightHsn->slug])}}" method="POST" enctype="multipart/form-data" id="measurement_time">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                    </div>
                                </div>

                                <input type="hidden" name="slug" value="{{isset($freightHsn) ? $freightHsn->slug : ''}}">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">HSN Code<sup>*<sup></label>
                                           <input type="number"
                                           min="1"
                                           step="1"
                                          onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                          title="Numbers only" name="hsn" id="hsn" value="{{isset($freightHsn) ? $freightHsn->hsn : ''}}" placeholder="HSN Code" required>
                                            @if ($errors->has('hsn'))
                                            <p class="arror_text">{{ $errors->first('hsn') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Percent (%)<sup>*<sup></label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input required type="number" min="0" value="{{isset($freightHsn) ? $freightHsn->percent : ''}}" oninput="validity.valid||(value='');" name="percent" id="percent" value="" placeholder="Time in Minutes">
                                                @if ($errors->has('percent'))
                                                <p class="arror_text">{{ $errors->first('percent') }}</p>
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
            $('#measurement_time').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
