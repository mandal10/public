@extends('layouts.main')
@section('title', 'Edit Measurement Time')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('measurement') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Edit Measurement Time</h1>
                        <form action="{{route('update-measurement-time',['id' => $measurementTimeData->slug])}}" method="POST" id="update_time" enctype="multipart/form-data">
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
                                            <select name="tailor_id" id="tailor_id" disabled style="cursor: not-allowed">
                                                <option value="">Please select tailor</option>
                                                @if(sizeof($tailorList) > 0 && isset($tailorList))
                                                @foreach($tailorList as $person)
                                                <option value="{{$person->id}}" {{isset($measurementTimeData->measurmentPerson) && $measurementTimeData->measurmentPerson->id == $person->id ? 'selected' : ''}}>{{$person->name}}</option>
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
                                            <select name="body_type" id="body_type" disabled style="cursor: not-allowed">
                                                <option value="">Please select item</option>
                                                <option value="UB" {{isset($measurementTimeData) && $measurementTimeData->body_type == "UB" ? 'selected' : ''}}>Upper Body</option>
                                                <option value="LB" {{isset($measurementTimeData) && $measurementTimeData->body_type == "LB" ? 'selected' : ''}}>Lower Body</option>
                                                <option value="L" {{isset($measurementTimeData) && $measurementTimeData->body_type == "L" ? 'selected' : ''}}>Length</option>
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
                                               title="Numbers only" name="time" id="time"  placeholder="Time in Minutes" value="{{isset($measurementTimeData) ? $measurementTimeData->time : ''}}">
                                                @if ($errors->has('time'))
                                                <p class="arror_text">{{ $errors->first('time') }}</p>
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
            $('#update_time').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
           });
        });
    </script>
@endsection
