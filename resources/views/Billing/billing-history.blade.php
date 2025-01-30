@extends('layouts.main')
@section('title', 'Billing History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('delivery-customer-details') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Billing History - <span>Shubham - ( Shub_001 )</span></h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">Pay. Mode</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">GST</th>
                                                    <th scope="col">Grand Total</th>
                                                    <th scope="col">Total item</th>
                                                    <th scope="col">Item delivered</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                    <td>1000</td>
                                                    <td>15000</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">

                                                            <a class="view_icon_table"
                                                                href="{{ route('inhouse-non-expiry-view') }}">
                                                                <img src="{{ url('/assets/images/printer.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                            <a class="view_icon_table"
                                                                href="{{ route('inhouse-non-expiry-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                    <td>1000</td>
                                                    <td>15000</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">

                                                            <a class="view_icon_table"
                                                                href="{{ route('inhouse-non-expiry-view') }}">
                                                                <img src="{{ url('/assets/images/printer.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                            <a class="view_icon_table"
                                                                href="{{ route('inhouse-non-expiry-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#0004</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                    <td>1000</td>
                                                    <td>15000</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">

                                                            <a class="view_icon_table"
                                                                href="{{ route('inhouse-non-expiry-view') }}">
                                                                <img src="{{ url('/assets/images/printer.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                            <a class="view_icon_table"
                                                                href="{{ route('inhouse-non-expiry-view') }}">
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
    </section>
@endsection
