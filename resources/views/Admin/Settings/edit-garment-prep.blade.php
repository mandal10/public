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
                        <form action="" method="">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Garment Name</label>
                                        {{-- <select name=''>
                                            <option value='option-1'
                                                data-src="https://thecentaurusconsulting.com/wp-content/themes/persist-pro/images/digitai-icon04.png">
                                                Shirt</option>
                                            <option value='option-2'
                                                data-src="https://gomilestone.com/wp-content/uploads/2023/12/whatsapp.png">
                                                Pent</option>
                                            <option value='option-3'
                                                data-src="	https://themejunction.net/html/pipex/demo/assets/images/testimonial/test-1.png">
                                                Coat</option>
                                            <option value='option-3'
                                                data-src="	https://themejunction.net/html/pipex/demo/assets/images/testimonial/test-1.png">
                                                Suit</option>
                                        </select> --}}
                                        <input type="text" name="name" id="name"
                                        placeholder="Garment Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">


                                    <div class="input_box">
                                        <label for="">Timing</label>
                                        <div class="filter_date mr-0">
                                            <div class="btnCal-wrp add_coupon_input">
                                                <input class="btnCal-click" type="time" name="time" id="time"
                                                    placeholder="To Date">
                                            </div>
                                            <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}"
                                                alt="date icon">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Till Booked date</label>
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
                                <div class="col-lg-12 col-md-12 col-sm-12 right_btn_box">
                                    <button class="save_btn" type="submit">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1-rc.1/css/select2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.1-rc.1/js/select2.min.js"></script>
    <script>
        function formatState(state) {
            if (!state.id) {
                return state.text;
            }
            var $state = $(
                '<span><img src="' + $(state.element).attr('data-src') + '" class="img-flag" /> ' + state.text +
                '</span>'
            );
            return $state;
        };
        $('select').select2({
            minimumResultsForSearch: Infinity,
            templateResult: formatState,
            templateSelection: formatState
        });
    </script> --}}
@endsection
