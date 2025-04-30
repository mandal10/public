@extends('layouts.main')
@section('title', 'User Add')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('user') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Add User</h1>
                        <form action="{{route('user-create')}}" method="POST" enctype="multipart/form-data" id="add-user">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/user-img.png') }}" alt="Profile Image">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Name</label>
                                        <input type="text" name="name" id="name" placeholder="Enter Name" value="{{old('name')}}">
                                        @if ($errors->has('name'))
                                        <p class="arror_text">{{ $errors->first('name') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Email</label>
                                        <input type="text" name="email" id="email" placeholder="Enter Email" value="{{old('email')}}">
                                        @if ($errors->has('email'))
                                        <p class="arror_text">{{ $errors->first('email') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">User Name <sup>*</sup></label>
                                        <input type="text" name="username" id="username" placeholder="Enter Name" value="{{ old('username') }}">
                                        @if ($errors->has('username'))
                                        <p class="arror_text">{{ $errors->first('username') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Mobile Number <sup>*</sup></label>
                                        <input type="tel" maxlength="10" name="contact" id="contact" placeholder="Enter Number" value="{{ old('contact') }}">
                                        @if ($errors->has('contact'))
                                        <p class="arror_text">{{ $errors->first('contact') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Password <sup>*</sup></label>
                                        <input type="text" name="password" id="password" placeholder="Enter Password" value="{{ old('password') }}">
                                        @if ($errors->has('password'))
                                        <p class="arror_text">{{ $errors->first('password') }}</p>
                                    @endif
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Role <sup>*</sup></label>
                                        <select name="role" id="role" value="{{ old('role') }}">
                                            <option value="">Please select role</option>
                                            @if(isset($roles) && !empty($roles))
                                            @foreach($roles as $item)
                                            <option value="{{$item->id}}">{{$item->name}}</option>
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
                                                    {{-- <p>File size should be less then 1MB</p> --}}
                                                </div>
                                            </label>
                                            <input onchange="preview(this)" class="upload-input" id="single-file" name="profile" type="file" aria-hidden="null" accept="image/png, image/jpeg, image/jpg"
                                            aria-label="enviar arquivo" />
                                            <img id="frame" class="img-preview" src=""/>
                                            <div class="upload-list"></div>
                                            <div id="file-name"></div>
                                            @if ($errors->has('profile'))
                                            <p class="arror_text">{{ $errors->first('profile') }}</p>
                                        @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-6 col-sm-6 right_btn_box">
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
    <script type="text/javascript" charset="utf-8">
        function preview(that) {
         $("#frame").css("display", "block");
          frame.src=URL.createObjectURL(event.target.files[0]);
          $("#file-name").text(that.files[0].name);
      }
      </script>
<script>
    $(function() {
        $('#add-user').submit(function(event) {
             event.preventDefault();
             $(this).find('.FormSubmitBtn').prop('disabled', true);
             $(this).find('#loader').css('display', 'block');
           this.submit();
});
    });
</script>
@endsection
