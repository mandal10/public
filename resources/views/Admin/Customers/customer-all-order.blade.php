@extends('layouts.main')
@section('title', 'Customer - All Order')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1><span id="customerName"></span>- All Order</h1>

                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col" style="cursor: not-allowed">S.No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Booking Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Total Price</th>
                                                    <th scope="col">Advance Amount</th>
                                                    <th scope="col">T. Paid Amount</th>
                                                    <th scope="col">Due Amount</th>
                                                    <th scope="col">Order By</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                            </tbody>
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
       $(document).ready(function() {
            let currentUrl = window.location.href;
            let slug       = currentUrl.split("/").pop();
            let url        = `{{ url('admin/customer-all-order') }}/${slug}`;    
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "searching": false, 
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url:   url,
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
                    },
                   {
                       "data": "created_at"
                   },
                   {
                       "data": "delivery_date",
                   },
                   {
                       "data": "total_payment"
                   },
                   {
                       "data": "advance_payment"
                   },
                   {
                       "data": "t_paid_amount"
                   },
                   {
                       "data": "due_amount",
                   },
                   {
                       "data": "salesman.name"
                   },
                   {
                       "data": "action"
                   },
               ],
                drawCallback: function(settings) {
                    document.querySelector('#customerName').innerHTML = settings.json
                        .customerName;
                }
           });
       });
   </script>
@endsection
