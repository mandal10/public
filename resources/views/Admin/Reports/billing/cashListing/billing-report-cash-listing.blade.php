@extends('layouts.main')
@section('title', 'Cash Listing')
@section('main-content')
<style>
    .dataTables_info {
    display: none;
}

</style>
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <a href="{{ route('billing-report') }}" class="back_arrow">
                            <img src="{{ url('/assets/images/back-arrow1.png') }}" alt="back image">
                        </a>
                        <div class="heading_box">
                            <h1>Cash Listing</h1>
                            <div>
                                <a href="{{route('generate-cash-listing-pdf')}}" title="Download Pdf" type="button" class="add_btn"  style="background-color: #c60607 !important">PDF</a>
                            </div>
                        </div>
                     
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Cash</p>
                                        <h4>₹{{isset($totalCashAmountIs) ? number_format($totalCashAmountIs,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Advance</p>
                                        <h4>₹{{isset($totalAdvanceCash) ? number_format($totalAdvanceCash,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Delivery </p>
                                        <h4>₹{{isset($totalDeliveryCash) ? number_format($totalDeliveryCash,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box billing_outstanding_box">
                                    <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Credit</p>
                                        <h4>₹{{isset($totalCreditCash) ? number_format($totalCreditCash,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h1>Advance : ₹{{isset($totalAdvanceCash) ? number_format($totalAdvanceCash,2) : 000}}</h1>
                        <div class="table_main_section" id="advance_cash">
                          
                        </div>

                        <h1>Delivery : ₹{{isset($totalDeliveryCash) ? number_format($totalDeliveryCash,2) : 000}}</h1>
                        <div class="table_main_section" id="delivery_cash">
                        
                        </div>

                        <h1>Credit : ₹{{isset($totalCreditCash) ? number_format($totalCreditCash,2) : 000}}</h1>
                        <div class="table_main_section" id="credit_cash">
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- <script>
        function printElement() {
          window.print();
      }
    </script> --}}
    <script>
        $(document).ready(function(){
        renderPartialView();
    })
    function renderPartialView()
       {
                toastr.options = {
                                    "timeOut": "1000" 
                                };
                    $.ajax({
                        url: "{{ route('admin-render-cash-listing-partial-views') }}",
                        method: "get",
                        dataType: "json",
                        data: {
                            "_token":  "{{ csrf_token() }}",
                        },
                        success: function(response) {
                            if(response.status)
                            {
                                $('#advance_cash').html(response.advance_table_view);
                                $('#credit_cash').html(response.credit_table_view);
                                $('#delivery_cash').html(response.delivery_table_view);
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
