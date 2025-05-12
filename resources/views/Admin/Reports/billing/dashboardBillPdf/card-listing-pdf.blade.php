<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Billing Report Pdf</title>
    <style>
        body {
          font-family: DejaVu Sans, sans-serif;
            font-size: 14px;
            margin-right:30px;
            /* padding: 0; */
        }
        .main-container {
            width: 700px;
            margin: 0 auto;
        }
        .main-table {
            width: 100%;
            border: 1px solid #eeeeee;
            border-collapse: collapse;
            margin-bottom: 0;
        }
        .main-table td {
            padding: 15px;
        }
        .logo {
            width: 120px;
            height: 90px;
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
            width: 25% !important;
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
        .data-table {
            width: 100%;
            border: 1px solid #eeeeee;
            border-collapse: collapse;
            font-size: 12px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        .data-table th {
            border-bottom: 0;
            border-right: 0;
        }
        .data-table td {
            border-right: 0;
        }
        .data-table tr:last-child td {
            border-bottom: 1px solid #000;
        }
        .subsection-title {
            margin-bottom: 8px;
            font-size: 16px;
        }
        .subsection-title strong {
            border-bottom: 3px solid #d6b882;
            padding-bottom: 4px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <table class="main-table">
            <tr>
                <td colspan="4" class="text-center">
                  <img class="logo" src="{{ public_path('assets/images/logo.png') }}" alt="Website Logo"/>
                </td>
            </tr>
            <tr>
               <td colspan="4" style="padding-bottom: 20px;">
                  <p class="section-title"><strong>Card Listing</strong></p>
              </td>
            </tr>
            <tr>
       
              <td colspan="2" >
                  <p>From Date: <span>{{ isset($fromDate) ? date('d-m-Y',strtotime($fromDate)) : '' }}</span></p>
              </td>
              <td colspan="2" >
                  <p>To Date: <span>{{ isset($toDate) ? date('d-m-Y',strtotime($toDate)) : '' }}</span></p>
              </td>
          </tr>
            <tr>
                <td class="payment-box cash-bg">
                    <table class="inner-table">
                        <tr>
                            {{-- <td>
                                <img src="{{public_path('assets/images/cash-money.png')}}" alt="Cash Icon"/>
                            </td> --}}
                            <td style="padding-left: 10px;">
                                <p style="margin: 0 0 10px 0;">Total Cash</p>
                                <p style="margin: 5px 0;"> <span>₹</span>{{isset($cardListingOtherData) ? number_format($cardListingOtherData['totalCardAmountIs'],2) : 0}}</p>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="payment-box card-bg">
                    <table class="inner-table">
                        <tr>
                            {{-- <td>
                                <img src="{{public_path('assets/images/cash-money.png')}}" alt="Cash Icon"/>
                            </td> --}}
                            <td style="padding-left: 10px;">
                                <p style="margin: 0 0 10px 0;">Advance</p>
                                <p style="margin: 5px 0;"> <span>₹</span>{{isset($cardListingOtherData) ? number_format($cardListingOtherData['totalAdvanceCard'],2) : 0}}</p>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="payment-box upi-bg">
                    <table class="inner-table">
                        <tr>
                            {{-- <td>
                                <img src="{{public_path('assets/images/card.png')}}" alt="Cash Icon">
                            </td> --}}
                            <td style="padding-left: 10px;">
                                <p style="margin: 0 0 10px 0;">Delivery</p>
                                <p style="margin: 5px 0;"> <span>₹</span>{{isset($cardListingOtherData) ? number_format($cardListingOtherData['totalDeliveryCard'],2) : 0}}</p>
                            </td>
                        </tr>
                    </table>
                </td>
                <td class="payment-box cash-bg">
                    <table class="inner-table">
                        <tr>
                            {{-- <td>
                                <img src="{{public_path('assets/images/outstanding.svg')}}" alt="Cash Icon">
                            </td> --}}
                            <td style="padding-left: 10px;">
                                <p style="margin: 0 0 10px 0;">Credit</p>
                                <p style="margin: 5px 0;"> <span>₹</span>{{isset($cardListingOtherData) ? number_format($cardListingOtherData['totalCreditCard'],2) : 0}}</p>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Advance Section -->
        <table class="main-table">
            <tr>
                <td colspan="4">
                    <p class="subsection-title"><strong>Advance :</strong> <span>₹</span> <span>{{isset($cardListingOtherData) ? number_format($cardListingOtherData['totalAdvanceCard'],2) : 0}}</span></p>
                </td>
            </tr>
        </table>
        <table class="data-table">
            <tr>
                <th>#S.NO.</th>
                <th>Cust. Name</th>
                <th>Cust. ID</th>
                <th>Order ID</th>
                <th>Order ID(Fabric Selling)</th>
                <th>Bill No.</th>
                <th>Payment Type</th>
                <th>Advance Amount</th>
            </tr>
      
              @if(isset($cardListingAdvaceData) && count($cardListingAdvaceData) > 0)
              @foreach($cardListingAdvaceData as $data)
              <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{isset($data->customer) ? $data->customer->name : '---'}}</td>
                <td>{{isset($data->customer) ? $data->customer->customer_id : '---'}}</td>
                <td>{{isset($data->getOrder) ? $data->getOrder->order_no : '---'}}</td>
                <td>{{isset($data->fabric_selling_order_id) && isset($data->fabricSellingOrder) ? $data->fabricSellingOrder->order_no :  '---'}}</td>
                <td>{{$data->bill_no}}</td>
                <td>
                  @if($data->amount_with_payment_type)
                  @php
                         $amountWithType = json_decode($data->amount_with_payment_type,true);
                         $cashAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['card'] : 0;
                  @endphp
                  {{" ₹".$cashAmount}}
                  @endif
                </td>
                <td><span>₹</span>{{$data->paid_amount ?? '---'}}</td>
              </tr>
                @endforeach
                @else
                <tr><td style="text-align: center !important" colspan="8">No Data Available</td></tr>
                @endif
   
        </table>

        <!-- Delivery Section -->
        <table class="main-table">
            <tr>
                <td colspan="4">
                    <p class="subsection-title"><strong>Delivery :</strong> <span>₹</span> <span>{{isset($cardListingOtherData) ? number_format($cardListingOtherData['totalDeliveryCard'],2) : 0}}</span></p>
                </td>
            </tr>
        </table>
        <table class="data-table">
            <tr>
                <th>#S.NO.</th>
                <th>Cust. Name</th>
                <th>Cust. ID</th>
                <th>Order ID</th>
                <th>Order ID(Fabric Selling)</th>
                <th>Bill No.</th>
                <th>Payment Type</th>
                <th>Advance Amount</th>
            </tr>
            @if(isset($cardListingDeliveryData) && count($cardListingDeliveryData) > 0)
              @foreach($cardListingDeliveryData as $data)
              <tr>
                <td>{{$loop->iteration}}</td>
                <td>{{isset($data->customer) ? $data->customer->name : '---'}}</td>
                <td>{{isset($data->customer) ? $data->customer->customer_id : '---'}}</td>
                <td>{{isset($data->getOrder) ? $data->getOrder->order_no : '---'}}</td>
                <td>{{isset($data->fabric_selling_order_id) && isset($data->fabricSellingOrder) ? $data->fabricSellingOrder->order_no :  '---'}}</td>
                <td>{{$data->bill_no}}</td>
                <td>
                  @if($data->amount_with_payment_type)
                  @php
                         $amountWithType = json_decode($data->amount_with_payment_type,true);
                         $cashAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['card'] : 0;
                  @endphp
                  {{" ₹".$cashAmount}}
                  @endif
                </td>
                <td><span>₹</span>{{$data->paid_amount ?? '---'}}</td>
              </tr>
                @endforeach
                @else
                <tr><td style="text-align: center !important" colspan="8">No Data Available</td></tr>
                @endif
        </table>

        <!-- Credit Section -->
        <table class="main-table">
            <tr>
                <td colspan="4">
                    <p class="subsection-title"><strong>Credit :</strong> <span>₹</span> <span>{{isset($cardListingOtherData) ? number_format($cardListingOtherData['totalCreditCard'],2) : 0}}</span></p>
                </td>
            </tr>
        </table>
        <table class="data-table">
            <tr>
                <th>#S.NO.</th>
                <th>Cust. Name</th>
                <th>Cust. ID</th>
                <th>Order ID</th>
                <th>Order ID(Fabric Selling)</th>
                <th>Bill No.</th>
                <th>Payment Type</th>
                <th>Advance Amount</th>
            </tr>
            @if(isset($cardListingAtCreditData) && count($cardListingAtCreditData) > 0)
            @foreach($cardListingAtCreditData as $data)
            <tr>
              <td>{{$loop->iteration}}</td>
              <td>{{isset($data->customer) ? $data->customer->name : '---'}}</td>
              <td>{{isset($data->customer) ? $data->customer->customer_id : '---'}}</td>
              <td>{{isset($data->getOrder) ? $data->getOrder->order_no : '---'}}</td>
              <td>{{isset($data->fabric_selling_order_id) && isset($data->fabricSellingOrder) ? $data->fabricSellingOrder->order_no :  '---'}}</td>
              <td>{{$data->bill_no}}</td>
              <td>
                @if($data->amount_with_payment_type)
                @php
                       $amountWithType = json_decode($data->amount_with_payment_type,true);
                       $cashAmount = isset($amountWithType) && sizeof($amountWithType) > 0 ?  $amountWithType['card'] : 0;
                @endphp
                {{" ₹".$cashAmount}}
                @endif
              </td>
              <td><span>₹</span>{{$data->paid_amount ?? '---'}}</td>
            </tr>
              @endforeach
              @else
              <tr><td style="text-align: center !important" colspan="8">No Data Available</td></tr>
              @endif
         
        </table>
    </div>
</body>
</html>