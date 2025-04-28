@extends('layouts.main')
@section('title', 'Factory Head Tailor Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('factory-head') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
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
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)"
                                    style="background-color: #e11b1b !important;margin-right:2px;">Reset</button>
                                <button type="button" id="sendDate" class="add_btn">Submit</button>
                            </div>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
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
                "searching": false,
                "stateSave": true,
                "info": true,
                "language": {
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
                        "data": "order_no"

                    },
                    {
                        "data": "item_name"
                    },
                    {
                        "data": "customer_id"
                    },
                    {
                        "data": "customer_name"
                    },
                    {
                        "data": "salesman"
                    },
                    {
                        "data": "stitching_amount"
                    },
                    {
                        "data": "article_extra_amount"
                    },
                    {
                        "data": "extra_amount"
                    },
                    {
                        "data": "design_image",
                        "className": "noExport"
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
                        extend: 'pdfHtml5',
                        pageSize: 'A1',
                        title: 'Tailor Report',
                        filename: 'Tailor',
                        exportOptions: {
                            columns: ':not(.noExport)', 
                            modifier: {
                                page: 'all'
                            }
                        },
                        // customize: function(doc) {
                        //     doc.styles.tableHeader.alignment = 'left';
                        //     doc.content[1].table.widths =
                        //         Array(doc.content[1].table.body[0].length + 1).join('*').split('');
                        // }
                    },
                    {
                        extend: 'excelHtml5',
                        title: 'Tailor Report',
                        filename: 'Tailor',
                        exportOptions: {
                            columns: ':not(.noExport)'
                        }
                    },
                    {
                        extend: 'csvHtml5',
                        filename: 'Tailor',
                        exportOptions: {
                            columns: ':not(.noExport)' 
                        }
                    }
                ],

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
