@extends('layouts.main')
@section('title', 'Inventory View')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('inventory') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Inventory View</h1>
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Company Name </label>
                                        <input type="text" class="disabled_input" name="name" id="name" placeholder="Company Name"
                                            value="{{ isset($inventory->vendor) ? $inventory->vendor->company_name : '' }}"
                                            readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Item Name </label>
                                        <input type="text" class="disabled_input" name="item" id="item" placeholder="Item Name"
                                            value="{{ isset($inventory->getItem) ? $inventory->getItem->name : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">MF ID </label>
                                        <input type="text" name="mfId" class="disabled_input" id="mfId" placeholder="MF ID"
                                            value="{{ isset($inventory) ? $inventory->mfid : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Article No </label>
                                        <input type="text" name="article" class="disabled_input" id="article" placeholder="Article No"
                                            value="{{ isset($inventory) ? $inventory->article_no : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Quantity (meters) </label>
                                        <input type="text" name="quantity" class="disabled_input" id="quantity" placeholder="Quantity meters"
                                            value="{{ isset($inventory) ? $inventory->qty : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Min Level </label>
                                        <input type="text" name="minLevel" class="disabled_input" id="minLevel" placeholder="Min Level"
                                            value="{{ isset($inventory) ? $inventory->alert_level : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Buying Price </label>
                                        <input type="text" name="buying" class="disabled_input" id="buying" placeholder="Buying Price"
                                            value="{{ isset($inventory) ? $inventory->buying_price : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Selling Price </label>
                                        <input type="text" name="selling" class="disabled_input" id="selling" placeholder="Selling Price"
                                            value="{{ isset($inventory) ? $inventory->selling_price : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Times)</label>
                                        <input type="text" name="margin" class="disabled_input" id="margin" placeholder="Margin By Times"
                                            value="{{ isset($inventory) ? $inventory->margin_by_time : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Amount )</label>
                                        <input type="text" name="marginamount" id="marginamount" class="disabled_input"
                                            placeholder="Margin By Amount"
                                            value="{{ isset($inventory) ? $inventory->margin_by_amount : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Block No.</label>
                                        <input type="text" name="block"  class="disabled_input" id="block" placeholder="Block No."
                                            value="{{ isset($inventory) ? $inventory->block_no : '' }}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Value (on selling price)</label>
                                        <input type="text" name="totalValue" id="totalValue" class="disabled_input" placeholder="Total Value"
                                            value="{{ isset($inventory) ? $inventory->qty * $inventory->selling_price : '' }}"
                                            readonly>
                                    </div>
                                </div>

                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Images</label>
                                        <div class="upload_img_show">
                                        @if (isset($inventory->images) && !empty($inventory->images))
                                        @foreach(json_decode($inventory->images, true) as $item)
                                            <div class="edit_image">
                                                <img class="select_image" src="{{App\Services\UploadImage::getExistsSignedUrl($item)}}" alt="Images" onclick="imageEnlarge(this.src)" style="cursor: pointer">
                                            </div>
                                        @endforeach
                                    @else
                                        No Images
                                    @endif
                                </div> 
                                    </div>
                                </div>
                            </div>
                        </form>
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
