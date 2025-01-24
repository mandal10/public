@extends('layouts.main')
@section('title', 'Customer - All Order')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Piyush Singh - All Order</h1>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Booking Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Total Price</th>
                                                    <th scope="col">Advance Amount</th>
                                                    <th scope="col">Due Amount</th>
                                                    <th scope="col">Salesman</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>#0002</td>
                                                    <td>01/10/2024</td>
                                                    <td>01/10/2024</td>
                                                    <td>₹2000</td>
                                                    <td>₹800</td>
                                                    <td>₹1200</td>
                                                    <td>Piyush Singh</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('customer-view-order-detail') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{ route('customer-edit-order-detail') }}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>#0003</td>
                                                    <td>01/10/2024</td>
                                                    <td>01/10/2024</td>
                                                    <td>₹2000</td>
                                                    <td>₹800</td>
                                                    <td>₹1200</td>
                                                    <td>Piyush Singh</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('customer-view-order-detail') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{ route('customer-edit-order-detail') }}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>#0004</td>
                                                    <td>01/10/2024</td>
                                                    <td>01/10/2024</td>
                                                    <td>₹2000</td>
                                                    <td>₹800</td>
                                                    <td>₹1200</td>
                                                    <td>Piyush Singh</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('customer-view-order-detail') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{ route('customer-edit-order-detail') }}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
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
