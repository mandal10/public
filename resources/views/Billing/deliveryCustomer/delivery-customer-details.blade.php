@extends('layouts.main')
@section('title', 'Delivery Customer Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a title="Back" href="{{ isset($backUrl) ? $backUrl : route('delivery-customer') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                @if(isset($customer) && ($customer->avtar == null || $customer->avtar == ''))
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                <img src="{{App\Services\UploadImage::getExistsSignedUrl($customer->avtar)}}" onclick="imageEnlarge(this.src)" style="cursor: pointer" alt="">
                                @endif
                                <div>
                                    <h3>{{isset($customer) ? $customer->name : 'Customer'}}</h3>
                                    <p>{{isset($customer) ? $customer->customer_id : 'NA'}}</p>
                                    <p>{{isset($customer) ? $customer->contact : 'NA'}}</p>
                                </div>
                            </div>
                            <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
                            <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                                    <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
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

                            <input type="hidden" name="total_payment_of_order" id="total_payment_of_order" value="{{isset($orderSummary) ? $orderSummary->total_payment : 0}}">
                            <input type="hidden" name="customer_id" id="customer_id" value="{{isset($customer) ? $customer->id : 'NA'}}">
                            <input type="hidden" name="order_slug" id="order_slug" value="{{isset($orderSummary) ? $orderSummary->slug : 'NA'}}" >
                            {{-- @php
                                dd($orderSummary->orderDetail->pluck('id')->toArray());
                            @endphp --}}
                            <input type="hidden" name="item_ids[]" id="item_ids" value="{{isset($orderSummary->orderDetail) ? json_encode($orderSummary->orderDetail->pluck('id')->toArray()) : '[]' }}" multiple>
                            <button id="openOutStandingModal" data-toggle="modal" data-target="#Outstanding" class="d-none"></button>

                            <div class="date_filter_box mobile_responsive">
                                <a title="View Outstanding Balance" id="Outstanding_btn" class="Outstanding_btn"  onclick="getOuStanding(event,'{{$customer->slug}}','{{route('get-outstanding')}}')">
                                    {{-- Outstanding Bal. : ₹{{isset($orderSummary) ? number_format(($orderSummary->total_payment - $orderSummary->t_paid_amount),2) : 0}} --}}
                                    Outstanding Bal. : ₹{{isset($outstandingbalance) ? number_format($outstandingbalance,2) : 0}}
                                </a>
                                <a title="View Bill History" href="{{ route('billing-history',['id' => $customer->slug]) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>

                                <div class="dropdown billing_history">
                                    <button title="More Action" class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="{{ route('order-history',['id' => $customer->slug]) }}">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill',['id' => $customer->slug]) }}">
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
                                        <p>#{{isset($orderSummary) ? $orderSummary->order_no : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Total Item <span>:</span></h3>
                                        <p>{{isset($totalItemCount) ? $totalItemCount : 0}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Order Date <span>:</span></h3>
                                        <p class="text_color_green">{{isset($orderSummary) ? date('d-m-Y',strtotime($orderSummary->created_at)) : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Salesman Name <span>:</span></h3>
                                        <p>{{isset($orderSummary->salesman) ? $orderSummary->salesman->name : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Delivered Item <span>:</span></h3>
                                        <p>{{isset($deliveredOrderCount) ? $deliveredOrderCount : 0}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Delivery Date <span>:</span></h3>
                                        <p class="text_color_green">{{isset($orderSummary) ? date('d-m-Y',strtotime($orderSummary->delivery_date)) : 'NA'}}</p>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="billing_order_item_name">
                                        <h3>Total for Delivery <span>:</span></h3>
                                        <p>{{isset($orderSummary->orderDetail) ? $orderSummary->orderDetail->count() : 'NA'}}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="total_amount_of_order" value="{{isset($orderSummary) ? $orderSummary->total_payment : 0}}">
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Total Amount</p>
                                            <h4>₹{{isset($orderSummary) ? number_format($orderSummary->total_payment , 2) : 'NA'}} </h4>
                                        </div>
                                    </div>
                                    <a title="View Breakup Details" class="view_btn" data-toggle="modal" data-target="#viewBreakup">View Breakup</a>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box btn_right">
                                    <div style="display: flex;align-aitems:center;">
                                        <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                        <div>
                                            <p>Advance Paid</p>
                                            <h4 id="advancePaid">₹{{isset($orderSummary) ? number_format($orderSummary->advance_payment,2) : 0}}</h4>
                                        </div>
                                    </div>
                                    {{-- <a class="view_btn" data-toggle="modal" data-target="#PayAdvance"
                                        style="background-color: #44A53B">Pay advance</a> --}}
                                </div>
                            </div>
                               <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Paid Amount</p>
                                        <h4 id="total_paid_amountt">₹{{isset($orderSummary) ? number_format(($orderSummary->t_paid_amount),2) : 0}}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Pending Amount</p>
                                        <h4 id="due_amount2">₹{{isset($orderSummary) ? number_format(($orderSummary->total_payment - $orderSummary->t_paid_amount),2) : 0}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <h1>Garment for delivery details</h1>
                        <button id="open_success_modal" data-toggle="modal" data-target="#successfullyModal" class="d-none"></button>
                            {{-- Advance received successfully ***************--}}
       
       <div class="modal" id="successfullyModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header deleteModalHeader">
                    <h4 class="modal-title">Payment Recieved</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body pb-0">
                    <div class="successfully_img">
                        <img src="{{url('assets/images/successfully.png')}}" alt="successfully image">
                        <h3>Payment received successfully</h3>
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
                                    <p class="item_Shirt">{{isset($orderSummary->salesman) ? $orderSummary->salesman->name : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Order No.</p>
                                    <p class="item_Shirt">#{{isset($orderSummary) ? $orderSummary->order_no : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name text_color_green">Amount Paid</p>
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
                        <div class="row">
                            <div class="col-md-12">
                                <div class="make_payment_box">
                                     @if(isset($orderSummary) && isset($orderSummary->orderDetail) && (($orderSummary->total_payment - $orderSummary->t_paid_amount) <= $orderSummary->orderDetail->sum('total_amount')))
                                        <input type="hidden" name="pending_amount1" id="pending_amount1" value="{{isset($orderSummary) ? $orderSummary->total_payment - $orderSummary->t_paid_amount : 0}}">
                                    <h3>Total Amount : ₹{{isset($orderSummary) ? number_format(($orderSummary->total_payment - $orderSummary->t_paid_amount),2) : 0}}</h3>
                                    <span style="font-family: Arial, Helvetica, sans-serif;color:white; margin-right: -565px;font-weight: 700;display:none;" id="text_written">Payment Done</span><img id="verify_icon" src="{{asset('assets/images/verify.png')}}" alt="" class="badge_class" style="display: none;">


                                    @if(isset($orderSummary) && ($orderSummary->total_payment - $orderSummary->t_paid_amount) < 1)
                                    <a id="complete_payment" title="Make Process Complete" class="make_payment_btn" onclick="makeProcessComplete(event)">Complete Payment</a>
                                    <span style="font-family: Arial, Helvetica, sans-serif;color:white; margin-right: -608px;font-weight: 700;display:none;" id="text_written">Payment Done</span><img id="verify_icon" src="{{asset('assets/images/verify.png')}}" alt="" class="badge_class" style="display: none;">
                                    @else
                                        <a title="Pay for Delivery" data-toggle="modal" data-target="#PayAdvance" class="make_payment_btn">Make Payment</a>
                                    <span style="font-family: Arial, Helvetica, sans-serif;color:white; margin-right: -565px;font-weight: 700;display:none;" id="text_written">Payment Done</span><img id="verify_icon" src="{{asset('assets/images/verify.png')}}" alt="" class="badge_class" style="display: none;">

                                    @endif
                                    @else
                                    <input type="hidden" name="pending_amount2" id="pending_amount2" value="{{isset($orderSummary->orderDetail) ? $orderSummary->orderDetail->sum('total_amount') : 0}}">
                                    <h3>Total Amount : ₹{{isset($orderSummary->orderDetail) ? number_format($orderSummary->orderDetail->sum('total_amount'),2) : 0}}</h3> 
                                    <a title="Pay for Delivery" data-toggle="modal" data-target="#PayAdvance" class="make_payment_btn">Make Payment</a>
                                    <span style="font-family: Arial, Helvetica, sans-serif;color:white; margin-right: -565px;font-weight: 700;display:none;" id="text_written">Payment Done</span><img id="verify_icon" src="{{asset('assets/images/verify.png')}}" alt="" class="badge_class" style="display: none;">

                                    @endif
                                </div>
                            </div>
                        </div>

                        <h1>Garment Details</h1>
                        <div id="main">
                            <div class="row">
                                @if (sizeof($orderSummary->orderDetail) > 0 && isset($orderSummary->orderDetail))
                                @foreach ($orderSummary->orderDetail as $index =>$item)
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
                                                            <p class="item_Shirt">{{isset($item->getGarments) ? $item->getGarments->name: '--'}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">MF ID</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->mfid : 'NA'}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Item ID</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->item_no : '---'}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Amount X Quantity</p>
                                                            <p class="item_Shirt">{{isset($item) ? '₹'.$item->fabric_amount .' X ' .$item->qty.'m' : 'NA'}}</p>
                                                        </div>

                                                        <div class="item_name_box1">
                                                            <p class="item_name">Total Amount</p>
                                                            <p class="item_Shirt" style="color:#34C201;">₹{{ isset($item) ?  number_format($item->fabric_amount * $item->qty , 2) : '0' }}</p>
                                                        </div>
                                                    </div>
                                                    <div class=" upload_Garment_image">
                                                        <div class="garment_img_box">
                                                            <div class="item_name_box1" style="border-right: none">
                                                                <label for="">Fabric Images</label>
                                                                <div class="upload_Garment_img">
                                                                    @if (isset($item->getInventory->images) && !empty($item->getInventory->images) && (is_array($item->getInventory->images) || Str::isJson($item->getInventory->images)) && ($item->garment_photo != "null"))
                                                                    @foreach (json_decode($item->getInventory->images, true) as $image)
                                                                        <div class="edit_image">
                                                                            <img class="select_image"
                                                                                src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}"
                                                                                alt="Images" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                                                                        </div>
                                                                    @endforeach
                                                                    @elseif(isset($item->fabric_image))
                                                                 
                                                                    <div class="edit_image">
                                                                        <img class="select_image"
                                                                            src="{{ App\Services\UploadImage::getExistsSignedUrl($item->fabric_image) }}"
                                                                            alt="Images" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                                                                    </div>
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
                                                                    @if (isset($item->garment_photo) && !empty($item->garment_photo) && (is_array($item->garment_photo) || Str::isJson($item->garment_photo)) && ($item->garment_photo != "null"))
                                                               
                                                                    @foreach (json_decode($item->garment_photo, true) as $image)
                                                                        <div class="edit_image">
                                                                            <img class="select_image"
                                                                                src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}"
                                                                                alt="Images" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                                                                        </div>
                                                                    @endforeach
                                                                    @elseif(isset($item->fabric_image))
                                                                    <div class="edit_image">
                                                                        <img class="select_image"
                                                                            src="{{ App\Services\UploadImage::getExistsSignedUrl($item->fabric_image) }}"
                                                                            alt="Images" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                                                                    </div>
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
                                                                    <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->extra_amount  , 2) : '0' }}</p>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Total Amount</p>
                                                                    <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->stitching_amount + $item->embroidery_amount + $item->extra_amount , 2) : '0' }}</p>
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
            {{-- PayAdvance Modal --}}

            <div class="modal" id="PayAdvance">
                <div class="modal-dialog modal-dialog-centered PayAdvance">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Pay for Delivery</h4>
                            <button title="Close" type="button" id="pay_for_delivery_close" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body pb-0">
                            <div class="item_name_box">
                                <div class="row">
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mb-3">
                                            <p class="item_name">Customer Name</p>
                                            <p class="item_Shirt">{{isset($orderSummary->customer) ? $orderSummary->customer->name : 'Customer'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mb-3">
                                            <p class="item_name">Customer ID</p>
                                            <p class="item_Shirt">{{isset($orderSummary->customer) ? $orderSummary->customer->customer_id : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Phone No.</p>
                                            <p class="item_Shirt">{{isset($orderSummary->customer) ? $orderSummary->customer->contact : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Salesman Name</p>
                                            <p class="item_Shirt">{{isset($orderSummary->salesman) ? $orderSummary->salesman->name : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Order No.</p>
                                            <p class="item_Shirt">#{{isset($orderSummary) ? $orderSummary->order_no : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name text_color_green">Total amount</p>
                                            <p class="item_Shirt text_color_green">₹{{isset($orderSummary) ? number_format($orderSummary->total_payment , 2) : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Advance</p>
                                            <p class="item_Shirt"> ₹{{isset($orderSummary) ? number_format($orderSummary->advance_payment,2) : 0}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Total Amount Paid</p>
                                            <p class="item_Shirt"> ₹{{isset($orderSummary) ? $orderSummary->t_paid_amount : 0}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-sm-4 col-6 mt-1">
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
                                            <div title="Payment By Cash" class="payment_box" id="cash_pay" onclick="makeActiveCash(this)">
                                                <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                                <p>Cash</p>
                                            </div>
                                        </div>
                                        {{-- onclick="makeActive(this,'1')" --}}
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div title="Payment By Card" class="payment_box" id="card_pay" onclick="makeActiveCard(this)">
                                                <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                                <p>Card</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div title="Payment By UPI" class="payment_box" id="upi_pay" onclick="makeActiveUpi(this)">
                                                <img src="{{ url('assets/images/upi.png') }}" alt="UPI">
                                                <p>UPI</p>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-sm-3 col-3">
                                            <div title="Payment By Credit Coupon" class="payment_box" id="credit_pay" onclick="makeActiveCoupon(this)">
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
                                        <button title="Pay For Delivered" type="button" id="1" onclick="submitAmount(this)" class="Confirm_btn mr-0">Delivered</button>
                                    </div>
                                </div>
                                {{-- start of partial --}}
                                {{-- end of partial --}}
                            </div>
                        </div>
                    
                    </div>
                </div>
            </div>

            <div class="modal" id="viewBreakup" >
                <div class="modal-dialog modal-dialog-centered view_breakup">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">View Breakup</h4>
                            <button title="Close" type="button" id="pay_advance_modal" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body view_breakup_body pb-0">
                            <h1 class="pay_heading">Order Details</h1>
                            <div class="item_name_box">
                                <div class="row">
                                    <div class="col-md-4 col-sm-4 col-6">
                                        <div class="item_name_box1 mb-3">
                                            <p class="item_name">Customer Name</p>
                                            <p class="item_Shirt">{{isset($orderSummary->customer) ? $orderSummary->customer->name : 'Customer'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4 col-6">
                                        <div class="item_name_box1 mb-3">
                                            <p class="item_name">Customer ID</p>
                                            <p class="item_Shirt">{{isset($orderSummary->customer) ? $orderSummary->customer->customer_id : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Phone No.</p>
                                            <p class="item_Shirt">{{isset($orderSummary->customer) ? $orderSummary->customer->contact : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Order Created At</p>
                                            <p class="item_Shirt">{{isset($orderSummary->created_at) ? date('d-m-Y',strtotime($orderSummary->created_at)) : 'NA'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Order From</p>
                                            <p class="item_Shirt">{{isset($orderSummary->salesman) && isset($orderSummary->order_add_from) && $orderSummary->order_add_from == 1 ? $orderSummary->salesman->name .'|Salesman' : $orderSummary->salesman->name.'|Measurement'}}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-sm-4 col-6">
                                        <div class="item_name_box1 mr_btn">
                                            <p class="item_name">Order Delivery Date</p>
                                            <span class="item_Shirt" id="paid_advance">{{isset($orderSummary) ? date('d-m-Y',strtotime($orderSummary->delivery_date)) : ''}}</span>
                                        </div>
                                    </div>
                                   
                                </div>
                            </div>
                            @if (sizeof($orderSummary->orderDetail) > 0 && isset($orderSummary->orderDetail))
                            @foreach ($orderSummary->orderDetail as $index =>$item)
                            <div class="view_article_content">
                                <div class="view_breakup_item_name">
                                <h1 class="pay_heading">{{isset($item->getGarments) ? $item->getGarments->name: 'NA'}}</h1>
                                <div class="item_name_box">
                                    <div class="row">
                                        <div class="col-md-4 col-sm-4 col-6">
                                            <div class="item_name_box1 mb-3">
                                                <p class="item_name">Stitching Price</p>
                                                <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->stitching_amount , 2) : '0' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-6">
                                            <div class="item_name_box1 mb-3">
                                                <p class="item_name">Embroidery Amonut</p>
                                                <p class="item_Shirt">₹{{ isset($item) ?  number_format($item->embroidery_amount  , 2) : '0' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-6">
                                            <div class="item_name_box1 mr_btn">
                                                <p class="item_name">Fabric Amount</p>
                                                <p class="item_Shirt">₹{{ isset($item) ?  number_format(($item->fabric_amount) , 2) : '0' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-6">
                                            <div class="item_name_box1 mr_btn">
                                                <p class="item_name">Quantity</p>
                                                <p class="item_Shirt">{{ isset($item) ?   $item->qty : '0' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-6">
                                            <div class="item_name_box1 mr_btn">
                                                <p class="item_name">Total fabric Amount</p>
                                                <p class="item_Shirt">₹{{ isset($item) ?  number_format(($item->fabric_amount * $item->qty) , 2) : '0' }}</p>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-6">
                                            <div class="item_name_box1 mr_btn">
                                                <p class="item_name">Total Amount</p>
                                                <span class="item_Shirt" id="paid_advance">₹{{ isset($item) ?  number_format($item->total_amount , 2) : '0' }}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 col-sm-4 col-6 mt-2">
                                            <div class="item_name_box1 mr_btn">
                                                <p class="item_name">Delivery Date</p>
                                                <span class="item_Shirt" id="paid_advance">{{ isset($item) ?  date('d-m-Y',strtotime($item->delivery_date)) : '' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @endif

                            <div class="view-breakup-total">
                                <div class="view-breakup-content">
                                    <div class="view-breakup-text">
                                        <p>Total Item</p>
                                        <p>{{isset($orderSummary->orderDetail) ? sizeof($orderSummary->orderDetail) : 0}}</p>
                                    </div>
                                    <div class="view-breakup-text">
                                        <p>Total Fabric Amt</p>
                                        <p>₹{{isset($orderSummary) ? $orderSummary->fabric_amount : 0}}</p>
                                    </div>
                                    <div class="view-breakup-text">
                                        <p>Total Stitching Amt</p>
                                        <p>₹{{isset($orderSummary) ? $orderSummary->stitching_amount : 0}}</p>
                                    </div>
                                    <div class="view-breakup-text">
                                        <p>Total Discount Amt</p>
                                        <p>₹{{isset($orderSummary) ? $orderSummary->discount_amount : 0}}</p>
                                    </div>
                                    <div class="view-breakup-text">
                                       <strong>
                                        <p>Total Order Amt</p>
                                       </strong>
                                       <strong>
                                        <p>₹{{isset($orderSummary) ? $orderSummary->total_payment : 0}}</p>
                                       </strong>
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
        var itemIds            = document.getElementById("item_ids");
        let slug               = document.getElementById("order_slug");
        var pendingPay1        = document.getElementById("pending_amount1");
        var pendingPay2        = document.getElementById("pending_amount2");

                 toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('submit-delivery-payment') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token"             :  "{{ csrf_token() }}",
                                "creditCouponAmount" : creditCouponAmount.value,
                                "order_slug"         : slug.value,
                                "couponCode"         : couponElement.value,
                                "customer_id"        : customerId,
                                "cashAmount"         : cashAmount.value,
                                "cardAmount"         : cardAmount.value,
                                "upiAmount"          : upiAmount.value,
                                "item_ids"           : itemIds.value,
                                "pending_pay"        : pendingPay1 ? pendingPay1.value : (pendingPay2 ? pendingPay2.value : ''),
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    toastr.success(response.success);
                                    if(response.data_saved)
                                        {   
                                            let totalAmount  = $("#total_payment_of_order").val();
                                            let dueAmount = parseInt(totalAmount) - parseInt(response.totalAmountPaid);
                                            $("#total_paid_amountt").text("₹ " + response.totalAmountPaid)
                                            $("#open_success_modal").click();
                                            $("#Outstanding_btn").html("Outstanding Bal.: ₹" + response.outstandingbalance);
                                            $("#due_amount1").html("₹ " + dueAmount);
                                            $("#due_amount2").text("₹ " + dueAmount);
                                            $("#paid_advance").text(response.actualPaidAmount);
                                            $("#pay_for_delivery_close").click();
                                            $("#text_written").css('display','block');
                                            $("#verify_icon").css('display','block');
                                            document.querySelector(".make_payment_btn").style.display = "none";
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
<script>
    function imageEnlarge(src)
    {
        $("#modalImage").attr("src",src);
        $("#openImageEnlarge").click();
    }
   </script>
   <script>
    function makeProcessComplete(e)
    {
       e.preventDefault();
       var itemIds    = document.getElementById("item_ids");
       let slug       = document.getElementById("order_slug");
       let customerId = $("#customer_id").val();
        $.ajax({
                url: "{{ route('make-process-complete') }}",
                method: "get",
                dataType: "json",
                data: {
                    "_token"     : "{{ csrf_token() }}",
                    "item_ids"   : itemIds.value,
                    "order_slug" : slug.value,
                    "customer_id": customerId,
                },
            success: function(response) {
                if(response.status)
                {
                    $("#text_written").css("display", "block");
                    $("#verify_icon").css("display", "block");
                    $("#complete_payment").css("display", "none");
                    toastr.success(response.success);
                }
            },
            error: function(xhr, request, status, errorsponse) {
                const response = JSON.parse(xhr.responseText);
                if (response.error) {
                    toastr.error("Something went wrong");
                    
                }else{
                    toastr.error("Something went wrong");
                }
            }
        });
    }
   </script>
@endsection
