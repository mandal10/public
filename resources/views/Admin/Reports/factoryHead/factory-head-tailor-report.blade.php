@extends('layouts.main')
@section('title', 'Factory Head Tailor Report')
<style>
    @media (max-width: 600px) {
        .table_main_section {
        margin-top: 0px !important;
    }
    }
</style>
@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('factory-head') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <input type="hidden" name="tailor_name" id="tailor_name" value="{{isset($tailor) ? $tailor->name : ''}}">
                        <div class="heading_box">
                            <h1>{{ isset($tailor) ? Str::ucfirst($tailor->name) : 'NA' }}</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="fromDate"
                                            id="fromDate" placeholder="From Date" required>
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="toDate"
                                            id="toDate" placeholder="To Date" required>
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter-buttons">
                                    <button type="button" id="sendDate" class="add_btn">Submit</button>
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)"
                                    style="background-color: #e11b1b !important;">Reset</button>
                                </div>
                            </div>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12 set_mg">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead table_th_space">
                                                <tr>
                                                    <th class="SN_no" scope="col">#S.NO.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Item Name</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Article Amount</th>
                                                    <th scope="col">Article Extra Amount</th>
                                                    <th scope="col">Tailor Extra Amount</th>
                                                    <th scope="col" style="min-width: 179px !impotrtant;">Design Image
                                                    </th>
                                                    <th scope="col">Receiving Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                <img id="modalImage" src="" style="max-width: 100%; max-height: 80vh;">
            </div>
        </div>
    </section>
    @include('Admin.Reports.partialScript')
    <script>
        let tailorName = $("#tailor_name").val();
        var table;
        $(document).ready(function() {
            var fromDate;
            var toDate;
            let currentUrl = window.location.href;
            let slug = currentUrl.split("/").pop();
            let url = `{{ url('admin/factory-head-tailor-report') }}/${slug}`;
            $('#sendDate').on('click', function(e) {
                e.preventDefault();
                fromDate = $("#fromDate").val();
                toDate = $("#toDate").val();
                table.draw();
            });
            table = new $('.data-table').DataTable({
                "processing": true,
                "serverSide": true,
                "ordering": false,
                "bLengthChange": true,
                "searching": true,
                "stateSave": true,
                "info": true,
                "language": {
                    "searchPlaceholder": "Search",
                    "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
                },
                ajax: {
                    url: url,
                    data: function(d) {
                        d.fromDate = fromDate;
                        d.toDate = toDate;
                    },
                },
                "columns": [{
                        "data": "id",
                        "render": function(data, type, row, meta) {
                            return meta.settings._iDisplayStart + meta.row + 1;
                        }
                    },
                    {
                        "data": "order_no",
                        "name" : "getOrder.order_no"
                    },
                    {
                        "data": "item_name",
                        "name" : "getGarments.name"
                    },
                    {
                        "data": "customer_id",
                        "name" : "getOrder.getCustomer.customer_id"
                    },
                    {
                        "data": "customer_name",
                        "name" : "getOrder.getCustomer.name"
                    },
                    {
                        "data": "salesman",
                        "name" : "getOrder.salesman.name"
                    },
                    {
                        "data": "stitching_amount",
                        "name" : "tailorIncentive.tailor_amount"
                    },
                    {
                        "data": "article_extra_amount",
                        "name" : "tailorIncentive.tailor_article_amount"
                    },
                    {
                        "data": "extra_amount",
                        "name" : "tailorIncentive.tailor_extra_amount"
                    },
                    {
                        "data": "design_image",
                        "searching" : false
                    },
                    {
                        "data": "assign_to_tailor_date"
                    },
                    {
                        "data": "delivery_date"
                    }
                ],
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    pageSize: 'LEGAL',
                    orientation : "landscape",
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,10,11],
                        modifier: {
                                page: 'all',
                                }
                        },
                    title: (tailorName || '____') + 'Tailor Report',
                    filename: 'Tailor'
                }, {
                    extend: 'excel',
                    title: 'Tailor Report',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,10,11]
                        },
                    title: (tailorName || '____') + 'Tailor Report',
                    filename: 'Tailor'
                }, {
                    extend: 'csv',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,10,11]
                        },
                    title: (tailorName || '____') + 'Tailor Report',
                    filename: 'Tailor'
                }],
           });
       });
   </script>
    <script>
        function imageEnlarge(src) {
            $("#modalImage").attr("src", src);
            $("#openImageEnlarge").click();
        }
    </script>
@endsection
