@extends('layouts.main')
@section('title', 'Inventory View')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Inventory View</h1>
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Company Name <sup>*</sup></label>
                                        <input type="text" name="name" id="name" placeholder="Company Name" value="{{isset($inventory->vendor)  ? $inventory->vendor->company_name : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Item Name <sup>*</sup></label>
                                        <input type="text" name="item" id="item" placeholder="Item Name" value="{{isset($inventory)  ? $inventory->artical_name : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">MF ID <sup>*</sup></label>
                                        <input type="text" name="mfId" id="mfId" placeholder="MF ID" value="{{isset($inventory)  ? $inventory->mfid : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Article No <sup>*</sup></label>
                                        <input type="text" name="article" id="article" placeholder="Article No" value="{{isset($inventory)  ? $inventory->artical_no : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Quantity (meters) <sup>*</sup></label>
                                        <input type="text" name="quantity" id="quantity" placeholder="Quantity meters" value="{{isset($inventory)  ? $inventory->qty : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Min Level </label>
                                        <input type="text" name="minLevel" id="minLevel" placeholder="Min Level" value="{{isset($inventory)  ? $inventory->alert_level : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Buying Price <sup>*</sup></label>
                                        <input type="text" name="buying" id="buying" placeholder="Buying Price" value="{{isset($inventory)  ? $inventory->buying_price : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Selling Price <sup>*</sup></label>
                                        <input type="text" name="selling" id="selling" placeholder="Selling Price" value="{{isset($inventory)  ? $inventory->selling_price : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Times)</label>
                                        <input type="text" name="margin" id="margin" placeholder="Margin By Times" value="{{isset($inventory)  ? $inventory->margin_by_time : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Margin ( By Amount )</label>
                                        <input type="text" name="marginamount" id="marginamount" placeholder="Margin By Amount" value="{{isset($inventory)  ? $inventory->margin_by_amount : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Block No.</label>
                                        <input type="text" name="block" id="block" placeholder="Block No." value="{{isset($inventory)  ? $inventory->block_no : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Value (on selling price)</label>
                                        <input type="text" name="totalValue" id="totalValue" placeholder="Total Value" value="{{isset($inventory)  ? $inventory->qty*$inventory->selling_price : ''}}" readonly>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Images</label>
                                        @if(isset($inventory->images) && !empty($inventory->images))
                                        @else
                                            No Images
                                        @endif
                                        {{-- <div class="upload_img_show">
                                            <div class="edit_image">
                                                <img class="select_image" src="{{ url('/assets/images/profile2.jpg') }}"
                                                    alt="Images">

                                            </div>
                                            <div class="edit_image">
                                                <img class="select_image" src="{{ url('/assets/images/profile1.jpg') }}"
                                                    alt="Images">

                                            </div>
                                            <div class="edit_image">
                                                <img class="select_image" src="{{ url('/assets/images/admin-img.png') }}"
                                                    alt="Images">

                                            </div>
                                            <div class="edit_image">
                                                <img class="select_image" src="{{ url('/assets/images/profile.jpg') }}"
                                                    alt="Images">

                                            </div>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </form>

                        <div class="table_main_section mt-4">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th class="SN_no" scope="col">S.No.</th>
                                                    <th scope="col">MF ID</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">Fabric ID</th>
                                                    <th scope="col">Bill Date</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>01</td>
                                                    <td>
                                                        #0001 
                                                    </td>
                                                    <td>
                                                        <div class="MF_id_td">
                                                            <input disabled type="text" name="name" id="name"
                                                                placeholder="#2341">
                                                        </div>
                                                    </td>
                                                    <td>9501736242</td>
                                                    
                                                    <td>
                                                        <div class="MF_id_td">
                                                            <input disabled type="date" name="date" id="date"
                                                                placeholder="Date">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>02</td>
                                                    <td>
                                                        #0002
                                                    </td>
                                                    <td>
                                                        <div class="MF_id_td">
                                                            <input disabled type="text" name="name" id="name"
                                                                placeholder="#2332">
                                                        </div>
                                                    </td>
                                                    <td>9501736242</td>
                                                    
                                                    <td>
                                                        <div class="MF_id_td">
                                                            <input disabled type="date" name="date" id="date"
                                                                placeholder="Date">
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>03</td>
                                                    <td>
                                                        #0003
                                                    </td>
                                                    <td>
                                                        <div class="MF_id_td">
                                                            <input disabled type="text" name="name" id="name"
                                                                placeholder="#2330">
                                                        </div>
                                                    </td>
                                                    <td>9501736242</td>
                                                    
                                                    <td>
                                                        <div class="MF_id_td">
                                                            <input disabled type="date" name="date" id="date"
                                                                placeholder="Date">
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
