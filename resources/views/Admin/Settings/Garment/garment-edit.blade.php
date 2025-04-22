@extends('layouts.main')
@section('title', 'Edit Garment')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('garment') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Edit Garment</h1>
                        <form action="{{route('update-item',['id' => $item->slug])}}" method="POST" id="edit-item" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        @if(isset($item) && ($item->image == null || $item->image == ''))
                                        <img  src="{{asset('assets\images\user-img.png')}}"  alt="">
                                        @else
                                        <img src="{{isset($item) ? App\Services\UploadImage::getExistsSignedUrl($item->image) : url('/assets/images/profile.jpg') }} "alt="Profile Image" onclick="imageEnlarge(this.src)" style="cursor: pointer" >
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Garment Name</label>
                                        <input type="text" name="name" id="name"
                                        placeholder="Garment Name" value="{{ old('name', isset($item) ? $item->name : '' )}}">
                                        @if ($errors->has('name'))
                                        <p class="arror_text">{{ $errors->first('name') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Measurement Type<sup>*<sup></label>
                                            <select name="body_type" id="body_type">
                                                <option value="">Please select item</option>
                                                <option value="UB" {{isset($item) && $item->body_type == "UB" ? 'selected' : ''}}>Upper Body</option>
                                                <option value="LB" {{isset($item) && $item->body_type == "LB" ? 'selected' : ''}}>Lower Body</option>
                                                {{-- <option value="L" {{isset($item) && $item->body_type == "L" ? 'selected' : ''}}>Length</option> --}}
                                            </select>
                                            @if ($errors->has('body_type'))
                                            <p class="arror_text">{{ $errors->first('body_type') }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price - Customer</label>
                                        <input type="number"
                                        min="1"
                                        step="1"
                                       onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                       title="Numbers only" name="customer_stiching_price" id="customer_stiching_price"
                                            placeholder="Stitching Price Customer" value="{{ old('customer_stiching_price', isset($item) ? $item->customer_stiching_price : '' )}}">
                                            @if ($errors->has('customer_stiching_price'))
                                            <p class="arror_text">{{ $errors->first('customer_stiching_price') }}</p>
                                            @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price - Tailor</label>
                                        <input type="number"
                                        min="1"
                                        step="1"
                                       onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                       title="Numbers only" name="tailor_stiching_price" id="tailor_stiching_price"
                                            placeholder="Stitching Price Tailor" value="{{ old('tailor_stiching_price', isset($item) ? $item->tailor_stiching_price : '' )}}">
                                            @if ($errors->has('tailor_stiching_price'))
                                            <p class="arror_text">{{ $errors->first('tailor_stiching_price') }}</p>
                                            @endif
                                    </div>
                                </div>
                                <input type="hidden" name="slug" value="{{isset($item) ? $item->slug : ''}}">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Upload Garment Image (Max file size : 1MB)<sup>*</sup></label>
                                        <div class="br-upload">
                                            <label class="upload-label" for="single-file">
                                                <img class="upload-label-icon"
                                                    src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                                <div class="select_img_pro">
                                                    <h4>Select File</h4>
                                                </div>
                                            </label>
                                            <input onchange="preview(this)" class="upload-input" id="single-file" name="profile" type="file" aria-hidden="null" accept="image/png, image/jpeg, image/jpg"
                                            aria-label="enviar arquivo" />
                                            <img id="frame" class="img-preview" src=""/>
                                        <div class="upload-list"></div>
                                        <div id="file-name"></div>
                                            @if(isset($item) && ($item->image == null || $item->image == ''))
                                            <img class="signed_url" src="{{asset('assets\images\user-img.png')}}" style="height: 50px;width:50px;border-radius:50%" alt="">
                                            @else
                                            <img class="signed_url"  src="{{App\Services\UploadImage::getExistsSignedUrl($item->image)}}" style="height: 50px;width:50px;cursor:pointer;border-radius:50%" alt="" onclick="imageEnlarge(this.src)" style="cursor: pointer" >
                                            @endif
                                            @if ($errors->has('profile'))
                                            <p class="arror_text">{{ $errors->first('profile') }}</p>
                                            @endif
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
    <script type="text/javascript" charset="utf-8">
        function preview(that) {
         $("#frame").css("display", "block");
          frame.src=URL.createObjectURL(event.target.files[0]);
          $("#file-name").text(that.files[0].name);
      }
      </script>
    <script>
        $(function() {
            $('#edit-item').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
