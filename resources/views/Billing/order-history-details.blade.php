@extends('layouts.main')
@section('title', 'Order History Details')

@section('main-content')
<section class="main_container_section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="content-area">
                    <a href="{{ route('customer-order-list') }}" class="back_arrow">
                        <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                    </a>
                    <div class="heading_box">
                        <div class="billing_customer_img">
                            <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                            <div>
                                <h3>Shubham</h3>
                                <p>Shub_001</p>
                                <p>9696858596</p>
                            </div>
                        </div>
                        <div class="date_filter_box mobile_responsive">
                            <a class="Outstanding_btn">
                                Outstanding Bal. : 1,00,000
                            </a>
                            <a href="{{ route('billing-history') }}" class="add_btn">
                                <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                Bill History
                            </a>

                            <div class="dropdown billing_history">
                                <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                    <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                </button>
                                <div class="dropdown-menu order_history_drop">
                                    <a href="{{ route('order-history') }}">
                                        <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                        Order History</a>
                                    <a href="{{ route('credit-bill') }}">
                                        <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                        Credit Bill</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="billing_order_details">
                        <h1>Order Details</h1>
                        <div class="row">
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Order No. <span>:</span></h3>
                                    <p>#0002</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Total Item <span>:</span></h3>
                                    <p>4</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Order Date <span>:</span></h3>
                                    <p class="text_color_green">11-01-2025</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Salesperson Name <span>:</span></h3>
                                    <p>Praveen</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Delivered Item <span>:</span></h3>
                                    <p>0</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Delivery Date <span>:</span></h3>
                                    <p class="text_color_green">11-01-2025 </p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Total for Delivery <span>:</span></h3>
                                    <p>2</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                            <div class="billing_cash_box btn_right">
                                <div style="display: flex;align-aitems:center;">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Amount</p>
                                        <h4>15000 </h4>
                                    </div>
                                </div>
                                <a class="view_btn" href="#">View Breakup</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                            <div class="billing_cash_box btn_right">
                                <div style="display: flex;align-aitems:center;">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Advance</p>
                                        <h4>11000</h4>
                                    </div>
                                </div>
                                <a class="view_btn" data-toggle="modal" data-target="#PayAdvance"
                                    style="background-color: #44A53B">Pay advance</a>
                            </div>
                        </div>
                        <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                            <div class="billing_cash_box billing_card_box">
                                <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                <div>
                                    <p>Pending Amount</p>
                                    <h4>₹4000.00</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    

                    <h1>Garment Details</h1>
                    <div id="main">
                        <div class="row">
                            <div class="col-md-6 col-sm-12">
                                <div class="accordion" id="faqGarment">
                                    <div class="card">
                                        <div class="garment_drop" id="ItemDetails">
                                            <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                data-target="#ItemDetail1" aria-expanded="true"
                                                aria-controls="ItemDetail1">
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
                                                        <p class="item_name">Item Name</p>
                                                        <p class="item_Shirt">Shirt</p>
                                                    </div>
                                                    <div class="item_name_box1">
                                                        <p class="item_name">MF ID</p>
                                                        <p class="item_Shirt">01MF29478</p>
                                                    </div>
                                                    <div class="item_name_box1">
                                                        <p class="item_name">Item ID</p>
                                                        <p class="item_Shirt">Sh_001</p>
                                                    </div>
                                                    <div class="item_name_box1">
                                                        <p class="item_name">Fabric Amount X Quantity</p>
                                                        <p class="item_Shirt">5000 X 2m</p>
                                                    </div>

                                                    <div class="item_name_box1">
                                                        <p class="item_name">Total Amount</p>
                                                        <p class="item_Shirt" style="color:#34C201;">11800.00</p>
                                                    </div>
                                                </div>
                                                <div class=" upload_Garment_image">
                                                    <div class="garment_img_box">
                                                        <div class="item_name_box1" style="border-right: none">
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
                                                    <div class="garment_img_box">
                                                        <div class="item_name_box1" style="border-right: none">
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
                                                </div>
                                                <div class="item_name_box mb-0 pb-3">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1 mb-3">
                                                                <p class="item_name">Stitching Amount</p>
                                                                <p class="item_Shirt">₹1000</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1 mb-3">
                                                                <p class="item_name">Embroidery Amount</p>
                                                                <p class="item_Shirt">₹1000</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1">
                                                                <p class="item_name">Extra Amount</p>
                                                                <p class="item_Shirt">₹1000</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1">
                                                                <p class="item_name">Total Amount</p>
                                                                <p class="item_Shirt">₹5000</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grand_total_box">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-6">
                                                            <p>Grand Total</p>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-6">
                                                            <p>5000</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
                           
                            <div class="col-md-6 col-sm-12">
                                <div class="accordion" id="faqGarment">
                                    <div class="card">
                                        <div class="garment_drop" id="ItemDetails2">
                                            <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                data-target="#ItemDetail2" aria-expanded="true"
                                                aria-controls="ItemDetail2">
                                                <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                    alt="Reports-icon" />
                                                Item Details (2)
                                            </a>
                                        </div>
                                        <div id="ItemDetail2" class="collapse show" aria-labelledby="ItemDetails2"
                                            data-parent="#faqGarment">
                                            <div class="card-body Garment_Details_box">
                                                <div class="item_name_box">
                                                    <div class="item_name_box1">
                                                        <p class="item_name">Item Name</p>
                                                        <p class="item_Shirt">Shirt</p>
                                                    </div>
                                                    <div class="item_name_box1">
                                                        <p class="item_name">MF ID</p>
                                                        <p class="item_Shirt">01MF29478</p>
                                                    </div>
                                                    <div class="item_name_box1">
                                                        <p class="item_name">Item ID</p>
                                                        <p class="item_Shirt">Sh_001</p>
                                                    </div>
                                                    <div class="item_name_box1">
                                                        <p class="item_name">Fabric Amount X Quantity</p>
                                                        <p class="item_Shirt">5000 X 2m</p>
                                                    </div>

                                                    <div class="item_name_box1">
                                                        <p class="item_name">Total Amount</p>
                                                        <p class="item_Shirt" style="color:#34C201;">11800.00</p>
                                                    </div>
                                                </div>
                                                <div class=" upload_Garment_image">
                                                    <div class="garment_img_box">
                                                        <div class="item_name_box1" style="border-right: none">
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
                                                    <div class="garment_img_box">
                                                        <div class="item_name_box1" style="border-right: none">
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
                                                </div>
                                                <div class="item_name_box mb-0 pb-3">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1 mb-3">
                                                                <p class="item_name">Stitching Amount</p>
                                                                <p class="item_Shirt">₹1000</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1 mb-3">
                                                                <p class="item_name">Embroidery Amount</p>
                                                                <p class="item_Shirt">₹1000</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1">
                                                                <p class="item_name">Extra Amount</p>
                                                                <p class="item_Shirt">₹1000</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="item_name_box1">
                                                                <p class="item_name">Total Amount</p>
                                                                <p class="item_Shirt">₹5000</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="grand_total_box">
                                                    <div class="row">
                                                        <div class="col-md-6 col-sm-6 col-6">
                                                            <p>Grand Total</p>
                                                        </div>
                                                        <div class="col-md-6 col-sm-6 col-6">
                                                            <p>5000</p>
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
            </div>
        </div>

    </div>
</section>
@endsection
