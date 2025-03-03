@extends('layouts.main')
@section('title', ' Customer Order List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('all-customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                <div>
                                    <h3>{{isset($customer) ? $customer->name : 'Customer'}}</h3>
                                    <p>{{isset($customer) ? $customer->customer_id : 'NA'}}</p>
                                    <p>{{isset($customer) ? $customer->contact : 'NA'}}</p>
                                </div>
                            </div>
                        </div>

                        <div class="table_main_section mt-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">#S.NO.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Advance</th>
                                                    <th scope="col">Pending Amount</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Salesman Name</th>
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
        let url               = `{{ url('billing/delivery-customer-order-list') }}/${slug}`;    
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
                   "data": "order_no"
               },
               {
                   "data": "created_at"
               },
               {
                   "data": "delivery_date"
               },
               {
                   "data": "total_payment"
               },
               {
                   "data": "advance_payment"
               },
               {
                    "data" : "pending_amount"
               },
               {
                    "data" : "status"
               },
               {
                    "data" : "added_by"
               }
           ]
       });
      });
    </script>
@endsection
