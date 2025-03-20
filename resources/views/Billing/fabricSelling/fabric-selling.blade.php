@extends('layouts.main')
@section('title', 'Fabric Selling')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">

                        <div class="heading_box">
                            <h1>Fabric Selling</h1>

                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">S.No.</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Order No.</th>
                                                    <th scope="col">Total Item</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Payment Status</th>
                                                </tr>
                                            </thead>
                                            <table class="table_tbody">

                                            </table>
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
    <script>
        var table;
        $(document).ready(function(){
            table = new $(".data-table").DataTable({
                'processing'      : true,
                'serverSide'      : true,
                'ordering'        : false,
                'stateSave'       : true,
                'bLengthChange'   : true,
                'searching'       : true,
                'info'            : true,
                'language'        : {     "searchPlaceholder": "Search customer","processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',},
                 ajax             : {
                              url : "{{route('fabric-selling')}}"      
                 },
                 "columns": [
                    {
                        "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "customer_name"
                   },
                   {
                       "data": "order_no"
                   },
                   {
                       "data": "total_item"
                   },
                   {
                       "data": "total_amount"
                   },
                   {
                      "data" : "added_by"
                   },
                   {
                      "data" : "payment_status"
                   }
           ]
            });
        });
    </script>
@endsection
