@extends('layouts.main')
@section('title', 'Billing History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('advance-customer-details',['id' => $slug]) }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                <div>
                                    <h3>Shubham</h3>
                                    <p>Shub_001</p>
                                    <p>9696858596</p>
                                </div>
                            </div>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn">
                                    Outstanding Bal. : 1,00,000
                                </a>
                                {{-- <a href="{{ route('billing-history',['id' => $slug]) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a> --}}

                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="{{ route('order-history') }}">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill') }}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table_main_section mt-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">#S.No.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">Pay. Mode</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">GST</th>
                                                    <th scope="col">Grand Total</th>
                                                    <th scope="col">Paid Amount</th>
                                                    <th scope="col">Credit Amount</th>
                                                    <th scope="col">Total item</th>
                                                    <th scope="col">Order delivered</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                            </tbody>
                                            {{-- <tbody class="table_tbody">
                                                <tr>
                                                    <td>#0002</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                    <td>1000</td>
                                                    <td>15000</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">

                                                            <a class="view_icon_table"
                                                                href="#">
                                                                <img src="{{ url('/assets/images/printer.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                            <a class="view_icon_table"
                                                                href="#">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#0003</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                    <td>1000</td>
                                                    <td>15000</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">

                                                            <a class="view_icon_table"
                                                                href="#">
                                                                <img src="{{ url('/assets/images/printer.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                            <a class="view_icon_table"
                                                                href="#">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>#0004</td>
                                                    <td>000001234</td>
                                                    <td>Cash</td>
                                                    <td>14000</td>
                                                    <td>1000</td>
                                                    <td>15000</td>
                                                    <td>4</td>
                                                    <td>2</td>
                                                    <td>31-12-2024, 14:00:52</td>
                                                    <td>
                                                        <div class="table_view_icon">

                                                            <a class="view_icon_table"
                                                                href="#">
                                                                <img src="{{ url('/assets/images/printer.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                            <a class="view_icon_table"
                                                                href="#">
                                                                <img src="{{ url('/assets/images/view-icon.svg') }}"
                                                                    alt="view-icon">
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody> --}}
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            var table;
            let currentUrl        = window.location.href;
            let slug              = currentUrl.split("/").pop();
            let url       = `{{ url('billing/billing-history') }}/${slug}`;    
       $(document).ready(function() {
           table = new $('.data-table').DataTable({
               "processing": true,
               "serverSide": true,
               "ordering": false,
               "bLengthChange": true,
               "stateSave": true,
               "searching": false, 
               "info": true,
               "language": {
                   "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
               },
               ajax: {
                   url: url,
               },
               "columns": [{
                       "data": "id",
                       "render":function(data, type, row, meta)
                       {
                        return meta.settings._iDisplayStart + meta.row + 1;
                       }
                   },
                   {
                       "data": "order_id"
                   },
                   {
                       "data": "bill_no"
                   },
                   {
                       "data": "payment_type"
                   },
                   {
                       "data": "total_amount"
                   },
                   {
                       "data": "gst_amount"
                   },
                   {
                        "data" : "grand_total"
                   },
                   {
                        "data" : "paid_amount"
                   },
                   {
                        "data" : "credit_coupon_id"
                   },
                   {
                       "data": "total_item",
                   },
                   {
                       "data" : "order_delivered"
                   },
                   {
                       "data" : "created_at"
                   },
                   {
                       "data" : "action"
                   }
               ]
           });
       });
   </script>
    </section>

@endsection
