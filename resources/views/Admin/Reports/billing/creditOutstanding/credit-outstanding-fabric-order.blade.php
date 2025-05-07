<div class="row">
    <div class="col-md-12 set_mg">
        <div class="table-responsive">
            <table class="table data-table_1">
                <thead class="table_thead">
                    <tr>
                        <th scope="col">#S.NO.</th>
                        <th scope="col">Order No.</th>
                        <th scope="col">No. of Item</th>
                        <th scope="col">Total Order Amount</th>
                        <th scope="col">Total Pending Amount</th>
                        <th scope="col">Order Created Date</th>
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
        let url        = `{{ url('admin/credit-outstanding-fabric-order-details') }}/${slug}`;   
        $('#sendDate').on('click', function(e) {
            e.preventDefault();
            fromDate = $("#fromDate").val();
            toDate   = $("#toDate").val();
            table.draw();
        });
    table = new $('.data-table_1').DataTable({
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
                   "data": "total_amount"
               },
               {
                   "data": "due_amount"
               },
               {
                   "data" : "created_at"
               },
               {
                   "data": "salesman",
                   "name" : "getSalesman.name"
               }
           ],  
            dom: 'lBfrtip',
            buttons: [{
                extend: 'pdf',
                title: 'Fabric Selling Order Report',
                filename: 'fabric_selling_order_report'
            }, {
                extend: 'excel',
                title: 'Faric Selling Order Report',
                filename: 'fabric_selling_order_report'
            }, {
                extend: 'csv',
                filename: 'fabric_selling_order_report'
            }],
       });
    });
</script>
<script>
    function resetFilter(e) {
        const currentDate = $("#current_date").val();
        e.preventDefault();
        $("#toDate").val(currentDate);
        $("#fromDate").val(currentDate);
        $("#sendDate").click();
        return true;
    }
</script>