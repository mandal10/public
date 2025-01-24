@extends('layouts.main')
@section('title', 'Inventory Report Fabric List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('inventory-report-list') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Inventory Report - Shirt Fabric List > 01MF29478 </h1>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">In Date</th>
                                                    <th scope="col">Out Date</th>
                                                    <th scope="col">In/ Out Qty (Length)</th>
                                                    <th scope="col">Inventory Qty</th>
                                                    <th scope="col">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>02</td>
                                                    <td>01/12/2024</td>
                                                    <td>-------</td>
                                                    <td>35</td>
                                                    <td>35</td>
                                                    <td>35,000</td>
                                                </tr>
                                                <tr>
                                                    <td>01</td>
                                                    <td>-------</td>
                                                    <td>02/12/2024</td>
                                                    <td>35</td>
                                                    <td>35</td>
                                                    <td>40,000</td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>01/12/2024</td>
                                                    <td>-------</td>
                                                    <td>35</td>
                                                    <td>35</td>
                                                    <td>45,000</td>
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
