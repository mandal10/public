@extends('layouts.main')
@section('title', 'Add Freight Hsn')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('hsn') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        @if (isset($hsnCodeIs))
                        <h1>Update HSN CODE</h1>
                        @else
                        <h1>Add HSN CODE</h1>
                        @endif
                            <form action="{{ isset($hsnCodeIs) ? route('add-update',['id' => $hsnCodeIs->slug]) : route('add-update')}}" method="POST" enctype="multipart/form-data" id="measurement_time">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">HSN Code<sup>*<sup></label>
                                           <input type="text" name="hsn" id="hsn" value="{{isset($hsnCodeIs) ? $hsnCodeIs->hsn : ''}}" placeholder="HSN Code" required>
                                            @if ($errors->has('hsn'))
                                            <p class="arror_text">{{ $errors->first('hsn') }}</p>
                                        @endif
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
