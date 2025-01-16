@extends('layouts.main')
@section('title', 'Inventory View')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Inventory View</h1>
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Company Name <sup>*</sup></label>
                                    <input type="text" name="name" id="name" placeholder="Company Name">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Bill No <sup>*</sup></label>
                                    <input type="email" name="email" id="email" placeholder="Bill No">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Item Name <sup>*</sup></label>
                                    <input type="text" name="number" id="number" placeholder="Item Name">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">MF ID <sup>*</sup></label>
                                    <input type="text" name="number" id="number" placeholder="MF ID">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Article No <sup>*</sup></label>
                                    <input type="text" name="number" id="number" placeholder="Article No">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Quantity (meters) <sup>*</sup></label>
                                    <input type="text" name="number" id="number" placeholder="Quantity meters">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Min Level </label>
                                    <input type="text" name="number" id="number" placeholder="Min Level">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Buying Price <sup>*</sup></label>
                                    <input type="text" name="number" id="number" placeholder="Buying Price">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Selling Price <sup>*</sup></label>
                                    <input type="text" name="number" id="number" placeholder="Selling Price">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Margin ( By Times)</label>
                                    <input type="text" name="number" id="number" placeholder="Margin By Times">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Margin ( By Amount )</label>
                                    <input type="text" name="number" id="number" placeholder="Margin By Amount">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Block No.</label>
                                    <input type="text" name="number" id="number" placeholder="Block No.">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Total Value (on selling price)</label>
                                    <input type="text" name="number" id="number" placeholder="Total Value">
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="input_box">
                                    <label for="">Images</label>
                                    <div class="upload_img_show">
                                        <img src="{{url('/assets/images/profile2.jpg')}}" alt="Images">
                                        <img src="{{url('/assets/images/profile1.jpg')}}" alt="Images">
                                        <img src="{{url('/assets/images/admin-img.png')}}" alt="Images">
                                        <img src="{{url('/assets/images/profile.jpg')}}" alt="Images">
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-4 col-md-12 col-sm-12 right_btn_box">
                                <button class="save_btn" type="submit">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
