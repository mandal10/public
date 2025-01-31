@extends('layouts.main')
@section('title', 'Credit Bill')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">

                        <div class="heading_box">
                            <h1>Credit Bill - <span>Shubham - ( Shub_001 )</span></h1>
                        </div>

                        <div class="table_main_section">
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
