@extends('layouts.main')
@section('title', 'Edit Garment Prep.')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('garment-prep-details') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Edit Garment Prep. Time</h1>
                        <form action="{{route('update-garment-prep',['id' => $garmentPrep->slug])}}" id="update_garmentPrep" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box" class="disabled_input">
                                        <label for="">Garment Name <sup>*</sup></label>
                                        <select name="garment_id" id="garment_id" disabled style="cursor: not-allowed;">
                                         <option value="">Please select item</option>
                                         @if(isset($items) && !empty($items))
                                         @foreach($items as $item)
                                         <option value="{{$item->id}}" {{$item->id == (isset($garmentPrep) ? $garmentPrep->garment_id : '') ? 'selected' : ''}}>{{$item->name}}</option>
                                         @endforeach
                                         @endif
                                     </select>
                                     @if ($errors->has('garment_id'))
                                     <p class="arror_text">{{ $errors->first('garment_id') }}</p>
                                 @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">

                                    <div class="input_box">
                                        <label for="">No. of garment per day<sup>*</sup></label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input type="number"
                                                min="1"
                                                step="1"
                                               onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                               title="Numbers only" name="total_garment" id="total_garment" value="{{isset($garmentPrep) ? $garmentPrep->total_garment : ''}}" placeholder="No. of Items per day">
                                                @if ($errors->has('total_garment'))
                                                    <p class="arror_text">{{ $errors->first('total_garment') }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Till Booked date<sup>*</sup></label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input class="btnCal-click" type="date" name="till_booked_date" id="till_booked_date"
                                                    placeholder="To Date" value="{{isset($garmentPrep) ? $garmentPrep->till_booked_date : ''}}">
                                                    @if ($errors->has('till_booked_date'))
                                                    <p class="arror_text">{{ $errors->first('till_booked_date') }}</p>
                                                @endif
                                            </div>
                                            <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}"
                                                alt="date icon">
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
            $('#update_garmentPrep').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
