@extends('layouts.main')
@section('title', 'User Edit')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('user') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Edit User</h1>
                        <form action="{{route('update-user',['id' => $user->slug])}}" id="edit-user" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        @if(isset($user) && ($user->avtar == null || $user->avtar == ''))
                                        <img  src="{{asset('assets\images\user-img.png')}}"  alt="">
                                        @else
                                        <img src="{{isset($user) ? App\Services\UploadImage::getExistsSignedUrl($user->avtar) : url('/assets/images/profile.jpg') }} "alt="Profile Image">
                                        @endif
                                    </div>
                                </div>
                                <input type="hidden" name="slug" value="{{isset($user) ? $user->slug : ''}}">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Name</label>
                                        <input type="text" name="name" id="name" placeholder="Enter Name" value="{{isset($user) ? $user->name : ''}}">
                                        @if ($errors->has('name'))
                                        <p class="arror_text">{{ $errors->first('name') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Email</label>
                                        <input type="text" name="email" id="email" placeholder="Enter Email" value="{{isset($user) ? $user->email : ''}}">
                                        @if ($errors->has('email'))
                                        <p class="arror_text">{{ $errors->first('email') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">User Name <sup>*</sup></label>
                                        <input type="text" name="username" id="username" placeholder="Enter Name" value="{{isset($user) ? $user->username : ''}}">
                                        @if ($errors->has('username'))
                                        <p class="arror_text">{{ $errors->first('username') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Mobile Number <sup>*</sup></label>
                                        <input type="tel" maxlength="10" 
                                            pattern="\d{10}" 
                                            title="Ten numbers"
                                            autocomplete="off" name="contact" id="number" placeholder="Enter Number" value="{{isset($user) ? $user->contact : ''}}">
                                        @if ($errors->has('contact'))
                                        <p class="arror_text">{{ $errors->first('contact') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Password</label>
                                        <input type="text" name="password" id="password" placeholder="Enter Password">
                                        @if ($errors->has('password'))
                                        <p class="arror_text">{{ $errors->first('password') }}</p>
                                    @endif
                                    </div>
                                </div>
                              
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Role <sup>*</sup></label>
                                        <select name="role" id="role">
                                            <option value="">Please select role</option>
                                            @if(isset($roles) && !empty($roles))
                                            @foreach($roles as $item)
                                            <option value="{{$item->id}}" {{$item->id == (isset($user) ? $user->role_id : '') ? 'selected' : ''}}>{{$item->name}}</option>
                                            @endforeach
                                            @endif
                                        </select>
                                        @if ($errors->has('role'))
                                        <p class="arror_text">{{ $errors->first('role') }}</p>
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
                                                </div>
                                            </label>
                                            <input onchange="preview(this)" class="upload-input" id="single-file" name="profile" type="file" aria-hidden="null" accept="image/png, image/jpeg, image/jpg"
                                                aria-label="enviar arquivo" />
                                                <img id="frame" class="img-preview" src=""/>
                                            <div class="upload-list"></div>
                                            <div id="file-name"></div>
                                            @if(isset($user) && ($user->avtar == null || $user->avtar == ''))
                                           No Image
                                            @else
                                            <img class="signed_url"  src="{{App\Services\UploadImage::getExistsSignedUrl($user->avtar)}}" style="height: 50px;width:50px;cursor:pointer;border-radius:50%;" alt="" onclick="imageEnlarge(this.src)">
                                            @endif
                                            @if ($errors->has('profile'))
                                            <p class="arror_text">{{ $errors->first('profile') }}</p>
                                           @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-6 col-sm-6 right_btn_box">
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
            $('#edit-user').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
    });
        });
    </script>
@endsection
