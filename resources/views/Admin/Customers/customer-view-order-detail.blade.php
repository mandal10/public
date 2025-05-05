@extends('layouts.main')
@section('title', 'Customer View Order Detail')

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

        .QR_img {
            width: 50%;
            height: auto;
        }

        .info-row {
            display: flex;
            margin-bottom: 5px;
        }

        .info-row .label {
            width: 150px;
            /* Fixed width for consistent alignment */
            font-weight: bold;
        }

        .info-row .value {
            flex: 1;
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
                            <h1>Order ID - <span>{{ isset($order) ? $order->order_no : '' }}</span> - View</h1>
                            <div class="scanner_qr">
                                {{-- <img src="{{ url('/assets/images/scanner.png') }}" alt="Scanner"> --}}
                                {{-- <img src="{{ $qrCode }}" alt="Scanner"> --}}
                            </div>
                        </div>
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesmen Name</label>
                                        <input type="text" class="disabled_input" name="salesmen" id="salesmen"
                                            placeholder="Salesmen Name"
                                            value="{{ isset($salesman) ? $salesman->name : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="text" name="deliveryDate" id="deliveryDate"
                                            placeholder="Delivery Date" class="disabled_input"
                                            value="{{ isset($order) ? $order->delivery_date : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Booking Date</label>
                                        <input type="text" name="bookingDate" id="bookingDate" placeholder="Booking Date"
                                            class="disabled_input"
                                            value="{{ isset($order) ? date('d-m-Y', strtotime($order->created_at)) : '' }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price</label>
                                        <input type="text" name="stitching" id="stitching" placeholder="Stitching Price"
                                            class="disabled_input"
                                            value="{{ isset($order) ? $order->t_stiching_price : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Advance Amount</label>
                                        <input type="text" name="advance" id="advance" placeholder="Advance Amount"
                                            class="disabled_input"
                                            value="{{ isset($order) ? $order->advance_payment : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Extra Amount</label>
                                        <input type="text" name="extra" id="extra" placeholder="Extra Amount"
                                            class="disabled_input" value="{{ isset($order) ? $order->t_extra_amount : '' }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="total" id="total" placeholder="Total Amount"
                                            class="disabled_input" value="{{ isset($order) ? $order->total_payment : '' }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-md-12"style="box-shadow: 0px 7px 8px 2px #00000008;padding: 15px;">
                                    <div class="Upper_body_Measurement_box" id="print_measurement_section">
                                        <div id="header_customer"
                                            style="display:none; background-color: #f9fafb; padding: 16px;">
                                            <div style="margin-bottom: 8px;">
                                                <span style="font-weight: 500; color: #374151;">Name:</span>
                                                <span
                                                    style="color: #1f2937;">{{ isset($order->getCustomer) ? $order->getCustomer->name : '---' }}
                                                </span>
                                            </div>
                                            <div style="margin-bottom: 8px;">
                                                <span style="font-weight: 500; color: #374151;">Customer ID:</span>
                                                <span
                                                    style="color: #1f2937;">{{ isset($order->getCustomer) ? $order->getCustomer->customer_id : '---' }}
                                                </span>
                                            </div>
                                            <div>
                                                <span style="font-weight: 500; color: #374151;">Contact:</span>
                                                <span
                                                    style="color: #1f2937;">{{ isset($order->getCustomer) ? $order->getCustomer->contact : '---' }}
                                                </span>
                                            </div>
                                        </div>
                                        <hr />

                                        <div class="Upper_body_Measurement_box">
                                            <p>Upper body Measurement</p>
                                            <div class="item_name_box" style="box-shadow: none;">
                                                <div class="upper_size_box">
                                                    <p class="size_name">BL</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['BL']) ? $upperBodymeasurement['BL'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">SL</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['SL']) ? $upperBodymeasurement['SL'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">S.SL</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['SSL']) ? $upperBodymeasurement['SSL'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">SH</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['SH']) ? $upperBodymeasurement['SH'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">N</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['N']) ? $upperBodymeasurement['N'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">C</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['C']) ? $upperBodymeasurement['C'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">LC</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['LC']) ? $upperBodymeasurement['LC'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">W</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['W']) ? $upperBodymeasurement['W'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">H</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['AC']) ? $upperBodymeasurement['AC'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">AC</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['B']) ? $upperBodymeasurement['B'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">B</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['BC']) ? $upperBodymeasurement['BC'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">BC</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['RB']) ? $upperBodymeasurement['RB'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">RB</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['SB']) ? $upperBodymeasurement['SB'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">SB</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['RS']) ? $upperBodymeasurement['RS'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">RS</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['LS']) ? $upperBodymeasurement['LS'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">LS</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['BL']) ? $upperBodymeasurement['BL'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">E</p>
                                                    <p class="size_no">
                                                        {{ isset($upperBodymeasurement['E']) ? $upperBodymeasurement['E'] : '00' }}
                                                    </p>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="Upper_body_Measurement_box" id="print_lb_section">
                                            <p>Lower body Measurement</p>
                                            <div class="item_name_box mb-0" style="box-shadow: none;">
                                                <div class="upper_size_box">
                                                    <p class="size_name">L</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['L']) ? $lowerBodymeasurement['L'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">IL</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['IL']) ? $lowerBodymeasurement['IL'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">W</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['W']) ? $lowerBodymeasurement['W'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">H</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['H']) ? $lowerBodymeasurement['H'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">C</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['C']) ? $lowerBodymeasurement['C'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">B</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['B']) ? $lowerBodymeasurement['B'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">S</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['S']) ? $lowerBodymeasurement['S'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">TH</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['TH']) ? $lowerBodymeasurement['TH'] : '00' }}
                                                    </p>
                                                </div>
                                                <div class="upper_size_box">
                                                    <p class="size_name">K</p>
                                                    <p class="size_no">
                                                        {{ isset($lowerBodymeasurement['K']) ? $lowerBodymeasurement['K'] : '00' }}
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="print_measurement_btn_div">
                                        <button id="print_measurement_btn" class="print_measurement_btn">
                                            Print Measurement
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <div id="main">
                                    <div class="accordion" id="faqGarment">
                                        @if (sizeof($orderItems) && isset($orderItems))
                                            @foreach ($orderItems as $item)
                                                <div class="card">
                                                    <div class="garment_drop" id="GarmentDetails{{ $loop->iteration }}">
                                                        <a href="#" class="btn Garment_Detail_btn"
                                                            data-toggle="collapse"
                                                            data-target="#Garment{{ $loop->iteration }}"
                                                            aria-expanded="true"
                                                            aria-controls="Garment{{ $loop->iteration }}">
                                                            <img class=""
                                                                src="{{ url('/assets/images/garment.png') }}"
                                                                alt="Reports-icon" />
                                                            {{ isset($item) ? $item->getGarments->name : 'Item' . $loop->iteration }}
                                                        </a>
                                                    </div>
                                                    <div id="Garment{{ $loop->iteration }}" class="collapse"
                                                        aria-labelledby="GarmentDetails{{ $loop->iteration }}"
                                                        data-parent="#faqGarment">
                                                        <div class="card-body Garment_Details_box">
                                                            <div class="item_name_box">
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Item name</p>
                                                                    <p class="item_Shirt">
                                                                        {{ isset($item->getGarments) ? $item->getGarments->name : '' }}
                                                                    </p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Fabric ID</p>
                                                                    <p class="item_Shirt">
                                                                        {{ isset($item) ? $item->artical_no : '' }}</p>
                                                                </div>

                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Fabric Amount X Quantity</p>
                                                                    <p class="item_Shirt">
                                                                        {{ isset($item) ? $item->fabric_amount : '' }} X
                                                                        {{ isset($item) ? $item->qty : '' }}m</p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Total Amount</p>
                                                                    <p class="item_Shirt" style="color: #44A53B">
                                                                        ₹{{ isset($item) ? $item->total_amount : '' }}</p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Delivery Date</p>
                                                                    <p class="item_Shirt">
                                                                        {{ isset($item) ? date('d-m-Y', strtotime($item->delivery_date)) : '' }}
                                                                    </p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    {{-- <img src="{{ url('/assets/images/scanner.png') }}" alt="Scanner"> --}}
                                                                    <div class="scanner_qr">
                                                                        <button type="button" class="add_btn"
                                                                            onclick="showModalWithQR('{{ addslashes($item->qr_code) }}','{{ date('d-m-Y', strtotime($item->delivery_date)) }}','{{ $item->embroidery_amount }}','{{ $item->artical_no }}','{{ $item->getGarments->name }}','{{ isset($item->item_no) ? $item->item_no : '' }}','{{ $item->mfid }}')">
                                                                            <i class="fa fa-qrcode"
                                                                                style="font-size:14px;margin-right:5px;line-height: 5px;"></i>QR
                                                                            CODE
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="item_name_box  pb-3">
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Stitching Amount</p>
                                                                    <p class="item_Shirt">
                                                                        ₹{{ isset($item) ? $item->stitching_amount : '' }}
                                                                    </p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Embroidery Amount</p>
                                                                    <p class="item_Shirt">
                                                                        ₹{{ isset($item) ? $item->embroidery_amount : '' }}
                                                                    </p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Fabric Amount</p>
                                                                    <p class="item_Shirt">
                                                                        ₹{{ isset($item) ? $item->fabric_amount : '' }}</p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Fabric Quantity</p>
                                                                    <p class="item_Shirt">
                                                                        {{ isset($item) ? $item->qty : '' }}m</p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Extra Amount</p>
                                                                    <p class="item_Shirt">
                                                                        {{ isset($item) ? $item->extra_amount : '' }}
                                                                        {{-- ₹{{ isset($item) ? $item->total_amount + $item->stitching_amount + $item->embroidery_amount : 0 }} --}}
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <div class="item_name_box  pb-3">
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Button Number</p>
                                                                    <p class="item_Shirt">
                                                                        {{ isset($item) ? $item->buttons : '' }}</p>
                                                                </div>
                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Good Quality</p>
                                                                    <label class="switch_togal">
                                                                        <input class="switch_togal_input" type="checkbox"
                                                                            @if (isset($item) && $item->good_quality == 1) checked @endif
                                                                            disabled>
                                                                        <span class="slider_togal round"></span>
                                                                    </label>
                                                                </div>
                                                                <div class="item_name_box1 ">
                                                                    <p class="item_name">Kacha Try</p>
                                                                    <label class="switch_togal">
                                                                        <input class="switch_togal_input" type="checkbox"
                                                                            @if (isset($item) && $item->kacha_quality == 1) checked @endif
                                                                            disabled>
                                                                        <span class="slider_togal round"></span>
                                                                    </label>
                                                                </div>

                                                                <div class="item_name_box1">
                                                                    <p class="item_name">Item Length(In metre)</p>
                                                                    <p class="item_Shirt">
                                                                        {{ $item->getOrder->getCustomer->getLengthMeasurement
                                                                            ? $item->getOrder->getCustomer->getLengthMeasurement->firstWhere('key', $item->getGarments->name)?->value
                                                                            : '0' }}
                                                                </div>
                                                            </div>
                                                            <div class=" upload_Garment_image">
                                                                <div class="garment_img_box">
                                                                    <div class="item_name_box1 mb-0">
                                                                        <label for="">Garment Photos</label>
                                                                        <div class="upload_Garment_img">
                                                                            @if (isset($item->garment_photo) &&
                                                                                    !empty($item->garment_photo) &&
                                                                                    (is_array($item->garment_photo) || str()->isJson($item->garment_photo)) &&
                                                                                    $item->garment_photo != 'null')
                                                                                @foreach (json_decode($item->garment_photo, true) as $image)
                                                                                    <div class="edit_image">
                                                                                        <img class="select_image"
                                                                                            src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}"
                                                                                            onclick="imageEnlarge(this.src)"
                                                                                            style="cursor: pointer"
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
                                                                        @if (isset($item->garment_audio) &&
                                                                                !empty($item->garment_audio) &&
                                                                                (is_array($item->garment_audio) || str()->isJson($item->garment_audio)) &&
                                                                                $item->garment_audio != 'null')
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
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                <img id="modalImage" src="" style="max-width: 100%; max-height: 80vh;">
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
                                {{-- <h2 class="heading qrAssetIdd">Order Item QR</h2>   --}}
                                <div class="div_enhance">
                                    <div class="info-row">
                                        <div class="label label_class">Product Name:</div>
                                        <div class="value label_class"><span id="prod_name"></span></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label label_class">Article No:</div>
                                        <div class="value label_class"><span id="article_no"></span></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label label_class">Order Item:</div>
                                        <div class="value label_class"><span id="item_name"></span></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label label_class">Garment MFD ID:</div>
                                        <div class="value label_class"><span id="gr_mf_id"></span></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label label_class">Customer ID:</div>
                                        <div class="value label_class">
                                            <span
                                                id="customer_id">{{ isset($order->getCustomer) ? $order->getCustomer->customer_id : '---' }}</span>
                                        </div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label label_class">Embroidery:</div>
                                        <div class="value label_class"><span id="embroidery"></span></div>
                                    </div>
                                    <div class="info-row">
                                        <div class="label label_class">Delivery Date:</div>
                                        <div class="value label_class"><span id="delivery_date"></span></div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="modal-footer delete_modal_footer">
                        <button type="button" id="btnPrint" class="Confirm_btn">Print</button>
                        <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <script>
        function imageEnlarge(src) {
            $("#modalImage").attr("src", src);
            $("#openImageEnlarge").click();
        }
    </script>
    <script>
        function showModalWithQR(src, delivery_date, embroidery_amount, artical_no, item_name, item_no, mfid) {

            item_name ? $("#prod_name").text(item_name) : $("#prod_name").text('---');
            artical_no ? $("#article_no").text(artical_no) : $("#article_no").text('---');
            item_name ? $("#item_name").text(item_no) : $("#item_name").text('---');
            mfid ? $("#gr_mf_id").text(mfid) : $("#gr_mf_id").text('---');
            embroidery_amount > 0 ? $("#embroidery").text("Yes") : $("#embroidery").text('No');
            delivery_date ? $("#delivery_date").text(delivery_date) : $("#delivery_date").text('---');

            $("#qr_img").attr('src', src);
            $("#callModal").click();
        }
        document.getElementById("btnPrint").onclick = function() {
            printElement(document.getElementById("printThis"));
        }
        document.getElementById("print_measurement_btn").onclick = function(event) {
            event.preventDefault();
            $("#header_customer").css('display', 'block');
            printElement(document.getElementById("print_measurement_section"));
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
            $("#header_customer").css('display', 'none');
        }
    </script>

@endsection
