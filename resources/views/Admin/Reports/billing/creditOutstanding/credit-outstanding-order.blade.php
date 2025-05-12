<div class="row">
    <div class="col-md-12 set_mg">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead">
                    <tr>
                        <th scope="col">#S.NO.</th>
                        <th scope="col">Order No.</th>
                        <th scope="col">No. of Item</th>
                        <th scope="col">Total Order Amount</th>
                        <th scope="col">Total Pending Amount</th>
                        <th scope="col">Order Created Date</th>
                        <th scope="col">Delivery Date</th>
                        <th scope="col">Salesman</th>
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
        var fromDate;
        var toDate;
        let currentUrl = window.location.href;
        let slug       = currentUrl.split("/").pop();
        let url        = `{{ url('admin/credit-outstanding-details') }}/${slug}`;   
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
                   "data": "order_no"
               },
               {
                   "data" : "total_item"
               },
               {
                   "data": "total_payment"
               },
               {
                   "data": "due_amount",
                   "name" : "due_amount"
               },
               {
                   "data" : "created_at",
                   "name" : "created_at"
               }, 
               {
                   "data" : "delivery_date"
               },
               {
                   "data": "salesman",
                   "name" : "salesman.name"
               }
           ],  
            dom: 'lBfrtip',
            buttons: [{
                extend: 'pdf',
                title: 'Order Detail Report',
                filename: 'order_detail_report'
            }, {
                extend: 'excel',
                title: 'Order Detail Report',
                filename: 'order_detail_report'
            }, {
                extend: 'csv',
                filename: 'order_detail_report'
            }],
       });
    });
</script>