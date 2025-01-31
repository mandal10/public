@extends('layouts.main')
@section('title', 'Order History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                      
                        <div class="heading_box">
                            <h1>Order History - <span>Shubham - ( Shub_001 )</span></h1>
                        </div>

                        <div class="table_main_section">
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
                                                    <th scope="col">Salesman</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>
                                                        <a class="user_link" href="{{route('order-history-details')}}"> #0002</a>
                                                    </td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                    <td>2000</td>
                                                    <td>800</td>
                                                    <td>1200</td>
                                                    <td>In Progress</td>
                                                    <td>Avneesh Kumar</td>
                                                    
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                    <td>2000</td>
                                                    <td>800</td>
                                                    <td>1200</td>
                                                    <td>In Progress</td>
                                                    <td>Avneesh Kumar</td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>01/10/2024</td>
                                                    <td>15/10/2024</td>
                                                    <td>2000</td>
                                                    <td>800</td>
                                                    <td>1200</td>
                                                    <td>In Progress</td>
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
