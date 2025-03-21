<div class="row">
    <div class="col-md-12 mt-4">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead">
                    <tr>
                        <th scope="col">#S.NO.</th>
                        <th scope="col">Order ID</th>
                        <th scope="col">Total Amount</th>
                        <th scope="col">Paid Amount</th>
                        <th scope="col">Pending Amount</th>
                        <th scope="col">Order Date</th>
                        <th scope="col">Delivery Date</th>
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
    let currentUrl        = window.location.href;
    let slug              = currentUrl.split("/").pop();
    let url               = `{{ url('billing/credit-bill') }}/${slug}`;    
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
               "data": "total_payment",
           },
           {
               "data": "t_paid_amount"
           },
           {
               "data": "pending",
           },
           {
               "data": "created_at"
           },
           {
                "data" : "delivery_date"
           },
           {
                "data" : "action"
           },
       ]
   });
    });
</script>