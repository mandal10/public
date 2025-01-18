@extends('layouts.main')
@section('title', 'Inventory')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Inventory</h1>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">MF ID</th>
                                                    <th scope="col">Fabric ID</th>
                                                    <th scope="col">Quantity</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Vendor Name</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>01MF29478</td>
                                                    <td>01MF29478</td>
                                                    <td>01</td>
                                                    <td>15/10/2024</td>
                                                    <td>Clothing Inn Pvt. Ltd.</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a  class="view_icon_table" href="{{route('inventory-view')}}"> <img
                                                                    src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{route('inventory-edit')}}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>01MF29478</td>
                                                    <td>01MF29478</td>
                                                    <td>01</td>
                                                    <td>15/10/2024</td>
                                                    <td>Clothing Inn Pvt. Ltd.</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a  class="view_icon_table" href="{{route('inventory-view')}}"> <img
                                                                    src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{route('inventory-edit')}}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>01MF29478</td>
                                                    <td>01MF29478</td>
                                                    <td>01</td>
                                                    <td>15/10/2024</td>
                                                    <td>Clothing Inn Pvt. Ltd.</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{route('inventory-view')}}"> <img
                                                                    src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon"></a>
                                                            <a href="{{route('inventory-edit')}}"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody> --}}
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
