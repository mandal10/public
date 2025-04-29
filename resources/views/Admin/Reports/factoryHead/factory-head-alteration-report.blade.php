@extends('layouts.main')
@section('title', 'Factory Head Alteration Report')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('factory-head') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <input type="hidden" id="alter_name" value="{{isset($userAsAlteration) ? str()->ucfirst($userAsAlteration->name) : 'NA'}}">
                        <div class="heading_box">
                            <h1>{{isset($userAsAlteration) ? str()->ucfirst($userAsAlteration->name) : 'NA'}} Alteration Report</h1>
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
                                <button type="button" id="sendDate" class="add_btn">Submit</button>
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
                                                    <th class="SN_no" scope="col">Order ID</th>
                                                    <th scope="col">Item Name</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Stich Amt.</th>
                                                    <th scope="col">Extra Amount</th>
                                                    <th scope="col">Receiving Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Design Image</th>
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
        let alterName = $("#alter_name").val();
        var table;
       $(document).ready(function() {
            var fromDate;
            var toDate;
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/factory-head-alteration-report') }}/${slug}`;    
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
                       "data": "stitching_amount"
                   },
                   {
                       "data": "extra_amount"
                   },
                   {
                       "data": "alteration_assign_date"
                   },
                   {
                      "data" : "delivery_date"
                   },
                    {
                       "data": "design_image"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Alteration Report',
                    pageSize: 'LEGAL',
                    orientation : "landscape",
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,9],
                        },
                    title: (alterName || '____') + ' Alteration Report',
                    filename: 'Alteration'
                }, {
                    extend: 'excel',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,9],
                        },
                    title: (alterName || '____') + ' Alteration Report',
                    filename: 'Alteration'
                }, {
                    extend: 'csv',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,9],
                        },
                    title: (alterName || '____') + ' Alteration Report',
                    filename: 'Alteration'
                }],
           });
       });
   </script>
@endsection
