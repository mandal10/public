@extends('layouts.main')
@section('title', 'Billing History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                    
                        <a title="Back" href="{{$referer}}" id="back_route" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">

                            <div class="billing_customer_img">
                                @if(isset($fabricSellingData->customer) && ($fabricSellingData->customer->avtar == null || $fabricSellingData->customer->avtar == ''))
                                 <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                 @else
                                 <img src="{{App\Services\UploadImage::getExistsSignedUrl($fabricSellingData->customer->avtar)}}"  alt="">
                                 @endif
                                 <div>
                                     <h3>{{isset($fabricSellingData->customer) ? $fabricSellingData->customer->name : 'Customer'}}</h3>
                                     <p>{{isset($fabricSellingData->customer) ? $fabricSellingData->customer->customer_id : 'NA'}}</p>
                                     <p>{{isset($fabricSellingData->customer) ? $fabricSellingData->customer->contact : 'NA'}}</p>
                                 </div>
                             </div>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn" id="outstanding_bal">
                                    Outstanding Bal. : ₹{{number_format(isset($fabricSellingData) ? ($fabricSellingData->total_amount - $fabricSellingData->t_paid_amount) : 0)}}
                                </a>
                                <a href="{{ route('billing-history',['id' => $fabricSellingData->customer->slug]) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                   Order Bill History
                                </a>
                                <a href="{{ route('fabric-selling-bill-history',['id' => $fabricSellingData->slug]) }}" class="add_btn ml-2">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                   Fabric Bill History
                                </a>
{{-- 
                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="" id="order_history_url">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a  href="{{ route('credit-bill',['id' => $slug]) }}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a>
                                    </div>
                                </div> --}}
                            </div>
                        </div>

                        <div class="table_main_section mt-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead table_th_space">
                                                <tr>
                                                    <th scope="col">#S.No.</th>
                                                    <th scope="col">Fabric Sell. Order ID</th>
                                                    <th scope="col">Total item</th>
                                                    <th scope="col">Bill No.</th>
                                                    <th scope="col">GST</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Paid Amount</th>
                                                    <th scope="col">Payment Modes</th>
                                                    <th scope="col">Created at</th>
                                                    <th scope="col">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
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
        <script>
            var table;
            let currentUrl        = window.location.href;
            let slug              = currentUrl.split("/").pop();
            let url               = `{{ url('billing/fabric-selling-bill-history') }}/${slug}`;    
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
                       "data": "fabric_selling_order_id"
                   },
                   {
                       "data": "total_item",
                   },
                   {
                       "data": "bill_no"
                   },
                   {
                       "data": "gst_amount"
                   },
                   {
                       "data": "total_amount"
                   },
                   {
                        "data" : "paid_amount"
                   },
                   {
                       "data": "payment_type"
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
