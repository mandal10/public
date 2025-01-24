@extends('layouts.main')
@section('title', 'Inventory Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Inventory Report</h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Article Name</th>
                                                    <th scope="col">Total Quantity</th>
                                                    <th scope="col">Total Item</th>
                                                    <th scope="col">Stock Amt. Value</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                @foreach($items as $item)
                                                <tr>
                                                    <td>{{$loop->iteration}}</td>
                                                    <td>{{$item->name}}</td>
                                                    <td>{{$item->total_qty}}M</td>
                                                    <td>{{$item->total_count}}</td>
                                                    <td>
                                                        ₹4000
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{route('inventory-report-list')}}">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                @endforeach
                                     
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
