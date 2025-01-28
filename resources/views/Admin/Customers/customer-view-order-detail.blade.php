@extends('layouts.main')
@section('title', 'Customer View Order Detail')

@section('main-content')
<style>
    @media print {
  body {
    visibility: hidden;
  }
  .print_qr {
    visibility: visible;
    position: absolute;
    display: flex;
    top: 50%;
    left: 50%;
  }
}
    </style>

    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{route('customer-all-order',['id' => $customer->slug])}}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Order ID - <span>{{isset($order) ? $order->order_no : ''}}</span> - View</h1>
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
                                        <input type="text" class="disabled_input" name="salesmen" id="salesmen" placeholder="Salesmen Name" value="{{isset($salesman) ? $salesman->name : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="text" name="deliveryDate" id="deliveryDate"
                                            placeholder="Delivery Date" class="disabled_input" value="{{isset($order) ? $order->delivery_date  : ''}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Booking Date</label>
                                        <input type="text" name="bookingDate" id="bookingDate"
                                            placeholder="Booking Date" class="disabled_input" value="{{isset($order) ? $order->created_at  : ''}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price</label>
                                        <input type="text" name="stitching" id="stitching" placeholder="Stitching Price" class="disabled_input" value="{{isset($order) ? $order->t_stiching_price  : ''}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Advance Amount</label>
                                        <input type="text" name="advance" id="advance" placeholder="Advance Amount" class="disabled_input" value="{{isset($order) ? $order->advance_payment  : ''}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Extra Amount</label>
                                        <input type="text" name="extra" id="extra" placeholder="Extra Amount" class="disabled_input" value="{{isset($order) ? $order->t_extra_amount  : ''}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="total" id="total" placeholder="Total Amount" class="disabled_input" value="{{isset($order) ? $order->total_payment  : ''}}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="Upper_body_Measurement_box">
                                        <p>Upper body Measurement</p>
                                        <div class="item_name_box">
                                            <div class="upper_size_box">
                                                <p class="size_name">BL</p>
                                                <p class="size_no">40</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">SL</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">S. SL</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">SH</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">N</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">C</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">LC</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">W</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">H</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">AC</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">B</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">BC</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">RB</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">SB</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">RS</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">LS</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">E</p>
                                                <p class="size_no">00</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="Upper_body_Measurement_box">
                                        <p>Lower body Measurement</p>
                                        <div class="item_name_box">
                                            <div class="upper_size_box">
                                                <p class="size_name">L</p>
                                                <p class="size_no">40</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">IL</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">W</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">H</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">C</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">B</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">S</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">TH</p>
                                                <p class="size_no">00</p>
                                            </div>
                                            <div class="upper_size_box">
                                                <p class="size_name">K</p>
                                                <p class="size_no">00</p>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        @if(sizeof($orderItems) && isset($orderItems))
                        @foreach($orderItems as $item)
                        <div class="row">
                            <div class="col-md-12">
                                <div id="main">
                                    <div class="accordion" id="faqGarment">
                                        <div class="card">
                                            <div class="garment_drop" id="GarmentDetails1">
                                                <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                                    data-target="#Garment1" aria-expanded="true"
                                                    aria-controls="Garment1">
                                                    <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                        alt="Reports-icon" />
                                                    Garment Details {{$loop->iteration}}
                                                </a>
                                            </div>
                                            <div id="Garment1" class="collapse" aria-labelledby="GarmentDetails1"
                                                data-parent="#faqGarment">
                                                <div class="card-body Garment_Details_box">
                                                    <div class="item_name_box">
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Item name</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->item_name : ''}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric ID</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->artical_no : ''}}</p>
                                                        </div>
                                                       
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Amount X Quantity</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->fabric_amount : ''}} X {{isset($item) ? $item->qty : ''}}m</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Total Amount</p>
                                                            <p class="item_Shirt" style="color: #44A53B">₹{{isset($item) ? $item->total_amount : ''}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Delivery Date</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->delivery_date : ''}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            {{-- <img src="{{ url('/assets/images/scanner.png') }}" alt="Scanner"> --}}
                                                            <div class="scanner_qr " id="printSection_{{$loop->iteration}}">
                                                                <img src="{{ isset($item) ? $item->qr_code : '' }}" onclick="printQr(this,'printSection_{{$loop->iteration}}')" style="cursor: pointer" alt="Scanner">
                                                            </div>
                                                        </div>
                                                    </div>

                                                       <div class="item_name_box  pb-3">
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Stitching Amount</p>
                                                            <p class="item_Shirt">₹{{isset($item) ? $item->stitching_amount : ''}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Embroidery Amount</p>
                                                            <p class="item_Shirt">₹{{isset($item) ? $item->embroidery_amount : ''}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Amount</p>
                                                            <p class="item_Shirt">₹{{isset($item) ? $item->fabric_amount : ''}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Fabric Quantity</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->qty : ''}}m</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Grand Total</p>
                                                            <p class="item_Shirt" style="color: #44A53B">₹{{isset($item) ? $item->total_amount + $item->stitching_amount + $item->embroidery_amount : 0 }}</p>
                                                        </div>
                                                    </div> 
                                                    <div class="item_name_box  pb-3">
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Button Number</p>
                                                            <p class="item_Shirt">{{isset($item) ? $item->buttons : ''}}</p>
                                                        </div>
                                                        <div class="item_name_box1">
                                                            <p class="item_name">Good Quality</p>
                                                            <label class="switch_togal">
                                                                <input class="switch_togal_input" type="checkbox" @if(isset($item) && $item->quality == 1) checked  @endif disabled>
                                                                <span class="slider_togal round"></span>
                                                            </label>
                                                        </div>
                                                        <div class="item_name_box1 ">
                                                            <p class="item_name">Kacha Try</p>
                                                            <label class="switch_togal">
                                                                <input class="switch_togal_input" type="checkbox" @if(isset($item) && $item->quality == 0) checked  @endif disabled>
                                                                <span class="slider_togal round"></span>
                                                            </label>
                                                        </div>
                                                    </div> 
                                                    <div class=" upload_Garment_image">
                                                        <div class="garment_img_box">
                                                            <div class="item_name_box1 mb-0">
                                                                <label for="">Garment Photos</label>
                                                                <div class="upload_Garment_img">
                                                                        @if (isset($item->garment_photo) && !empty($item->garment_photo))
                                                                        @foreach(json_decode($item->garment_photo, true) as $image)
                                                                            <div class="edit_image">
                                                                                <img class="select_image" src="{{App\Services\UploadImage::getExistsSignedUrl($image)}}" alt="Images">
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
                                                                @if (isset($item->garment_audio) && !empty($item->garment_audio))
                                                                @foreach(json_decode($item->garment_audio, true) as $audio)
                                                                <audio class="audio_box" controls>
                                                                    <source
                                                                        src="{{App\Services\UploadImage::getExistsSignedUrl($audio)}}"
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
    </section>
    <script>
        function printQr(imageElement,printSection) {
            printElement(imageElement,printSection)
        }
        function printElement(elem,sectionId) {
            $('.scanner_qr').removeClass('print_qr');
            var domClone = elem.cloneNode(true);
            var printSection = document.getElementById(sectionId);
            $('#'+sectionId).toggleClass('print_qr');
            if (!printSection) {
                var $printSection = document.createElement("div");
                $printSection.id = "printSection";
                document.body.appendChild(printSection);
            }
            printSection.innerHTML = "";
            printSection.appendChild(domClone);
            window.print();
        }
    </script>
    
@endsection
