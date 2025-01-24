@extends('layouts.main')
@section('title', 'Running Order Edit Detail')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('order') }}" class="back_arrow">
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
                                        <label for="">Order ID</label>
                                        <input type="text" name="order" id="order" placeholder="Order ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer ID</label>
                                        <input type="text" name="customer" id="customer" placeholder="Customer ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer Name</label>
                                        <input type="text" name="customerName" id="customerName" placeholder="Customer Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer M. No.</label>
                                        <input type="text" name="number" id="number"
                                            placeholder="Customer M. No.">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="amount" id="amount"
                                            placeholder="Total Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Paid Amount</label>
                                        <input type="text" name="paidAmount" id="paidAmount"
                                            placeholder="Paid Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Due Amount</label>
                                        <input type="text" name="dueAmount" id="dueAmount"
                                            placeholder="Due Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Date</label>
                                        <input type="date" name="date" id="date"
                                            placeholder="15/10/2024">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="date" name="deliveryDate" id="deliveryDate"
                                            placeholder="Delivery Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total No. of Garments</label>
                                        <input type="text" name="garments" id="garments"
                                            placeholder="Total No. Garments">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesman Name</label>
                                        <input type="text" name="name" id="name" placeholder="Salesman Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Status</label>
                                        <input type="text" name="status" id="status" placeholder="Order Status">
                                    </div>
                                </div>
                               
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <div id="main">
                                    <div class="accordion" id="faqGarment">
                                        <div class="card">
                                            <div class="garment_drop" id="RunningOrder">
                                                <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                    data-target="#RunningOrder1-tab" aria-expanded="true"
                                                    aria-controls="RunningOrder1-tab">
                                                    <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                        alt="Reports-icon" />
                                                    Garment Details (1)
                                                </a>
                                            </div>
                                            <div id="RunningOrder1-tab" class="collapse" aria-labelledby="RunningOrder"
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
                                            <div class="garment_drop" id="RunningOrder1">
                                                <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                    data-target="#RunningOrder2-tab" aria-expanded="true"
                                                    aria-controls="RunningOrder2-tab">
                                                    <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                        alt="settings-icon" />
                                                    Garment Details (2)
                                                </a>
                                            </div>

                                            <div id="RunningOrder2-tab" class="collapse" aria-labelledby="RunningOrder1"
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
