@extends('layouts.main')
@section('title', 'Item Track Report')

@section('main-content')

    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box" style="align-items: baseline;">
                            <div class="pattern_cutter_heading_box">
                                <h1>Item Track Report</h1>
                            </div>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="fromDate"
                                        id="fromDate" placeholder="Form Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input onfocus="(type='date')" class="btnCal-click" type="text" name="toDate"
                                          id="toDate" placeholder="To Date">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter-buttons">
                                  <button type="button" id="sendDate" class="add_btn">Submit</button>
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important;">Reset</button>
                                </div>
                            </div>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead table_th_space">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Customer M. No.</th>
                                                    <th scope="col">Advance Amount</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Paid Amount</th>
                                                    <th scope="col">Due Amount</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Total No. of Garments</th>
                                                    <th scope="col">Order Added By</th>
                                                    <th scope="col">Order Added From</th>
                                                    <th scope="col">Order Status</th>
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
        var table;
        $(document).ready(function() {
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
                   url: "{{route('item-track-report')}}",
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
                     "data": "order_no"
                   },
                   {
                     "data": "customer_id",
                     "name" : "getCustomer.customer_id"
                   },
                   {
                     "data": "customer_name",
                      "name" : "getCustomer.name"
                   },
                   {
                     "data": "contact",
                     "name" : "getCustomer.contact"
                   },
                   {
                     "data" : "advance_payment"
                   },
                   {
                     "data" : "total_payment"
                   },
                   {
                     "data" : "t_paid_amount"
                   },
                   {
                     "data" : "due_amount"
                   },
                   {
                     "data" : "created_at"
                   },
                   {
                     "data" : "delivery_date"
                   },
                   {
                     "data" : "total_garments"
                   },
                   {
                     "data" : "order_added_by",
                     "name" : "salesman.name"
                   },
                   {
                     "data" : "order_added_from"
                   },
                   {
                     "data" : "status"
                   },
                   {
                     "data" : "action"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    pageSize: 'LEGAL',
                    orientation : "landscape",
                    title: 'Item Track Report',
                    filename: 'Item Track Report',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5,6,7,8,9,10,11,12,13,14],
                    },
                }, 
                {
                    extend: 'excel',
                    title: 'Item Track Report',
                    filename: 'Item Track Report',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5,6,7,8,9,10,11,12,13,14],
                    }
                }, 
                {
                    extend: 'csv',
                    exportOptions: {
                      columns: [ 0, 1, 2, 3, 4, 5,6,7,8,9,10,11,12,13,14],
                    },
                    filename: 'Item Track Report'
                }],
           });
        });
   </script>
@endsection
