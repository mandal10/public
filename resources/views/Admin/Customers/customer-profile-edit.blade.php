@extends('layouts.main')
@section('title', 'Customer Profile')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Customer Profile</h1>
                        <form action="{{route('updateCustomer',['id' => $customer->slug])}}" method="POST" id="customerUpdate" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        @if(isset($customer) && ($customer->avtar == null || $customer->avtar == ''))
                                        <img  src="{{asset('assets\images\user-img.png')}}"  alt="">
                                        @else
                                        <img src="{{isset($customer) ? App\Services\UploadImage::getExistsSignedUrl($customer->avtar) : url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                        @endif
                                    </div>
                                </div>
                                <input type="hidden" name="slug" id="slug" value="{{isset($customer) ? $customer->slug : ''}}">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer Name <sup>*</sup></label>
                                        <input type="text" name="name" id="name" placeholder="Customer Name"
                                        value="{{ old('name',isset($customer->name) ? $customer->name : '' )}}">
                                        @if ($errors->has('name'))
                                        <p class="arror_text">{{ $errors->first('name') }}</p>
                                       @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer ID <sup>*</sup></label>
                                        <input type="text" class="disabled_input" name="customer_id" id="customer_id" placeholder="Customer ID"   value="{{ old('customer_id',isset($customer->customer_id) ? $customer->customer_id : '' )}}" readonly>
                                        @if ($errors->has('customer_id'))
                                        <p class="arror_text">{{ $errors->first('customer_id') }}</p>
                                       @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer M. No. <sup>*</sup></label>
                                        <input type="tel" maxlength="10"
                                        pattern="\d{10}" 
                                        title="Ten numbers"
                                        autocomplete="off" name="contact" id="contact" placeholder="Customer M. No."   value="{{ old('contact',isset($customer->contact) ? $customer->contact : '' )}}">
                                        @if ($errors->has('contact'))
                                        <p class="arror_text">{{ $errors->first('contact') }}</p>
                                       @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Upload Profile Image (Max file size : 1MB)<sup>*</sup></label>
                                        <div class="br-upload">
                                            <label class="upload-label" for="single-file">
                                                <img class="upload-label-icon"
                                                    src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                                <div class="select_img_pro">
                                                    <h4>Select File</h4>
                                                    {{-- <p>File size should be less then 10MB</p> --}}
                                                </div>
                                            </label>
                                            <input onchange="preview(this)" class="upload-input" id="single-file" name="profile" type="file" aria-hidden="null" accept="image/png, image/jpeg, image/jpg"
                                                aria-label="enviar arquivo" />
                                                <img id="frame" class="img-preview" src=""/>
                                            <div class="upload-list"></div>
                                            <div id="file-name"></div>
                                            @if(isset($customer) && ($customer->avtar == null || $customer->avtar == ''))
                                                No Image
                                            @else
                                            <img class="signed_url" onclick="imageEnlarge(this.src)"  src="{{App\Services\UploadImage::getExistsSignedUrl($customer->avtar)}}" style="height: 50px;width:50px;border-radius:50%;cursor:pointer" alt="">
                                            @endif
                                            @if ($errors->has('profile'))
                                            <p class="arror_text">{{ $errors->first('profile') }}</p>
                                        @endif
                                            <div class="upload-list"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-12 col-sm-12 right_btn_box">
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
        <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
            </div>
        </div>
    </section>
    <script>
          function imageEnlarge(src)
        {
            $("#modalImage").attr("src",src);
            $("#openImageEnlarge").click();
        }
       </script>
    </script>
    <script type="text/javascript" charset="utf-8">
        function preview(that) {
         $("#frame").css("display", "block");
          frame.src=URL.createObjectURL(event.target.files[0]);
          $("#file-name").text(that.files[0].name);
      }
      </script>
    <script>
        $(function() {
            $('#customerUpdate').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
        </script>
@endsection
