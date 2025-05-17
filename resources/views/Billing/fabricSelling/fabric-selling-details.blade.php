@extends('layouts.main')
@section('title', 'Fabric Selling Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a title="Back" href="{{ route('fabric-selling') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                         

                            <div class="billing_customer_img">
                                @if(isset($fabricCustomer->customer) && ($fabricCustomer->customer->avtar == null || $fabricCustomer->customer->avtar == ''))
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                <img src="{{App\Services\UploadImage::getExistsSignedUrl($fabricCustomer->customer->avtar)}}"  onclick="imageEnlarge(this.src)" style="cursor: pointer" alt="">
                            @endif
                                <div>
                                    <h3>{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->name : 'Customer'}}</h3>
                                    <p>{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->customer_id : 'NA'}}</p>
                                    <p>{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->contact : 'NA'}}</p>
                                </div>
                            </div>
                            <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
                            <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                                    <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
                                </div>
                            </div>
                            <input type="hidden" name="total_payment_of_order" id="total_payment_of_order" value="{{isset($fabricCustomer) ? $fabricCustomer->total_amount : 0}}">
                            <input type="hidden" name="fabric_selling_slug" id="fabric_selling_slug" value="{{isset($fabricCustomer) ? $fabricCustomer->slug : ''}}">
                            <input type="hidden" name="customer_id" id="customer_id" value="{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->id : ''}}">

                            <button id="openOutStandingModal" data-toggle="modal" data-target="#Outstanding" class="d-none"></button>
                            <div class="date_filter_box mobile_responsive">
                                <a title="View Outstanding Balance" class="Outstanding_btn" id="Outstanding_btn" onclick="getOuStanding(event,'{{$fabricCustomer->customer->slug}}','{{route('get-outstanding')}}')">
                                    Outstanding Bal. : {{isset($totalOutStanding) ? "₹".number_format($totalOutStanding,2) : 0}}
                                </a>
                         
                                            <a title="View Bill History" href="{{ route('billing-history',['id' => $fabricCustomer->customer->slug]) }}" class="add_btn">
                                                <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                                Bill History
                                            </a>
                                        

                                <div class="dropdown billing_history">
                                    <button title="More Action" class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{route('credit-bill',['id' => $fabricCustomer->customer->slug])}}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a>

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
                                                                        <p class="item_Shirt">{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->name : 'NA'}}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-sm-4 col-6">
                                                                    <div class="item_name_box1 mr_btn">
                                                                        <p class="item_name">Phone No.</p>
                                                                        <p class="item_Shirt">{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->contact : 'NA'}}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-sm-4 col-6">
                                                                    <div class="item_name_box1 mr_btn">
                                                                        <p class="item_name">Salesman Name</p>
                                                                        <p class="item_Shirt">{{isset($fabricCustomer->getSalesman) ? $fabricCustomer->getSalesman->name : 'NA'}}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-sm-4 col-6">
                                                                    <div class="item_name_box1 mr_btn">
                                                                        <p class="item_name">Order No.</p>
                                                                        <p class="item_Shirt">#{{isset($fabricCustomer) ? $fabricCustomer->order_no : 'NA'}}</p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-sm-4 col-6">
                                                                    <div class="item_name_box1 mr_btn">
                                                                        <p class="item_name text_color_green">Total Amount Paid</p>
                                                                        <span class="item_Shirt text_color_green" id="paid_advance">{{isset($$totalPaidAmount) ? $totalPaidAmount : 0 }}</span>
                                                                    </div>
                                                                </div>
                                                               
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                                           {{-- end --}}
                        <div class="row mb-3 mt-4">
                            <div class="col-md-12">
                                <h1>Payment</h1>
                            </div>
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4" id="pay_div">
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Total Amount</p>
                                            <h4>₹{{isset($fabricCustomer) ? number_format($fabricCustomer->total_amount,2) : 0}}</h4>
                                        </div>
                                    </div>
                                    @if($fabricCustomer->payment_status != "1")
                                    <a class="view_btn" data-toggle="modal" data-target="#PayAdvance" id="pay_button">Pay
                                        Amount</a>
                                        @else
                                        <h4>Paid <img src="{{asset('assets/images/verify.png')}}"/></h4>
                                        @endif
                                        <h4 style="display: none;" id="amount_paid_h4">Paid <img src="{{asset('assets/images/verify.png')}}"/></h4>
                                    </div>
                                </div>
                            </div>
                            
                        <h1>Garment Details</h1>
                        <div id="main">
                            <div class="row">
                                @if (sizeof($relatedItems) > 0 && isset($relatedItems))
                             
                                @foreach ($relatedItems as $index =>$item)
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
                                                            <p class="item_name">MFID*</p>
                                                            <p class="item_Shirt">{{$item->mfid}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Article No.*</p>
                                                            <p class="item_Shirt">{{$item->article_no}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Quantity</p>
                                                            <p class="item_Shirt">{{$item->qty}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Amount</p>
                                                            <p class="item_Shirt">₹{{number_format($item->fabric_amt,2)}}</p>
                                                        </div>

                                                        <div class="item_name_box1">
                                                            <p class="item_name">Total Amount</p>
                                                            <p class="item_Shirt">₹{{number_format(($item->fabric_amt * $item->qty),2)}}</p>
                                                        </div>
                                                        {{-- <div class="item_name_box1">
                                                            <p class="item_name">Discount</p>
                                                            <p class="item_Shirt">-100</p>
                                                        </div> --}}
                                                    </div>
                                                    <div class=" upload_Garment_image">
                                                        <div class="garment_img_box">
                                                            <div class="item_name_box1" style="border-right: none">
                                                                <label for="">Fabric Images</label>
                                                                <div class="upload_Garment_img">
                                                                    @if (isset($item->getInventory->images) && !empty($item->getInventory->images) && (is_array($item->getInventory->images) || Str::isJson($item->getInventory->images)))
                                                                    @foreach (json_decode($item->getInventory->images, true) as $image)
                                                                        <div class="edit_image">
                                                                            <img class="select_image"
                                                                                src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}"
                                                                                alt="Images" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    No Images
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                   
                                                    <div class="grand_total_box">
                                                        <div class="row">
                                                            <div class="col-md-6 col-sm-6 col-6">
                                                                <p>Total Amount</p>
                                                            </div>
                                                            <div class="col-md-6 col-sm-6 col-6">
                                                                <p>₹{{number_format(($item->fabric_amt * $item->qty),2)}}</p>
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
            {{-- PayAdvance Modal --}}

            <div class="modal" id="PayAdvance">
                <div class="modal-dialog modal-dialog-centered PayAdvance">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Pay for Fabric</h4>
                            <button type="button" id="pay_for_fabric_close" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="item_name_box">
                                <div class="row">
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mb-3">
                                            <p class="item_name">Customer Name</p>
                                            <p class="item_Shirt">{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->name : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Phone No.</p>
                                            <p class="item_Shirt">{{isset($fabricCustomer->customer) ? $fabricCustomer->customer->contact : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Salesman Name</p>
                                            <p class="item_Shirt">{{isset($fabricCustomer->getSalesman) ? $fabricCustomer->getSalesman->name : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Order No.</p>
                                            <p class="item_Shirt">#{{isset($fabricCustomer) ? $fabricCustomer->order_no : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name text_color_green">Total amount</p>
                                            <p class="item_Shirt text_color_green">₹{{isset($fabricCustomer) ? number_format($fabricCustomer->total_amount , 2) : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Paid Amount</p>
                                            <p class="item_Shirt">₹{{isset($fabricCustomer->t_paid_amount) ? $fabricCustomer->t_paid_amount : 0}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Pending amount</p>
                                            <p class="item_Shirt" id="due_amount1">₹{{isset($orderSummary) ? (($orderSummary->total_payment - $orderSummary->t_paid_amount) ?? 0) : 0}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                               {{-- start --}}
                        
                            <div class="pay_tab_content">
                                <h1 class="pay_heading">Payment Mode</h1>
                                <div class="table_main_section mb-0" role="tabpanel">
                                    <div class="row">
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box" id="cash_pay" onclick="makeActiveCash(this)">
                                                <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                                <p>Cash</p>
                                            </div>
                                        </div>
                                        {{-- onclick="makeActive(this,'1')" --}}
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box" id="card_pay" onclick="makeActiveCard(this)">
                                                <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                                <p>Card</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box" id="upi_pay" onclick="makeActiveUpi(this)">
                                                <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                                <p>UPI</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div class="payment_box" id="credit_pay" onclick="makeActiveCoupon(this)">
                                                <img src="{{ url('assets/images/coupon.png') }}" alt="UPI">
                                                <p>Credit Coupon</p>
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
                                          {{-- coupon --}}
                                          <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="coupon_div_first"  style="display: none;">
                                            <div class="input_box input_width">
                                                <label for="">Credit Coupon Code</label>
                                                <input type="text" name="coupon_code" id="coupon_code" value=""
                                                    placeholder="Coupon Code" oninput="checkCouponCode(this)" >
                                                    <span id="cr_coupon_error" class="arror_text"></span>
                                                    <span id="cr_coupon" class="arror_text" style="color:green !important;"></span>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 mt-3" id="credit_coupon_amount_div_first" style="display: none;">
                                            <div class="input_box input_width">
                                                <label for="">Credit Coupon Amount</label>
                                                <input type="number" min="0" readonly name="credit_coupon_amount" id="credit_coupon_amount" value="" id="customerName"
                                                    placeholder="Credit Coupon Amount" class="disabled_input">
                                                    <span id="pay_amount" class="arror_text"></span>
                                            </div>
                                        </div>
                                        {{-- end --}}

                                        
                                      <div class="col-md-12 my-3">
                                        <p id="payment_option" class="arror_text"></p>
                                      </div>
                                    </div>
                                </div>
                                <div class="add_partial_btn" >
                                    {{-- <div class="delete_modal_footer" id="add_partial_payment_first">
                                        <button type="button" class="Confirm_btn mr-0" onclick="onclickShow()">Add Partial Payment </button>
                                    </div> --}}
                                    <div class="delete_modal_footer pr-0" id="recieved_payment">
                                        <button type="button" id="1" onclick="submitAmount(this)" class="Confirm_btn mr-0">Recieved</button>
                                    </div>
                                </div>
                                {{-- start of partial --}}
                                {{-- end of partial --}}
                            </div>
                        </div>
                    
                    </div>
                </div>
            </div>


            {{-- Outstanding Balance --}}
            <div class="modal" id="Outstanding">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Outstanding Balance</h4>
                            <button title="Close" type="button" class="close" data-dismiss="modal">&times;</button>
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
    <script>
        function imageEnlarge(src)
        {
            $("#modalImage").attr("src",src);
            $("#openImageEnlarge").click();
        }
       </script>
    <script>
        //cash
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
     //credit coupon
     function makeActiveCoupon(that)
         {
             if(that.classList.contains('activePayment')) {
                 that.classList.remove("activePayment");
                 document.getElementById("coupon_div_first").style.display = "none";
                 document.getElementById("credit_coupon_amount_div_first").style.display = "none";
             }else{
                 that.classList.add("activePayment");
                 document.getElementById("coupon_div_first").style.display = "block";
                 document.getElementById("credit_coupon_amount_div_first").style.display = "block";
                 $('#payment_option').text("");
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
                                }else{
                                    toastr.error("Something went wrong");
                                }
                            }
                        });
    }   
</script>
<script>
    function submitAmount(that)
    {
        if(!$("#cash_pay").hasClass('activePayment') && !$("#card_pay").hasClass('activePayment') && !$("#upi_pay").hasClass('activePayment') && !$("#credit_pay").hasClass('activePayment'))
        {
            $("#payment_option").text("Please select one of the payment option");
            return false;
        }
       
        const messageSelector  = "#pay_amount";
        let customerId         = $("#customer_id").val();
        var cashAmount         = document.getElementById("cash_amount");
        var cardAmount         = document.getElementById("card_amount");
        var upiAmount          = document.getElementById("upi_amount");
        var couponElement      = document.getElementById("coupon_code");
        var creditCouponAmount = document.getElementById("credit_coupon_amount");
        let slug               = $("#fabric_selling_slug").val();

                 toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('fabric-selling-payment') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token"             :  "{{ csrf_token() }}",
                                "fabric_selling_slug": slug,
                                "cashAmount"         : cashAmount.value,
                                "cardAmount"         : cardAmount.value,
                                "upiAmount"          : upiAmount.value,
                                "customer_id"        : customerId,
                                "couponCode"         : couponElement.value,
                                "creditCouponAmount" : creditCouponAmount.value,
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    toastr.success(response.success);
                                    if(response.data_saved)
                                        {   
                                            let totalAmount  = $("#total_payment_of_order").val();
                                            let dueAmount = parseInt(totalAmount) - parseInt(response.totalAmountPaid);
                                            $("#Outstanding_btn").html("Outstanding Bal.: ₹" + response.totalOutStanding);
                                            $("#pay_for_fabric_close").click();
                                            $("#paid_advance").text(response.totalAmountPaid);
                                            $("#open_success_modal").click();
                                            document.querySelector("#pay_button").style.display = "none";
                                            document.querySelector("#amount_paid_h4").style.display = "block";
                                        }
                                }
                            },
                            error: function(xhr, request, status, errorsponse) {
                                const response = JSON.parse(xhr.responseText);
                                  errorMessage = response.error;
                                if (response.error) {
                                    $("#payment_option").text(errorMessage);
                                }else{
                                    toastr.error("Something went wrong");
                                }
                            }
                        });
    }
</script>
<script src="{{asset('assets/js/outstanding.js')}}"></script>
@endsection
