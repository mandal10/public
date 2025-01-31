@extends('layouts.main')
@section('title', 'Credit Bill History List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('credit-bill') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Credit Bill History - <span>Shubham - ( Shub_001 )</span></h1>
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
                                                    <th scope="col">Payment Type</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">GST</th>
                                                    <th scope="col">Grand Total</th>
                                                    <th scope="col">Created at</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>4760.90</td>
                                                    <td>5</td>
                                                    <td>5000</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>4760.90</td>
                                                    <td>5</td>
                                                    <td>5000</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>4760.90</td>
                                                    <td>5</td>
                                                    <td>5000</td>
                                                    <td>31-12-2024, 14:00:52</td>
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
