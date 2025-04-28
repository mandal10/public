@extends('layouts.main')
@section('title', 'Inventory Report Fabric List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="" class="back_arrow" id="back_url">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Inventory Report - <span id="item_name"></span> Fabric List > <span id="fabric_id"></span> </h1>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">In Date</th>
                                                    <th scope="col">Out Date</th>
                                                    <th scope="col">In/ Out Qty (Length)</th>
                                                    <th scope="col">Inventory Qty</th>
                                                    <th scope="col">Amount</th>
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
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/inventory-report-fabric-list') }}/${slug}`;    
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "searching": true, 
               "stateSave": true,
               "info": true,
               "language": {
                "searchPlaceholder": "Search In|Out Date",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: url,
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                      {
                       return meta.settings._iDisplayStart + meta.row + 1;
                      }
                   },
                   {
                       "data": "in_date"
                   },
                   {
                       "data": "out_date"
                   },
                   {
                       "data": "qty"
                   },
                   {
                       "data": "total_qty"
                   },
                   {
                       "data": "amount"
                   },
               ] ,
                 drawCallback: function(settings) {
                    let span = document.getElementById("item_name");
                    span.textContent  = settings.json.item_name;    

                    let f_id = document.getElementById("fabric_id");
                    f_id.textContent  = settings.json.fabric_id; 
                    
                    let slug  = settings.json.back_slug;
                    let back_url   = `{{url('admin/inventory-report-list')}}/${slug}`;
                    $("#back_url").attr('href',back_url);

                },  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Inventory Report',
                    filename: 'Inventory'
                }, {
                    extend: 'excel',
                    title: 'Inventory Report',
                    filename: 'Inventory'
                }, {
                    extend: 'csv',
                    filename: 'Inventory'
                }],
           });
       });
   </script>
@endsection
