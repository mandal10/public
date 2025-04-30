@extends('layouts.main')
@section('title', 'Fabric Selling View Details')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ url('admin/fabric-selling-index') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>{{isset($fabricItems->customer) ? $fabricItems->customer->name : ''}}- Orders</h1>
                            <div class="date_filter_box">
                                <a class="call_text" href="tel:+91 9696858596">
                                    <img src="{{url('/assets/images/phone-call.svg')}}" alt="call icon">
                                    +91 {{isset($fabricItems->customer) ? $fabricItems->customer->contact : ''}}
                                </a>
                                
                                <a href="{{route('fabric-selling-billing-history',$fabricItems->customer->slug)}}" class="add_btn">
                                    <img src="{{url('/assets/images/history-icon1.svg')}}" alt="history icon">
                                    View Bill History
                                </a>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-6 col-lg-3 col-sm-6 col-12">
                                <a class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Amount</p>
                                        <h4>₹{{isset($fabricItems) ? $fabricItems->total_amount : ''}}</h4>
                                    </div>
                                </a>
                            </div>
                            
                            <div class="col-md-6 col-lg-3 col-sm-6 col-12">
                                <div class="billing_cash_box billing_outstanding_box">
                                    <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Outstanding</p>
                                        <h4>₹{{isset($fabricItems) && $fabricItems->payment_status == 0 ? $fabricItems->total_amount : '0' }}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="main">
                            <div class="accordion" id="faqGarment">
                                @if(sizeof($fabricItems->getFabricSellingItems) > 0 && isset($fabricItems->getFabricSellingItems))
                                @foreach($fabricItems->getFabricSellingItems as $index => $item)
                                <div class="card">
                                    <div class="garment_drop" id="ItemDetails{{$loop->iteration}}">
                                        <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                            data-target="#ItemDetail1{{$loop->iteration}}" aria-expanded="true" aria-controls="ItemDetail1{{$loop->iteration}}">
                                            <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                alt="Reports-icon" />
                                                Item Details {{$loop->iteration}} 
                                        </a>
                                    </div>
                                    <div id="ItemDetail1{{$loop->iteration}}" class="collapse show" aria-labelledby="ItemDetails"
                                        data-parent="#faqGarment">
                                        <div class="card-body Garment_Details_box">
                                            <div class="item_name_box">
                                                <div class="item_name_box1">
                                                    <p class="item_name">MFID*</p>
                                                    <p class="item_Shirt">{{ isset($item) ? $item->mfid : 'NA' }}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Article No.*</p>
                                                    <p class="item_Shirt">{{isset($item) ? $item->article_no : 'NA'}}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric Quantity</p>
                                                    <p class="item_Shirt">{{isset($item) ? $item->qty : ''}}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric Amount</p>
                                                    <p class="item_Shirt">{{isset($item) ? $item->fabric_amt : ''}}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt" style="color:#34C201;">{{isset($item) ? $item->qty * $item->fabric_amt : ''}}</p>
                                                </div>
                                                {{-- <div class="item_name_box1">
                                                    <p class="item_name">Discount</p>
                                                    <p class="item_Shirt">-100</p>
                                                </div> --}}
                                                {{-- <div class="item_name_box1">
                                                    <p class="item_name">Total Amount</p>
                                                    <p class="item_Shirt" >11800.00</p>
                                                </div> --}}
                                            </div>
                                            <div class=" upload_Garment_image">
                                                <div class="garment_img_box">
                                                    <div class="item_name_box1 mb-0" style="border-right: none">
                                                        <label for="">Fabric Images</label>
                                                        <div class="upload_Garment_img">
                                                            @if (isset($item->getInventory->images) && !empty($item->getInventory->images))
                                                            @foreach (json_decode($item->getInventory->images, true) as $image)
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
        <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
        <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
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
@endsection
