@extends('layouts.main')
@section('title', 'Salesman Order Report List')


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
                        <a href="{{ route('salesman-report') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <input type="hidden" id="salesperson_name" value="{{isset($salesman) ? $salesman->name : '---'}}">
                        <div class="heading_box">
                            <h1>{{isset($salesman) ? $salesman->name : '---'}} Sale Report</h1>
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
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Advance Amount</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Delivery Date</th>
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
        let sal_name = $("#salesperson_name").val()
        var table;
        $(document).ready(function() {
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/salesman-report-list') }}/${slug}`;  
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
                "searchPlaceholder": "Order ID,Customer",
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
                       "data"  : "created_at"
                   },
                   {
                       "data"  : "order_no"
                   },
                   {
                        "data" : "total_payment"
                   },
                   {
                       "data"  : "advance_payment"
                   },
                   {
                       "data"  : "customer_id",
                       "name" : "customer.customer_id"

                   },
                   {
                       "data"  : "customer_name",
                       "name" : "customer.name"
                   },
                   {
                        "data" : "delivery_date"
                   }
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    filename: 'Salesman Report',
                    title: (sal_name || '____') + ' Salesman Report'
                }, {
                    extend: 'excel',
                    title: (sal_name || '____') + ' Salesman Report',
                    filename: 'Salesman Report'
                }, {
                    extend: 'csv',
                    title: (sal_name || '____') + ' Salesman Report',
                    filename: 'Salesman Report'
                }],
           });
        });
   </script>
  
@endsection
