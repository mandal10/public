@extends('layouts.main')
@section('title', 'Garment Reports')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Garment Reports</h1>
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
                                                    <th scope="col">Garment Name</th>
                                                    <th scope="col">Total Garment</th>
                                                    <th scope="col">Inhouse Garment</th>
                                                    <th scope="col">Delivered Garment</th>
                                                    <th scope="col">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>Coat</td>
                                                    <td>04</td>
                                                    <td>04</td>
                                                    <td>04</td>
                                                    <td>₹4000</td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>Shirt</td>
                                                    <td>04</td>
                                                    <td>04</td>
                                                    <td>04</td>
                                                    <td>₹4000</td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>Pent</td>
                                                    <td>04</td>
                                                    <td>04</td>
                                                    <td>04</td>
                                                    <td>₹4000</td>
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
