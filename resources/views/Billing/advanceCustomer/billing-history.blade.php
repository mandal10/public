@extends('layouts.main')
@section('title', 'Billing History')

@section('main-content')
    <style>
        .card {
            margin-top: 21px;
        }

        .qrModal {
            padding: 5px;
            height: 400px;
        }

        .qrAssetIdd {
            color: black;
            font-size: 24px;
            margin-top: 20px;
            font-weight: normal;
        }

        .QR_img {
            width: 100%;
            height: auto;
        }

        .modal-content {
            width: auto !important;

        }

        .modal-body.delete_modal_body {
            /* padding: 0px 4px !important; */
        }

        .center_modal {
            justify-content: center;
        }

        @media screen {
            #printSection {
                display: none;
            }
        }

        @media print {
            body * {
                visibility: hidden;
            }

            #printSection,
            #printSection * {
                visibility: visible;
            }

            #printSection {
                position: absolute;
                left: 0;
                top: 0;
            }
        }
    </style>
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">


                    <div class="content-area">

                        <a title="Back" href="{{ $referer }}" id="back_route" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <div class="billing_customer_img">
                                @if (isset($customer) && ($customer->avtar == null || $customer->avtar == ''))
                                    <img src="{{ asset('assets\images\user-img.png') }}" alt="user-icon" />
                                @else
                                    <img src="{{ App\Services\UploadImage::getExistsSignedUrl($customer->avtar) }}"
                                        alt="" style="cursor:pointer;" onclick="imageEnlarge(this.src)">
                                @endif
                                <div>
                                    <h3 id="c_name"></h3>
                                    <p id="c_id"></p>
                                    <p id="c_contact"></p>
                                </div>
                            </div>
                            <button id="openOutStandingModal" data-toggle="modal" data-target="#Outstanding"
                                class="d-none"></button>
                            <div class="date_filter_box mobile_responsive">
                                <a title="View Outstanding Balance" class="Outstanding_btn" id="outstanding_bal"
                                    onclick="getOuStanding(event,'{{ $customer->slug }}','{{ route('get-outstanding') }}')">
                                    Outstanding Bal. :
                                    ₹{{ number_format(isset($totalOutstandingBalance) ? $totalOutstandingBalance : 0) }}
                                </a>
                                <a title="View Bill History" href="{{ route('billing-history', ['id' => $slug]) }}"
                                    class="add_btn">
                                    <img src="{{ url('/assets/images/history-icon1.svg') }}" alt="history icon">
                                    Bill History
                                </a>
                                <div class="dropdown billing_history">
                                    <button title="More Action" class=" dropdown-toggle" type="button"
                                        data-toggle="dropdown">
                                        <img src="{{ url('assets/images/three-dots.svg') }}" alt="">
                                    </button>
                                    <div class="dropdown-menu order_history_drop">
                                        <a href="" id="order_history_url">
                                            <img src="{{ url('assets/images/history.svg') }}" alt="history">
                                            Order History</a>
                                        <a href="{{ route('credit-bill', ['id' => $slug]) }}">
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
                                <img id="modalImage" src="" style="max-width: 100%; max-height: 80vh;">
                            </div>
                        </div>



                        <div class="">
                            <div class="heading_box" style="align-items: baseline;">

                                <ul class="nav nav-tabs running_Order_tab_box mt-4" role="tablist">
                                    <li class="nav-item mr-3" style="cursor: pointer">
                                        {{-- <a class="nav-link active" data-toggle="tab" href="#CompleteTab" id="complete_tab" role="tab">
                                            Complete</a> --}}
                                        <a class="nav-link active" onclick="renderPartialView(this)" id="complete_tab"
                                            role="tab">
                                            Order Bill History</a>
                                    </li>
                                    <li class="nav-item" style="cursor: pointer">
                                        <a class="nav-link" onclick="renderPartialView(this)" id="pending_tab"
                                            role="tab">Fabric Bill History</a>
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



        {{-- <button type="button" class="btn btn-primary d-none" data-toggle="modal" id="callModal" data-target=".bd-example-modal-lg">Large modal</button>

            <div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content" id="printThis">
            
                  
                </div>
                <div class="modal-footer delete_modal_footer">
                    <button type="button" id="btnPrint" class="Confirm_btn">Print</button>
                    <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                </div>
            </div>
            </div> --}}
        <button data-toggle="modal" data-target="#orderDeleteModal" id="callModal" style="display:none;"></button>
        <div class="modal" id="orderDeleteModal">
            <div class="modal-dialog modal-dialog-centered center_modal">
                <div class="modal-content">
                    <div class="modal-header deleteModalHeader">
                        <h4 class="modal-title" id="modal_title"></h4>
                        <button title="Close" title="Close" type="button" class="close"
                            data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body delete_modal_body" style="padding-top: 0px;">
                        <div class="input_box mb-0">
                            <div id="printThis" class="text-center">


                            </div>
                        </div>
                    </div>
                    <div class="modal-footer delete_modal_footer">
                        <button type="button" id="btnPrint" class="Confirm_btn">Print</button>
                        <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                    </div>
                    </form>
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
        $(document).ready(function() {
            let element = document.getElementById("complete_tab");
            renderPartialView(element);
        })

        function renderPartialView(that) {
            toastr.options = {
                "timeOut": "1000"
            };
            $.ajax({
                url: "{{ route('render-bill-partial-view') }}",
                method: "get",
                dataType: "json",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": that.id,
                },
                success: function(response) {
                    if (response.status && response.id == "pending_tab") {
                        $('#CompleteTab').html('');
                        $('#complete_tab').removeClass('active');
                        $('#pending_tab').addClass('active');
                        $('#CompleteTab').html(response.table_view);
                    } else if (response.status && response.id == "complete_tab") {
                        $('#CompleteTab').html('');
                        $('#complete_tab').addClass('active');
                        $('#pending_tab').removeClass('active');
                        $('#CompleteTab').html(response.table_view);
                    } else {
                        toastr.error(response.error || "Something went wrong");
                    }
                },
                error: function(xhr, request, status, errorsponse) {
                    toastr.error(xhr.responseText);
                }
            });
        }
    </script>

    <script>
        function openBillModal(billNo,paymentAt) {
            switch (paymentAt)
            {
                case "1" : 
                         $("#modal_title").html('Advance Bill'); 
                         break;
                case "2" :
                         $("#modal_title").html('Delivery Bill');
                         break;
                case "3" : 
                         $("#modal_title").html('Credit Bill');
                         break;
                default : 
                         $("#modal_title").html('Bill Detail');
                         break;
            }
            toastr.options = {
                "timeOut": "1000"
            };
            $.ajax({
                url: "{{ route('render-bill-pdf-view') }}",
                method: "get",
                dataType: "json",
                data: {
                    "_token"    : "{{ csrf_token() }}",
                    'bill_no'   : billNo,
                    'paymentAt' : paymentAt
                },
                success: function(response) {
                    if (response.status) {
                        $('#printThis').html(response.table_view);
                        $("#callModal").click();
                    } else {
                        toastr.error(response.error || "Something went wrong");
                    }
                },
                error: function(xhr, request, status, errorsponse) {
                    toastr.error(xhr.responseText);
                }
            });

        }
    </script>

    {{-- for fabric selling bill modal --}}
       <script>
        function openFabricSellingBillModal(billNo,paymentAt) {
            switch (paymentAt)
            {
                case "1" : 
                         $("#modal_title").html('Advance Bill'); 
                         break;
                case "2" :
                         $("#modal_title").html('Delivery Bill');
                         break;
                case "3" : 
                         $("#modal_title").html('Credit Bill');
                         break;
                default : 
                         $("#modal_title").html('Bill Detail');
                         break;
            }
            toastr.options = {
                "timeOut": "1000"
            };
            $.ajax({
                url: "{{ route('render-fabric-bill-pdf-view') }}",
                method: "get",
                dataType: "json",
                data: {
                    "_token"    : "{{ csrf_token() }}",
                    'bill_no'   : billNo,
                    'paymentAt' : paymentAt
                },
                success: function(response) {
                    if (response.status) {
                        $('#printThis').html(response.table_view);
                        $("#callModal").click();
                    } else {
                        toastr.error(response.error || "Something went wrong");
                    }
                },
                error: function(xhr, request, status, errorsponse) {
                    toastr.error(xhr.responseText);
                }
            });

        }
    </script>

    <script>
        document.getElementById("btnPrint").onclick = function() {
            printElement(document.getElementById("printThis"));
        }

        function printElement(elem) {
            var domClone = elem.cloneNode(true);
            var $printSection = document.getElementById("printSection");
            if (!$printSection) {
                var $printSection = document.createElement("div");
                $printSection.id = "printSection";
                document.body.appendChild($printSection);
            }
            $printSection.innerHTML = "";
            $printSection.appendChild(domClone);
            window.print();
        }
    </script>
    <script src="{{ asset('assets/js/outstanding.js') }}"></script>
    <script>
        function imageEnlarge(src) {
            $("#modalImage").attr("src", src);
            $("#openImageEnlarge").click();
        }
    </script>

@endsection
