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
                {{-- <tbody class="table_tbody">
                    <tr>
                        <td>01</td>
                        <td>#0002</td>
                        <td>Piyu_0001</td>
                        <td>Piyush Singh</td>
                        <td>9501736242</td>
                        <td>2000</td>
                        <td>500</td>
                        <td>1500</td>
                        <td>15/10/2024</td>
                        <td>20/10/2024</td>
                        <td>02</td>
                        <td>1500</td>
                        <td>Avneesh Kumar</td>
                        <td>Fabric Cutter</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('inhouse-non-expiry-view') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>02</td>
                        <td>#0003</td>
                        <td>Piyu_0001</td>
                        <td>Piyush Singh</td>
                        <td>9501736242</td>
                        <td>2000</td>
                        <td>500</td>
                        <td>1500</td>
                        <td>15/10/2024</td>
                        <td>20/10/2024</td>
                        <td>02</td>
                        <td>1500</td>
                        <td>Avneesh Kumar</td>
                        <td>Fabric Cutter</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('inhouse-non-expiry-view') }}">
                                    <img src="{{ url('/assets/images/view-icon.svg') }}"
                                        alt="view-icon">
                                </a>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>03</td>
                        <td>#0004</td>
                        <td>Piyu_0001</td>
                        <td>Piyush Singh</td>
                        <td>9501736242</td>
                        <td>2000</td>
                        <td>500</td>
                        <td>1500</td>
                        <td>15/10/2024</td>
                        <td>20/10/2024</td>
                        <td>02</td>
                        <td>1500</td>
                        <td>Avneesh Kumar</td>
                        <td>Fabric Cutter</td>
                        <td>
                            <div class="table_view_icon">
                                <a class="view_icon_table"
                                    href="{{ route('inhouse-non-expiry-view') }}">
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
               url: "{{route('inhouse-non-expiry')}}",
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
                   "data": "customer_id"
               },
               {
                   "data": "customer_name"
               },
               {
                   "data": "customer_contact"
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
                   "data": "order_date"
               },
               {
                   "data": "delivery_date"
               },
               {
                   "data": "total_garments"
               },
               {
                   "data": "added_by"
               },
               {
                   "data": "order_status"
               },
               {
                   "data": "action"
               },
           ],  
            dom: 'lBfrtip',
            buttons: [{
                extend: 'pdf',
                title: 'Inhouse Report',
                filename: 'Patter Cutter Report'
            }, {
                extend: 'excel',
                title: 'Inhouse  Report',
                filename: 'Inhouse  Report'
            }, {
                extend: 'csv',
                filename: 'Inhouse  Report'
            }],
       });
    });

</script>