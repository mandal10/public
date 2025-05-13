<div class="row">
    <div class="col-md-12 mt-3">
        <div class="table-responsive">
            <table class="table data-table">
                <thead class="table_thead table_th_space">
                    <tr>
                        <th scope="col">#S.No.</th>
                        <th scope="col">Order ID</th>
                        <th scope="col">Total item</th>
                        <th scope="col">Bill No.</th>
                        <th scope="col">GST</th>
                        <th scope="col">Total Amount</th>
                        <th scope="col">Credit Coupon</th>
                        <th scope="col">Credit Coup. Amount</th>
                        <th scope="col">Paid Amount</th>
                        <th scope="col">Payment At</th>
                        {{-- <th scope="col">Payment Modes</th> --}}
                        <th scope="col">Payment Modes</th>
                        <th scope="col">Order delivered</th>
                        <th scope="col">Created at</th>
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
    let url               = `{{ url('billing/billing-history') }}/${slug}`;    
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
               "data": "order_id"
           },
           {
               "data": "total_item",
           },
           {
               "data": "bill_no"
           },
           {
               "data": "gst_amount"
           },
           {
               "data": "total_amount"
           },
           {
                "data" : "credit_coupon"
           },
           {
                "data" : "credit_coupon_id"
           },
           {
                "data" : "paid_amount"
           },
           {
               "data": "payment_at"
           },
           {
               "data" : "amount_with_payment_type"
           },
           {
               "data" : "order_delivered"
           },
           {
               "data" : "created_at"
           },
           {
               "data" : "action"
           }
       ],
       drawCallback: function(settings) { 

           let orderHistoryRoute = document.getElementById("order_history_url");
           let route = "{{route('order-history',['id'=> '__slug__'])}}";

           route = route.replace('__slug__',settings.json.slug)
           orderHistoryRoute.setAttribute("href",route);

           let h4 = document.getElementById("c_name");
           h4.innerHTML  = settings.json.customer.name;

           let ptag = document.getElementById("c_id");
           ptag.innerHTML  = settings.json.customer.customer_id;
            
           let ptag2 = document.getElementById("c_contact");
           ptag2.innerHTML  = settings.json.customer.contact;


        }
   });
});
</script>