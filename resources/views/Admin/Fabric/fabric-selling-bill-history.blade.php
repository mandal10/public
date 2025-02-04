@extends('layouts.main')
@section('title', 'Fabric Selling Bill History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('fabric-selling-view') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Bill History</h1>
                        </div>
                        <div id="main">
                            <div class="accordion" id="faqGarment">
                                <div class="card">
                                    <div class="garment_drop" id="ItemDetails">
                                        <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                            data-target="#ItemDetail1" aria-expanded="true" aria-controls="ItemDetail1">
                                            <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                alt="Reports-icon" />
                                            Item Details (1)
                                        </a>
                                    </div>
                                    <div id="ItemDetail1" class="collapse show" aria-labelledby="ItemDetails"
                                        data-parent="#faqGarment">
                                        <div class="card-body Garment_Details_box">
                                            <div class="item_name_box">
                                                <div class="item_name_box1">
                                                    <p class="item_name">MFID*</p>
                                                    <p class="item_Shirt">01MF29478</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Article No.*</p>
                                                    <p class="item_Shirt">29478KT</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric Quantity</p>
                                                    <p class="item_Shirt">12</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric Amount</p>
                                                    <p class="item_Shirt">6000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt">6000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Discount</p>
                                                    <p class="item_Shirt">-100</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt" style="color:#34C201;">11800.00</p>
                                                </div>
                                            </div>
                                            <div class=" upload_Garment_image">
                                                <div class="garment_img_box">
                                                    <div class="item_name_box1 mb-0" style="border-right: none">
                                                        <label for="">Fabric Images</label>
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

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item_history_main_box">
                            <h1>Item History</h1>
                            <div class="item_history_box">
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>Customer created by Avneesh</h3>
                                        <p>11-12-2024, 11:36am </p>
                                    </div>
                                </div>
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>Order created by Avneesh</h3>
                                        <p>11-12-2024, 11:36am </p>
                                    </div>
                                </div>
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>Billing of Order id #1234 </h3>
                                        <p>11-12-2024, 11:36am </p>
                                    </div>
                                </div>
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>Order Received by Inventory</h3>
                                        <p>11-12-2024, 11:36am </p>
                                    </div>
                                </div>
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>Measurement assigned to Praveen</h3>
                                        <p>11-12-2024, 11:36am </p>
                                    </div>
                                </div>
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>Measurement done by Praveen</h3>
                                        <p>11-12-2024, 11:36am </p>
                                    </div>
                                </div>
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>Fabric collector assigned</h3>
                                        <p>11-12-2024, 11:36am </p>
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
