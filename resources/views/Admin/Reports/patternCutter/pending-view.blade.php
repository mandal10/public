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
                {{-- <tbody class="table_tbody">
                    <tr>
                        <td>01</td>
                        <td>Ankul Prashad</td>
                        <td>50</td>
                        <td>Mukesh</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('pattern-cutter-panding-list') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>02</td>
                        <td>Shubham</td>
                        <td>30</td>
                        <td>Mukesh</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('pattern-cutter-panding-list') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>03</td>
                        <td>Manish Sharma</td>
                        <td>10</td>
                        <td>Mukesh</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('pattern-cutter-panding-list') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                </tbody> --}}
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
               "searching": false, 
               "info": true,
               "language": {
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
                       "data": "total_order"
                   },
                   {
                       "data": "total_amount"
                   },
               ],  
                dom: 'lBfrtip',
                buttons: [{
                    extend: 'pdf',
                    title: 'Patter Cutter Report',
                    filename: 'Patter Cutter Report'
                }, {
                    extend: 'excel',
                    title: 'Patter Cutter Report',
                    filename: 'Patter Cutter Report'
                }, {
                    extend: 'csv',
                    filename: 'Patter Cutter Report'
                }],
           });
        });

</script>