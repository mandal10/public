@extends('layouts.main')
@section('title', 'Pattern Cutter Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box" style="align-items: baseline;">
                            <div class="pattern_cutter_heading_box">
                                <h1>Pattern Cutter Report</h1>
                                <ul class="nav nav-tabs running_Order_tab_box ml-4" role="tablist">
                                    <li class="nav-item mr-3">
                                        <a class="nav-link active" data-toggle="tab" href="#CompleteTab" role="tab">
                                            Complete</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" data-toggle="tab" href="#PendingTab" role="tab">Pending</a>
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
                            <div class="tab-pane active table_main_section" id="CompleteTab" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table data-table">
                                                <thead class="table_thead">
                                                    <tr>
                                                        <th class="SN_no" scope="col">S.No.</th>
                                                        <th scope="col">Pattern Cutter Name</th>
                                                        <th scope="col">Total Article</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>01</td>
                                                        <td>Ankul Prashad</td>
                                                        <td>40</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('pattern-cutter-complete-list') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>02</td>
                                                        <td>Shubham</td>
                                                        <td>10</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('pattern-cutter-complete-list') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>03</td>
                                                        <td>Manish Sharma</td>
                                                        <td>30</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('pattern-cutter-complete-list') }}">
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
                            <div class="tab-pane table_main_section" id="PendingTab" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table data-table">
                                                <thead class="table_thead">
                                                    <tr>
                                                        <th class="SN_no" scope="col">S.No.</th>
                                                        <th scope="col">Pattern Cutter Name</th>
                                                        <th scope="col">Total Article</th>
                                                        <th scope="col">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>01</td>
                                                        <td>Ankul Prashad</td>
                                                        <td>40</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('pattern-cutter-panding-list') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>02</td>
                                                        <td>Shubham</td>
                                                        <td>10</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('pattern-cutter-panding-list') }}">
                                                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                        alt="view-icon">
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>03</td>
                                                        <td>Manish Sharma</td>
                                                        <td>30</td>
                                                        <td>
                                                            <div class="table_view_icon">
                                                                <a class="view_icon_table"
                                                                    href="{{ route('pattern-cutter-panding-list') }}">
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
