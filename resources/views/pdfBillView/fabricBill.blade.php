<div class="row">



    <div class="bill-box" style="width: 800px; margin: auto; padding: 20px;">
        {{-- <input type="hidden" id="title" value=""> --}}
        <!-- Header Section: Left and Right Side -->
        <table class="table table-borderless">
            <tr>
                <!-- Left Side -->
                <td>
                    <img class="logo" src="{{ asset('assets/images/logo.png') }}" alt="Website Logo">
                </td>
                <td>
                    <p style="margin-bottom: 5px;"><strong>Invoice
                            No:</strong>{{ isset($paymentData) ? $paymentData->bill_no : '---' }}</p>
                    <p style="margin-bottom: 5px;"><strong>Customer
                            ID:</strong>{{ isset($paymentData->fabricSellingOrder->customer) ? $paymentData->fabricSellingOrder->customer->customer_id : '---' }}
                    </p>
                    <p style="margin-bottom: 5px;">
                        <strong>Name:</strong>{{ isset($paymentData->fabricSellingOrder->customer) ? $paymentData->fabricSellingOrder->customer->name : '---' }}
                    </p>
                    <p style="margin-bottom: 5px;">
                        <strong>Contact:</strong>{{ isset($paymentData->fabricSellingOrder->customer) ? $paymentData->fabricSellingOrder->customer->contact : '---' }}
                    </p>
                </td>
                <!-- Right Side -->
                <td class="text-right">
                    <p style="margin-bottom: 5px;">
                        <strong>Salesman:</strong>{{ isset($paymentData->fabricSellingOrder->getSalesman) ? $paymentData->fabricSellingOrder->getSalesman->name : '---' }}
                    </p>
                    <p style="margin-bottom: 5px;">
                        <strong>Date:</strong>{{ isset($paymentData) ? date('d-m-Y', strtotime($paymentData->created_at)) : '---' }}
                    </p>
                    <p style="margin-bottom: 5px;">
                        <strong>Time:</strong>{{ isset($paymentData) ? date('H:i a', strtotime($paymentData->created_at)) : '---' }}
                    </p>
                </td>
            </tr>
        </table>
        <hr />

        <!-- Main Table -->
        <div class="table-responsive">
            <table class="table table-bordered"y>
                <thead class="thead-light">
                    <tr>
                        <th colspan="2">Order No.</th>
                        <th>MF ID</th>
                        <th>Article No. </th>
                        <th colspan="2">Fabric Amt x Qty</th>
                        <th>Fabric Total</th>
                        {{-- <th>Stitching </th> --}}
                    </tr>
                </thead>
                <tbody>
                    @if (isset($paymentData->fabricSellingOrder->fbOrderDetail) && count($paymentData->fabricSellingOrder->fbOrderDetail) > 0)
                        @foreach ($paymentData->fabricSellingOrder->fbOrderDetail as $item)
                            <tr>
                                <td colspan="2">{{ $paymentData->fabricSellingOrder->order_no ?? '---' }}</td>
                                <td>{{ $item->mfid ?? '---' }}</td>
                                <td>{{$item->article_no }}</td>
                                <td colspan="2">{{ $item->fabric_amt  ?? 0 }} x
                                    {{ $item->qty ?? 0 }}</td>
                                <td>₹{{ number_format($item->fabric_amt * $item->qty) }}</td>
                                {{-- <td>₹{{ number_format($item->stitching_amount, 2) ?? 0 }}</td> --}}
                            </tr>
                        @endforeach
                    @endif
                    <tr>
                        <td colspan="6"></td>
                       
                        <td>
                            <p style="margin-bottom: 5px;">CGST - 2.5%</p>
                            <p style="margin-bottom: 5px;">SGST - 2.5%</p>
                            <p style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px;">
                                ₹{{ isset($paymentData->fabricSellingOrder->fbOrderDetail) ? number_format($paymentData->fabricSellingOrder->fbOrderDetail->sum(function ($t) {return $t->fabric_amt * $t->qty;})): '---'}}
                            </p>
                        </td>

                    </tr>
                    <tr>
                        <td>
                            <p style="margin-bottom: 0px;">Sub Total</p>
                        </td>
                        <td colspan="5">
                            <p style="margin-bottom: 0px;">Fabric Total Amount Including GST</p>
                        </td>
                        <td colspan="">
                            <p style="margin-bottom: 0px;">=
                                ₹{{ isset($paymentData->fabricSellingOrder->fbOrderDetail) ? number_format($paymentData->fabricSellingOrder->fbOrderDetail->sum(function ($t) {return $t->fabric_amt * $t->qty;})): '---'}}
                            </p>
                        </td>
                    </tr>
                    <tr>

                        <td colspan="6">
                            <p style="margin-bottom: 0px;text-align: end">Discount Amount </p>
                        </td>
                        <td colspan="">
                            <p style="margin-bottom: 0px;">=
                                ₹{{ isset($paymentData->fabricSellingOrder->discount ) ? number_format($paymentData->fabricSellingOrder->discount) : '---' }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="6">
                            <p style="margin-bottom: 0px;text-align:end;">Total Amount After Discount </p>
                        </td>
                        <td colspan="1">
                            <p
                                style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px; margin-bottom: 0px;">
                                ₹{{ isset($paymentData->fabricSellingOrder->fbOrderDetail)? number_format($paymentData->fabricSellingOrder->fbOrderDetail->sum(function ($t) {return $t->fabric_amt * $t->qty;}) - $paymentData->fabricSellingOrder->discount): '---' }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th colspan="">Cash </th>
                        <th colspan="">UPI </th>
                        <th colspan="">Credit Card </th>
                        <th colspan="">Credit Coupon </th>
                        <th colspan="">Delivery </th>
                        <th colspan="">Pending </th>
                        <th colspan="">Outstanding </th>
                    </tr>
                    <tr>
                        <td colspan="">₹{{ isset($cashAmount) ? number_format($cashAmount) : 0 }}</td>
                        <td colspan="">₹{{ isset($upiAmount) ? number_format($upiAmount) : 0 }}</td>
                        <td colspan="">₹{{ isset($cardAmount) ? number_format($cardAmount) : 0 }}</td>
                        <td colspan="">
                            ₹{{ isset($paymentData->fabricSellingOrder) && isset($paymentData->fabricSellingOrder->credit_coupon_amount ) ? number_format($paymentData->fabricSellingOrder->credit_coupon_amount ) : 0 }}
                        </td>
                        <td colspan="">
                            ₹{{ isset($totalPaidAmountOfOrderAtDelivery) ? number_format($totalPaidAmountOfOrderAtDelivery) : 0 }}
                        </td>
                        <td colspan="">
                            ₹{{ isset($paymentData->fabricSellingOrder) && isset($totalPaidAmountOfOrder)? number_format($paymentData->fabricSellingOrder->total_amount  - $totalPaidAmountOfOrder) : 0 }}
                        </td>
                        <td colspan="">₹{{ isset($outstandingAmount) ? number_format($outstandingAmount) : 0 }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
