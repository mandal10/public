@extends('layouts.main')
@section('title', 'Credit Bill')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ isset($backUrlReferer) ? $backUrlReferer : '#'}}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                @if(isset($customer) && ($customer->avtar == null || $customer->avtar == ''))
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                <img src="{{App\Services\UploadImage::getExistsSignedUrl($customer->avtar)}}"  alt="" style="cursor:pointer;" onclick="imageEnlarge(this.src)">
                                @endif
                                <div>
                                    <h3>{{isset($customer) ? $customer->name : 'Customer'}}</h3>
                                    <p>{{isset($customer) ? $customer->customer_id : 'NA'}}</p>
                                    <p>{{isset($customer) ? $customer->contact : 'NA'}}</p>
                                </div>
                            </div>
                            <button id="openOutStandingModal" data-toggle="modal" data-target="#Outstanding" class="d-none"></button>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn" id="Outstanding_btn"  onclick="getOuStanding(event,'{{$customer->slug}}','{{route('get-outstanding')}}')">
                                    {{-- Outstanding Bal.: {{isset($customer) ? number_format(((int)$customer->total_order_pay_amount - $customer->t_paid_amount),2) : 0}} --}}
                                    Outstanding Bal.: ₹{{isset($outstandingbalance) ? $outstandingbalance : 0}} 
                                </a>
                                <a href="{{ route('billing-history',['id' => $customer->slug]) }}" class="add_btn">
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

                             {{-- image enlarge --}}
                             <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
                             <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                                 <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                                     <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
                                 </div>
                             </div>
     

                        <input type="hidden" name="total_payment_of_orders" id="total_payment_of_orders" value="{{isset($customer) ? (int)$customer->total_order_pay_amount : 0 }}">
                        <input type="hidden" name='pending_pay' id="pending_pay" value="">
                        <input type="hidden" name='fabric_pending_pay' id="fabric_pending_pay" value="">
                        <input type="hidden" name="order_slug" id="order_slug" value="">
                        <input type="hidden" name="fabric_order_slug" id="fabric_order_slug" value="">
                        <input type="hidden" name='customer_id' id="customer_id" value="{{isset($customer) ? $customer->id : ''}}">
                        <input type="hidden" name="ajax_url" id="ajax_url" value="{{ route('submit-credit-bill-payment') }}">
                        <input type="hidden" name="fabric_credit_pay_url" id="fabric_credit_pay_url" value="{{ route('submit-fabric-credit-bill-payment') }}">
                        <div class="">
                            <div class="heading_box" style="align-items: baseline;">
                            
                                <ul class="nav nav-tabs running_Order_tab_box mt-4" role="tablist">
                                    <li class="nav-item mr-3" style="cursor: pointer">
                                            <a class="nav-link active" onclick="renderPartialView(this)" id="complete_tab" role="tab">
                                                Order Credit Bill</a>
                                    </li>
                                    <li class="nav-item" style="cursor: pointer">
                                        <a class="nav-link"  onclick="renderPartialView(this)" id="pending_tab"  role="tab">Fabric Credit Bill</a>
                                    </li>
                                </ul>
            
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane active table_main_section" id="CompleteTab" role="tabpanel">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
         {{-- Advance received successfully ***************--}}
       <button id="open_success_modal" data-toggle="modal" data-target="#successfullyModal" class="d-none"></button>
       <div class="modal" id="successfullyModal">
         <div class="modal-dialog modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header deleteModalHeader">
                     <h4 class="modal-title">Credit Bill Payment Recieved</h4>
                     <button type="button" class="close" data-dismiss="modal">&times;</button>
                 </div>
                 <div class="modal-body pb-0">
                     <div class="successfully_img">
                         <img src="{{url('assets/images/successfully.png')}}" alt="successfully image">
                         <h3>Advance received successfully</h3>
                     </div>
                     <div class="item_name_box">
                         <div class="row">
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mb-3">
                                     <p class="item_name">Customer Name</p>
                                     <p class="item_Shirt">{{isset($customer) ? $customer->name : 'Customer'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mb-3">
                                     <p class="item_name">Customer ID</p>
                                     <p class="item_Shirt">{{isset($customer) ? $customer->customer_id : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name">Phone No.</p>
                                     <p class="item_Shirt">{{isset($customer) ? $customer->contact : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name">Salesman Name</p>
                                     <p class="item_Shirt" id="salesman_name">{{isset($salesman) ? $salesman->name : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name">Order No.</p>
                                     <p class="item_Shirt" id="success_order_no">#{{isset($order) ? $order->order_no : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name text_color_green">Amount Paid</p>
                                     <span class="item_Shirt text_color_green" id="paid_credit_bill"></span>
                                 </div>
                             </div>
                            
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
                        {{-- end --}}

             {{-- Pay for order credit bill ************** --}}

        <button id="callModal" data-toggle="modal" data-target="#PayAdvance" class="d-none"></button>
        <div class="modal" id="PayAdvance">
            <div class="modal-dialog modal-dialog-centered PayAdvance">
                <div class="modal-content">
                    <div class="modal-header deleteModalHeader">
                        <h4 class="modal-title">Pay Order Credit Bill</h4>
                        <button type="button" id="close_pay_modal" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body pb-0">
                        <div class="item_name_box">
                            <div class="row">
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="item_name_box1 mb-3">
                                        <p class="item_name">Customer Name</p>
                                        <p class="item_Shirt">{{isset($customer) ? $customer->name : 'Customer'}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="item_name_box1 mb-3">
                                        <p class="item_name">Customer ID</p>
                                        <p class="item_Shirt">{{isset($customer) ? $customer->customer_id : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="item_name_box1 mr_btn">
                                        <p class="item_name">Phone No.</p>
                                        <p class="item_Shirt">{{isset($customer) ? $customer->contact : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="item_name_box1 mr_btn">
                                        <p class="item_name">Salesman Name</p>
                                        <p class="item_Shirt" id="order_salesmane">{{isset($salesman) ? $salesman->name : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="item_name_box1 mr_btn">
                                        <p class="item_name">Order No.</p>
                                        <p class="item_Shirt" id="order_number">#{{isset($order) ? $order->order_no : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-4 col-6">
                                    <div class="item_name_box1 mr_btn">
                                        <p class="item_name text_color_green">Total amount</p>
                                        <p class="item_Shirt text_color_green" id="total_amountt">₹{{isset($order) ?  number_format($order->total_payment , 2) : 'NA'}}</p>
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
                                            <input type="number"
                                            min="1"
                                            step="1"
                                           onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                           title="Numbers only" name="cash_amount" id="cash_amount"  id="customerName"
                                                placeholder="Advance Amount">
                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="advance_amount_card" style="display: none;">
                                        <div class="input_box input_width">
                                            <label for="">Credit Card Amount</label>
                                            <input type="number"
                                            min="1"
                                            step="1"
                                           onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                           title="Numbers only"  name="card_amount" id="card_amount"  id="customerName"
                                                placeholder="Advance Amount" >
                                        
                                        </div>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="advance_amount_upi" style="display: none;">
                                        <div class="input_box input_width">
                                            <label for="">Upi Amount</label>
                                            <input type="number"
                                            min="1"
                                            step="1"
                                           onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                           title="Numbers only"  name="upi_amount" id="upi_amount"  id="customerName"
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
                                    <button type="button" id="1" onclick="submitAmount()" class="Confirm_btn mr-0">Received</button>
                                </div>
                            </div>
                            {{-- start of partial --}}
                            {{-- end of partial --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
{{-- end --}}

{{-- pay for fabric credit --}}
<button id="callFabricPayModal" data-toggle="modal" data-target="#PayFabricCredit" class="d-none"></button>
<div class="modal" id="PayFabricCredit">
    <div class="modal-dialog modal-dialog-centered PayAdvance">
        <div class="modal-content">
            <div class="modal-header deleteModalHeader">
                <h4 class="modal-title">Pay Fabric Credit Bill</h4>
                <button type="button" id="fabric_pay_close_modal" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body pb-0">
                <div class="item_name_box">
                    <div class="row">
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mb-3">
                                <p class="item_name">Customer Name</p>
                                <p class="item_Shirt">{{isset($customer) ? $customer->name : 'Customer'}}</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mb-3">
                                <p class="item_name">Customer ID</p>
                                <p class="item_Shirt">{{isset($customer) ? $customer->customer_id : 'NA'}}</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mr_btn">
                                <p class="item_name">Phone No.</p>
                                <p class="item_Shirt">{{isset($customer) ? $customer->contact : 'NA'}}</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mr_btn">
                                <p class="item_name">Salesman Name</p>
                                <p class="item_Shirt" id="fabric_salesmane"></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mr_btn">
                                <p class="item_name">Order No.</p>
                                <p class="item_Shirt" id="fabric_order_number"></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mr_btn">
                                <p class="item_name text_color_green">Total amount</p>
                                <p class="item_Shirt text_color_green" id="fabric_total_amount"></p>
                            </div>
                        </div>
                       
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mr_btn">
                                <p class="item_name">Delivery payment</p>
                                <p class="item_Shirt" id="delivery_payment">₹{{isset($order) && $order->advance_payment_status == 1 ? $order->advance_payment : '0'}}</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-4 col-6">
                            <div class="item_name_box1 mr_btn">
                                <p class="item_name">Pending amount</p>
                                <p class="item_Shirt" id="fabric_peding_amount"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pay_tab_content">
                    <h1 class="pay_heading">Payment Mode</h1>
                    <div class="table_main_section mb-0" role="tabpanel">
                        <div class="row">
                            <div class="col-md-4 col-sm-4 col-4">
                                <div class="payment_box" id="fabric_cash_pay" onclick="fabricMakeActiveCash(this)">
                                    <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                    <p>Cash</p>
                                </div>
                            </div>
                            {{-- onclick="makeActive(this,'1')" --}}
                            <div class="col-md-4 col-sm-4 col-4">
                                <div class="payment_box" id="fabric_card_pay" onclick="fabricMakeActiveCard(this)">
                                    <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                    <p>Card</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-4">
                                <div class="payment_box" id="fabric_upi_pay" onclick="fabricMakeActiveUpi(this)">
                                    <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                    <p>UPI</p>
                                </div>
                            </div>
                            
                            <div class="col-lg-12 col-md-12 col-sm-12 mt-4" id="fabric_advance_amount_cash" style="display: none;">
                                
                                <div class="input_box input_width">
                                    <label for="">Cash Amount</label>
                                    <input type="number"
                                    min="1"
                                    step="1"
                                   onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                   title="Numbers only" name="fabric_cash_amount" id="fabric_cash_amount"  
                                        placeholder="Advance Amount">
                                    
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="fabric_advance_amount_card" style="display: none;">
                                <div class="input_box input_width">
                                    <label for="">Credit Card Amount</label>
                                    <input type="number"
                                    min="1"
                                    step="1"
                                   onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                   title="Numbers only"  name="fabric_card_amount" id="fabric_card_amount"  
                                        placeholder="Advance Amount" >
                                
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="fabric_advance_amount_upi" style="display: none;">
                                <div class="input_box input_width">
                                    <label for="">Upi Amount</label>
                                    <input type="number"
                                    min="1"
                                    step="1"
                                   onkeypress='return event.charCode >= 48 && event.charCode <= 57'
                                   title="Numbers only"  name="fabric_upi_amount" id="fabric_upi_amount" 
                                        placeholder="Advance Amount" >
                            
                                </div>
                            </div>
                        <div class="col-md-12 my-3">
                            <p id="fabric_payment_option" class="arror_text"></p>
                        </div>
                        </div>
                    </div>
                    <div class="add_partial_btn" >
                        <div class="delete_modal_footer pr-0" id="recieved_payment">
                            <button type="button" id="2" onclick="fabricCreditBillSubmitAmount()" class="Confirm_btn mr-0">Received</button>
                        </div>
                    </div>
                    {{-- start of partial --}}
                    {{-- end of partial --}}
                </div>
            </div>
        </div>
    </div>
</div>
{{-- end --}}

               {{-- Outstanding Balance --}}
               <div class="modal" id="Outstanding">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Outstanding Balance</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="Outstanding_heading">
                                        <h3>Outstanding Balance</h3>
                                        <p id="t_outStand">1,00,000</p>
                                    </div>
    
                                </div>
                                <div class="col-md-6 col-lg-6">
                                    <div class="billing_cash_box btn_right">
                                        <div style="display: flex;align-aitems:center;">
                                            <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                            <div>
                                                <p>Current Amount</p>
                                                <h4 id="runningDues">₹15000</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
    
                                <div class="col-md-6 col-lg-6">
                                    <div class="billing_cash_box billing_outstanding_box">
                                        <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Credit Amount</p>
                                            <h4 id="deliveredDues">₹85000</h4>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</div>
    </section>
    <script src="{{asset('assets/js/outstanding.js')}}"></script>
<script src="{{asset('assets/js/fabricCredit.js')}}"></script>
<script src="{{asset('assets/js/orderCredit.js')}}"></script>


<script>
    $(document).ready(function(){
       let element =  document.getElementById("complete_tab");
       renderPartialView(element);
    })
    function renderPartialView(that)
       {
                toastr.options = {
                                    "timeOut": "1000" 
                                };
                    $.ajax({
                        url: "{{ route('render-credit-bill-partial-view') }}",
                        method: "get",
                        dataType: "json",
                        data: {
                            "_token":  "{{ csrf_token() }}",
                            "id"    : that.id,
                        },
                        success: function(response) {
                            if(response.status && response.id == "pending_tab")
                            {
                                $('#CompleteTab').html('');
                                $('#complete_tab').removeClass('active');
                                $('#pending_tab').addClass('active');
                                $('#CompleteTab').html(response.table_view);
                            }else if(response.status && response.id == "complete_tab")
                            {
                                $('#CompleteTab').html('');
                                $('#complete_tab').addClass('active');
                                $('#pending_tab').removeClass('active');
                                $('#CompleteTab').html(response.table_view);
                            }
                            else{
                                toastr.error(response.error || "Something went wrong");
                            }
                        },
                        error: function(xhr, request, status, errorsponse) {
                            toastr.error(xhr.responseText);
                        }
                    });
        }
</script>
<script>
    function imageEnlarge(src)
    {
        $("#modalImage").attr("src",src);
        $("#openImageEnlarge").click();
    }
   </script>
@endsection
