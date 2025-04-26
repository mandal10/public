@extends('layouts.main')
@section('title', 'Credit Coupon List')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Credit Coupon List</h1>
                            <a href="{{ route('credit-coupon-add') }}" class="add_btn">
                                + Add New Credit Coupon
                            </a>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">Coupon Code</th>
                                                    <th scope="col">Credit Amount</th>
                                                    <th scope="col">Customer ID</th>
                                                    <th scope="col">Customer Name</th>
                                                    <th scope="col">Customer Mobile No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Fabric Selling Order ID</th>
                                                    <th scope="col">Status</th>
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
       $(document).ready(function() {
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "stateSave": true,
               "searching": true, 
               "info": true,
               "language": {
                "searchPlaceholder": "Search",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{ route('credit-coupon') }}",
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                       "data": "coupon_code"
                   },
                   {
                       "data": "credit_amount"
                   },
                   {
                       "data": "customer_id",
                       "name" :"getCustomer.customer_id",
                   },
                   {
                       "data": "customer_name",
                       "name" :"getCustomer.name",
                   },
                   {
                       "data": "customer_contact",
                       "name" :"getCustomer.contact",
                   },
                   {
                       "data": "order_id",
                       "name" : "getOrder.order_no",
                   },
                   {
                        "data": "fabric_selling_order_id",
                        "name" : "getFabricOrder.order_no",
                   },
                   {
                        "data" : "status"
                   },
                   {
                       "data": "action"
                   },
               ]
           });
       });
    </script>
     <script>
        function changeStatus(slug)
           {
                    toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('change-credit-coupon-status') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "creditCouponSlug": slug,
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    table.draw();
                                    toastr.success(response.success);
                                }else{
                                    toastr.error(response.error || "Something went wrong");
                                }
                            },
                            error: function(xhr, request, status, errorsponse) {
                                let responseIs = JSON.parse(xhr.responseText);
                                toastr.error(responseIs.error || "Something went wrong");
                                table.draw();
                            }
                        });
            }
        </script>
@endsection
