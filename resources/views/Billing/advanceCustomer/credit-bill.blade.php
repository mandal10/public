@extends('layouts.main')
@section('title', 'Credit Bill')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">

                        <div class="heading_box">
                            <div class="billing_customer_img">
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                <div>
                                    <h3>Shubham</h3>
                                    <p>Shub_001</p>
                                    <p>9696858596</p>
                                </div>
                            </div>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn">
                                    Outstanding Bal. : 1,00,000
                                </a>
                                <a href="{{ route('billing-history',['id' => 'eEPLLurz7E']) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>
    
                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="{{route('order-history',['id' => $customer->slug])}}">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill',['id' => $customer->slug]) }}">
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
                                                    <th scope="col">#S.NO.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Paid Amount</th>
                                                    <th scope="col">Pending Amount</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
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

             {{-- Pay for credit bill ************** --}}


       <div class="modal" id="PayAdvance">
        <div class="modal-dialog modal-dialog-centered PayAdvance">
            <div class="modal-content">
                <div class="modal-header deleteModalHeader">
                    <h4 class="modal-title">Pay Credit Bill</h4>
                    <button type="button" id="close_pay_modal" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pb-0">
                    <div class="item_name_box">
                        <div class="row">
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mb-3">
                                    <p class="item_name">Customer Name</p>
                                    <p class="item_Shirt">{{isset($order->customer) ? $order->customer->name : 'Customer'}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mb-3">
                                    <p class="item_name">Customer ID</p>
                                    <p class="item_Shirt">{{isset($order->customer) ? $order->customer->customer_id : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Phone No.</p>
                                    <p class="item_Shirt">{{isset($order->customer) ? $order->customer->contact : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Salesman Name</p>
                                    <p class="item_Shirt">{{isset($order->salesman) ? $order->salesman->name : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Order No.</p>
                                    <p class="item_Shirt">#{{isset($order) ? $order->order_no : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name text_color_green">Total amount</p>
                                    <p class="item_Shirt text_color_green">₹{{isset($order) ?  number_format($order->total_payment , 2) : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Pending amount</p>
                                    <p class="item_Shirt" id="pending_amount_in_modal">₹{{isset($order) ? number_format(($order->total_payment - $order->advance_payment),2) : 0}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Advance</p>
                                    <p class="item_Shirt" id="advance_amount_in_modal">₹{{isset($order) && $order->advance_payment_status == 1 ? $order->advance_payment : '0'}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pay_tab_content">
                        <h1 class="pay_heading">Payment Mode</h1>
                        <div class="table_main_section mb-0" role="tabpanel">
                            <div class="row">
                                <div class="col-md-4 col-sm-4 col-4">
                                    <div class="payment_box" id="cash_pay" onclick="makeActiveCash(this)">
                                        <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                        <p>Cash</p>
                                    </div>
                                </div>
                                {{-- onclick="makeActive(this,'1')" --}}
                                <div class="col-md-4 col-sm-4 col-4">
                                    <div class="payment_box" id="card_pay" onclick="makeActiveCard(this)">
                                        <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                        <p>Card</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-4">
                                    <div class="payment_box" id="upi_pay" onclick="makeActiveUpi(this)">
                                        <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                        <p>UPI</p>
                                    </div>
                                </div>
                                
                                <div class="col-lg-12 col-md-12 col-sm-12 mt-4" id="advance_amount_cash" style="display: none;">
                                    
                                    <div class="input_box input_width">
                                        <label for="">Cash Amount</label>
                                        <input type="number" min="0" oninput="validity.valid||(value='');" name="cash_amount" id="cash_amount"  id="customerName"
                                            placeholder="Advance Amount">
                                         
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="advance_amount_card" style="display: none;">
                                    <div class="input_box input_width">
                                        <label for="">Credit Card Amount</label>
                                        <input type="number" min="0" oninput="validity.valid||(value='');"  name="card_amount" id="card_amount"  id="customerName"
                                            placeholder="Advance Amount" >
                                      
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="advance_amount_upi" style="display: none;">
                                    <div class="input_box input_width">
                                        <label for="">Upi Amount</label>
                                        <input type="number" min="0" oninput="validity.valid||(value='');"  name="upi_amount" id="upi_amount"  id="customerName"
                                            placeholder="Advance Amount" >
                                 
                                    </div>
                                </div>
                              <div class="col-md-12 my-3">
                                <p id="payment_option" class="arror_text"></p>
                              </div>
                            </div>
                        </div>
                        <div class="add_partial_btn" >
                            <div class="delete_modal_footer pr-0" id="recieved_payment">
                                <button type="button" id="1" onclick="submitAmount(this)" class="Confirm_btn mr-0">Received</button>
                            </div>
                        </div>
                        {{-- start of partial --}}
                        {{-- end of partial --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </section>
    <script>
        var table;
        let currentUrl        = window.location.href;
        let slug              = currentUrl.split("/").pop();
        let url               = `{{ url('billing/credit-bill') }}/${slug}`;    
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
                   "data": "order_no"
               },
               {
                   "data": "total_payment",
               },
               {
                   "data": "t_paid_amount"
               },
               {
                   "data": "pending"
               },
               {
                   "data": "created_at"
               },
               {
                    "data" : "delivery_date"
               },
               {
                    "data" : "action"
               },
           ]
       });
   });
</script>
<script>
    function makeActiveCash(that)
     {
         if(that.classList.contains('activePayment')) {
             that.classList.remove("activePayment");
             document.getElementById("advance_amount_cash").style.display = "none";
             $("#cash_amount").val('');
         }else{
             that.classList.add("activePayment");
             document.getElementById("advance_amount_cash").style.display = "block";
             $('#payment_option').text("");
         }
     }
 //card
 function makeActiveCard(that)
     {
         if(that.classList.contains('activePayment')) {
             that.classList.remove("activePayment");
             document.getElementById("advance_amount_card").style.display = "none";
             $("#card_amount").val('');
         }else{
             that.classList.add("activePayment");
             document.getElementById("advance_amount_card").style.display = "block";
             $('#payment_option').text("");
         }
     }
 //upi
 function makeActiveUpi(that)
     {
         if(that.classList.contains('activePayment')) {
             that.classList.remove("activePayment");
             document.getElementById("advance_amount_upi").style.display = "none";
             $("#upi_amount").val('');

         }else{
             that.classList.add("activePayment");
             document.getElementById("advance_amount_upi").style.display = "block";
             $('#payment_option').text("");
         }
     }
</script>
@endsection
