<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead">
                    <tr>
                        <th scope="col">#S.NO.</th>
                        <th scope="col">Cust. Name</th>
                        <th scope="col">Cust. ID</th>
                        <th scope="col">Order ID</th>
                        <th scope="col">Order ID(Fabric Selling)</th>
                        <th scope="col">Bill No.</th>
                        <th scope="col">Payment Type</th>
                        <th scope="col">Advance Amount</th>
                    </tr>
                </thead>
                <tbody class="table_tbody"></tbody>
           
            </table>
        </div>
    </div>
</div>

<script>
    var table;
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
                url: "{{route('admin-card-listing-advance-partial')}}",
            },
       "columns": [{
               "data": "id",
               "render":function(data, type, row, meta)
               {
                return meta.settings._iDisplayStart + meta.row + 1;
               }
           },
           {
               "data": "name"
           },
           {
               "data": "customer_id"
           },
           {
               "data": "order_id"
           },
           {
               "data": "fabric_selling_order_id"
           },
           {
               "data": "bill_no"
           },
           {
               "data": "payment_type"
           },
           {
                "data" : "amount_with_payment_type"
           }
       ]
   });
    });
</script>