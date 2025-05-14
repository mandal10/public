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
                            ID:</strong>{{ isset($paymentData->getOrder->customer) ? $paymentData->getOrder->customer->customer_id : '---' }}
                    </p>
                    <p style="margin-bottom: 5px;">
                        <strong>Name:</strong>{{ isset($paymentData->getOrder->customer) ? $paymentData->getOrder->customer->name : '---' }}
                    </p>
                    <p style="margin-bottom: 5px;">
                        <strong>Contact:</strong>{{ isset($paymentData->getOrder->customer) ? $paymentData->getOrder->customer->contact : '---' }}
                    </p>
                </td>
                <!-- Right Side -->
                <td class="text-right">
                    <p style="margin-bottom: 5px;">
                        <strong>Salesman:</strong>{{ isset($paymentData->getOrder->salesman) ? $paymentData->getOrder->salesman->name : '---' }}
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
                        <th>Item ID</th>
                        <th colspan="2">Fabric Amt x Qty</th>
                        <th >Fabric Total</th>
                        <th>Embroidery </th>
                        <th>Stitching </th>
                    </tr>
                </thead>
                {{-- <div style="width: 35px;height:25px;border:2px solid grey;margin-left:11px;"></div> --}}
                <tbody>
                    @if (isset($paymentData->getOrder->orderDetail) && count($paymentData->getOrder->orderDetail) > 0)
                        @foreach ($paymentData->getOrder->orderDetail as $item)
                            <tr>
                                <td colspan="2">{{ $paymentData->getOrder->order_no ?? '---' }}</td>
                                <td style="display: flex;">{{ $item->item_no ?? '---' }}</td>
                                <td colspan="2">{{ $item->fabric_amount ?? 0 }} x
                                    {{ $item->qty ?? 0 }}</td>
                                <td >₹{{ number_format($item->fabric_amount * $item->qty) }}</td>
                                <td>₹{{ number_format($item->embroidery_amount) }}</td>
                                <td>₹{{ number_format($item->stitching_amount, 2) ?? 0 }}</td>
                            </tr>
                        @endforeach
                    @endif
                    <tr>
                        <td colspan="5"></td>
                        <td>
                            <p style="margin-bottom: 5px;">CGST - 2.5%</p>
                            <p style="margin-bottom: 5px;">SGST - 2.5%</p>
                            <p style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px;">
                                ₹{{ isset($paymentData->getOrder->orderDetail)? number_format($paymentData->getOrder->orderDetail->sum(function ($t) {return $t->fabric_amount * $t->qty;})): '---' }}
                            </p>
                        </td>
                        <td>
                            <p style="margin-bottom: 5px;">CGST - 2.5%</p>
                            <p style="margin-bottom: 5px;">SGST - 2.5%</p>
                            <p style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px;">
                                ₹{{ isset($paymentData->getOrder->orderDetail) ? number_format($paymentData->getOrder->orderDetail->sum('embroidery_amount')) : '---' }}
                            </p>
                        </td>
                        <td>
                            <p style="margin-bottom: 5px;">CGST - 2.5%</p>
                            <p style="margin-bottom: 5px;">SGST - 2.5%</p>
                            <p style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px;">
                                ₹{{ isset($paymentData->getOrder->orderDetail) ? number_format($paymentData->getOrder->orderDetail->sum('stitching_amount')) : '---' }}
                            </p>
                        </td>

                    </tr>
                    <tr>
                        <td colspan="2">
                            <p style="margin-bottom: 0px;">Sub Total</p>
                        </td>
                        <td colspan="5">
                            <p style="margin-bottom: 0px;">Fabric + Stitching + Embroidery including GST</p>
                        </td>
                        <td colspan="">
                            <p style="margin-bottom: 0px;">=
                                ₹{{ isset($paymentData->getOrder->orderDetail)? number_format($paymentData->getOrder->orderDetail->sum(function ($t) {return $t->fabric_amount * $t->qty;}) +$paymentData->getOrder->orderDetail->sum('stitching_amount') +$paymentData->getOrder->orderDetail->sum('embroidery_amount')): '---' }}
                            </p>
                        </td>
                    </tr>
                    <tr>

                        <td colspan="7">
                            <p style="margin-bottom: 0px;text-align: end">Discount Amount </p>
                        </td>
                        <td colspan="">
                            <p style="margin-bottom: 0px;">=
                                ₹{{ isset($paymentData->getOrder->discount_amount) ? number_format($paymentData->getOrder->discount_amount) : '---' }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="7">
                            <p style="margin-bottom: 0px;text-align:end;">Total Amount After Discount </p>
                        </td>
                        <td colspan="1">
                            <p
                                style="border-top: 1px solid #000;border-bottom: 1px solid #000;padding: 4px 0px; margin-bottom: 0px;">
                                ₹{{ isset($paymentData->getOrder->orderDetail)? number_format($paymentData->getOrder->orderDetail->sum(function ($t) {return $t->fabric_amount * $t->qty;}) +$paymentData->getOrder->orderDetail->sum('stitching_amount') +$paymentData->getOrder->orderDetail->sum('embroidery_amount') -$paymentData->getOrder->discount_amount): '---' }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <th colspan="">Cash </th>
                        <th colspan="">UPI </th>
                        <th colspan="">Credit Card </th>
                        <th colspan="">Credit Coupon </th>
                        <th colspan="">Advance </th>
                        <th colspan="">Delivery </th>
                        <th colspan="">Pending </th>
                        <th colspan="">Outstanding </th>
                    </tr>
                    <tr>
                        <td colspan="">₹{{ isset($cashAmount) ? number_format($cashAmount) : 0 }}</td>
                        <td colspan="">₹{{ isset($upiAmount) ? number_format($upiAmount) : 0 }}</td>
                        <td colspan="">₹{{ isset($cardAmount) ? number_format($cardAmount) : 0 }}</td>
                        <td colspan="">
                            ₹{{ isset($paymentData->getOrder) && isset($paymentData->getOrder->credit_coupon_amount) ? number_format($paymentData->getOrder->credit_coupon_amount) : 0 }}
                        </td>
                        <td colspan="">
                            ₹{{ isset($paymentData->getOrder) ? number_format($paymentData->getOrder->advance_payment) : 0 }}
                        </td>
                        <td>
                            ₹{{ isset($paymentData) ? number_format($paymentData->paid_amount) : 0 }}
                        </td>
                        <td colspan="">
                            ₹{{ isset($paymentData->getOrder) && isset($paymentData) ? number_format(($paymentData->getOrder->total_payment - ($paymentData->getOrder->advance_payment + $paymentData->paid_amount))) : 0 }}
                        </td>
                        <td colspan="">₹{{ isset($outstandingAmount) ? number_format($outstandingAmount) : 0 }}
                        </td>

                    </tr>
                    {{-- <tr>
                                  <th colspan="2">Advance Amount</th>
                                    <th colspan="2">Pending Amount</th>
                                       <th colspan="4">Outstanding + pending Amount</th>
                            </tr> --}}
                    {{-- <tr>
                                 <td colspan="2">₹{{isset($cashAmount) ? number_format($cashAmount) : '---'}}</td>
                                <td colspan="2"> ₹{{isset($paymentData->getOrder) ? number_format(($paymentData->getOrder->total_payment - $paymentData->getOrder->advance_payment)) : '---'}}</td>
                                <td colspan="4">₹{{isset($outstandingAmount) ? number_format($outstandingAmount) : '---'}}</td>
                            </tr> --}}
                </tbody>
            </table>
        </div>
