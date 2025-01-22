@extends('layouts.main')
@section('title', 'Inhouse Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box" style="align-items: baseline;">
                            <div class="pattern_cutter_heading_box">
                                <h1>Inhouse Report</h1>
                                <ul class="nav nav-tabs running_Order_tab_box ml-3" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" data-toggle="tab" href="#TailorTab" role="tab">
                                            Non-Expiry Delivery</a>
                                    </li>
                                    <li class="nav-item ml-xl-3">
                                        <a class="nav-link" data-toggle="tab" href="#AlterationTab" role="tab">Expiry
                                            Delivery</a>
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
                                                <thead class="table_thead table_th_space">
                                                    <tr>
                                                        <th class="SN_no" scope="col">S.No.</th>
                                                        <th scope="col">Order ID</th>
                                                        <th scope="col">Customer ID</th>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Customer M. No.</th>
                                                        <th scope="col">Advance Amount</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Paid Amount</th>
                                                        <th scope="col">Due Amount</th>
                                                        <th scope="col">Order Date</th>
                                                        <th scope="col">Delivery Date</th>
                                                        <th scope="col">Total No. of Garments</th>
                                                        <th scope="col">Salesmen Name</th>
                                                        <th scope="col">Order Status</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>01</td>
                                                        <td>#0002</td>
                                                        <td>Piyu_0001</td>
                                                        <td>Piyush Singh</td>
                                                        <td>9501736242</td>
                                                        <td>2000</td>
                                                        <td>500</td>
                                                        <td>1500</td>
                                                        <td>15/10/2024</td>
                                                        <td>20/10/2024</td>
                                                        <td>02</td>
                                                        <td>1500</td>
                                                        <td>Avneesh Kumar</td>
                                                        <td>Fabric Cutter</td>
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
                                                        <td>#0003</td>
                                                        <td>Piyu_0001</td>
                                                        <td>Piyush Singh</td>
                                                        <td>9501736242</td>
                                                        <td>2000</td>
                                                        <td>500</td>
                                                        <td>1500</td>
                                                        <td>15/10/2024</td>
                                                        <td>20/10/2024</td>
                                                        <td>02</td>
                                                        <td>1500</td>
                                                        <td>Avneesh Kumar</td>
                                                        <td>Fabric Cutter</td>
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
                                                        <td>#0004</td>
                                                        <td>Piyu_0001</td>
                                                        <td>Piyush Singh</td>
                                                        <td>9501736242</td>
                                                        <td>2000</td>
                                                        <td>500</td>
                                                        <td>1500</td>
                                                        <td>15/10/2024</td>
                                                        <td>20/10/2024</td>
                                                        <td>02</td>
                                                        <td>1500</td>
                                                        <td>Avneesh Kumar</td>
                                                        <td>Fabric Cutter</td>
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
                                                <thead class="table_thead table_th_space">
                                                    <tr>
                                                        <th class="SN_no" scope="col">S.No.</th>
                                                        <th scope="col">Order ID</th>
                                                        <th scope="col">Customer ID</th>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Customer M. No.</th>
                                                        <th scope="col">Advance Amount</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Paid Amount</th>
                                                        <th scope="col">Due Amount</th>
                                                        <th scope="col">Order Date</th>
                                                        <th scope="col">Delivery Date</th>
                                                        <th scope="col">Total No. of Garments</th>
                                                        <th scope="col">Salesmen Name</th>
                                                        <th scope="col">Order Status</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>01</td>
                                                        <td>#0002</td>
                                                        <td>Piyu_0001</td>
                                                        <td>Piyush Singh</td>
                                                        <td>9501736242</td>
                                                        <td>2000</td>
                                                        <td>500</td>
                                                        <td>1500</td>
                                                        <td>15/10/2024</td>
                                                        <td>20/10/2024</td>
                                                        <td>02</td>
                                                        <td>1500</td>
                                                        <td>Avneesh Kumar</td>
                                                        <td>Fabric Cutter</td>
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
                                                        <td>#0003</td>
                                                        <td>Piyu_0001</td>
                                                        <td>Piyush Singh</td>
                                                        <td>9501736242</td>
                                                        <td>2000</td>
                                                        <td>500</td>
                                                        <td>1500</td>
                                                        <td>15/10/2024</td>
                                                        <td>20/10/2024</td>
                                                        <td>02</td>
                                                        <td>1500</td>
                                                        <td>Avneesh Kumar</td>
                                                        <td>Fabric Cutter</td>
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
                                                        <td>#0004</td>
                                                        <td>Piyu_0001</td>
                                                        <td>Piyush Singh</td>
                                                        <td>9501736242</td>
                                                        <td>2000</td>
                                                        <td>500</td>
                                                        <td>1500</td>
                                                        <td>15/10/2024</td>
                                                        <td>20/10/2024</td>
                                                        <td>02</td>
                                                        <td>1500</td>
                                                        <td>Avneesh Kumar</td>
                                                        <td>Fabric Cutter</td>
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
