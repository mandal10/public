@extends('layouts.main')
@section('title', 'Factory Head Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box" style="align-items: baseline;">
                            <div class="pattern_cutter_heading_box">
                                <h1>Factory Head Report</h1>
                                <ul class="nav nav-tabs running_Order_tab_box ml-4" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#TailorTab" role="tab">
                                            Tailor</a>
                                    </li>
                                    <li class="nav-item ml-3">
                                        <a class="nav-link" data-toggle="tab" href="#AlterationTab"
                                            role="tab">Alteration</a>
                                    </li>
                                </ul>
                            </div>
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
                        <div class="tab-content">
                            <div class="tab-pane active table_main_section" id="TailorTab" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table data-table">
                                                <thead class="table_thead">
                                                    <tr>
                                                        <th class="SN_no" scope="col">S.No.</th>
                                                        <th scope="col">Tailor Name</th>
                                                        <th scope="col">Article Quantity</th>
                                                        <th scope="col">Stich Amount</th>
                                                        <th scope="col">Extra Amount</th>
                                                        <th scope="col">Advance Amount</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Amount to be Paid</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>01</td>
                                                        <td>Mansukh</td>
                                                        <td>05</td>
                                                        <td>₹22000</td>
                                                        <td>₹500</td>
                                                        <td>₹5,500</td>
                                                        <td>₹10,500</td>
                                                        <td>₹10,500</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('factory-head-tailor-report') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>02</td>
                                                        <td>Shubhash</td>
                                                        <td>05</td>
                                                        <td>₹22000</td>
                                                        <td>₹500</td>
                                                        <td>₹5,500</td>
                                                        <td>₹15,500</td>
                                                        <td>₹20,500</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('factory-head-tailor-report') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>03</td>
                                                        <td>Kishor</td>
                                                        <td>05</td>
                                                        <td>₹22000</td>
                                                        <td>₹500</td>
                                                        <td>₹5,500</td>
                                                        <td>₹10,700</td>
                                                        <td>₹10,900</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('factory-head-tailor-report') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr class="tr_bg_color">
                                                        <td colspan="3" class="total_text">Total</td>
                                                        <td>₹250000</td>
                                                        <td>₹5000</td>
                                                        <td>₹56600</td>
                                                        <td>₹34500</td>
                                                        <td colspan="2">₹75400</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="tab-pane table_main_section" id="AlterationTab" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table data-table">
                                                <thead class="table_thead">
                                                    <tr>
                                                        <th class="SN_no" scope="col">S.No.</th>
                                                        <th scope="col">Tailor Name</th>
                                                        <th scope="col">Article Quantity</th>
                                                        <th scope="col">Stich Amount</th>
                                                        <th scope="col">Extra Amount</th>
                                                        <th scope="col">Advance Amount</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Amount to be Paid</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>01</td>
                                                        <td>Mansukh</td>
                                                        <td>05</td>
                                                        <td>₹22000</td>
                                                        <td>₹500</td>
                                                        <td>₹50,500</td>
                                                        <td>₹30,500</td>
                                                        <td>₹15,500</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('factory-head-alteration-report') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>02</td>
                                                        <td>Shubhash</td>
                                                        <td>05</td>
                                                        <td>₹22000</td>
                                                        <td>₹500</td>
                                                        <td>₹5,900</td>
                                                        <td>₹15,200</td>
                                                        <td>₹20,100</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('factory-head-alteration-report') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>03</td>
                                                        <td>Kishor</td>
                                                        <td>05</td>
                                                        <td>₹22000</td>
                                                        <td>₹700</td>
                                                        <td>₹5,200</td>
                                                        <td>₹10,800</td>
                                                        <td>₹10,400</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('factory-head-alteration-report') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr class="tr_bg_color">
                                                        <td colspan="3" class="total_text">Total</td>
                                                        <td>₹250000</td>
                                                        <td>₹5000</td>
                                                        <td>₹56600</td>
                                                        <td>₹34500</td>
                                                        <td colspan="2">₹75400</td>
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
        </div>
    </section>
@endsection
