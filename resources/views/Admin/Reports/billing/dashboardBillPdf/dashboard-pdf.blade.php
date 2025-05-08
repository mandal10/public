<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Billing Report Template</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
        }
        .main-table {
            width: 700px;
            margin: 0 auto;
            border: 1px solid #eeeeee;
            border-collapse: collapse;
        }
        .main-table td, .main-table th {
            padding: 15px;
        }
        .section-title {
            margin-bottom: 8px;
        }
        .section-title strong {
            border-bottom: 3px solid #d6b882;
            padding-bottom: 4px;
        }
        .payment-box {
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #cecece;
            width: 33.3%;
        }
        .cash-bg {
            background-color: #eaf0ff;
        }
        .card-bg {
            background-color: #fff3dd;
        }
        .upi-bg {
            background-color: #ecffe5;
        }
        .inner-table {
            width: 100%;
        }
        .inner-table img {
            width: 30px;
            height: 30px;
        }
        .inner-table td {
            vertical-align: middle;
            padding: 0;
        }
        .petty-cash-table {
            width: 700px;
            margin: 0 auto;
            border: 1px solid #eeeeee;
            border-collapse: collapse;
        }
        .petty-cash-table th, .petty-cash-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        .logo {
            width: 120px;
            height: 90px;
        }
        .text-left {
            text-align: left;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <table class="main-table">
        <tr>
            <td colspan="3" class="text-center">
                <img class="logo" src="{{ public_path('assets/images/logo.png') }}" alt="Website Logo"/>
            </td>
        </tr>
        <tr>
            <td colspan="1" style="padding-bottom: 20px;">
                <p class="section-title"><strong>Billing Report</strong></p>
            </td>
            <td>
                <p>From Date: <span>{{ isset($dashboardData) ? date('d-m-Y',strtotime($dashboardData['fromDate'])) : '' }}</span></p>
            </td>
            <td>
                <p>To Date: <span>{{ isset($dashboardData) ? date('d-m-Y',strtotime($dashboardData['toDate'])) : '' }}</span></p>
            </td>
        </tr>
        <tr>
            <td class="payment-box cash-bg">
                <table class="inner-table">
                    <tr>
                        <td>
                            <img src="{{ public_path('assets/images/cash-money.png') }}" alt="Cash Icon"/>
                        </td>
                        <td style="padding-left: 10px;">
                            <p style="margin: 0 0 10px 0;">Cash</p>
                            <p style="margin: 5px 0;"><span>₹</span>{{ isset($dashboardData) ? $dashboardData['cashPayment'] : 0 }}</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="payment-box card-bg">
                <table class="inner-table">
                    <tr>
                        <td>
                            <img src="{{ public_path('assets/images/card.png') }}" alt="Card Icon"/>
                        </td>
                        <td style="padding-left: 10px;">
                            <p style="margin: 0 0 10px 0;">Card</p>
                            <p style="margin: 5px 0;"><span>₹</span>{{ isset($dashboardData) ? $dashboardData['cardPayment'] : 0 }}</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="payment-box upi-bg">
                <table class="inner-table">
                    <tr>
                        <td>
                            <img src="{{ public_path('assets/images/upi.svg') }}" alt="UPI Icon"/>
                        </td>
                        <td style="padding-left: 10px;">
                            <p style="margin: 0 0 10px 0;">UPI</p>
                            <p style="margin: 5px 0;"><span>₹</span>{{ isset($dashboardData) ? $dashboardData['upiPayment'] : 0 }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="3" style="padding-bottom: 20px;">
                <p class="section-title"><strong>Payment Summary</strong></p>
            </td>
        </tr>
        <tr>
            <td class="payment-box upi-bg">
                <table class="inner-table">
                    <tr>
                        <td>
                            <img src="{{ public_path('assets/images/total-credit.png') }}" alt="Total Credit Icon"/>
                        </td>
                        <td style="padding-left: 10px;">
                            <p style="margin: 0 0 10px 0;">Total Credit</p>
                            <p style="margin: 5px 0;"><span>₹</span>{{ isset($dashboardData) ? ($dashboardData['cashPayment'] + $dashboardData['upiPayment'] + $dashboardData['cardPayment']) : 0 }}</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="payment-box cash-bg">
                <table class="inner-table">
                    <tr>
                        <td>
                            <img src="{{ public_path('assets/images/total-expense.png') }}" alt="Total Expense Icon"/>
                        </td>
                        <td style="padding-left: 10px;">
                            <p style="margin: 0 0 10px 0;">Total Expense</p>
                            <p style="margin: 5px 0;"><span>₹</span>{{ isset($dashboardData) ? $dashboardData['totalExpenses'] : 0 }}</p>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="payment-box card-bg">
                <table class="inner-table">
                    <tr>
                        <td>
                            <img src="{{ public_path('assets/images/total-closing.png') }}" alt="Total Closing Icon"/>
                        </td>
                        <td style="padding-left: 10px;">
                            <p style="margin: 0 0 10px 0;">Total Closing Balance</p>
                            <p style="margin: 5px 0;"><span>₹</span>{{ isset($dashboardData) ? $dashboardData['totalClosingBalance'] : 0 }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="3">
                <p class="section-title"><strong>Petty Cash</strong></p>
            </td>
        </tr>
    </table>

    <table class="petty-cash-table">
        <tr>
            <th>#S.NO.</th>
            <th>Amount</th>
            <th>Payment Type</th>
            <th>Remark</th>
        </tr>
        @if(isset($dashboardData['pettyCashLists']) && count($dashboardData['pettyCashLists']) > 0)
            @foreach($dashboardData['pettyCashLists'] as $pettyData)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span>₹</span>{{ $pettyData->amount }}</td>
                    <td>{{ $pettyData->payment_type }}</td>
                    <td>{{ $pettyData->remark }}</td>
                </tr>
            @endforeach
            @else
            <tr><td style="text-align: center !important" colspan="4">No Data Available</td></tr>
        @endif
    </table>
</body>
</html>