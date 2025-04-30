<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead">
                    <tr>
                        <th class="SN_no" scope="col">S.No.</th>
                        <th scope="col">Pattern Cutter Name</th>
                        <th scope="col">Total Article</th>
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
                "searchPlaceholder": "Pattern Cutter Name",
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: "{{route('pattern-cutter-pending-list-data')}}",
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
                       "data": "name"
                   },
                   {
                       "data": "total_article"
                   },
                   {
                       "data": "action"
                   },
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Pattern Cutter With Pending Articles Report',
                    exportOptions: {
                        columns: [ 0, 1, 2],
                        },
                    filename: 'Pattern Cutter Report'
                }, {
                    extend: 'excel',
                    title: 'Pattern Cutter With Pending Articles Report',
                    exportOptions: {
                        columns: [ 0, 1, 2],
                        },
                    filename: 'Pattern Cutter Report'
                }, {
                    extend: 'csv',
                    exportOptions: {
                        columns: [ 0, 1, 2],
                        },
                    filename: 'Pattern Cutter Report',
                    title: 'Pattern Cutter With Pending Articles Report',
                }],
           });
        });

</script>