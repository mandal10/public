<div class="row">
    <div class="col-md-12">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead">
                    <tr>
                        <th class="SN_no" scope="col">S.No.</th>
                        <th scope="col">Tailor Name</th>
                        <th scope="col">Article Quantity</th>
                        <th scope="col">Tot.Stich Amount</th>
                        <th scope="col">Tot.Extra Amount</th>
                        <th scope="col">Tot.Advance Amount</th>
                        <th scope="col">Total Amount</th>
                        <th scope="col">Amount to be Paid</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody class="table_tbody">

                </tbody>
                {{-- <tbody class="table_tbody">
                    <tr>
                        <td>01</td>
                        <td>Mansukh</td>
                        <td>05</td>
                        <td>₹22000</td>
                        <td>₹500</td>
                        <td>₹50,500</td>
                        <td>₹30,500</td>
                        <td>₹15,500</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('factory-head-alteration-report') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>02</td>
                        <td>Shubhash</td>
                        <td>05</td>
                        <td>₹22000</td>
                        <td>₹500</td>
                        <td>₹5,900</td>
                        <td>₹15,200</td>
                        <td>₹20,100</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('factory-head-alteration-report') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>03</td>
                        <td>Kishor</td>
                        <td>05</td>
                        <td>₹22000</td>
                        <td>₹700</td>
                        <td>₹5,200</td>
                        <td>₹10,800</td>
                        <td>₹10,400</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('factory-head-alteration-report') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr class="tr_bg_color">
                        <td colspan="3" class="total_text">Total</td>
                        <td>₹250000</td>
                        <td>₹5000</td>
                        <td>₹56600</td>
                        <td>₹34500</td>
                        <td colspan="2">₹75400</td>
                    </tr>
                </tbody> --}}
                <tfoot>
                    <tr class="tr_bg_color">
                        <th scope="col" style="color: white">Total</th>
                        <th scope="col" id="name" style="color: white"></th>
                        <th scope="col" id="quan" style="color: white"></th>
                        <th scope="col" id="total_stich" style="color: white"></th>
                        <th scope="col" id="total_extra" style="color: white"></th>
                        <th scope="col" id="total_advance" style="color: white"></th>
                        <th scope="col" id="total_amount" style="color: white"></th>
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
           "searching": false, 
           "info": true,
           "language": {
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
                   "data": "t_stich_amount"
               },
               {
                   "data": "extra_amount"
               },
               {
                   "data": "t_advance_amount"
               },
               {
                   "data": "t_amount"
               },
               {
                   "data": "balance"
               },
               {
                   "data": "action"
               },
           ], 
           drawCallback: function(settings) {
         
            $("#total_stich").html(" ₹" + settings.json.totalStichAmount);
            $("#total_extra").html(" ₹" +settings.json.totalExtraAmount);
            $("#total_advance").html(" ₹" +settings.json.totalAdvanceAmount);
            $("#total_due").html(" ₹" +settings.json.totalBalanceAmount);
            $("#total_amount").html(" ₹" +settings.json.t_amount);
    
             },
            dom: 'lBfrtip',
            buttons: [{
                extend: 'pdf',
                title: 'Factory Head Tailor Report',
                filename: 'Factory Head Tailor Report'
            }, {
                extend: 'excel',
                title: 'Factory Head Tailor Report',
                filename: 'Factory Head Tailor Report'
            }, {
                extend: 'csv',
                filename: 'Factory Head Tailor Report'
            }],
       });
    });

</script>