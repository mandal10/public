@extends('layouts.main')
@section('title', 'Billing History')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                  

                    <div class="content-area">
                    
                        <a href="{{$referer}}" id="back_route" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                @if(isset($customer) && ($customer->avtar == null || $customer->avtar == ''))
                                <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                <img src="{{App\Services\UploadImage::getExistsSignedUrl($customer->avtar)}}"  alt="">
                            @endif
                                <div>
                                    <h3 id="c_name"></h3>
                                    <p id="c_id"></p>
                                    <p id="c_contact"></p>
                                </div>
                            </div>
                            <div class="date_filter_box mobile_responsive"> 
                                <a class="Outstanding_btn" id="outstanding_bal">
                                    Outstanding Bal. : ₹{{number_format(isset($totalOutstandingBalance) ? $totalOutstandingBalance : 0)}}
                                </a>
                                <a href="{{ route('billing-history',['id' => $slug]) }}" class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>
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
                                </div>
                            </div>
                        </div>

                        <div class="">
                            <div class="heading_box" style="align-items: baseline;">
                            
                                <ul class="nav nav-tabs running_Order_tab_box mt-4" role="tablist">
                                    <li class="nav-item mr-3">
                                        {{-- <a class="nav-link active" data-toggle="tab" href="#CompleteTab" id="complete_tab" role="tab">
                                            Complete</a> --}}
                                            <a class="nav-link active" onclick="renderPartialView(this)" id="complete_tab" role="tab">
                                                Order Bill History</a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link"  onclick="renderPartialView(this)" id="pending_tab"  role="tab">Fabric Bill History</a>
                                    </li>
                                </ul>
            
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane active table_main_section" id="CompleteTab" role="tabpanel">
                                </div>
                            </div>
                        </div>

                     
                    </div>
                </div>

            </div>
           
        </div>
  
    </section>

    <script>
        $(document).ready(function(){
           let element =  document.getElementById("complete_tab");
           renderPartialView(element);
        })
        function renderPartialView(that)
           {
                    toastr.options = {
                                        "timeOut": "1000" 
                                    };
                        $.ajax({
                            url: "{{ route('render-bill-partial-view') }}",
                            method: "get",
                            dataType: "json",
                            data: {
                                "_token":  "{{ csrf_token() }}",
                                "id"    : that.id,
                            },
                            success: function(response) {
                                if(response.status && response.id == "pending_tab")
                                {
                                    $('#CompleteTab').html('');
                                    $('#complete_tab').removeClass('active');
                                    $('#pending_tab').addClass('active');
                                    $('#CompleteTab').html(response.table_view);
                                }else if(response.status && response.id == "complete_tab")
                                {
                                    $('#CompleteTab').html('');
                                    $('#complete_tab').addClass('active');
                                    $('#pending_tab').removeClass('active');
                                    $('#CompleteTab').html(response.table_view);
                                }
                                else{
                                    toastr.error(response.error || "Something went wrong");
                                }
                            },
                            error: function(xhr, request, status, errorsponse) {
                                toastr.error(xhr.responseText);
                            }
                        });
            }
    </script>

@endsection
