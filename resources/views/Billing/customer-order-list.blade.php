@extends('layouts.main')
@section('title', ' Customer Order List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('all-customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                <div>
                                    <h3>Shubham</h3>
                                    <p>Shub_001</p>
                                    <p>9696858596</p>
                                </div>
                            </div>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn">
                                    Outstanding Bal. : 1,00,000
                                </a>
                                <a href="{{ route('billing-history') }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>

                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="{{ route('order-history') }}">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill') }}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table_main_section mt-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Advance</th>
                                                    <th scope="col">Pending Amount</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Salesman Name</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>
                                                        <a class="user_link" href="{{route('customer-order-details')}}">  #0002</a>
                                                       
                                                    </td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                    <td>2000</td>
                                                    <td>800</td>
                                                    <td>1200</td>
                                                    <td>
                                                        <p class="Progress_status">In Progress</p>
                                                    </td>
                                                    <td>Avneesh Kumar</td>
                                                </tr>
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                    <td>2000</td>
                                                    <td>800</td>
                                                    <td>1200</td>
                                                    <td>
                                                        <p class="Progress_status">In Progress</p>
                                                    </td>
                                                    <td>Avneesh Kumar</td>
                                                </tr>
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                    <td>2000</td>
                                                    <td>800</td>
                                                    <td>1200</td>
                                                    <td>
                                                        <p class="Delivered_status">Delivered</p>
                                                    </td>
                                                    <td>Avneesh Kumar</td>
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
