@extends('layouts.main')
@section('title', 'Complete Order Edit Detail')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('order') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Order ID - #0002 - Edit</h1>
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order ID</label>
                                        <input type="text" name="order" id="order" placeholder="Order ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer ID</label>
                                        <input type="text" name="customer" id="customer" placeholder="Customer ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer Name</label>
                                        <input type="text" name="customerName" id="customerName" placeholder="Customer Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer M. No.</label>
                                        <input type="text" name="number" id="number"
                                            placeholder="Customer M. No.">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="amount" id="amount"
                                            placeholder="Total Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Paid Amount</label>
                                        <input type="text" name="paidAmount" id="paidAmount"
                                            placeholder="Paid Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Due Amount</label>
                                        <input type="text" name="dueAmount" id="dueAmount"
                                            placeholder="Due Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Date</label>
                                        <input type="date" name="date" id="date"
                                            placeholder="15/10/2024">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="date" name="deliveryDate" id="deliveryDate"
                                            placeholder="Delivery Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total No. of Garments</label>
                                        <input type="text" name="garments" id="garments"
                                            placeholder="Total No. Garments">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesman Name</label>
                                        <input type="text" name="name" id="name" placeholder="Salesman Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Status</label>
                                        <input type="text" name="status" id="status" placeholder="Order Status">
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 right_btn_box">
                                    <button class="save_btn" type="submit">Save</button>
                                </div>
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
