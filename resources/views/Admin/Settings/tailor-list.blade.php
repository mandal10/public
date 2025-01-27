@extends('layouts.main')
@section('title', 'Tailor list')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Tailor list</h1>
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
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile No.</th>
                                                    <th scope="col">Aadhar Number</th>
                                                    <th scope="col">PAN Number</th>
                                                    <th scope="col">Extra Amount </th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>Praveen</td>
                                                    <td>9501736242</td>
                                                    <td>1414 15242 5252</td>
                                                    <td>AAAPA1234A</td>
                                                    <td>₹100</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" data-toggle="modal"
                                                                data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>Amit</td>
                                                    <td>9501736242</td>
                                                    <td>1414 15242 5252</td>
                                                    <td>AAAPA1234A</td>
                                                    <td>₹100</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" data-toggle="modal"
                                                                data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>Manjit</td>
                                                    <td>9501736242</td>
                                                    <td>1414 15242 5252</td>
                                                    <td>AAAPA1234A</td>
                                                    <td>₹100</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" data-toggle="modal"
                                                                data-target="#orderDeleteModal">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon">
                                                            </a>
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

            <div class="modal" id="orderDeleteModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Add Extra Amount</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <div class="input_box mb-0">
                                <label for="">Timing</label>
                                <input type="text" name="timing" id="timing" placeholder="Timing">
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer">
                            <button type="button" class="Confirm_btn">Confirm</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
