@extends('layouts.main')
@section('title', 'Credit Coupon List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Credit Coupon List</h1>
                            <a href="{{ route('credit-coupon-add') }}" class="add_btn">
                                + Add New Credit Coupon
                            </a>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Coupon Code</th>
                                                    <th scope="col">Credit Amount</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Customer Mobile No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">

                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td class="code_no">MFD20242</td>
                                                    <td>user12345</td>
                                                    <td>Piyush Singh</td>
                                                    <td>9876564324</td>
                                                    <td>₹2000</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{ route('credit-coupon-edit') }}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                            <a data-toggle="modal" data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/delete.png') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td class="code_no">MFD20242</td>
                                                    <td>user12345</td>
                                                    <td>Rahul Kumar</td>
                                                    <td>9876564324</td>
                                                    <td>₹5000</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{ route('credit-coupon-edit') }}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                            <a data-toggle="modal" data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/delete.png') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td class="code_no">MFD20242</td>
                                                    <td>user12345</td>
                                                    <td>Ankul Verma</td>
                                                    <td>9876564324</td>
                                                    <td>₹10000</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{ route('credit-coupon-edit') }}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                            <a data-toggle="modal" data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/delete.png') }}"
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

            {{-- <div class="modal" id="orderDeleteModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Delete</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <p>Do you really want to delete these records? This records cannot be undone.</p>
                        </div>
                        <div class="modal-footer delete_modal_footer">
                            <button type="button" class="Confirm_btn">Confirm</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </section>

@endsection
