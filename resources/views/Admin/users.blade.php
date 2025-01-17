@extends('layouts.main')
@section('title', 'Users')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="row">
                            <div class="col-lg-6 col-md-6 col-sm-6">
                                <h1>Users</h1>
                            </div>
                            <div class="col-lg-6 col-md-6 col-sm-6 text-right">
                                <a href="/user-add" class="add_btn" >+  Add User</a>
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
                                                    <th scope="col">Name</th>
                                                    <th scope="col">Mobile No.</th>
                                                    <th scope="col">Role</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>Piyush Singh</td>
                                                    <td>9501736242</td>
                                                    <td>Salesman</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a href="/user-edit"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>Piyush Singh</td>
                                                    <td>9501736242</td>
                                                    <td>Salesman</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a href="/user-edit"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>Piyush Singh</td>
                                                    <td>9501736242</td>
                                                    <td>Salesman</td>
                                                    <td>
                                                        <label class="switch_togal">
                                                            <input class="switch_togal_input" type="checkbox" checked>
                                                            <span class="slider_togal round"></span>
                                                        </label>
                                                    </td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a href="#"> <img
                                                                    src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon"></a>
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
        </div>
    </section>
@endsection
