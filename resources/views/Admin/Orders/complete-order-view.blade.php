@extends('layouts.main')
@section('title', 'Complete Order View Detail')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('order') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <h1>Order ID - {{isset($order) ? $order->order_no : ''}} - View</h1>
                        
                        <form action="">
                            <div class="row">
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order ID</label>
                                        <input type="text" value="{{isset($order) ? $order->order_no : ''}}" name="order" id="order" placeholder="Order ID" readonly class="disabled_input">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer ID</label>
                                        <input type="text" value="{{isset($order) ? $order->customer_id : ''}}" readonly class="disabled_input" name="customer" id="customer" placeholder="Customer ID">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Customer Name</label>
                                        <input type="text" value="{{isset($order->getCustomer) ? $order->getCustomer->name : ''}}" readonly class="disabled_input" name="customerName" id="customerName" placeholder="Customer Name">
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
                                        <input type="text" name="amount" id="amount" value="{{isset($order) ? $order->total_payment : '---'}}" readonly class="disabled_input"
                                            placeholder="Total Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Paid Amount</label>
                                        <input type="text" name="paidAmount" id="paidAmount" value="{{isset($order) ? $order->t_paid_amount : '---'}}" readonly class="disabled_input"
                                            placeholder="Paid Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Due Amount</label>
                                        <input type="text" name="dueAmount" id="dueAmount" value="{{isset($order) ? $order->total_payment - $order->t_paid_amount : ''}}" readonly class="disabled_input"
                                            placeholder="Due Amount">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Date</label>
                                        <input type="date" name="date" id="date" value="{{isset($order) ? date('Y-m-d',strtotime($order->created_at)): ''}}" readonly class="disabled_input"
                                            placeholder="15/10/2024">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Delivery Date</label>
                                        <input type="date" name="deliveryDate" id="deliveryDate" value="{{isset($order) ? date('Y-m-d',strtotime($order->delivery_date)) : ''}}" readonly class="disabled_input"
                                            placeholder="Delivery Date">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Total No. of Garments</label>
                                        <input type="text" name="garments" id="garments" value="{{isset($order) ? $order->total_item  : ''}}" readonly class="disabled_input"
                                            placeholder="Total No. Garments">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Salesman Name</label>
                                        <input type="text" name="name" id="name" placeholder="Salesman Name" value="{{isset($order->salesman) ? $order->salesman->name   : ''}}" readonly class="disabled_input">
                                    </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-sm-6">
                                    <div class="input_box">
                                        <label for="">Order Status</label>
                                        <input type="text" name="status" id="status" placeholder="Order Status" value="{{isset($order) ? ($order->status == 1 ? 'Delivered' : 'Running')   : ''}}" readonly class="disabled_input">
                                    </div>
                                </div>
                               
                            </div>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
