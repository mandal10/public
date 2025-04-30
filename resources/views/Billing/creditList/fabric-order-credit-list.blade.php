<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead">
                    <tr>
                        <th scope="col">S.No.</th>
                        <th scope="col">Customer Profile</th>
                        <th scope="col">Customer Name</th>
                        <th scope="col">Total Credit</th>
                        <th scope="col">Pending Credit</th>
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
                    url: "{{route('credit-list-fabric-order')}}",
                },
                "columns": [{
                        "data": "id",
                        "render":function(data, type, row, meta)
                        {
                            return meta.settings._iDisplayStart + meta.row + 1;
                        }
                    },
                    {
                        "data" : "avtar"
                    },
                    {
                        "data": "customer_name"
                    },
                    {
                        "data": "total_credit"
                    },
                    {
                        "data": "pending_credit"
                    }
                ]
            });
        });
</script>