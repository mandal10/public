@extends('layouts.main')
@section('title', 'Orders')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Orders</h1>
                            <ul class="nav nav-tabs running_Order_tab_box" role="tablist">
                                <li class="nav-item mr-3">
                                    <button class="nav-link active" data-toggle="tab" id="runningTab" onclick="runningOrder()" role="tab">
                                        Running Order</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-toggle="tab" id="completeTab" onclick="completeOrder()" role="tab">Complete
                                        Order</button>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane active table_main_section" id="runningTab" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table  data-table">
                                                <thead class="table_thead table_th_space">
                                                    <tr>
                                                        <th class="SN_no" scope="col">S.No.</th>
                                                        <th scope="col">Order ID</th>
                                                        <th scope="col">Customer ID</th>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Customer M. No.</th>
                                                        <th scope="col">Total Amount</th>
                                                        <th scope="col">Paid Amount</th>
                                                        <th scope="col">Due Amount</th>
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
            <button id="callModal" class="d-none" data-toggle="modal" data-target="#orderDeleteModal"></button>
            <div class="modal" id="orderDeleteModal">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Delete</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <input type="hidden" name="slug" value="" id="slug">
                            <p>Do you really want to delete these records? This records cannot be undone.</p>
                        </div>
                        <div class="modal-footer delete_modal_footer">
                            <button type="button" onclick="deleteOrder()" class="Confirm_btn">Confirm</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
       
    </script>
    <script>
           var table;
            $(document).ready(function(){
                order(0);
            });
            function runningOrder()
            {
                table.destroy();
                order(0);
            }
            function completeOrder(){
                table.destroy();
                order(1);
            }
            function order(status)
            {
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
                        url: "{{ route('order') }}",
                        data : {
                            'order_status' : status,
                        }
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
                        "name" : "order_no",
                        "searching": true,
                 
                    },
                    {
                        "data": "customer_id",
                        "name" : "getCustomer.customer_id",
                        "searching": true,
                 
                    },
                    {
                        "data": "customer_name",
                        "name" : "getCustomer.name",
                        "searching": true,
                 
                    },
                    {
                        "data": "customer_contact",
                        "name" : "getCustomer.contact",
                        "searching": true,
                 
                    },
                    {
                        "data": "total_payment",
                        "name" : "total_payment",
                        "searching": false,
                 
                    },
                    {
                        "data": "t_paid_amount",
                        "name" : "getPayments.paid_amount",
                        "searching": true,
                    },
                    {
                        "data": "due_amount",
                        "data" : "due_amount",
                        "searching": true,
                    },
                    {
                        "data": "action"
                    },
                ],
              });
            }

        function callDeleteModal(slug)
        {
            $("#slug").val(slug)
            $("#callModal").click();
        }
        function deleteOrder()
        {
            let slug = $("#slug").val();
            $.ajax({
               url: "{{ route('delete-order') }}",
               method: "get",
               dataType: "json",
               data: {
                   "_token":  "{{ csrf_token() }}",
                   "orderSlug": slug,
               },
               success: function(response) {
                if(response.status)
                            {
                                table.draw();
                                $(".Cancel_btn").click();
                                toastr.success(response.success);
                            }else{
                                toastr.error(response.error || "Something went wrong");
                            }
               },
               error: function(xhr, request, status, errorsponse) {
                   toastr.error(xhr.responseText);
               }
           });
        }
    </script>
@endsection
