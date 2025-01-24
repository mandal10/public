@extends('layouts.main')
@section('title', 'Delayed Order View')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('delayed-order') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Order ID - #0002 - View</h1>
                        </div>
                        <div id="main">
                            <div class="accordion" id="faqGarment">
                                <div class="card">
                                    <div class="garment_drop" id="GarmentDetails1">
                                        <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                            data-target="#Garment1" aria-expanded="true" aria-controls="Garment1">
                                            <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                alt="Reports-icon" />
                                            Garment Details (1)
                                        </a>
                                    </div>
                                    <div id="Garment1" class="collapse show" aria-labelledby="GarmentDetails1"
                                        data-parent="#faqGarment">
                                        <div class="card-body Garment_Details_box">
                                            <div class="item_name_box">
                                                <div class="item_name_box1">
                                                    <p class="item_name">Item name</p>
                                                    <p class="item_Shirt">Shirt</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric ID</p>
                                                    <p class="item_Shirt">01MF29478</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Delivery Date</p>
                                                    <p class="item_Shirt">05/11/2024</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric Amount X Quantity</p>
                                                    <p class="item_Shirt">5000 X 2m</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt" style="color: #44A53B">₹10000</p>
                                                </div>
                                            </div>
                                            <div class=" upload_Garment_image">
                                                <div class="garment_img_box">
                                                    <div class="item_name_box1 mb-0">
                                                        <label for="">Garment Photos</label>
                                                        <div class="upload_Garment_img">
                                                            <img src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Images">
                                                            <img src="{{ url('/assets/images/profile1.jpg') }}"
                                                                alt="Images">
                                                            <img src="{{ url('/assets/images/admin-img.png') }}"
                                                                alt="Images">
                                                            <img src="{{ url('/assets/images/profile.jpg') }}"
                                                                alt="Images">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item_name_box1 voice_box">
                                                    <div class="input_box mb-0">
                                                        <label for="">Voice Note</label>
                                                        <audio class="audio_box" controls>
                                                            <source
                                                                src="http://commondatastorage.googleapis.com/codeskulptor-assets/week7-bounce.m4a"
                                                                type="audio/mpeg">
                                                        </audio>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="item_name_box">
                                                <div class="item_name_box1">
                                                    <p class="item_name">Stitching Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Embroidery Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Grand Total</p>
                                                    <p class="item_Shirt" style="color: #44A53B">₹5000</p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="garment_drop" id="GarmentDetails2">
                                        <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                            data-target="#Garment2" aria-expanded="true" aria-controls="Garment2">
                                            <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                alt="settings-icon" />
                                            Garment Details (2)
                                        </a>
                                    </div>

                                    <div id="Garment2" class="collapse" aria-labelledby="GarmentDetails2"
                                        data-parent="#faqGarment">
                                        <div class="card-body Garment_Details_box">
                                            <div class="item_name_box">
                                                <div class="item_name_box1">
                                                    <p class="item_name">Item name</p>
                                                    <p class="item_Shirt">Shirt</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric ID</p>
                                                    <p class="item_Shirt">01MF29478</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Delivery Date</p>
                                                    <p class="item_Shirt">05/11/2024</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric Amount X Quantity</p>
                                                    <p class="item_Shirt">5000 X 2m</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt" style="color: #44A53B">₹10000</p>
                                                </div>
                                            </div>
                                            <div class=" upload_Garment_image">
                                                <div class="garment_img_box">
                                                    <div class="item_name_box1 mb-0">
                                                        <label for="">Garment Photos</label>
                                                        <div class="upload_Garment_img">
                                                            <img src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Images">
                                                            <img src="{{ url('/assets/images/profile1.jpg') }}"
                                                                alt="Images">
                                                            <img src="{{ url('/assets/images/admin-img.png') }}"
                                                                alt="Images">
                                                            <img src="{{ url('/assets/images/profile.jpg') }}"
                                                                alt="Images">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="item_name_box1 voice_box">
                                                    <div class="input_box mb-0">
                                                        <label for="">Voice Note</label>
                                                        <audio class="audio_box" controls>
                                                            <source
                                                                src="http://commondatastorage.googleapis.com/codeskulptor-assets/week7-bounce.m4a"
                                                                type="audio/mpeg">
                                                        </audio>
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="item_name_box">
                                                <div class="item_name_box1">
                                                    <p class="item_name">Stitching Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Embroidery Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Grand Total</p>
                                                    <p class="item_Shirt" style="color: #44A53B">₹5000</p>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
