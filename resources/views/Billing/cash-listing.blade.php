@extends('layouts.main')
@section('title', 'Cash Listing')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('dashboard') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Cash Listing</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="fromDate"
                                        id="fromDate" placeholder="Form Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="toDate"
                                          id="toDate" placeholder="To Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <button type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important">Reset</button>
                                <button type="button" id="sendDate" class="add_btn ml-2">Submit</button>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Cash</p>
                                        <h4>₹ 45000</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Advance</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Delivery </p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box billing_outstanding_box">
                                    <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Outstanding</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h1>Advance : 20000</h1>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Cust. Name</th>
                                                    <th scope="col">Cust. ID</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">Payment Type</th>
                                                    <th scope="col">Delivery Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h1>Delivery : 20000</h1>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Cust. Name</th>
                                                    <th scope="col">Cust. ID</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">Payment Type</th>
                                                    <th scope="col">Delivery Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h1>Outstanding : 20000</h1>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Cust. Name</th>
                                                    <th scope="col">Cust. ID</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">Payment Type</th>
                                                    <th scope="col">Delivery Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                </tr>
                                                <tr>
                                                    <td>Shubham</td>
                                                    <td>Shu_001</td>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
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
        </div>
    </section>
@endsection
