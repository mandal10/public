@extends('layouts.main')
@section('title', 'Running Order Edit Detail')
@section('main-content')
<style>
    .card {
        margin-top: 21px;
    }

    .qrModal {
        padding: 5px;
        height: 400px;
    }

    .qrAssetIdd {
        color: black;
        font-size: 24px;
        margin-top: 20px;
        font-weight: normal;
    }

    .QR_img{
        width: 100%;
        height: auto;
    }


    @media screen {
        #printSection {
            display: none;
        }
    }

    @media print {
        body * {
            visibility: hidden;
        }

        #printSection,
        #printSection * {
            visibility: visible;
        }

        #printSection {
            position: absolute;
            left: 0;
            top: 0;
        }
    }
</style>
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('customer-all-order', ['id' => $customer->slug]) }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Order ID - <span>{{ isset($order) ? $order->order_no : '' }}</span> - Edit</h1>
                        </div>
                        <form action="{{route('update-customer-order-items',['id' => $order->slug])}}" id="update_customer_order_items" enctype="multipart/form-data" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesmen Name</label>
                                        <input type="text" class="disabled_input" value="{{ isset($salesman) ? $salesman->name : '' }}" name="salesmen" id="salesmen" placeholder="Salesmen Name" readonly>
                                    </div>
                                </div>
                                <input type="hidden" name="order_id" value="{{isset($order) ? $order->id : ''}}">
                                <input type="hidden" name="order_slug" value="{{isset($order) ? $order->slug : ''}}">

                                    @if(isset($order) && $order->status != 1)
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date <i class="fas fa-pencil-alt"></i></label>
                                        <input type="date" name="deliveryDate" id="deliveryDate" onchange="checkDate(this)"
                                            placeholder="Delivery Date"  value="{{ isset($order) ? $order->delivery_date : '' }}" required>
                                            <span class="arror_text" id="error_date"></span>
                                    </div>
                                </div>
                                @else
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date </label>
                                        <input type="date" name="deliveryDate" id="deliveryDate"
                                            placeholder="Delivery Date"  value="{{ isset($order) ? $order->delivery_date : '' }}" readonly>
                                    </div>
                                </div>
                                @endif

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Booking Date</label>
                                        <input type="text" class="disabled_input" name="bookingDate" id="bookingDate"
                                            placeholder="Booking Date" readonly value="{{ isset($order) ? date('d-m-Y',strtotime($order->created_at )): '' }}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Stitching Price</label>
                                        <input type="text" class="disabled_input" value="{{ isset($order) ? $order->t_stiching_price : '' }}" readonly  placeholder="Stitching Price">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Advance Amount</label>
                                        <input type="text" name="advance_payment" value="{{ isset($order) ? $order->advance_payment : '' }}" class="disabled_input" readonly id="advance_payment" placeholder="Advance Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Extra Amount</label>
                                        <input type="text" value="{{ isset($order) ? $order->t_extra_amount : '' }}" placeholder="Extra Amount" class="disabled_input" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="total" class="disabled_input" value="{{ isset($order) ? $order->total_payment : '' }}" readonly id="total" placeholder="Total Amount">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="Upper_body_Measurement_box">
                                        <p>Upper body Measurement <i class="fas fa-pencil-alt"></i></p>
                                        <div class="item_name_box">
                                            <div class="upper_size_box">
                                                <p class="size_name">BL</p>
                                                <div class="input_measurement ">
                                                    <input class="size_no" name="BL"  type="text"  value="{{isset($upperBodymeasurement['BL']) ? $upperBodymeasurement['BL'] : ''}}" id="BL"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">SL</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="SL"  id="SL" type="text"  value="{{isset($upperBodymeasurement['SL']) ? $upperBodymeasurement['SL'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">S.SL</p>
                                                <div class="input_measurement ">
                                                    <input class="size_no" name="S_SL"  id="S.SL" type="text"  value="{{isset( $upperBodymeasurement['SSL'] ) ? $upperBodymeasurement['SSL'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">SH</p>
                                                <div class="input_measurement ">
                                                    <input class="size_no"  name="SH" id="SH"  type="text"  value="{{isset($upperBodymeasurement['SH']) ? $upperBodymeasurement['SH'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">N</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="N" id="N"  type="text"  value="{{isset($upperBodymeasurement['N']) ? $upperBodymeasurement['N'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">C</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="C" id="C"  type="text"  value="{{isset($upperBodymeasurement['C']) ? $upperBodymeasurement['C'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">LC</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="LC" id="LC"  type="text"  value="{{isset($upperBodymeasurement['LC']) ? $upperBodymeasurement['LC'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">W</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="W" id="W"  type="text"  value="{{isset($upperBodymeasurement['W']) ? $upperBodymeasurement['W'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">H</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="H" id="H"  type="text"  value="{{isset($upperBodymeasurement['H']) ? $upperBodymeasurement['H'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">AC</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="AC" id="AC"  type="text"  value="{{isset($upperBodymeasurement['AC'] ) ? $upperBodymeasurement['AC'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">B</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="B" id="B"  type="text"  value="{{isset($upperBodymeasurement['B']) ? $upperBodymeasurement['B'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">BC</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="BC" id="BC"  type="text"  value="{{isset($upperBodymeasurement['BC']) ? $upperBodymeasurement['BC'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">RB</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="RB" id="RB"  type="text"  value="{{isset($upperBodymeasurement['RB']) ? $upperBodymeasurement['RB'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">SB</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="SB" id="SB"  type="text"  value="{{isset($upperBodymeasurement['SB']) ? $upperBodymeasurement['SB'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">RS</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="RS" id="RS"  type="text"  value="{{isset($upperBodymeasurement['RS']) ? $upperBodymeasurement['RS'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">LS</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="LS" id="LS"  type="text"  value="{{isset($upperBodymeasurement['LS']) ? $upperBodymeasurement['LS'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">E</p>
                                                <div class="input_measurement">
                                                    <input class="size_no" name="E" id="E"  type="text"  value="{{isset($upperBodymeasurement['E']) ? $upperBodymeasurement['E'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="Upper_body_Measurement_box">
                                        <p>Lower body Measurement <i class="fas fa-pencil-alt"></i></p>
                                        <div class="item_name_box">
                                            <div class="upper_size_box">
                                                <p class="size_name">L</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"   name="lower_body_L"  id="lower_body_L" type="text"  value="{{isset($lowerBodymeasurement['L']) ? $lowerBodymeasurement['L'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">IL</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_IL"  id="lower_body_IL"  type="text"  value="{{isset($lowerBodymeasurement['IL']) ? $lowerBodymeasurement['IL'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">W</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_W"  id="lower_body_W" type="text"   value="{{isset( $lowerBodymeasurement['W']) ? $lowerBodymeasurement['W'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">H</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_H"  id="lower_body_H" type="text"   value="{{isset( $lowerBodymeasurement['H']) ? $lowerBodymeasurement['H'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">C</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_C"  id="lower_body_C" type="text"  value="{{isset($lowerBodymeasurement['C'] ) ? $lowerBodymeasurement['C'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">B</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_B"  id="lower_body_B" type="text"  value="{{isset($lowerBodymeasurement['B']) ? $lowerBodymeasurement['B'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">S</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_S"  id="lower_body_S" type="text"   value="{{isset($lowerBodymeasurement['S']) ? $lowerBodymeasurement['S'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">TH</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_TH"  id="lower_body_TH" type="text"   value="{{isset($lowerBodymeasurement['TH'] ) ? $lowerBodymeasurement['TH'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">K</p>
                                                <div class="input_measurement">
                                                    <input class="size_no"  name="lower_body_K"  id="lower_body_K" type="text"   value="{{isset($lowerBodymeasurement['K']) ? $lowerBodymeasurement['K'] : ''}}"
                                                        placeholder="00">
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div id="main">
                                    <div class="accordion" id="faqGarment">
                                        @if (sizeof($orderItems) && isset($orderItems))
                                                @foreach ($orderItems as $index =>$item)
                                        <div class="card">
                                            <div class="garment_drop" id="GarmentDetails{{$loop->iteration}}">
                                                <a href="#" class="btn Garment_Detail_btn accordion-button"
                                                    data-toggle="collapse" data-target="#Garment{{$loop->iteration}}"
                                                    aria-expanded="true" aria-controls="Garment{{$loop->iteration}}">
                                                    <img class=""
                                                        src="{{ url('/assets/images/garment.png') }}"
                                                        alt="Reports-icon" />
                                                        {{ isset($item) ? $item->getGarments->name : ('Item'.$loop->iteration) }}
                                                </a>
                                            </div>
                                            <div id="Garment{{$loop->iteration}}"   class="collapse @if($errors->any()) show @endif" aria-labelledby="GarmentDetails{{$loop->iteration}}"
                                                data-parent="#faqGarment">
                                                <div class="card-body Garment_Details_box">
                                                    <div class="item_name_box">
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Item name</p>
                                                            {{-- <input class="item_Shirt" type="text" name="" id="" placeholder="Item Name"> --}}
                                                            <p class="item_Shirt">
                                                                {{ isset($item) ? $item->getGarments->name : 'Item Name' }}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric ID</p>
                                                            <p class="item_Shirt">{{ isset($item) ? $item->artical_no : '' }}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Amount X Quantity</p>
                                                            <p class="item_Shirt"> {{ isset($item) ? $item->fabric_amount : '' }} X
                                                                {{ isset($item) ? $item->qty : '' }}m</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Total Amount</p>
                                                            <p class="item_Shirt" style="color: #44A53B">
                                                                ₹{{ isset($item) ? $item->total_amount : '' }}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            @if(isset($item) && $item->status != 0)
                                                            <p class="item_name">Delivery Date <i class="fas fa-pencil-alt"></i></p>
                                                            <input onchange="checkItemDeliveryDate(this)" required class="item_Shirt" value="{{ isset($item) ? $item->delivery_date : '' }}" type="date" name="orderItems[{{ $index }}][delivery_date]" id="delivery_date_{{ $index }}" placeholder="date">
                                                            <span class="arror_text" id="item_delivery_date"></span>
                                                            @else
                                                            <p class="item_name">Delivery Date</p>
                                                            <input required class="item_Shirt" value="{{ isset($item) ? $item->delivery_date : '' }}" type="date" name="orderItems[{{ $index }}][delivery_date]" id="delivery_date_{{ $index }}" placeholder="date" readonly>
                                                            @endif
                                                        </div>
                                                        <div class="item_name_box1">
                                                            {{-- <img src="{{ url('/assets/images/scanner.png') }}" alt="Scanner"> --}}
                                                            {{-- <div class="scanner_qr">
                                                                <button type="button" class="add_btn" onclick="showModalWithQR('{{ addslashes($item->qr_code) }}')">
                                                                    <i class="fa fa-qrcode"
                                                                        style="font-size:14px;margin-right:5px;line-height: 5px;"></i>QR
                                                                    CODE
                                                                </button>
                                                            </div> --}}
                                                        </div>
                                                    </div>

                                                    <div class="item_name_box  pb-3">
                                                        <div class="item_name_box1">
                                                            @if(isset($item) && $item->status != 0)
                                                            <p class="item_name">Stitching Amount <i class="fas fa-pencil-alt"></i></p>
                                                            ₹<input class="item_Shirt" type="number" value="{{ isset($item) ? $item->stitching_amount : '' }}" name="orderItems[{{ $index }}][stitching_amount]" id="stitching_amount_{{$index}}" placeholder="Stiching Amount">
                                                            @if ($errors->has("orderItems.$index.stitching_amount"))
                                                            <p class="arror_text">Required and Numeric format</p>
                                                           @endif
                                                            @else
                                                            <p class="item_name">Stitching Amount</p>
                                                            ₹<input class="item_Shirt" type="number" value="{{ isset($item) ? $item->stitching_amount : '' }}"  name="orderItems[{{ $index }}][stitching_amount]" id="stitching_amount_{{$index}}" placeholder="Stiching Amount" readonly>
                                                            @endif
                                                        </div>
                                                        <div class="item_name_box1">
                                                            @if(isset($item) && $item->status != 0)
                                                            <p class="item_name">Embroidery Amount <i class="fas fa-pencil-alt"></i></p>
                                                            ₹<input class="item_Shirt" value="{{ isset($item) ? $item->embroidery_amount : '' }}" type="number"  name="orderItems[{{ $index }}][embroidery_amount]" id="embroidery_amount_{{$index}}" placeholder="Embroidery Amount">
                                                            @if ($errors->has("orderItems.$index.embroidery_amount"))
                                                            <p class="arror_text">Required and Numeric format</p>
                                                           @endif
                                                            @else
                                                            <p class="item_name">Embroidery Amount</p>
                                                            ₹<input class="item_Shirt" value="{{ isset($item) ? $item->embroidery_amount : '' }}" type="number"  name="orderItems[{{ $index }}][embroidery_amount]" id="embroidery_amount_{{$index}}" placeholder="Embroidery Amount" readonly>
                                                            @endif
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Amount</p>
                                                            <p class="item_Shirt">
                                                                ₹{{ isset($item) ? $item->fabric_amount : '' }}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            @if(isset($item) && $item->status != 0)
                                                            <p class="item_name">Fabric Quantity <i class="fas fa-pencil-alt"></i></p>
                                                                <input class="item_Shirt" value="{{ isset($item) ? $item->qty : '' }}" type="number"  name="orderItems[{{ $index }}][qty]" id="qty_{{$index}}" placeholder="Fabric Quantity">
                                                                @if ($errors->has("orderItems.$index.qty"))
                                                                <p class="arror_text">Required and Numeric format</p>
                                                               @endif
                                                            @else
                                                            <p class="item_name">Fabric Quantity</p>
                                                            <input class="item_Shirt" value="{{ isset($item) ? $item->qty : '' }}" type="number" min="0" oninput="validity.valid||(value='');" name="orderItems[{{ $index }}][qty]" id="qty_{{$index}}" placeholder="Fabric Quantity" readonly>
                                                            @endif
                                                        </div>
                                                        <div class="item_name_box1">
                                                            @if(isset($item) && $item->status != 0)
                                                            <p class="item_name">Extra Amount <i class="fas fa-pencil-alt"></i></p>
                                                            <p class="item_Shirt" >
                                                                {{-- ₹{{ isset($item) ? $item->total_amount + $item->stitching_amount + $item->embroidery_amount : 0 }} --}}
                                                                ₹<input class="item_Shirt" value="{{ isset($item) ? $item->extra_amount  : '' }}" type="number" name="orderItems[{{ $index }}][extra_amount]" id="extra_amount_{{$index}}" placeholder="Extra Amount">
                                                                @if ($errors->has("orderItems.$index.extra_amount"))
                                                                <p class="arror_text">Required</p>
                                                               @endif
                                                            </p>
                                                            @else
                                                            <p class="item_name">Extra Amount </p>
                                                            ₹<input class="item_Shirt" value="{{ isset($item) ? $item->extra_amount  : '' }}" type="number" min="0" oninput="validity.valid||(value='');" name="orderItems[{{ $index }}][extra_amount]" id="extra_amount_{{$index}}" placeholder="Extra Amount" readonly>
                                                            @endif
                                                        </div>
                                                    </div>

                                                    <div class="item_name_box  pb-3">
                                                        <div class="item_name_box1">
                                                            @if(isset($item) && $item->status != 0)
                                                            <p class="item_name">Button Number <i class="fas fa-pencil-alt"></i></p>
                                                                <input class="item_Shirt" value="{{ isset($item) ? $item->buttons : '' }}" type="number"  name="orderItems[{{ $index }}][buttons]" id="buttons_{{$index}}" placeholder="Enter Button Number">
                                                                @if ($errors->has("orderItems.$index.buttons"))
                                                                <p class="arror_text">Required and Numeric format</p>
                                                               @endif
                                                            @else
                                                            <p class="item_name">Button Number</p>
                                                            <input class="item_Shirt" value="{{ isset($item) ? $item->buttons : '' }}" type="number" min="0" oninput="validity.valid||(value='');" name="orderItems[{{ $index }}][buttons]" id="buttons_{{$index}}" placeholder="Enter Button Number" readonly>
                                                            @endif
                                                        </div>

                                                        @if(isset($item) && $item->status != 0)
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Good Quality</p>
                                                            <label class="switch_togal">
                                                                {{-- <input class="switch_togal_input" id="good_quality-{{$index}}" onchange="checkBoxGood(this)" type="checkbox" name="orderItems[{{ $index }}][good_quality]"
                                                                    @if (isset($item) && $item->quality == 1) checked @endif
                                                                    > --}}
                                                                    <input class="switch_togal_input" id="good_quality-{{$index}}" onclick="setCheckBoxValue(this)" value="{{isset($item) ? $item->good_quality : ''}}" type="checkbox" name="orderItems[{{ $index }}][good_quality]"
                                                                    @if (isset($item) && $item->good_quality == 1) checked @endif
                                                                    >
                                                                <span class="slider_togal round"></span>
                                                            <input type="hidden" id="good_quality-{{$index}}-try" value="{{isset($item) ? $item->good_quality : ''}}"  name="orderItems[{{ $index }}][good_quality]">

                                                            </label>
                                                        </div>
                                                        @else
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Good Quality</p>
                                                            <label class="switch_togal">
                                                                <input class="switch_togal_input" disabled id="good_quality-{{$index}}" value="{{isset($item) ? $item->good_quality : ''}}" type="checkbox" name="orderItems[{{ $index }}][good_quality]"
                                                                    @if (isset($item) && $item->good_quality == 1) checked @endif
                                                                    >
                                                                <span class="slider_togal round"></span>
                                                            </label>
                                                        </div>
                                                        @endif

                                                        @if(isset($item) && $item->status != 0)
                                                        <div class="item_name_box1 ">
                                                            <p class="item_name">Kacha Try</p>
                                                            <label class="switch_togal">
                                                                {{-- <input class="switch_togal_input" id="kacha_quality-{{$index}}" type="checkbox" onchange="checkBoxKacha(this)" name="orderItems[{{ $index }}][kacha_quality]"
                                                                    @if (isset($item) && $item->quality == 0) checked @endif
                                                                    > --}}
                                                                    <input class="switch_togal_input" value="{{isset($item) ? $item->kacha_quality : ''}}" onclick="setCheckBoxValue(this)" id="kacha_quality-{{$index}}" type="checkbox"  name="orderItems[{{ $index }}][kacha_quality]"
                                                                    @if (isset($item) && $item->kacha_quality == 1) checked @endif
                                                                    >
                                                                <span class="slider_togal round"></span>
                                                            </label>
                                                            <input type="hidden" id="kacha_quality-{{$index}}-try" value="{{isset($item) ? $item->kacha_quality : ''}}"  name="orderItems[{{ $index }}][kacha_quality]">
                                                        </div>
                                                        @else
                                                        <div class="item_name_box1 ">
                                                            <p class="item_name">Kacha Try</p>
                                                            <label class="switch_togal">
                                                                <input class="switch_togal_input" disabled id="kacha_quality-{{$index}}" value="{{isset($item) ? $item->kacha_quality : ''}}" type="checkbox"  name="orderItems[{{ $index }}][kacha_quality]"
                                                                    @if (isset($item) && $item->kacha_quality == 1) checked @endif
                                                                    >
                                                                <span class="slider_togal round"></span>
                                                            </label>
                                                        </div>
                                                        @endif
                                                        <div class="item_name_box1">
                                                            @if(isset($item) && $item->status != 0)
                                                            <p class="item_name">Item Length <i class="fas fa-pencil-alt"></i></p>
                                                                <input class="item_Shirt" value="{{ $item->getOrder->getCustomer->getLengthMeasurement 
                                                                                                ? $item->getOrder->getCustomer->getLengthMeasurement->firstWhere('key', $item->getGarments->name)?->value 
                                                                                                : '0' }}"
                                                                                                 type="text"  name="orderItems[{{ $index }}][length_value]" id="length_value_{{$index}}" placeholder="Enter Item Length">
                                                                @if ($errors->has("orderItems.$index.length_value"))
                                                                <p class="arror_text">Required and Numeric format</p>
                                                               @endif
                                                            @else
                                                            <p class="item_name">Item Length</p>
                                                            <input class="item_Shirt"  value="{{ $item->getOrder->getCustomer->getLengthMeasurement 
                                                                                                ? $item->getOrder->getCustomer->getLengthMeasurement->firstWhere('key', $item->getGarments->name)?->value 
                                                                                                : '0' }}" type="text"  name="orderItems[{{ $index }}][length_value]" id="length_value_{{$index}}" placeholder="Enter Item Length" readonly>
                                                            @endif
                                                                <input type="hidden"  value="{{ $item->getOrder->getCustomer->getLengthMeasurement 
                                                                ? $item->getOrder->getCustomer->getLengthMeasurement->firstWhere('key', $item->getGarments->name)?->id 
                                                                : '0' }}" name="orderItems[{{ $index }}][measurement_detail_id]">
                                                        </div>
                                                       
                                                    </div>
                                                    <input type="hidden" name="orderItems[{{ $index }}][slug]" value="{{isset($item) ? $item->slug : ''}}">

                                                    <div class=" upload_Garment_image">
                                                        <div class="garment_img_box">
                                                            <div class="item_name_box1 mb-0">
                                                                <label for="">Garment Photos</label>
                                                                <div class="upload_Garment_img">
                                                                    @if (isset($item->garment_photo) && !empty($item->garment_photo) && (is_array($item->garment_photo) || str()->isJson($item->garment_photo)) && ($item->garment_photo != "null"))
                                                                    @foreach (json_decode($item->garment_photo, true) as $image)
                                                                        <div class="edit_image">
                                                                            <img class="select_image"
                                                                                src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}" onclick="imageEnlarge(this.src)" style="cursor: pointer"
                                                                                alt="Images">
                                                                        </div>
                                                                    @endforeach
                                                                @else
                                                                    No Images
                                                                @endif

                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="item_name_box1 voice_box">
                                                            <div class="input_box mb-0">
                                                                <label for="">Voice Note</label>
                                                                @if (isset($item->garment_audio) && !empty($item->garment_audio) && (is_array($item->garment_audio) || str()->isJson($item->garment_audio)) && ($item->garment_audio != "null"))
                                                                @foreach (json_decode($item->garment_audio, true) as $audio)
                                                                    <audio class="audio_box" controls>
                                                                        <source
                                                                            src="{{ App\Services\UploadImage::getExistsSignedUrl($audio) }}"
                                                                            type="audio/mpeg">
                                                                    </audio>
                                                                @endforeach
                                                            @else
                                                                No Audio
                                                            @endif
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

                            <div class="col-lg-12 col-md-12 col-sm-12 right_btn_box">
                                <button class="save_btn FormSubmitBtn" type="submit">Save
                                    <div class="spinner-border" id="loader" style="display: none;" role="status">
                                        <span class="sr-only">Loading...</span>
                                      </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
            <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
        </div>
    </div>
          {{-- added --}}
          <button data-toggle="modal" data-target="#orderDeleteModal" id="callModal" style="display:none;"></button>
          <div class="modal" id="orderDeleteModal">
              <div class="modal-dialog modal-dialog-centered">
                  <div class="modal-content">
                      <div class="modal-header deleteModalHeader">
                          <h4 class="modal-title">Item QRCode</h4>
                          <button type="button" class="close" data-dismiss="modal">&times;</button>
                      </div>
                      <div class="modal-body delete_modal_body">
                          <div class="input_box mb-0">
                              <div id="printThis" class="text-center">
  
                                  <img class="QR_img" src="" id="qr_img" alt="QR Code">
                                  <h2 class="heading qrAssetIdd">Order Item QR</h2>
                                  {{-- <p>Order ID : {{isset($order) ? $order->order_no : 'NA'}}</p> --}}
                              </div>
                          </div>
                      </div>
                      <div class="modal-footer delete_modal_footer">
                          <button type="button" id="btnPrint" class="Confirm_btn">Print</button>
                          <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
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
        $(function() {
            $('#update_customer_order_items').submit(function(event) {
                 event.preventDefault();
                 $(this).find('.FormSubmitBtn').prop('disabled', true);
                 $(this).find('#loader').css('display', 'block');
               this.submit();
           });
        });
    </script>
    <script>

        function setCheckBoxValue(that)
        {
            if(that.checked)
            {
                let newGenId = (that.id).concat('-try');
                let elemen = document.getElementById(newGenId);
                elemen.value = 1;
          }else{
                let newId = (that.id).concat('-try');
                let element = document.getElementById(newId);
                element.value = 0;
            }
      }
        var gId = "good_quality-";
        var kId = "kacha_quality-";
        function checkBoxKacha(that)
        {
              let idMade   = makeId(that,gId);
            const checkbox = document.getElementById(idMade);
                return checkbox.checked ? checkbox.checked = false : checkbox.checked = true;
        }
        function checkBoxGood(that)
        {
             let idMade     = makeId(that,kId);
             const checkbox = document.getElementById(idMade);
            return checkbox.checked ? checkbox.checked = false : checkbox.checked = true;
        }
        function makeId(input,id){
            let element          = input.id;
            const arrayOfElement = element.split("-");
            let lastElement      = arrayOfElement.pop();
            return id.concat(lastElement);
        }
    </script>
      <script>
        function showModalWithQR(src, id) {
            $("#qr_img").attr('src', src);
            $("#callModal").click();
        }
        document.getElementById("btnPrint").onclick = function() {
            printElement(document.getElementById("printThis"));
        }

        function printElement(elem) {
            var domClone = elem.cloneNode(true);
            var $printSection = document.getElementById("printSection");
            if (!$printSection) {
                var $printSection = document.createElement("div");
                $printSection.id = "printSection";
                document.body.appendChild($printSection);
            }
            $printSection.innerHTML = "";
            $printSection.appendChild(domClone);
            window.print();
        }
    </script>
       <script>
        function checkDate(that){
            let bDate =  $("#bookingDate").val();
            let dDate = that.value;
            if(dDate <= bDate)
            {
                    that.value = '';
                    document.getElementById('error_date').innerHTML = 'Delivery date can not be smaller than Booking date'
            }else{
                document.getElementById('error_date').innerHTML = '';
            }
        }
    </script>
    <script>
        function checkItemDeliveryDate(that)
        {
            let dDate =  $("#deliveryDate").val();
            let bDate =  $("#bookingDate").val();
            let itemDeliveryDate = that.value;
            if(itemDeliveryDate > dDate)
            {
                    that.value = '';
                    toastr.error("Item delivery date can not be greater than Order delivery date");
            }else if(itemDeliveryDate < bDate)
            {
                that.value = '';
                toastr.error("Item delivery date can not be smaller than Order booking date");
            }
        }
    </script>
@endsection

