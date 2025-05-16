@extends('layouts.main')
@section('title', 'Order History Details')

@section('main-content')
<section class="main_container_section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="content-area">
                    <a href="{{ isset($backUrlReferer) ? $backUrlReferer : '#' }}" class="back_arrow">
                        <img title="Back" src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                    </a>
                    <input type="hidden" name="order_slug" id="order_slug" value="{{isset($order) ? $order->slug : ''}}">
                    <input type="hidden" name='customer_id' id="customer_id" value="{{isset($order->customer) ? $order->customer->id : ''}}">

                    <div class="heading_box">
                        <div class="billing_customer_img">
                            @if(isset($order->customer) && ($order->customer->avtar == null || $order->customer->avtar == ''))
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                <img src="{{App\Services\UploadImage::getExistsSignedUrl($order->customer->avtar)}}"  alt="" style="cursor:pointer;" onclick="imageEnlarge(this.src)">
                            @endif
                                <div>
                                    <h3>{{isset($order->customer) ? $order->customer->name : 'Customer'}}</h3>
                                    <p>{{isset($order->customer) ? $order->customer->customer_id : 'NA'}}</p>
                                    <p>{{isset($order->customer) ? $order->customer->contact : 'NA'}}</p>
                                </div>
                        </div>

                             {{-- Outstanding Balance --}}
      <button id="openOutStandingModal" data-toggle="modal" data-target="#Outstanding" class="d-none"></button>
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
                        {{-- image enlarge --}}
                        <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
                        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                                <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
                            </div>
                        </div>


                        <div class="date_filter_box mobile_responsive">
                            <a title="View Outstanding Balance " class="Outstanding_btn" id="Outstanding_btn" onclick="getOuStanding(event,'{{$order->customer->slug}}','{{route('get-outstanding')}}')">
                                Outstanding Bal. : ₹{{isset($outStandingBalance) ? number_format($outStandingBalance) : 0 }}
                            </a>
                            <a title="View Bill History" href="{{ route('billing-history',['id' => $order->customer->slug]) }}" class="add_btn">
                                <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                Bill History
                            </a>
                            <div class="dropdown billing_history">
                                <button title="View More Action" class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                    <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                </button>
                                <div class="dropdown-menu order_history_drop">
                                    <a href="{{ route('order-history',['id' => $order->customer->slug]) }}">
                                        <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                        Order History</a>
                                    <a href="{{ route('credit-bill',['id' => $order->customer->slug]) }}">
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
                                    <h3>Total Item <span>:</span></h3>
                                    <p>{{isset($totalItemCount) ? $totalItemCount : 0}}</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Order Date <span>:</span></h3>
                                    <p class="text_color_green">{{isset($order) ? date('d-m-Y',strtotime($order->created_at)) : 'NA'}}</p>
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
                                    <h3>Delivered Item <span>:</span></h3>
                                    <p>{{$order->orderDetail->where('status',0)->count()}}</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Delivery Date <span>:</span></h3>
                                    <p class="text_color_green">{{isset($order) ? date('d-m-Y',strtotime($order->delivery_date))  : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6">
                                <div class="billing_order_item_name">
                                    <h3>Total for Delivery <span>:</span></h3>
                                    <p>{{isset($order->orderDetail) ? $order->orderDetail->count() : 'NA'}}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" id="total_amount_of_order" value="{{isset($order) ? $order->total_payment : 0}}">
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
                                <a title="View Breakup Details" class="view_btn" data-toggle="modal" data-target="#viewBreakup">View Breakup</a>
                            </div>
                        </div>
                        @if(isset($order) &&  $order->advance_payment_status == 1 && isset($paidAmount) && $paidAmount < $order->total_payment) 
                        <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4" id="pay_again_advance_div">
                           
                            <div class="billing_cash_box btn_right">
                                <div style="display: flex;align-aitems:center;">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Advance Paid</p>
                                        <h4 id="advancePaid">₹{{isset($order) ? $order->advance_payment : '0'}}</h4>
                                    </div>
                                </div>
                                @if(isset($order) && $order->status != 1)
                                <a title="Pay Advance Again" class="view_btn" data-toggle="modal" data-target="#PayAdvance"
                                    style="background-color: #44A53B;">Advance Again</a>
                                @endif
                            </div>
                        </div>
                        @else
                        <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4" id="pay_advance_div">
                           
                            <div class="billing_cash_box btn_right">
                                <div style="display: flex;align-aitems:center;">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Advance Paid</p>
                                        <h4 id="total_advancePaid">₹{{isset($order) ? $order->advance_payment : '0'}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                         @endif
                         <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4" id="pay_advance_div" style="display: none;">
                           
                            <div class="billing_cash_box btn_right">
                                <div style="display: flex;align-aitems:center;">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Advance Paid</p>
                                        <h4 id="total_advancePaid">₹{{isset($order) ? $order->advance_payment : '0'}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                            <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                            <div class="billing_cash_box billing_card_box">
                                <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                <div>
                                    <p>Total Paid Amount</p>
                                    <h4 id="total_paid_amount_yet">₹{{isset($order) ? number_format(($order->t_paid_amount),2) : 0}}</h4>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 col-lg-5 col-sm-6 col-12 col-xl-4">
                            <div class="billing_cash_box billing_card_box">
                                <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                <div>
                                    <p>Pending Amount</p>
                                    <h4 id="pending_amount">₹{{isset($order) ? number_format(($order->total_payment - $paidAmount),2) : 0}}</h4>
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
                                     <p class="item_name text_color_green">Total Advance Amount Paid</p>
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
                            @if($item->status == 0)
                            <div class="col-md-6 col-sm-12">
                                <div class="accordion" id="faqGarment">
                                    <div class="card">
                                        <div class="garment_drop" id="ItemDetails3">
                                            <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                data-target="#ItemDetail3" aria-expanded="true"
                                                aria-controls="ItemDetail3">
                                                <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                    alt="Reports-icon" />
                                                    {{isset($item->getGarments) ? $item->getGarments->name: 'NA'}}
                                            </a>
                                        </div>
                                        <div id="ItemDetail3" class="collapse show" aria-labelledby="ItemDetails3"
                                            data-parent="#faqGarment">
                                            <div class="card-body Garment_Details_box paid_box">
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
                                                        <p class="item_Shirt">{{isset($item->getGarments) ? mb_substr($item->getGarments->name, 0, 2) . '_' . $item->id: 'NA'}}</p>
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
                                                            <div class="paid_btn_box">
                                                                <p>₹{{ isset($item) ?  number_format($item->total_amount , 2) : '0' }}</p>
                                                                <p class="paid_btn">
                                                                    <img src="{{ url('/assets/images/checked1.png') }}"
                                                                        alt="Images">
                                                                    Paid
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <p class="Delivered_btn">
                                            <img src="{{ url('/assets/images/checked.png') }}"
                                                alt="Images">
                                                Delivered
                                        </p>
                                    </div>
                                </div>
                            </div>
                            @else
                       
                            <div class="col-md-6 col-sm-12">
                                <div class="accordion" id="faqGarment">
                                    <div class="card">
                                        <div class="garment_drop" id="ItemDetails{{$loop->iteration}}">
                                            <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                data-target="#ItemDetail1{{$loop->iteration}}" aria-expanded="true"
                                                aria-controls="ItemDetail1{{$loop->iteration}}">
                                                <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                    alt="Reports-icon" />
                                                    {{isset($item->getGarments) ? $item->getGarments->name: 'NA'}}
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
                                                        <p class="item_Shirt">{{isset($item->getGarments) ? mb_substr($item->getGarments->name, 0, 2) . '_' . $item->id: 'NA'}}</p>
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
                                                <div class="upload_Garment_image">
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
                            @endif
                            @endforeach
                            @endif
                        </div>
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
                    <h4 class="modal-title">Pay Advance Again</h4>
                    <button title="Close" type="button" id="close_pay_modal" class="close" data-dismiss="modal">&times;</button>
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
                                    <p class="item_name">Advance</p>
                                    <p class="item_Shirt" id="advance_amount_in_modal">₹{{isset($order) && $order->advance_payment_status == 1 ? $order->advance_payment : '0'}}</p>
                                </div>
                            </div>
                              <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Total Paid Amount</p>
                                    <p class="item_Shirt" id="pending_amount_in_modal">₹{{isset($order) ? number_format(($order->t_paid_amount),2) : 0}}</p>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Pending amount</p>
                                    <p class="item_Shirt" id="pending_amount_in_modal">₹{{isset($order) ? number_format(($order->total_payment - $order->t_paid_amount),2) : 0}}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pay_tab_content">
                        <h1 class="pay_heading">Payment Mode</h1>
                        <div class="table_main_section mb-0" role="tabpanel">
                            <div class="row">
                                <div class="col-md-4 col-sm-4 col-4">
                                    <div title="Payment By Cash" class="payment_box" id="cash_pay" onclick="makeActiveCash(this)">
                                        <img src="{{ url('assets/images/rupee.png') }}" alt="Cash">
                                        <p>Cash</p>
                                    </div>
                                </div>
                                {{-- onclick="makeActive(this,'1')" --}}
                                <div class="col-md-4 col-sm-4 col-4">
                                    <div title="Payment By Card" class="payment_box" id="card_pay" onclick="makeActiveCard(this)">
                                        <img src="{{ url('assets/images/atm-card.png') }}" alt="Card">
                                        <p>Card</p>
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-4 col-4">
                                    <div title="Payment By UPI" class="payment_box" id="upi_pay" onclick="makeActiveUpi(this)">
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
                                <button title="Payment Received" type="button" id="1" onclick="submitAmount(this)" class="Confirm_btn mr-0">Received</button>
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
                                    <p class="item_name">Order Created At</p>
                                    <p class="item_Shirt">{{isset($order->created_at) ? date('d-m-Y',strtotime($order->created_at)) : 'NA'}}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Order From</p>
                                    <p class="item_Shirt">{{isset($order->salesman) && isset($order->order_add_from) && $order->order_add_from == 1 ? $order->salesman->name .'|Salesman' : $order->salesman->name.'|Measurement'}}</p>
                                </div>
                            </div>
                            <div class="col-md-4 col-sm-4 col-6">
                                <div class="item_name_box1 mr_btn">
                                    <p class="item_name">Order Delivery Date</p>
                                    <span class="item_Shirt" id="paid_advance">{{isset($order) ? $order->delivery_date : ''}}</span>
                                </div>
                            </div>
                           
                        </div>
                    </div>
                    @if (sizeof($order->orderDetail) > 0 && isset($order->orderDetail))
                    @foreach ($order->orderDetail as $index =>$item)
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
                                        <p class="item_Shirt">₹{{ isset($item) ?   $item->qty : '0' }}</p>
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
                                        <span class="item_Shirt" id="paid_advance">{{ isset($item) ?  $item->delivery_date : '' }}</span>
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
                                <p>{{isset($order->orderDetail) ? sizeof($order->orderDetail) : 0}}</p>
                            </div>
                            <div class="view-breakup-text">
                                <p>Total Fabric Amt</p>
                                <p>₹{{isset($order) ? $order->fabric_amount : 0}}</p>
                            </div>
                            <div class="view-breakup-text">
                                <p>Total Stitching Amt</p>
                                <p>₹{{isset($order) ? $order->stitching_amount : 0}}</p>
                            </div>
                            <div class="view-breakup-text">
                                <p>Total Discount Amt</p>
                                <p>₹{{isset($order) ? $order->discount_amount : 0}}</p>
                            </div>
                            <div class="view-breakup-text">
                               <strong>
                                <p>Total Order Amt</p>
                               </strong>
                               <strong>
                                <p>₹{{isset($order) ? $order->total_payment : 0}}</p>
                               </strong>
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
    function submitAmount(that)
    {
        if(!$("#cash_pay").hasClass('activePayment') && !$("#card_pay").hasClass('activePayment') && !$("#upi_pay").hasClass('activePayment'))
        {
            $("#payment_option").text("Please select one of the payment option");
            return false;
        }
        const messageSelector  = "#pay_amount";
        let customerId         = $("#customer_id").val();
        var cashAmount         = document.getElementById("cash_amount");
        var cardAmount         = document.getElementById("card_amount");
        var upiAmount          = document.getElementById("upi_amount");
        let slug               = $("#order_slug").val();

                 toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('submit-advance-payment-again') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token"             :  "{{ csrf_token() }}",
                                "order_slug"         : slug,
                                "customer_id"        : customerId,
                                "cashAmount"         : cashAmount.value,
                                "cardAmount"         : cardAmount.value,
                                "upiAmount"          : upiAmount.value
                            },
                            success: function(response) {
                                if(response.status)
                                {
                                    toastr.success(response.success);
                                    if(response.data_saved)
                                        {   
                                            let totalAmount  = $("#total_amount_of_order").val();
                                            let dueAmount = parseInt(totalAmount) - parseInt(response.totalAmountPaid);
                                            $("#Outstanding_btn").html("Outstanding Bal.: ₹" + dueAmount);
                                            $("#pending_amount").html("₹" + dueAmount);
                                            $("#pending_amount_in_modal").html("₹" + dueAmount);
                                            $("#advance_amount_in_modal").html("₹" + response.advanceAmount);
                                            $("#paid_advance_h4").html("₹" + response.advanceAmount);
                                            $("#advancePaid").html("₹" + response.advanceAmount);
                                            $("#total_advancePaid").html("₹" + response.advanceAmount);
                                            $("#close_pay_modal").click();
                                            $("#paid_advance").text(response.advanceAmount);
                                            $('#payment_option').text("");
                                            $("#upi_amount").val('');
                                            $("#card_amount").val('');
                                            $("#cash_amount").val('');
                                            $("#total_paid_amount_yet").html("₹" + response.totalAmountPaid);
                                            $("#open_success_modal").click();
                                            if(dueAmount > 0)
                                            {
                                                document.querySelector("#pay_again_advance_div").style.display = "block";
                                            }else{
                                                document.querySelector("#pay_again_advance_div").style.display = "none";
                                                document.querySelector("#pay_advance_div").style.display = "block";
                                            }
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
<script>
    function imageEnlarge(src)
    {
        $("#modalImage").attr("src",src);
        $("#openImageEnlarge").click();
    }
   </script>

@endsection
