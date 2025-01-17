@extends('layouts.main')
@section('title', 'Customer View Order Detail')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <h1>Order ID - #0002 - View</h1>
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">MF ID <sup>*</sup></label>
                                        <input type="text" name="mfid" id="mfid" placeholder="MF ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesmen Name</label>
                                        <input type="text" name="salesmen" id="salesmen" placeholder="Salesmen Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric In/Out</label>
                                        <input type="text" name="fabric" id="fabric" placeholder="Fabric">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric Quantity</label>
                                        <input type="text" name="fabricQuantity" id="fabricQuantity" placeholder="Fabric Quantity">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric Amount</label>
                                        <input type="text" name="fabricAmount" id="fabricAmount" placeholder="Fabric Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Fabric Quantity Avail. in stock</label>
                                        <input type="text" name="fabric" id="fabric" placeholder="Fabric Avail. Stock">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Embroidery Amount</label>
                                        <input type="text" name="embroidery" id="embroidery" placeholder="Embroidery Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Button Number</label>
                                        <input type="text" name="buttonNumber" id="buttonNumber" placeholder="Button Number">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="text" name="deliveryDate" id="deliveryDate" placeholder="Delivery Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Booking Date</label>
                                        <input type="text" name="bookingDate" id="bookingDate" placeholder="Booking Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Stitching Price</label>
                                        <input type="text" name="stitching" id="stitching" placeholder="Stitching Price">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Advance Amount</label>
                                        <input type="text" name="advance" id="advance" placeholder="Advance Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Extra Amount</label>
                                        <input type="text" name="extra" id="extra" placeholder="Extra Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="total" id="total" placeholder="Total Amount">
                                    </div>
                                </div>
                                {{-- <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Images</label>
                                        <div class="upload_img_show">
                                            <img src="{{ url('/assets/images/profile2.jpg') }}" alt="Images">
                                            <img src="{{ url('/assets/images/profile1.jpg') }}" alt="Images">
                                            <img src="{{ url('/assets/images/admin-img.png') }}" alt="Images">
                                            <img src="{{ url('/assets/images/profile.jpg') }}" alt="Images">
                                        </div>
                                    </div>
                                </div> --}}
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
