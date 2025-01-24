@extends('layouts.main')
@section('title', 'Salesman Incentive Report List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('salesman-incentive') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Salesman Incentive Report List</h1>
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
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Bill</th>
                                                    <th scope="col">Advance</th>
                                                    <th scope="col">Salesman Incentive</th>
                                                    <th scope="col">Incentive Status</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>#0002</td>
                                                    <td>Subh_0001</td>
                                                    <td>₹4,000</td>
                                                    <td>₹2,500</td>
                                                    <td class="text_green_td">1000</td>
                                                    <td>
                                                        <p class="td_status">Pending</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>#0003</td>
                                                    <td>Subh_0001</td>
                                                    <td>₹4,000</td>
                                                    <td>₹2,500</td>
                                                    <td class="text_green_td">1000</td>
                                                    <td>
                                                        <p class="td_status">Pending</p>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>#0004</td>
                                                    <td>Subh_0001</td>
                                                    <td>₹4,000</td>
                                                    <td>₹2,500</td>
                                                    <td class="text_green_td">1000</td>
                                                    <td>
                                                        <p class="td_status">Pending</p>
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
        </div>
    </section>
@endsection
