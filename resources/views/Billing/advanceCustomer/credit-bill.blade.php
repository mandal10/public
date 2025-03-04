@extends('layouts.main')
@section('title', 'Credit Bill')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">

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
                                <a href="{{ route('billing-history',['id' => 'eEPLLurz7E']) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>
    
                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        {{-- <a href="{{ route('credit-bill') }}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a> --}}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table_main_section mt-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Paid Amount</th>
                                                    <th scope="col">Pending Amount</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>15000</td>
                                                    <td>11000</td>
                                                    <td>4000</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a data-toggle="modal" data-target="#PayAdvance"
                                                                class="user_link mr-3"> Pay</a>
                                                            <a class="view_icon_table"
                                                                href="{{ route('credit-bill-history-list') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>15000</td>
                                                    <td>11000</td>
                                                    <td>4000</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a data-toggle="modal" data-target="#PayAdvance"
                                                                class="user_link mr-3"> Pay</a>
                                                            <a class="view_icon_table"
                                                                href="{{ route('credit-bill-history-list') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>15000</td>
                                                    <td>11000</td>
                                                    <td>4000</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a data-toggle="modal" data-target="#PayAdvance"
                                                                class="user_link mr-3"> Pay</a>
                                                            <a class="view_icon_table"
                                                                href="{{ route('credit-bill-history-list') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Pay for credit bill ************** --}}

            <div class="modal" id="PayAdvance">
                <div class="modal-dialog modal-dialog-centered PayAdvance">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Pay For Credit Bill</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body  pb-0">
                            <div class="item_name_box">
                                <div class="row">
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mb-3">
                                            <p class="item_name">Customer Name</p>
                                            <p class="item_Shirt">Shubham</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mb-3">
                                            <p class="item_name">Customer ID</p>
                                            <p class="item_Shirt">SHUB_001</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Phone No.</p>
                                            <p class="item_Shirt">9685968596</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Salesman Name</p>
                                            <p class="item_Shirt">Praveen</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Order No.</p>
                                            <p class="item_Shirt">01112</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name text_color_green">Total amount</p>
                                            <p class="item_Shirt text_color_green">15000</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Pending amount</p>
                                            <p class="item_Shirt">10000</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Advance</p>
                                            <p class="item_Shirt">5000</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            

                            <div class="tab-content pay_tab_content">
                                <h1 class="pay_heading">Payment Mode</h1>
                                <div class="tab-pane active table_main_section mb-0" id="CompleteTab" role="tabpanel">
                                    <form action="">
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
                                            <div class="col-md-12 mt-4">
                                                <h1 class="pay_heading">Payment type</h1>

                                                <label class="redio_btn">
                                                    <input type="radio" name="option" value="option1"> Partial
                                                </label>
                                                <label class="redio_btn">
                                                    <input type="radio" name="option" value="option2"> Full
                                                </label>
                                            </div>

                                            <div class="col-lg-6 col-md-6 col-sm-12 mt-4">
                                                <div class="input_box">
                                                    <label for="">Delivery Amount</label>
                                                    <input type="text" name="customerName" id="customerName"
                                                        placeholder="Delivery Amount">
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
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer" style="justify-content: right !important">
                            <button type="button" data-dismiss="modal" class="Confirm_btn mr-0" data-toggle="modal"
                                data-target="#successfullyModal">Received</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
