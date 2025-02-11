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
                        <h1>Order ID - {{isset($order) ? $order->order_no : ''}} - Edit</h1>
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order ID</label>
                                        <input type="text" name="order_no" id="order_no" placeholder="Order ID" value="{{isset($order) ? $order->order_no : ''}}" readonly class="disabled_input">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer ID</label>
                                        <input type="text" name="customer" value="{{isset($order) ? $order->customer_id : ''}}" readonly class="disabled_input" id="customer" placeholder="Customer ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer Name</label>
                                        <input type="text" name="customerName" value="{{isset($order->getCustomer) ? $order->getCustomer->name : ''}}" readonly class="disabled_input"  id="customerName" placeholder="Customer Name">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer M. No.</label>
                                        <input type="text" name="number" id="number" value="{{isset($order->getCustomer) ? $order->getCustomer->contact : ''}}" readonly class="disabled_input"
                                        placeholder="Customer M. No.">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total Amount</label>
                                        <input type="text" name="total_payment" id="total_payment" value="{{isset($order) ? $order->total_payment : ''}}"
                                            placeholder="Total Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Paid Amount</label>
                                        <input type="text" name="advance_payment" id="advance_payment" value="{{isset($order) ? $order->advance_payment : ''}}"
                                            placeholder="Paid Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Due Amount</label>
                                        <input type="text" name="dueAmount" id="dueAmount" value="{{isset($order) ? $order->total_payment - $order->advance_payment : ''}}" readonly class="disabled_input"
                                            placeholder="Due Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Date</label>
                                        <input type="date" name="created_at" id="created_at" value="{{isset($order) ? date('Y-m-d',strtotime($order->created_at)): ''}}"
                                            placeholder="15/10/2024">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="date" name="delivery_date" id="delivery_date" value="{{isset($order) ? date('Y-m-d',strtotime($order->delivery_date)) : ''}}"
                                            placeholder="Delivery Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total No. of Garments</label>
                                        <input type="text" name="total_item" id="total_item" value="{{isset($order) ? $order->total_item  : ''}}"
                                            placeholder="Total No. Garments">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesman Name</label>
                                        <input type="text" name="name" id="name" placeholder="Salesman Name" value="{{isset($order->salesman) ? $order->salesman->name   : ''}}">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Status</label>
                                        <input type="text" name="status" id="status" value="{{isset($order) ? ($order->status == 1 ? 'Delivered' : 'Running')   : ''}}" readonly class="disabled_input" placeholder="Order Status">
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
