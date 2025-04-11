@extends('layouts.main')
@section('title', 'Order History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{isset($backUrlRefferer) ? $backUrlRefferer : '#'}}" id="back_route" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                @if(isset($customer) && ($customer->avtar == null || $customer->avtar == ''))
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                <img src="{{App\Services\UploadImage::getExistsSignedUrl($customer->avtar)}}"  alt="" style="cursor:pointer;" onclick="imageEnlarge(this.src)">
                            @endif
                                <div>
                                    <h3>{{isset($customer) ? $customer->name : 'Customer'}}</h3>
                                    <p>{{isset($customer) ? $customer->customer_id : 'NA'}}</p>
                                    <p>{{isset($customer) ? $customer->contact : 'NA'}}</p>
                                </div>
                            </div>
                            <button id="openOutStandingModal" data-toggle="modal" data-target="#Outstanding" class="d-none"></button>
                            <div class="date_filter_box mobile_responsive">
                                <a class="Outstanding_btn"  onclick="getOuStanding(event,'{{$customer->slug}}','{{route('get-outstanding')}}')">
                                    Outstanding Bal. : ₹{{number_format(isset($totalOutstandingBalance) ? $totalOutstandingBalance : 0)}}
                                </a>
                                <a href="{{ route('billing-history',['id' => $customer->slug]) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>

                                <div class="dropdown billing_history">
                                    <button class=" dropdown-toggle" type="button" data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="{{route('order-history',['id' => $customer->slug])}}">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill',['id' => $customer->slug]) }}">
                                            <img src="{{ url('assets/images/creadit.svg') }}" alt="creadit">
                                            Credit Bill</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                             {{-- image enlarge --}}
                             <button id="openImageEnlarge" data-toggle="modal" data-target="#imageModal" class="d-none"></button>
                             <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
                                 <div class="modal-dialog modal-dialog-centered modal-lg popup_img">
                                     <img id="modalImage"  src="" style="max-width: 100%; max-height: 80vh;">
                                 </div>
                             </div>
     

                        <div class="table_main_section mt-5">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">#S.NO.</th>
                                                    <th scope="col">Order ID</th>
                                                    <th scope="col">Order Date</th>
                                                    <th scope="col">Delivery Date</th>
                                                    <th scope="col">Total Amount</th>
                                                    <th scope="col">Advance</th>
                                                    <th scope="col">Pending Amount</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Salesman</th>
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
                       {{-- Outstanding Balance --}}
                       <div class="modal" id="Outstanding">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header deleteModalHeader">
                                    <h4 class="modal-title">Outstanding Balance</h4>
                                    <button title="Close" type="button" class="close" data-dismiss="modal">&times;</button>
                                </div>
                                <div class="modal-body delete_modal_body">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="Outstanding_heading">
                                                <h3>Outstanding Balance</h3>
                                                <p id="t_outStand">1,00,000</p>
                                            </div>
            
                                        </div>
                                        <div class="col-md-6 col-lg-6">
                                            <div class="billing_cash_box btn_right">
                                                <div style="display: flex;align-aitems:center;">
                                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                                    <div>
                                                        <p>Current Amount</p>
                                                        <h4 id="runningDues">₹15000</h4>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
            
                                        <div class="col-md-6 col-lg-6">
                                            <div class="billing_cash_box billing_outstanding_box">
                                                <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                                <div>
                                                    <p>Credit Amount</p>
                                                    <h4 id="deliveredDues">₹85000</h4>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
    </section>
    <script>
        var table;
        let currentUrl        = window.location.href;
        let slug              = currentUrl.split("/").pop();
        let url               = `{{ url('billing/order-history') }}/${slug}`;    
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
                   "data": "order_no"
               },
               {
                   "data": "created_at"
               },
               {
                   "data": "delivery_date"
               },
               {
                   "data": "total_payment"
               },
               {
                   "data": "advance_payment"
               },
               {
                    "data" : "pending_amount"
               },
               {
                    "data" : "status"
               },
               {
                    "data" : "added_by"
               }
           ]
       });
   });
</script>
<script>
    function imageEnlarge(src)
    {
        $("#modalImage").attr("src",src);
        $("#openImageEnlarge").click();
    }
   </script>
<script src="{{asset('assets/js/outstanding.js')}}"></script>
@endsection
