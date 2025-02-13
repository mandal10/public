@extends('layouts.main')
@section('title', 'Fabric Selling Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('fabric-selling') }}" class="back_arrow">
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


                        <div class="row mb-3 mt-4">
                            <div class="col-md-12">
                                <h1>Payment</h1>
                            </div>
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Total Amount</p>
                                            <h4>₹6000.00</h4>
                                        </div>
                                    </div>
                                    <a class="view_btn" href="#">Pay Amount</a>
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
                                                        
                                                    </div>
                                                   
                                                    <div class="grand_total_box">
                                                        <div class="row">
                                                            <div class="col-md-6 col-sm-6 col-6">
                                                                <p>Total Amount</p>
                                                            </div>
                                                            <div class="col-md-6 col-sm-6 col-6">
                                                                <p>11800.00</p>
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

            {{-- Outstanding Balance --}}
            <div class="modal" id="Outstanding">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Outstanding Balance</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="Outstanding_heading">
                                        <h3>Outstanding Balance</h3>
                                        <p>1,00,000</p>
                                    </div>

                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="billing_cash_box btn_right">
                                        <div style="display: flex;align-aitems:center;">
                                            <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                            <div>
                                                <p>Current Amount</p>
                                                <h4>₹15000</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 col-lg-6">
                                    <div class="billing_cash_box billing_outstanding_box">
                                        <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Credit Amount</p>
                                            <h4>₹85000</h4>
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
