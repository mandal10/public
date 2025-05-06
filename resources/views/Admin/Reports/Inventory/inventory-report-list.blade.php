@extends('layouts.main')
@section('title', 'Inventory Report List')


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
                        <a href="{{route('inventory-report')}}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <input type="hidden" id="itm_name" value="{{isset($getItem) ? $getItem->name : ''}}">
                        <div class="heading_box">
                            <h1>Inventory Report - {{isset($getItem) ? $getItem->name : '---'}} Fabric List</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input title="Fill From Date" class="btnCal-click" type="date" name="fromDate"
                                            id="fromDate" placeholder="From Date"  required>
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input title="Fill To Date" class="btnCal-click"  type="date" name="toDate"
                                            id="toDate" placeholder="To Date" required>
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
                                <div class="col-md-12" style="margin-top:50px;">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">MF ID</th>
                                                    <th scope="col">Fabric ID</th>
                                                    <th scope="col">Vendor Name</th>
                                                    <th scope="col">Total Length</th>
                                                    <th scope="col">Stock Length</th>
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
      let itemName = $("#itm_name").val();
        var table;
        $(document).ready(function() {
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/inventory-report-list') }}/${slug}`;    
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
                       "data": "mfid",
                       "name" : "mfid",
                   },
                   {
                       "data": "article_no",
                       "name" : "article_no",
                   },
                   {
                       "data": "vendor.company_name",
                        "name": "vendor.company_name"
                   },
                   {
                       "data": "total_qty",
                       "name" : "inventoryStocks.qty",
                   },
                   {
                       "data": "qty",
                       "name" : "qty",
                   },
                   {
                       "data": "total_price",
                       "name" : "total_price",
                   },
                   {
                       "data": "action"
                   },
               ],
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    filename: 'Inventory',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6],
                        modifier: {
                                page: 'all',
                                }
                        },
                    title: (itemName || '____') + ' Inventory Report',
                },
                 {
                    extend: 'excel',
                    filename: 'Inventory',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6],
                        },
                    title: (itemName || '____') + ' Inventory Report',
                }, {
                    extend: 'csv',
                    filename: 'Inventory',
                    exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6],
                        },
                    title: (itemName || '____') + ' Inventory Report',
                }],
           });
        });
   </script>
  <script>
    function resetFilter(e)
    {
        e.preventDefault();
        $("#toDate").val('');
        $("#fromDate").val('');
        $("#sendDate").click();
        return true;
    }
</script>
@endsection
