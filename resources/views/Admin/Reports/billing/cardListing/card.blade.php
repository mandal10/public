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
                            <h1>Card Listing</h1>
                            <div>
                                <a href="{{route('generate-card-listing-pdf')}}" title="Download Pdf" type="button" class="add_btn"  style="background-color: #c60607 !important">PDF</a>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Card Payment</p>
                                        <h4>₹{{isset($totalCardAmountIs) ? number_format($totalCardAmountIs,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Advance</p>
                                        <h4>₹{{isset($totalAdvanceCard) ? number_format($totalAdvanceCard,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Delivery </p>
                                        <h4>₹{{isset($totalDeliveryCard) ? number_format($totalDeliveryCard,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12 col-xl-3">
                                <div class="billing_cash_box billing_outstanding_box">
                                    <img src="{{ url('/assets/images/outstanding.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Credit</p>
                                        <h4>₹{{isset($totalCreditCard) ? number_format($totalCreditCard,2) : 000}}</h4>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <h1>Advance : ₹{{isset($totalAdvanceCard) ? number_format($totalAdvanceCard,2) : 000}}</h1>
                        <div class="table_main_section" id="advance_card">
                          
                        </div>

                        <h1>Delivery : ₹{{isset($totalDeliveryCard) ? number_format($totalDeliveryCard,2) : 000}}</h1>
                        <div class="table_main_section" id="delivery_card">
                        
                        </div>

                        <h1>Credit : ₹{{isset($totalCreditCard) ? number_format($totalCreditCard,2) : 000}}</h1>
                        <div class="table_main_section" id="credit_card">
                        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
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
                        url: "{{ route('admin-render-card-listing-partial-views') }}",
                        method: "get",
                        dataType: "json",
                        data: {
                            "_token":  "{{ csrf_token() }}",
                        },
                        success: function(response) {
                            if(response.status)
                            {
                                $('#advance_card').html(response.advance_table_view);
                                $('#credit_card').html(response.credit_table_view);
                                $('#delivery_card').html(response.delivery_table_view);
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
