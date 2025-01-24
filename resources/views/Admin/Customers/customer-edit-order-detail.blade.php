@extends('layouts.main')
@section('title', 'Customer Edit Order Detail')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('customer-all-order') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Order ID - #0002 - Edit</h1>
                            <div class="scanner_qr">
                                <img src="{{ url('/assets/images/scanner.png') }}" alt="Scanner">
                            </div>
                        </div>
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">MF ID <sup>*</sup></label>
                                        <input type="text" name="mfid" id="mfid" placeholder="MF ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesmen Name</label>
                                        <input type="text" name="salesmen" id="salesmen" placeholder="Salesmen Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric In/Out</label>
                                        <input type="text" name="fabric" id="fabric" placeholder="Fabric">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric Quantity</label>
                                        <input type="text" name="fabricQuantity" id="fabricQuantity"
                                            placeholder="Fabric Quantity">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric Amount</label>
                                        <input type="text" name="fabricAmount" id="fabricAmount"
                                            placeholder="Fabric Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric Quantity Avail. in stock</label>
                                        <input type="text" name="fabric" id="fabric"
                                            placeholder="Fabric Avail. Stock">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Embroidery Amount</label>
                                        <input type="text" name="embroidery" id="embroidery"
                                            placeholder="Embroidery Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Button Number</label>
                                        <input type="text" name="buttonNumber" id="buttonNumber"
                                            placeholder="Button Number">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="text" name="deliveryDate" id="deliveryDate"
                                            placeholder="Delivery Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Booking Date</label>
                                        <input type="text" name="bookingDate" id="bookingDate"
                                            placeholder="Booking Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price</label>
                                        <input type="text" name="stitching" id="stitching" placeholder="Stitching Price">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Advance Amount</label>
                                        <input type="text" name="advance" id="advance" placeholder="Advance Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Extra Amount</label>
                                        <input type="text" name="extra" id="extra" placeholder="Extra Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="total" id="total" placeholder="Total Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box Good_Quality">
                                        <div>
                                            <label for="">Good Quality</label>
                                            <label class="switch_togal">
                                                <input class="switch_togal_input" type="checkbox" checked>
                                                <span class="slider_togal round"></span>
                                            </label>
                                        </div>
                                        <div>
                                            <label for="">Kacha Try</label>
                                            <label class="switch_togal">
                                                <input class="switch_togal_input" type="checkbox" checked>
                                                <span class="slider_togal round"></span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <div id="main">
                                    <div class="accordion" id="faqGarment">
                                        <div class="card">
                                            <div class="garment_drop" id="GarmentDetails1">
                                                <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                    data-target="#Garment1" aria-expanded="true"
                                                    aria-controls="Garment1">
                                                    <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                        alt="Reports-icon" />
                                                    Garment Details (1)
                                                </a>
                                            </div>
                                            <div id="Garment1" class="collapse" aria-labelledby="GarmentDetails1"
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
                                                    <div class="Upper_body_Measurement_box">
                                                        <p>Upper body Measurement</p>
                                                        <div class="item_name_box">
                                                            <div class="upper_size_box">
                                                                <p class="size_name">BL</p>
                                                                <p class="size_no">40</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">SL</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">S. SL</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">SH</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">N</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">C</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">LC</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">W</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">H</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">AC</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">B</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">BC</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">RB</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">SB</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">RS</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">LS</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">E</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="Upper_body_Measurement_box">
                                                        <p>Lower body Measurement</p>
                                                        <div class="item_name_box mb-0">
                                                            <div class="upper_size_box">
                                                                <p class="size_name">L</p>
                                                                <p class="size_no">40</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">IL</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">W</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">H</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">C</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">B</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">S</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">TH</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">K</p>
                                                                <p class="size_no">00</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card">
                                            <div class="garment_drop" id="GarmentDetails2">
                                                <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                    data-target="#Garment2" aria-expanded="true"
                                                    aria-controls="Garment2">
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
                                                    <div class="Upper_body_Measurement_box">
                                                        <p>Upper body Measurement</p>
                                                        <div class="item_name_box">
                                                            <div class="upper_size_box">
                                                                <p class="size_name">BL</p>
                                                                <p class="size_no">40</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">SL</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">S. SL</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">SH</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">N</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">C</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">LC</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">W</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">H</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">AC</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">B</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">BC</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">RB</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">SB</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">RS</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">LS</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">E</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="Upper_body_Measurement_box">
                                                        <p>Lower body Measurement</p>
                                                        <div class="item_name_box mb-0">
                                                            <div class="upper_size_box">
                                                                <p class="size_name">L</p>
                                                                <p class="size_no">40</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">IL</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">W</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">H</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">C</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">B</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">S</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">TH</p>
                                                                <p class="size_no">00</p>
                                                            </div>
                                                            <div class="upper_size_box">
                                                                <p class="size_name">K</p>
                                                                <p class="size_no">00</p>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 col-md-12 col-sm-12 right_btn_box">
                                <button class="save_btn" type="submit">Save</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
