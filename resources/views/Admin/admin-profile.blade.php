@extends('layouts.main')
@section('title', 'Profile')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Profile</h1>
                        <form action="">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="profile_image_box">
                                        <img src="{{ url('/assets/images/profile.jpg') }}" alt="Profile Image">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Name <sup>*</sup></label>
                                        <input type="text" name="name" id="name" placeholder="Enter Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Email ID <sup>*</sup></label>
                                        <input type="email" name="email" id="email" placeholder="Enter Email ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Mobile Number <sup>*</sup></label>
                                        <input type="text" name="number" id="number" placeholder="Enter Number">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Upload Profile Image<sup>*</sup></label>
                                        <div class="br-upload">
                                            <label class="upload-label" for="single-file">
                                                <img class="upload-label-icon"
                                                    src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                                <div class="select_img_pro">
                                                    <h4>Select File</h4>
                                                    <p>File size should be less then 10MB</p>
                                                </div>
                                            </label>
                                            <input class="upload-input" id="single-file" type="file" aria-hidden="null"
                                                aria-label="enviar arquivo" />
                                            <div class="upload-list"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-8 col-md-12 col-sm-12 right_btn_box">
                                    <button class="save_btn" type="submit">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
