@extends('layouts.main')
@section('title', 'Delayed Order')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Delayed Order</h1>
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
                                                    <th scope="col">Customer Name</th>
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
                                                    <td>Avneesh Kumar</td>
                                                    <td>Fabric Cutter</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('delayed-order-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>#0003</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>Fabric Cutter</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('delayed-order-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>#0004</td>
                                                    <td>Piyu_0001</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Avneesh Kumar</td>
                                                    <td>Fabric Cutter</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table"
                                                                href="{{ route('delayed-order-view') }}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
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
