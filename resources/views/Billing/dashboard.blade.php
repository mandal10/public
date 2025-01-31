@extends('layouts.main')
@section('title', 'Dashboard')

@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Dashboard</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="top_filter_box">
                                    <div class="filter_date">
                                        <div class="btnCal-wrp">
                                            <input onfocus="(type='date')" class="btnCal-click" type="text" name="date"
                                                id="date" placeholder="Form Date">
                                        </div>
                                        <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                    </div>
                                    <div class="filter_date">
                                        <div class="btnCal-wrp">
                                            <input onfocus="(type='date')" class="btnCal-click" type="text"
                                                name="date" id="date" placeholder="To Date">
                                        </div>
                                        <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                    </div>
                                    <button type="button" class="add_btn">Submit</button>
                                </div>

                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a href="{{ route('cash-listing') }}" class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Cash</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a href="#" class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Card</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <a href="#" class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/upi.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>UPI</p>
                                        <h4>₹ 15000</h4>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <h1>Payment Summary</h1>
                        <div class="row mb-3">
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/total-expense.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Expense</p>
                                        <h4>₹15000</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/total-closing.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Closing Balance</p>
                                        <h4>₹15000</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4 col-sm-6 col-12">
                                <div class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/total-credit.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Credit</p>
                                        <h4>₹15000</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="heading_box">
                            <h1>Petty Cash</h1>
                            <a data-toggle="modal" data-target="#AddPettyCash" class="add_btn">+ Add</a>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Payment Type</th>
                                                    <th scope="col">Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody">
                                                <tr>
                                                    <td>₹100</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Transportation</td>
                                                </tr>
                                                <tr>
                                                    <td>₹400</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Transportation</td>
                                                </tr>
                                                <tr>
                                                    <td>₹300</td>
                                                    <td>Piyush Singh</td>
                                                    <td>Transportation</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal" id="AddPettyCash">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header deleteModalHeader">
                            <h4 class="modal-title">Add Petty Cash</h4>
                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                        </div>
                        <div class="modal-body delete_modal_body">
                            <div class="input_box">
                                <label for="">Amount</label>
                                <input type="text" name="amount" id="amount" placeholder="Amount">
                            </div>
                            <div class="input_box mb-0">
                                <label for="">Remarks</label>
                                <textarea name="remarks" id="remarks" cols="30" placeholder="Transportation"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer delete_modal_footer" style="justify-content: end !important;">
                            <button type="button" class="Confirm_btn">Submit</button>
                            <button type="button" class="Cancel_btn" data-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
