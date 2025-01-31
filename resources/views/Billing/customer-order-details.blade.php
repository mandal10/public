@extends('layouts.main')
@section('title', 'Customer Order Details')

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
                            <h1>Shubham - Shub_001</h1>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Total Amount</p>
                                            <h4>₹6000.00</h4>
                                        </div>
                                    </div>
                                    {{-- <a class="view_btn" href="#">View Breakup</a> --}}
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_upi_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/total-credit.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Advance</p>
                                            <h4>₹6000.00</h4>
                                        </div>
                                    </div>
                                    <a class="view_btn" data-toggle="modal" data-target="#PayAdvance"
                                        style="background-color: #44A53B">Pay Advance</a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Pending Amount</p>
                                        <h4>₹4000.00</h4>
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
                                                    <th scope="col">Delivered Item</th>
                                                    <th scope="col">Total for Delivery</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>Shubham</td>
                                                    <td>04</td>
                                                    <td>0</td>
                                                    <td>2</td>
                                                    <td class="text_green_td">11-012-2025</td>
                                                    <td class="text_green_td">11-01-2025</td>
                                                </tr>
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>Shubham</td>
                                                    <td>04</td>
                                                    <td>0</td>
                                                    <td>2</td>
                                                    <td class="text_green_td">11-012-2025</td>
                                                    <td class="text_green_td">11-01-2025</td>
                                                </tr>
                                                <tr>
                                                    <td>#0004</td>
                                                    <td>Shubham</td>
                                                    <td>04</td>
                                                    <td>0</td>
                                                    <td>2</td>
                                                    <td class="text_green_td">11-012-2025</td>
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

            {{-- Pay Advance Again ************** --}}

            <div class="modal" id="PayAdvance">
                <div class="modal-dialog modal-dialog-centered PayAdvance">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Pay Advance Again</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body pb-0">
                            <div class="table_main_section">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="table_thead table_th_space">
                                                    <tr>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Customer ID</th>
                                                        <th scope="col">Phone No.</th>
                                                        <th scope="col">Salesman Name</th>
                                                        <th scope="col">Order No.</th>
                                                        <th scope="col">Pending amount</th>
                                                        <th scope="col">Advance</th>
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
                                                        <td>10000</td>
                                                        <td>5000</td>
                                                        <td class="text_green_td">150000</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Shubham</td>
                                                        <td>SHUB_001</td>
                                                        <td>9685968596</td>
                                                        <td>Praveen</td>
                                                        <td>01112</td>
                                                        <td>10000</td>
                                                        <td>5000</td>
                                                        <td class="text_green_td">150000</td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <h1 class="pay_heading">Payment Mode</h1>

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
                            <button type="button" data-dismiss="modal" class="Confirm_btn mr-0" data-toggle="modal" data-target="#successfullyModal">Received</button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Advance received successfully ***************--}}

            <div class="modal" id="successfullyModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Pay Advance Again</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body pb-0">
                            <div class="successfully_img">
                                <img src="{{url('assets/images/successfully.png')}}" alt="successfully image">
                                <h3>Advance received successfully</h3>
                            </div>
                            <div class="table_main_section">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="table_thead table_th_space">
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

                                                </tbody>
                                            </table>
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
        </div>
    </section>
@endsection
