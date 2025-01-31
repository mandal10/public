@extends('layouts.main')
@section('title', 'Credit List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Credit List</h1>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">S.No.</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Total Credit</th>
                                                    <th scope="col">Pending Credit</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>
                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            Piyush Singh
                                                        </div>
                                                    </td>
                                                    <td>6000</td>
                                                    <td>1000</td>

                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>

                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            Ankul Prashad
                                                        </div>
                                                    </td>
                                                    <td>6000</td>
                                                    <td>1000</td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>

                                                        <div class="Trial_Image">
                                                            <img class="Design_Image_td"
                                                                src="{{ url('/assets/images/profile2.jpg') }}"
                                                                alt="Design Image">
                                                            Manish Sharma
                                                        </div>
                                                    </td>
                                                    <td>6000</td>
                                                    <td>1000</td>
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
