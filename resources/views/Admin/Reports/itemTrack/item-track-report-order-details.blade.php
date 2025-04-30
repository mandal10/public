@extends('layouts.main')
@section('title', 'Item Track Report Order Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('item-track-report') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <input type="hidden" id="ord_no" value="{{isset($order) ? $order->order_no : '---'}}">
                        <div class="heading_box" style="align-items: baseline;">
                            <div class="pattern_cutter_heading_box">
                                <h1>Order ID - #{{isset($order) ? $order->order_no : '---'}}</h1>
                            </div>
                            {{-- <div class="date_filter_box">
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
                            </div> --}}
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Garment Name</th>
                                                    <th scope="col">Fabric ID</th>
                                                    <th scope="col">Item Status</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Action</th>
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
    </section>
    @include('Admin.Reports.partialScript')   
    <script>
        let orderNo = $("#ord_no").val();
        var table;
        $(document).ready(function() {
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/item-track-report-order-details') }}/${slug}`;  
            var fromDate;
            var toDate;
            $('#sendDate').on('click', function(e) {
                e.preventDefault();
                fromDate = $("#fromDate").val();
                toDate   = $("#toDate").val();
                table.draw();
            });
        table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "stateSave": true,
               "bLengthChange": true,
               "searching": true, 
               "info": true,
               "language": {
                "searchPlaceholder": "Search",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: url,
                   data: function(d) {
                        d.fromDate = fromDate;
                        d.toDate   = toDate;
                    },
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                     "data": "garment_name",
                     "name" :"getGarments.name"
                   },
                   {
                     "data": "fabric_id",
                     "name" : "getInventory.article_no"
                   },
                   {
                     "data": "item_status"
                   },
                   {
                     "data": "order_date"
                   },
                   {
                     "data" : "delivery_date"
                   },
                   {
                     "data" : "action"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5],
                    },
                    title: 'Item Track Report of Order No #' + (orderNo || '____'),
                    filename: 'Item Track Report'
                }, {
                    extend: 'excel',
                    title: 'Item Track Report of Order No #' + (orderNo || '____'),
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5],
                    },
                    filename: 'Item Track Report'
                }, {
                    extend: 'csv',
                    filename: 'Item Track Report',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5],
                    },
                }],
           });
        });
   </script>
@endsection
