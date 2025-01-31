@extends('layouts.main')
@section('title', 'Advance Customer Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('advance-customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Shubham - Shub_001</h1>
                            <div class="date_filter_box mob_date_filter">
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
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Total Amount</p>
                                            <h4>₹6000.00</h4>
                                        </div>
                                    </div>
                                    <a class="view_btn" href="#">View Breakup</a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box billing_upi_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/total-credit.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Advance</p>
                                            <h4>₹6000.00</h4>
                                        </div>
                                    </div>
                                    <a class="view_btn" data-toggle="modal" data-target="#PayAdvance"
                                        style="background-color: #44A53B">Pay advance</a>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box billing_outstanding_box" data-toggle="modal" data-target="#Outstanding">
                                    <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Outstanding Bal.</p>
                                        <h4>₹1,00,000</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h1>Order Details</h1>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Order No.</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Total Item</th>
                                                    <th scope="col">Delivery Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>Shubham</td>
                                                    <td>04</td>
                                                    <td class="text_green_td">11-01-2025</td>
                                                </tr>
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>Shubham</td>
                                                    <td>04</td>
                                                    <td class="text_green_td">11-01-2025</td>
                                                </tr>
                                                <tr>
                                                    <td>#0004</td>
                                                    <td>Shubham</td>
                                                    <td>04</td>
                                                    <td class="text_green_td">11-01-2025</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h1>Garment Details</h1>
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
                                                <div class="item_name_box1">
                                                    <p class="item_name">Stitching Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Embroidery Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Extra Amount</p>
                                                    <p class="item_Shirt">₹1000</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt">₹5000</p>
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
            <div class="modal" id="PayAdvance">
                <div class="modal-dialog modal-dialog-centered PayAdvance">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Pay Advance</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body pb-0">
                            <div class="table_main_section">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="table_thead">
                                                    <tr>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Customer ID</th>
                                                        <th scope="col">Phone No.</th>
                                                        <th scope="col">Salesman Name</th>
                                                        <th scope="col">Order No.</th>
                                                        <th scope="col">Total amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>Shubham</td>
                                                        <td>SHUB_001</td>
                                                        <td>9685968596</td>
                                                        <td>Praveen</td>
                                                        <td>01112</td>
                                                        <td class="text_green_td">150000</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Shubham</td>
                                                        <td>SHUB_001</td>
                                                        <td>9685968596</td>
                                                        <td>Praveen</td>
                                                        <td>01112</td>
                                                        <td class="text_green_td">150000</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Shubham</td>
                                                        <td>SHUB_001</td>
                                                        <td>9685968596</td>
                                                        <td>Praveen</td>
                                                        <td>01112</td>
                                                        <td class="text_green_td">150000</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h1 class="pay_heading">Payment Mode</h1>

                            <ul class="nav nav-tabs running_Order_tab_box  payment_tab" role="tablist">
                                <li class="nav-item mr-3">
                                    <a class="nav-link active" data-toggle="tab" href="#CompleteTab" role="tab">
                                        Cash Payment</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#PendingTab" role="tab">Add partial
                                        payment</a>
                                </li>
                            </ul>
                            <div class="tab-content pay_tab_content">
                                <div class="tab-pane active table_main_section mb-0" id="CompleteTab" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box activePayment">
                                                <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                                <p>Cash</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box">
                                                <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                                <p>Card</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box">
                                                <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                                <p>UPI</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-8 col-md-8 col-sm-12 mt-4">
                                            <div class="input_box">
                                                <label for="">Advance Amount</label>
                                                <input type="text" name="customerName" id="customerName"
                                                    placeholder="Advance Amount">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane table_main_section mb-0" id="PendingTab" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box">
                                                <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                                <p>Cash</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box">
                                                <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                                <p>Card</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box activePayment">
                                                <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                                <p>UPI</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 mt-4">
                                            <div class="input_box">
                                                <label for="">Advance Amount</label>
                                                <input type="text" name="customerName" id="customerName"
                                                    placeholder="Advance Amount">
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 col-md-mt-4">
                                            <div class="input_box">
                                                <label for="">Coupon Code</label>
                                                <input type="text" name="customerName" id="customerName"
                                                    placeholder="Coupon Code">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer" style="justify-content: right !important">
                            <button type="button" class="Confirm_btn mr-0">Received</button>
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
