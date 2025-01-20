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
                                        <table class="table data-table">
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

<script type="text/javascript" src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.8/js/jquery.dataTables.min.js" defer="defer"></script>
    <script>
         var table;
        $(document).ready(function() {
            table = new $('.data-table').DataTable({
                "processing": true,
                "serverSide": true,
                "ordering": false,
                "bLengthChange": false,
                "searching": false, 
                "info": true,
                "language": {
                    "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
                },
                ajax: {
                    url: "{{ route('inventory') }}",
                },
                "columns": [{
                        "data": "id"
                    },
                    {
                        "data": "mfid"
                    },
                    {
                        "data": "artical_no"
                    },
                    {
                        "data": "qty"
                    },
                    {
                        "data": "created_at"
                    },
                    {
                        "data": "vendor.company_name"
                    },
                    {
                        "data": "action"
                    },
                ]
            });
        });
    </script>
    @endsection
