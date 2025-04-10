@extends('layouts.main')
@section('title', 'Add Measurement Time')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('measurement') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Add Measurement Time</h1>
                        <form action="{{route('store-measurement-time')}}" method="POST" enctype="multipart/form-data" id="measurement_time">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Tailor Name<sup>*<sup></label>
                                            <select name="tailor_id" id="tailor_id" >
                                                <option value="">Please select tailor</option>
                                                @if(sizeof($tailorList) > 0 && isset($tailorList))
                                                @foreach($tailorList as $person)
                                                <option value="{{$person->id}}">{{$person->name}}</option>
                                                @endforeach
                                                @endif
                                            </select>
                                            @if ($errors->has('tailor_id'))
                                            <p class="arror_text">{{ $errors->first('tailor_id') }}</p>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Measurement Type<sup>*<sup></label>
                                            <select name="body_type" id="body_type" >
                                                <option value="">Please select item</option>
                                                <option value="UB">Upper Body</option>
                                                <option value="LB">Lower Body</option>
                                                <option value="L">Length</option>
                                            </select>
                                            @if ($errors->has('body_type'))
                                            <p class="arror_text">{{ $errors->first('body_type') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Time in minutes (Ex.20,50,80) minutes<sup>*<sup></label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input type="number"
                                                min="1"
                                                step="1"
                                               onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                               title="Numbers only" name="time" id="time" value="" placeholder="Time in Minutes">
                                                @if ($errors->has('time'))
                                                <p class="arror_text">{{ $errors->first('time') }}</p>
                                            @endif
                                            </div>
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
            $('#measurement_time').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
