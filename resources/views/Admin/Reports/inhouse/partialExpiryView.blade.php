<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead table_th_space">
                    <tr>
                        <th class="SN_no" scope="col">S.No.</th>
                        <th scope="col">Order ID</th>
                        <th scope="col">Customer ID</th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Customer M. No.</th>
                        <th scope="col">Advance Amount</th>
                        <th scope="col">Total Amount</th>
                        <th scope="col">Paid Amount</th>
                        <th scope="col">Due Amount</th>
                        <th scope="col">Order Date</th>
                        <th scope="col">Delivery Date</th>
                        <th scope="col">Total No. of Garments</th>
                        <th scope="col">Salesmen Name</th>
                        <th scope="col">Order Status</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody class="table_tbody">

                </tbody>
            </table>
        </div>
    </div>
</div>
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
            "searchPlaceholder": "Search",
               "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
           },
           ajax: {
               url: "{{route('inhouse-partial-expiry')}}",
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
                   "data": "order_no",
                   "name" : "order_no"
               },
               {
                   "data": "customer_id",
                   "name" : "getCustomer.customer_id"
               },
               {
                   "data": "customer_name",
                    "name" : "getCustomer.name"
               },
               {
                   "data": "customer_contact",
                   "name" : "getCustomer.contact"
               },
               {
                   "data": "advance_payment"
               },
               {
                   "data": "total_payment"
               },
               {
                   "data": "paid_amount"
               },
               {
                   "data": "due_amount"
               },
               {
                   "data": "created_at"
               },
               {
                   "data": "delivery_date"
               },
               {
                   "data": "total_item"
               },
               {
                   "data": "added_by"
               },
               {
                   "data": "status"
               },
               {
                   "data": "action"
               },
           ],  
            dom: 'lBfrtip',
            buttons: [{
                extend: 'pdf',
                pageSize: 'LEGAL',
                orientation : "landscape",
                title: 'Inhouse Expiry Order Report',
                exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11,12,13],
                        },
                filename: 'Inhouse Expiry Order Report'
            }, {
                extend: 'excel',
                title: 'Inhouse Expiry Order Report',
                exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11,12,13],
                        },
                filename: 'Inhouse Expiry Order Report'
            }, {
                extend: 'csv',
                exportOptions: {
                        columns: [ 0, 1, 2, 3, 4, 5, 6, 7, 8,9,10,11,12,13],
                        },
                filename: 'Inhouse Expiry Order Report',
                title: 'Inhouse Expiry Order Report'
            }],
       });
    });

</script>