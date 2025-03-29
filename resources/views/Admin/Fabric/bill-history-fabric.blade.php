@extends('layouts.main')
@section('title', 'Alteration Delayed')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a  href="{{ isset($backUrl) ? $backUrl : "#"}}" id="back_route" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Bill History</h1>
                        </div>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead table_th_space">
                                                <tr>
                                                    <th scope="col">#S.No.</th>
                                                    <th scope="col">Fabric Sell. Order No</th>
                                                    <th scope="col">Total item</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">GST</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Paid Amount</th>
                                                    <th scope="col">Payment Modes</th>
                                                    <th scope="col">Created at</th>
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
    <script>
        var table;
        let currentUrl        = window.location.href;
        let slug              = currentUrl.split("/").pop();
        let url               = `{{ url('admin/fabric-selling-billing-history') }}/${slug}`;    
       $(document).ready(function() {
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "stateSave": true,
               "searching": false, 
               "info": true,
               "language": {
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
                       "data": "fabric_selling_order_id"
                   },
                   {
                       "data": "total_item",
                   },
                   {
                       "data": "bill_no"
                   },
                   {
                       "data": "gst_amount"
                   },
                   {
                       "data": "total_amount"
                   },
                   {
                        "data" : "paid_amount"
                   },
                   {
                       "data": "payment_type"
                   },
                   {
                       "data" : "created_at"
                   },
                   {
                       "data" : "action"
                   }
               ]
           });
       });
   </script>
@endsection