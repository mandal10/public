@extends('layouts.main')
@section('title', 'Salesman Order Report List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('salesman-report') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Shubham Sale Report</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="date"
                                            id="date" placeholder="Form Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="date"
                                            id="date" placeholder="To Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <button type="button" class="add_btn">Submit</button>
                            </div>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Advance Amount</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Delivery Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>8-12-2024</td>
                                                    <td>#0002</td>
                                                    <td>MAN_0001</td>
                                                    <td>Manish Sharma</td>
                                                    <td>₹4000</td>
                                                    <td>₹4000</td>
                                                    <td>05-01-2025</td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>8-12-2024</td>
                                                    <td>#0003</td>
                                                    <td>MAN_0001</td>
                                                    <td>Manish Sharma</td>
                                                    <td>₹4000</td>
                                                    <td>₹4000</td>
                                                    <td>05-01-2025</td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>8-12-2024</td>
                                                    <td>#0004</td>
                                                    <td>MAN_0001</td>
                                                    <td>Manish Sharma</td>
                                                    <td>₹4000</td>
                                                    <td>₹4000</td>
                                                    <td>05-01-2025</td>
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
