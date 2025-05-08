@extends('layouts.main')
@section('title', 'Billing Report')
<style>
    @media (max-width: 600px) {
        .table_main_section {
        margin-top: 0px !important;
    }
    }
</style>
@section('main-content')
    <section class="main_container_section">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="content-area">
                        <div class="heading_box">
                            <h1>Billing Report</h1>
                            <div class="date_filter_box">
                                <h3>Filter</h3>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input type="date" class="btnCal-click" name="fromDate" id="fromDate"
                                            placeholder="Form Date" value="{{ date('Y-m-d', strtotime(now())) }}">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter_date">
                                    <div class="btnCal-wrp">
                                        <input class="btnCal-click" type="date" name="toDate" id="toDate"
                                            placeholder="To Date" value="{{ date('Y-m-d', strtotime(now())) }}">
                                    </div>
                                    <img class="btnCal" src="{{ url('/assets/images/date-icon.svg') }}" alt="date icon">
                                </div>
                                <div class="filter-buttons">
                                <button title="Submit Filter" type="button" id="sendDate"
                                    class="add_btn ml-2">Submit</button>
                                    <button title="Reset Filter" type="button" class="add_btn" onclick="resetFilter(event)"
                                    style="background-color: #e11b1b !important">Reset</button>
                                <a href="{{route('generate-bill-dashboard-pdf')}}" title="Download Pdf" type="button" class="add_btn"  style="background-color: #c60607 !important">PDF</a>

                                </div>

                            </div>


                            <input type="hidden" id="current_date" value="{{ date('Y-m-d', strtotime(now())) }}">

                        </div>
                        <div class="row mb-4">
                            <div class="col-md-4 col-lg-4">
                                <a href="{{ route('billing-report-cash-listing') }}" class="billing_cash_box">
                                    <img src="{{ url('/assets/images/money.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Cash</p>
                                        <h4 id="cash_payment">₹{{ isset($cashPayment) ? number_format($cashPayment, 2) : 0 }}
                                        </h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-4 col-lg-4">
                                <a href="{{ route('billing-report-card-listing') }}"
                                    class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/card.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Card</p>
                                        <h4 id="card_payment">₹{{ isset($cardPayment) ? number_format($cardPayment) : 0 }}
                                        </h4>
                                    </div>
                                </a>
                            </div>
                            <div class="col-md-4 col-lg-4">
                                <a href="{{ route('billing-report-upi-listing') }}"
                                    class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/upi.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>UPI</p>
                                        <h4 id="upi_payment">₹{{ isset($upiPayment) ? number_format($upiPayment, 2) : 0 }}
                                        </h4>
                                    </div>
                                </a>
                            </div>
                        </div>

                        <h1>Payment Summary</h1>
                        <div class="row mb-5">
                            <div class="col-md-4 col-lg-4">
                                <div class="billing_cash_box billing_upi_box">
                                    <img src="{{ url('/assets/images/total-credit.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Credit</p>
                                        <h4 id="total_credit"></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-4">
                                <div class="billing_cash_box">
                                    <img src="{{ url('/assets/images/total-expense.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Expense</p>
                                        <h4 id="total_expenses"></h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 col-lg-4">
                                <div class="billing_cash_box billing_card_box">
                                    <img src="{{ url('/assets/images/total-closing.svg') }}" alt="Cash Icon">
                                    <div>
                                        <p>Total Closing Balance</p>
                                        <h4 id="closing_balance"></h4>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="heading_box">
                            <h1>Petty Cash</h1>
                            <a href="{{ route('credit-outstanding') }}" class="add_btn">Credit Outstanding Details View</a>
                        </div>
                        <div class="table_main_section">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table data-table">
                                            <thead class="table_thead">
                                                <tr>
                                                    <th scope="col">#S.NO.</th>
                                                    <th scope="col">Amount</th>
                                                    <th scope="col">Payment Type</th>
                                                    <th scope="col">Remark</th>
                                                </tr>
                                            </thead>
                                            <tbody class="table_tbody"></tbody>
                                        </table>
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
        $(document).ready(function() {
            var fromDate;
            var toDate;
            $('#sendDate').on('click', function(e) {
                e.preventDefault();
                fromDate = $("#fromDate").val();
                toDate = $("#toDate").val();
                table.draw();
            });
            table = new $('.data-table').DataTable({
                "processing": true,
                "serverSide": true,
                "ordering": false,
                "stateSave": true,
                "bLengthChange": true,
                "searching": true,
                "info": true,
                "language": {
                    "searchPlaceholder": "Search..",
                    "processing": '<i class="fa fa-spinner" aria-hidden="true"></i>',
                },
                ajax: {
                    url: "{{ route('billing-report') }}",
                    data: function(d) {
                        d.fromDate = fromDate;
                        d.toDate = toDate;
                    },
                },
                "columns": [{
                        "data": "id",
                        "render": function(data, type, row, meta) {
                            return meta.settings._iDisplayStart + meta.row + 1;
                        }
                    },
                    {
                        "data": "amount"
                    },
                    {
                        "data": "payment_type"
                    },
                    {
                        "data": "remark"
                    },
                ],
                drawCallback: function(settings) {
                    const cash = formattedNumber(settings.json.cashPayment);
                    $("#cash_payment").html(" ₹" + cash);

                    const card = formattedNumber(settings.json.cardPayment);
                    $("#card_payment").html(" ₹" + card);

                    const upi = formattedNumber(settings.json.upiPayment);
                    $("#upi_payment").html(" ₹" + upi);

                    const totalCredit = formattedNumber(settings.json.totalCredit);
                    $("#total_credit").html(" ₹" + totalCredit);

                    const totalExpenses = formattedNumber(settings.json.totalExpenses);
                    $("#total_expenses").html(" ₹" + totalExpenses);

                    const totalClosingBalance = formattedNumber(settings.json.totalClosingBalance);
                    $("#closing_balance").html(" ₹" + totalClosingBalance);

                    function formattedNumber(number) {
                        const formattedNumber = number.toLocaleString();
                        return formattedNumber;
                    }
                }
            });
        });
    </script>
    <script>
        function resetFilter(e) {
            const currentDate = $("#current_date").val();
            e.preventDefault();
            $("#toDate").val(currentDate);
            $("#fromDate").val(currentDate);
            $("#sendDate").click();
            return true;
        }
    </script>
@endsection
