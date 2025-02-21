@extends('layouts.main')
@section('title', 'Advance Customer Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('advance-customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                               @if(isset($order->customer) && ($order->customer->avtar == null || $order->customer->avtar == ''))
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                <img src="{{App\Services\UploadImage::getExistsSignedUrl($order->customer->avtar)}}"  alt="">
                                @endif

                                <input type="hidden" id="customer_id" value="{{isset($order->customer) ? $order->customer->id : ''}}">
                                <input type="hidden" id="order_slug" value="{{isset($order) ? $order->slug : ''}}">
                                <input type="hidden" id="total_payment_of_order" value="{{isset($order) ? $order->total_payment : '0'}}">
                                <div>
                                    <h3>{{isset($order->customer) ? $order->customer->name : 'Customer'}}</h3>
                                    <p>{{isset($order->customer) ? $order->customer->customer_id : 'NA'}}</p>
                                    <p>{{isset($order->customer) ? $order->customer->contact : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn" id="outstanding_bal">
                                    Outstanding Bal. : ₹{{ isset($order) ? ($order->advance_payment_status == 1 ? ($order->total_payment - $order->advance_payment) : number_format($order->total_payment, 2))  : '0' }}
                                </a>

                                {{-- <a class="Outstanding_btn" id="outstanding_bal_after_pay"  @if(isset($order) && $order->advance_payment_status == 1) style="display:block;" @else style="display:none;" @endif>
                                   
                                </a> --}}


                                <a href="{{ route('billing-history',['id' => $order->customer->slug]) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>

                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="{{ route('order-history',['id' => $order->customer->slug]) }}">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill') }}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <div class="billing_order_details">
                            <h1>Order Details</h1>
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Order No. <span>:</span></h3>
                                        <p>#{{isset($order) ? $order->order_no : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Salesman Name <span>:</span></h3>
                                        <p>{{isset($order->salesman) ? $order->salesman->name : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Total Item <span>:</span></h3>
                                        <p>{{isset($order->orderDetail) ? sizeof($order->orderDetail) : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3 class="text_color_green">Delivery Date <span>:</span></h3>
                                        <p class="text_color_green">{{isset($order) ? $order->delivery_date : 'NA'}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h1>Payment</h1>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Total Amount</p>
                                            <h4>₹{{isset($order) ? number_format($order->total_payment , 2) : 'NA'}} </h4>
                                        </div>
                                    </div>
                                    <a class="view_btn" href="#">View Breakup</a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4" id="pay_advance_div" 
                            @if(isset($order) && $order->advance_payment_status == 0) style="display:block;" @else style="display:none;" @endif>
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Advance</p>
                                            <h4>₹{{isset($order) && $order->advance_payment_status == 1 ? $order->advance_payment : '0'}}</h4>
                                        </div>
                                    </div>
                                    <a class="view_btn" data-toggle="modal" data-target="#PayAdvance"
                                        style="background-color: #44A53B;">Pay advance</a>
                                </div>
                            </div>

                            {{-- <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4" id="pay_advance_div" @if(isset($order) && $order->advance_payment_status == 1) style="display:block;" @endif> --}}
                                <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4" id="paid_advance_div" 
                                  @if(isset($order) && $order->advance_payment_status == 1) style="display:block;" @else style="display:none;" @endif>
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Advance Paid</p>
                                            <h4 style="color:#44A53B" id="paid_advance_h4">₹{{isset($order) && $order->advance_payment_status == 1 ? $order->advance_payment : '0'}}</h4>
                                        </div>
                                    </div>
                                    {{-- <a class="view_btn" style="background-color: #44A53B;">Advance Paid</a> --}}
                                </div>
                            </div>


                        </div>
                        {{-- start --}}
                            {{-- Advance received successfully ***************--}}
       <button id="open_success_modal" data-toggle="modal" data-target="#successfullyModal" class="d-none"></button>
       <div class="modal" id="successfullyModal">
         <div class="modal-dialog modal-dialog-centered">
             <div class="modal-content">
                 <div class="modal-header deleteModalHeader">
                     <h4 class="modal-title">Advance Recieved</h4>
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
                                     <p class="item_Shirt">{{isset($order->customer) ? $order->customer->name : 'Customer'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mb-3">
                                     <p class="item_name">Customer ID</p>
                                     <p class="item_Shirt">{{isset($order->customer) ? $order->customer->customer_id : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name">Phone No.</p>
                                     <p class="item_Shirt">{{isset($order->customer) ? $order->customer->contact : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name">Salesman Name</p>
                                     <p class="item_Shirt">{{isset($order->salesman) ? $order->salesman->name : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name">Order No.</p>
                                     <p class="item_Shirt">#{{isset($order) ? $order->order_no : 'NA'}}</p>
                                 </div>
                             </div>
                             <div class="col-md-4 col-sm-4 col-6">
                                 <div class="item_name_box1 mr_btn">
                                     <p class="item_name text_color_green">Advance Amount Paid</p>
                                     <span class="item_Shirt text_color_green" id="paid_advance"></span>
                                 </div>
                             </div>
                            
                         </div>
                     </div>
                 </div>
             </div>
         </div>
     </div>
                        {{-- end --}}
                        <h1>Garment Details</h1>

                        <div id="main">
                            <div class="row">
                                @if (sizeof($order->orderDetail) > 0 && isset($order->orderDetail))
                                @foreach ($order->orderDetail as $index =>$item)
                                <div class="col-md-6 col-sm-12">
                                    <div class="accordion" id="faqGarment">
                                  
                                        <div class="card">
                                            <div class="garment_drop" id="ItemDetails{{$loop->iteration}}">
                                                <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                    data-target="#ItemDetail1{{$loop->iteration}}" aria-expanded="true"
                                                    aria-controls="ItemDetail1{{$loop->iteration}}">
                                                    <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                        alt="Reports-icon" />
                                                    Item Details ({{$loop->iteration}})
                                                </a>
                                            </div>
                                            <div id="ItemDetail1{{$loop->iteration}}" class="collapse show" aria-labelledby="ItemDetails"
                                                data-parent="#faqGarment">
                                                <div class="card-body Garment_Details_box">
                                                    <div class="item_name_box">
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Item Name</p>
                                                            <p class="item_Shirt">{{isset($item->getGarments) ? $item->getGarments->name: 'NA'}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">MF ID</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->mfid : 'NA'}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Item ID</p>
                                                            <p class="item_Shirt">{{isset($item) ? Str::ucfirst($item->item_name . '_' . str()->random(2)): 'NA'}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Amount X Quantity</p>
                                                            <p class="item_Shirt">{{isset($item) ? '₹'.$item->fabric_amount .' X ' .$item->qty.'m' : 'NA'}}</p>
                                                        </div>

                                                        <div class="item_name_box1">
                                                            <p class="item_name">Total Amount</p>
                                                            <p class="item_Shirt" style="color:#34C201;">₹{{ isset($item) ?  number_format($item->total_amount , 2) : '0' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class=" upload_Garment_image">
                                                        <div class="garment_img_box">
                                                            <div class="item_name_box1" style="border-right: none">
                                                                <label for="">Fabric Images</label>
                                                                <div class="upload_Garment_img">
                                                                    @if (isset($item->getInventory->images) && !empty($item->getInventory->images))
                                                                    @foreach (json_decode($item->getInventory->images, true) as $image)
                                                                        <div class="edit_image">
                                                                            <img class="select_image"
                                                                                src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}"
                                                                                alt="Images">
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    No Images
                                                                @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="garment_img_box">
                                                            <div class="item_name_box1" style="border-right: none">
                                                                <label for="">Garment Photos</label>
                                                                <div class="upload_Garment_img">
                                                                    @if (isset($item->garment_photo) && !empty($item->garment_photo))
                                                                    @foreach (json_decode($item->garment_photo, true) as $image)
                                                                        <div class="edit_image">
                                                                            <img class="select_image"
                                                                                src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}"
                                                                                alt="Images">
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    No Images
                                                                @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="item_name_box mb-0 pb-3">
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <div class="item_name_box1 mb-3">
                                                                    <p class="item_name">Stitching Amount</p>
                                                                    <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->stitching_amount , 2) : '0' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="item_name_box1 mb-3">
                                                                    <p class="item_name">Embroidery Amount</p>
                                                                    <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->embroidery_amount  , 2) : '0' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Extra Amount</p>
                                                                    <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->embroidery_amount  , 2) : '0' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Total Amount</p>
                                                                    <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->total_amount , 2) : '0' }}</p>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="grand_total_box">
                                                        <div class="row">
                                                            <div class="col-md-6 col-sm-6 col-6">
                                                                <p>Grand Total</p>
                                                            </div>
                                                            <div class="col-md-6 col-sm-6 col-6">
                                                                <p>₹{{ isset($item) ?  number_format($item->total_amount , 2) : '0' }}</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                   
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal" id="PayAdvance">
                <div class="modal-dialog modal-dialog-centered PayAdvance">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Pay Advance</h4>
                            <button type="button" id="pay_advance_modal" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body pb-0">
                            <div class="table_main_section">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead class="table_thead">
                                                    <tr>
                                                        <th scope="col">Customer Name</th>
                                                        <th scope="col">Customer ID</th>
                                                        <th scope="col">Phone No.</th>
                                                        <th scope="col">Salesman Name</th>
                                                        <th scope="col">Order No.</th>
                                                        <th class="text_color_green" scope="col">Total amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="table_tbody">
                                                    <tr>
                                                        <td>{{isset($order->customer) ? $order->customer->name : 'Customer'}}</td>
                                                        <td>{{isset($order->customer) ? $order->customer->customer_id : 'NA'}}</td>
                                                        <td>{{isset($order->customer) ? $order->customer->contact : 'NA'}}</td>
                                                        <td>{{isset($order->salesman) ? $order->salesman->name : 'NA'}}</td>
                                                        <td>#{{isset($order) ? $order->order_no : 'NA'}}</td>
                                                        <td class="text_green_td">₹{{isset($order) ?  number_format($order->total_payment , 2) : 'NA'}}</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="pay_tab_content">
                                <h1 class="pay_heading">Payment Mode</h1>
                                <div class="table_main_section mb-0" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box activePayment" id="cash_pay" onclick="makeActive(this,'1')">
                                                <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                                <p>Cash</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box" id="card_pay" onclick="makeActive(this,'1')">
                                                <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                                <p>Card</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box" id="upi_pay" onclick="makeActive(this,'1')">
                                                <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                                <p>UPI</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box" id="credit_pay" onclick="makeActive(this,'1')">
                                                <img src="{{ url('assets/images/coupon.png') }}" alt="UPI">
                                                <p>Credit Coupon</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 mt-3 mb-3 text-center" id="advance_amount_first">
                                            <div class="input_box input_width">
                                                <label for="">Advance Amount</label>
                                                <input type="number" min="0"  name="advance_amount" id="advance_amount" value="{{ isset($order) ? $order->total_payment * 0.30 : 'NA' }}" id="customerName"
                                                    placeholder="Advance Amount" oninput="checkAdvanceAmount(this,'{{$order->total_payment}}','1')">
                                                    <span id="pay_amount" class="arror_text"></span>
                                            </div>
                                        </div>

                                        {{-- coupon --}}
                                        <div class="col-lg-12 col-md-12 col-sm-12 mt-3 text-center" id="coupon_div_first"  style="display: none;">
                                            <div class="input_box input_width">
                                                <label for="">Credit Coupon Code</label>
                                                <input type="text" name="coupon_code" id="coupon_code" value=""
                                                    placeholder="Coupon Code" oninput="checkCouponCode(this)" >
                                                    <span id="cr_coupon_error" class="arror_text"></span>
                                                    <span id="cr_coupon" class="arror_text" style="color:green !important;"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 mt-3 text-center" id="credit_coupon_amount_div_first" style="display: none;">
                                            <div class="input_box input_width">
                                                <label for="">Credit Coupon Amount</label>
                                                <input type="number" min="0" readonly name="credit_coupon_amount" id="credit_coupon_amount" value="" id="customerName"
                                                    placeholder="Credit Coupon Amount" class="disabled_input">
                                                    <span id="pay_amount" class="arror_text"></span>
                                            </div>
                                        </div>
                                        {{-- end --}}
                                      
                                    </div>
                                </div>
                                <div class="add_partial_btn mt-3">
                                    <div class="delete_modal_footer" id="add_partial_payment_first">
                                        <button type="button" class="Confirm_btn mr-0" onclick="onclickShow()">Add Partial Payment </button>
                                    </div>
                                    <div class="delete_modal_footer pr-0">
                                        <button type="button" id="1" onclick="submitAmount(this)" class="Confirm_btn mr-0">Received</button>
                                    </div>
                                </div>

                                <div class="table_main_section mb-0" id="AddPartial" role="tabpanel">
                                    <h1 class="pay_heading">Payment Mode</h1>
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box activePayment" id="cash_pay_partial" onclick="makeActive(this,'2')">
                                                <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                                <p>Cash</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box" id="card_pay_partial" onclick="makeActive(this,'2')">
                                                <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                                <p>Card</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-4">
                                            <div class="payment_box" id="upi_pay_partial" onclick="makeActive(this,'2')">
                                                <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                                <p>UPI</p>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 mt-3 text-center">
                                            <div class="input_box input_width">
                                                <label for="">Cash Amount</label>
                                                <input type="number" min="0"  name="advance_amount_partial" id="advance_amount_partial" value="{{ isset($order) ? $order->total_payment * 0.30 : 'NA' }}" id="customerName"
                                                    placeholder="Advance Amount" oninput="checkAdvanceAmount(this,'{{$order->total_payment}}','2')">
                                                    <span id="pay_amount_2" class="arror_text"></span>
                                            </div>
                                        </div>
                                      
                                        <div class="col-lg-6 col-md-6 col-sm-12 mt-4">
                                            <div class="input_box">
                                                <label for="">Advance Amount</label>
                                                <input type="text" class="disabled_input" name="partial_advance_amount" id="partial_advance_amount"
                                                    placeholder="Advance Amount" readonly value="{{ isset($order) ? $order->total_payment * 0.30 : 'NA' }}">
                                            </div>
                                        </div>
                                        
                                    </div>
                                    <div class="add_partial_btn mt-3">
                                        <div class="delete_modal_footer" id="add_partial_payment_second">
                                            <button type="button" id="2" class="Confirm_btn mr-0" onclick="onclickShow()">Add Partial Payment </button>
                                        </div>
                                        <div class="delete_modal_footer pr-0">
                                            <button type="button" id="2" onclick="submitAmount(this)" class="Confirm_btn mr-0">Received</button>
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
<script>
   function checkAdvanceAmount(that, total_amount,id) {
    let creditCouponAmountElement = document.getElementById("credit_coupon_amount");
    let creditCouponAmount        = parseInt(creditCouponAmountElement.value);
    let minAmountToPay            = total_amount * 0.30;
    let advanceAmount             = parseFloat(that.value);
    const messageSelector = (id === '1') ? "#pay_amount" : "#pay_amount_2";
    
    if (creditCouponAmount && advanceAmount) {
            const totalAmount = advanceAmount + creditCouponAmount;
            if (totalAmount < minAmountToPay) {
                $(messageSelector).text("Total of Coupon amount and cash amount is still lower than 30% of total payment");
                return false;
            } else {
                $(messageSelector).text("");
                return true;
            }
    }
    else{
        if (advanceAmount < minAmountToPay) {
            $(messageSelector).text("Need to Pay Minimum 30% of Total Amount");
            return false; 
        }else if(advanceAmount > total_amount)
        {
            $(messageSelector).text("Advance amount is bigger than total amount");
            return false; 
        }
        else {
            $(messageSelector).text(""); 
            return true;
        }
    }
}
</script>
<script>
    function checkCouponCode(that)
    {
        let couponCode = that.value;
        let customerId = $("#customer_id").val();
        toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('check-credit-coupon') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "coupon_code": couponCode,
                                "customer_id" : customerId,
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    $("#cr_coupon_error").text("");
                                    $("#credit_coupon_amount").val(response.amount);
                                    $("#cr_coupon").text("Valid Credit Coupon");
                                    $("#pay_amount").text(""); 
                                }
                            },
                            error: function(xhr, request, status, errorsponse) {
                                const response = JSON.parse(xhr.responseText);
                                if (response.error) {
                                    errorMessage = response.error;
                                    $("#credit_coupon_amount").val('');
                                    $("#cr_coupon").text("");
                                    $("#cr_coupon_error").text(errorMessage);
                                }
                            }
                        });
    }   
</script>
<script>
    function submitAmount(that)
    {
        const messageSelector = (that.id === '1') ? "#pay_amount" : "#pay_amount_2";
        let customerId         = $("#customer_id").val();
        var couponElement      = document.getElementById("coupon_code");
        var creditCouponAmount = document.getElementById("credit_coupon_amount");
       
        var element = (that.id === '2') ? document.getElementById("advance_amount_partial") : document.getElementById("advance_amount");
        let advanceAmount = element.value;
        let slug = $("#order_slug").val();
                 toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('submit-advance-payment') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token"             :  "{{ csrf_token() }}",
                                "advanceAmount"      : advanceAmount,
                                "creditCouponAmount" : creditCouponAmount.value,
                                "order_slug"         : slug,
                                "coupon_code"        : couponElement.value,
                                "customer_id"        : customerId,
                                "paymentMode"        : paymentMode,
                                "couponCode"         : couponElement.value,
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    toastr.success(response.success);
                                    if(response.data_saved)
                                        {   
                                            let totalAmount  = $("#total_payment_of_order").val();
                                            let dueAmount = parseInt(totalAmount) - parseInt(response.totalAmountPaid);
                                            $("#outstanding_bal").html("Outstanding Bal.: ₹" + dueAmount);
                                            $("#paid_advance_h4").html("₹" + response.totalAmountPaid);
                                            $("#pay_advance_modal").click();
                                            $("#paid_advance").text(response.totalAmountPaid);
                                            $("#open_success_modal").click();
                                            document.querySelector("#pay_advance_div").style.display = "none";
                                            document.querySelector("#paid_advance_div").style.display = "block";
                                        }
                                }
                            },
                            error: function(xhr, request, status, errorsponse) {
                                const response = JSON.parse(xhr.responseText);
                                  errorMessage = response.error;
                                if (response.error && response.payment_type != 4) {
                                    $(messageSelector).text(errorMessage);
                                }else{
                                    $("#cr_coupon_error").text(errorMessage);
                                }
                            }
                        });
    }
</script>
    <script>
        function onclickShow() {
            var element = document.getElementById("advance_amount");
            document.getElementById("credit_coupon_amount_div").style.display = "block";
            var couponElement = document.getElementById("coupon_code");
            couponElement.required = true;

            $("#pay_amount").text(""); 
            document.getElementById("coupon_div").style.display = "block";
            document.getElementById("AddPartial").style.display = "block";
            // document.querySelector(".add_partial_btn").style.display = "none";
        }

    </script>
    <script>
        var paymentMode = '1';
       function makeActive(that,cateId)
       {
        let cashDiv    =  (cateId === '2') ? "cash_pay_partial" : "cash_pay";
        let cardDiv    =  (cateId === '2') ? "card_pay_partial" : "card_pay";
        let upiDiv     =  (cateId === '2') ? "upi_pay_partial"  : "upi_pay";
        let couponDiv  =   "credit_pay";

        var cardPayElement          =  document.getElementById(cardDiv);
        var cashPayElement          = document.getElementById(cashDiv);
        var upiPayElement           = document.getElementById(upiDiv);
        var creditCouponPayElement  = document.getElementById(couponDiv);

           if(that.id === "cash_pay" || that.id === "cash_pay_partial")
           {
               makeBoxDeactiveThenActive(that,cardPayElement,cashPayElement,upiPayElement,creditCouponPayElement);
               makeDivDisplayBlockOrNone();
               paymentMode = "1";
           }
           else if(that.id === "card_pay" || that.id === "card_pay_partial")
           {
               makeDivDisplayBlockOrNone();
               makeBoxDeactiveThenActive(that,cardPayElement,cashPayElement,upiPayElement,creditCouponPayElement);
               paymentMode = "2";
           }
           else if(that.id === "upi_pay" || that.id === "upi_pay_partial")
           {
            
               makeDivDisplayBlockOrNone();
               makeBoxDeactiveThenActive(that,cardPayElement,cashPayElement,upiPayElement,creditCouponPayElement);
               that.classList.add("activePayment");
               paymentMode = "3";
           }
           else if(that.id == "credit_pay")
           {
               cashPayElement.classList.remove("activePayment");
               cardPayElement.classList.remove("activePayment");
               upiPayElement.classList.remove("activePayment");
               that.classList.add("activePayment");
               document.getElementById("coupon_div_first").style.display = "block";
               document.getElementById("credit_coupon_amount_div_first").style.display = "block";
               document.getElementById("advance_amount_first").style.display = "none";
               document.getElementById("add_partial_payment_first").style.display = "none";
               $("#advance_amount").val('');
               $("#pay_amount").text("");
               paymentMode = "4";
           }

           return true;
       }
       function makeDivDisplayBlockOrNone()
          {
               document.getElementById("advance_amount_first").style.display           = "block";
               document.getElementById("coupon_div_first").style.display               = "none";
               document.getElementById("credit_coupon_amount_div_first").style.display = "none";
               document.getElementById("add_partial_payment_first").style.display      = "block";
               $("#credit_coupon_amount").val('');
               $("#coupon_code").val('');
               $("#cr_coupon_error").text("");
               return true;
           }
       function makeBoxDeactiveThenActive(element,cardPayElement,cashPayElement,upiPayElement,creditCouponPayElement)
          {
               cashPayElement.classList.remove("activePayment");
               cardPayElement.classList.remove("activePayment");
               upiPayElement.classList.remove("activePayment");
               creditCouponPayElement.classList.remove("activePayment");
               element.classList.add("activePayment");
          }
     
    </script>
@endsection
