@extends('layouts.main')
@section('title', 'Billing History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                    
                        <a href="{{$referer}}" id="back_route" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                <div>
                                    <h3 id="c_name"></h3>
                                    <p id="c_id"></p>
                                    <p id="c_contact"></p>
                                </div>
                            </div>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn" id="outstanding_bal">
                                    Outstanding Bal. : ₹{{number_format(isset($totalOutstandingBalance) ? $totalOutstandingBalance : 0)}}
                                </a>
                                {{-- <a href="{{ route('billing-history',['id' => $slug]) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a> --}}

                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="" id="order_history_url">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill') }}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table_main_section mt-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">#S.No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">Pay. Mode</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">GST</th>
                                                    <th scope="col">Grand Total</th>
                                                    <th scope="col">Paid Amount</th>
                                                    <th scope="col">Credit Amount</th>
                                                    <th scope="col">Total item</th>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            var table;
            let currentUrl        = window.location.href;
            let slug              = currentUrl.split("/").pop();
            let url       = `{{ url('billing/billing-history') }}/${slug}`;    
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
                       "data": "bill_no"
                   },
                   {
                       "data": "payment_type"
                   },
                   {
                       "data": "total_amount"
                   },
                   {
                       "data": "gst_amount"
                   },
                   {
                        "data" : "grand_total"
                   },
                   {
                        "data" : "paid_amount"
                   },
                   {
                        "data" : "credit_coupon_id"
                   },
                   {
                       "data": "total_item",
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
                //    let backRoute = document.getElementById("back_route");
                //    let url = "{{route('advance-customer-details',['id' => '__slug__'])}}";

                   let orderHistoryRoute = document.getElementById("order_history_url");
                   let route = "{{route('order-history',['id'=> '__slug__'])}}";

                   route = route.replace('__slug__',settings.json.slug)
                //    url = url.replace('__slug__',settings.json.slug);
                //    backRoute.setAttribute("href",url);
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
    </section>

@endsection
