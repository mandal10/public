@extends('layouts.main')
@section('title', 'Item Track Report History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{isset($backUrlReferer) ? $backUrlReferer : "#"  }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>History</h1>
                        </div>
                        <div id="main">
                            <div class="accordion" id="faqGarment">
                                <div class="card">
                                    <div class="garment_drop" id="ItemDetails">
                                        <a href="#" class="btn Garment_Detail_btn" data-toggle="collapse"
                                            data-target="#ItemDetail1" aria-expanded="true" aria-controls="ItemDetail1">
                                            <img class="" src="{{ url('/assets/images/garment.png') }}"
                                                alt="Reports-icon" />
                                               {{isset($item) ? $item->getGarments->name : 'NA'}}
                                        </a>
                                    </div>
                                    <div id="ItemDetail1" class="collapse show" aria-labelledby="ItemDetails"
                                        data-parent="#faqGarment">
                                        <div class="card-body Garment_Details_box">
                                            <div class="item_name_box">
                                                <div class="item_name_box1">
                                                    <p class="item_name">Item Name/ID</p>
                                                    <p class="item_Shirt">{{isset($item->getGarments) ? mb_substr($item->getGarments->name, 0, 2) . '_' . $item->id: 'NA'}} </p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Fabric ID</p>
                                                    <p class="item_Shirt">{{isset($item->getInventory) ? $item->getInventory->article_no : '---'}}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Out Fabric</p>
                                                    <p class="item_Shirt">{{isset($item->getInventory) ? "No" : "Yes"}}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Embroidery</p>
                                                    <p class="item_Shirt">{{isset($item->embroidery_amount) ? "Yes" : "No"}}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Delivery Date</p>
                                                    <p class="item_Shirt">{{isset($item) ? $item->delivery_date : "NA"}}</p>
                                                </div>
                                                <div class="item_name_box1">
                                                    <p class="item_name">Current Status</p>
                                                    <p class="delivery">{{isset($currentStatus) ? $currentStatus : 'NA'}}</p>
                                                </div>
                                            </div>
                                            <div class=" upload_Garment_image">
                                                <div class="garment_img_box">
                                                    <div class="item_name_box1 mb-0">
                                                        <label for="">Fabric Images</label>
                                                        <div class="upload_Garment_img">
                                                            @if (isset($item->getInventory->images) && !empty($item->getInventory->images) && (is_array($item->getInventory->images) || Str::isJson($item->getInventory->images)) && ($item->garment_photo != "null"))
                                                            @foreach (json_decode($item->getInventory->images, true) as $image)
                                                                <div class="edit_image">
                                                                    <img class="select_image"
                                                                        src="{{ App\Services\UploadImage::getExistsSignedUrl($image) }}" onclick="imageEnlarge(this.src)" style="cursor: pointer" 
                                                                        alt="Images">
                                                                </div>
                                                            @endforeach
                                                            @elseif(isset($item->fabric_image))
                                                            <div class="edit_image">
                                                                <img class="select_image"
                                                                    src="{{ App\Services\UploadImage::getExistsSignedUrl($item->fabric_image) }}" onclick="imageEnlarge(this.src)" style="cursor: pointer" 
                                                                    alt="Images">
                                                            </div>
                                                            @else
                                                                No Images
                                                            @endif

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="garment_img_box">
                                                    <div class="item_name_box1 mb-0" style="border-right: none">
                                                        <label for="">Garment Photos</label>
                                                        <div class="upload_Garment_img">
                                                            @if (isset($item->garment_photo) && !empty($item->garment_photo) && (is_array($item->garment_photo) || Str::isJson($item->garment_photo)) && ($item->garment_photo != "null"))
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="item_history_main_box">
                            <h1>Item History</h1>
                            <div class="item_history_box">
                                @if(isset($item->itemHistory) && sizeof($item->itemHistory) > 0)
                                @foreach($item->itemHistory as $item_history)
                                <div class="history_time">
                                    <img src="{{ url('/assets/images/history-icon.svg') }}" alt="History Icon">
                                    <div>
                                        <h3>{{isset($item_history) ? trim(Str::before($item_history->description, ' at'))  : ''}}</h3>
                                        <p>{{ isset($item_history) ? $item_history->created_at->format('Y-m-d h:i a')  : '--'}}</p>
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
