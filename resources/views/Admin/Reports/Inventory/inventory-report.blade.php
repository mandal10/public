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
                                        <table class="table data-table">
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
    @include('Admin.Reports.partialScript')
    <script>
        var table;
        $(document).ready(function() {
            table = new $('.data-table').DataTable({
                    "processing": true,
                    "serverSide": true,
                    "ordering": false,
                    "bLengthChange": true,
                    "stateSave": true,
                    "searching": true,
                    "info": true,
                    "language": {
                        "searchPlaceholder": "Search Article Name",
                        "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
                    },
                    ajax: {
                        url: "{{ route('inventory-report') }}",
                    },
                    "columns": [{
                            "data": "id",
                            "render": function(data, type, row, meta) {
                                return meta.settings._iDisplayStart + meta.row + 1;
                            }
                        },
                        {
                            "data": "name"
                        },
                        {
                            "data": "total_qty",
                            "name": "inventories.qty",
                        },
                        {
                            "data": "total_count",
                            "name": "total_count",
                            "searching": false
                        },
                        {
                            "data": "stock_amount_value",
                            "name": "inventories.total_price",
                        },
                        {
                            "data": "action"
                        },
                    ],
                    dom: 'lBfrtip',
                    responsive: true,
                buttons: [{
                    extend: 'pdf',
                    title: 'Inventory Report',
                    filename: 'Inventory',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                        modifier: {
                            page: 'all',
                        }
                    },
                }, {
                    extend: 'excel',
                    title: 'Inventory Report',
                    filename: 'Inventory',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                    },
                }, {
                    extend: 'csv',
                    filename: 'Inventory',
                    exportOptions: {
                        columns: [0, 1, 2, 3, 4],
                    },
                }],
                parameters: {
                drawCallback: function(settings) {
                   if (/iPhone|iPad|iPod/i.test(navigator.userAgent)) 
                   {
                    $('.dt-buttons').css({'display': 'block','overflow': 'visible'});
                   }
            }}
            });
        });
    </script>
@endsection
