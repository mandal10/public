<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead">
                    <tr>
                        <th class="SN_no" scope="col">S.No.</th>
                        <th scope="col">Alter Man Name</th>
                        <th scope="col">Article Quantity</th>
                        <th scope="col">Tot.Alteration Amount</th>
                        <th scope="col">Tot.Advance Amount</th>
                        <th scope="col">Amount to be Paid</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody class="table_tbody">

                </tbody>
                <tfoot>
                    <tr class="tr_bg_color">
                        <th scope="col" style="color: white">Total</th>
                        <th scope="col" id="name" style="color: white"></th>
                        <th scope="col" id="quan" style="color: white"></th>
                        <th scope="col" id="t_amount" style="color: white"></th>
                        <th scope="col" id="total_advance" style="color: white"></th>
                        <th scope="col" id="total_due" style="color: white"></th>
                        <th scope="col" id="act" style="color: white"></th>
                    </tr>
                </tfoot>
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
            "searchPlaceholder": "Alteration Man Name",
               "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
           },
           ajax: {
               url: "{{route('factory-head-alteration-partial-view')}}",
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
                   "data": "article_count"
               },
               {
                   "data": "t_amount"
               },
               {
                   "data": "t_advance_amount"
               },
               {
                   "data": "balance"
               },
               {
                   "data": "action"
               },
           ], 
           drawCallback: function(settings) {
         
            $("#t_amount").html(" ₹" + settings.json.t_amount);
            $("#total_advance").html(" ₹" +settings.json.totalAdvanceAmount);
            $("#total_due").html(" ₹" +settings.json.totalBalanceAmount);    
             },
            dom: 'lBfrtip',
            buttons: [{
                extend: 'pdf',
                title: 'Factory Head Alteration Report',
                filename: 'Factory Head Alteration Report'
            }, {
                extend: 'excel',
                title: 'Factory Head Alteration Report',
                filename: 'Factory Head AlterationReport'
            }, {
                extend: 'csv',
                filename: 'Factory Head Alteration Report'
            }],
       });
    });

</script>