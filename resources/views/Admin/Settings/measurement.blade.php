@extends('layouts.main')
@section('title', 'Measurement Time Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Measurement Time</h1>
                            <a href="{{route('add-measurement')}}" class="add_btn">
                                +  Add Measurement Time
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
                                                    <th scope="col">Body</th>
                                                    <th scope="col">Timing</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>Upper Body</td>
                                                    <td>00-00-00</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{route('edit-measurement')}}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>Lower Body</td>
                                                    <td>00-00-00</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{route('edit-measurement')}}">
                                                                <img src="{{ url('/assets/images/edit-icon.svg') }}"
                                                                    alt="edit-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>Upper Body</td>
                                                    <td>00-00-00</td>
                                                    <td>
                                                        <div class="table_view_icon">
                                                            <a class="view_icon_table" href="{{route('edit-measurement')}}">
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
        </div>
    </section>
@endsection
