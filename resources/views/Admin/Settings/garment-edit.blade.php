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
                                        <input type="text" name="name" id="name"
                                        placeholder="Garment Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price - Customer</label>
                                        <input type="text" name="username" id="username"
                                            placeholder="Stitching Price Customer">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price - Tailor</label>
                                        <input type="text" name="contact" id="contact"
                                            placeholder="Stitching Price Tailor">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Upload Garment Image (Max file size : 1MB)<sup>*</sup></label>
                                        <div class="br-upload">
                                            <label class="upload-label" for="single-file">
                                                <img class="upload-label-icon"
                                                    src="{{ url('/assets/images/select-icon.svg') }}" alt="Profile Image">
                                                <div class="select_img_pro">
                                                    <h4>Select File</h4>
                                                    <p>File size should be less then 1MB</p>
                                                </div>
                                            </label>
                                            <input class="upload-input" id="single-file" name="profile" type="file"
                                                aria-hidden="null" aria-label="enviar arquivo" />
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

@endsection
