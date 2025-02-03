@extends('layouts.main')
@section('title', 'Fabric Selling View Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ url('admin/fabric-selling') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Piyush Singh - Orders</h1>
                            <div class="date_filter_box">
                                <a class="call_text" href="tel:+91 9696858596">
                                    <img src="{{url('/assets/images/phone-call.svg')}}" alt="call icon">
                                    +91 9696858596
                                </a>
                                
                                <a href="{{route('fabric-selling-bill-history')}}" class="add_btn">
                                    <img src="{{url('/assets/images/history-icon1.svg')}}" alt="history icon">
                                    View Bill History
                                </a>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6 col-lg-3 col-sm-6 col-12">
                                <a href="{{ route('billing-report-cash-listing') }}" class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Amount</p>
                                        <h4>₹6000.00</h4>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-md-6 col-lg-3 col-sm-6 col-12">
                                <div class="billing_cash_box billing_outstanding_box">
                                    <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Outstanding</p>
                                        <h4>₹6000.00</h4>
                                    </div>
                                </div>
                            </div>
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
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
