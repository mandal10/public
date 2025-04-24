@extends('layouts.main')
@section('title', 'Garment In Process')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Garment In Process Report</h1>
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
                                <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)" style="background-color: #e11b1b !important;margin-right:2px;">Reset</button>
                                <button type="button" id="sendDate" class="add_btn">Submit</button>
                            </div>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Order No.</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Garment Name</th>
                                                    <th scope="col">Current Position</th>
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
               "searching": false, 
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{route('garments-in-process')}}",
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
                       "data"  : "delivery_date"
                   },
                   {
                       "data"  : "customer_id"
                   },
                   {
                        "data" : "order_no"
                   },
                   {
                       "data"  : "customer_name"
                   },
                   {
                       "data"  : "garment_name"
                   },
                   {
                        "data" : "current_status"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Garment In Process For Date Of Delivery From 24-12-2025 To 24-12-2025',
                    filename: 'Garment In Process Report'
                }, {
                    extend: 'excel',
                    title: 'Garment In Process For Date Of Delivery From 24-12-2025 To 24-12-2025',
                    filename: 'Garment In Process Report'
                }, {
                    extend: 'csv',
                    title: 'Garment In Process For Date Of Delivery From 24-12-2025 To 24-12-2025',
                    filename: 'Garment In Process Report'
                }],
           });
        });
   </script>
@endsection
