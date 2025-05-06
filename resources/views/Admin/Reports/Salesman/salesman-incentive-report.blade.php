@extends('layouts.main')
@section('title', 'Salesman Incentive Report')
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
                        <div class="heading_box">
                            <h1>Salesman Incentive Report</h1>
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
                                <div class="col-md-12 set_mg">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Salesman Name</th>
                                                    <th scope="col">Total Incentive</th>
                                                    <th scope="col">Paid</th>
                                                    <th scope="col">Balance</th>
                                                    <th scope="col">Action</th>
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
                "searchPlaceholder": "Search Salesman",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{route('salesman-incentive')}}",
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
                       "data"  : "name",
                       "name" : "beneficiaryInfo.name"
                   },
                   {
                       "data"  : "amount"
                   },
                   {
                        "data" : "paid_amount"
                   },
                   {
                       "data"  : "balance"
                   },
                   {
                       "data"  : "action"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Salesman Incentive Report',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4],
                        },
                    filename: 'Salesman Incentive Report'
                }, {
                    extend: 'excel',
                    title: 'Salesman Incentive Report',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4],
                        },
                    filename: 'Salesman Incentive Report'
                }, {
                    extend: 'csv',
                    title: 'Salesman Incentive Report',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4],
                        },
                    filename: 'Salesman Incentive Report'
                }],
           });
        });
   </script>
@endsection
