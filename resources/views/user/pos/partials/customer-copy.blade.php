<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Customer Copy</title>
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=VT323&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'VT323', monospace;
        }

        .receipt-title {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .my-0 {
            margin-bottom: 0px;
            margin-top: 0px;
        }

        .mb-0 {
            margin-bottom: 0px;
        }

        .mt-0 {
            margin-top: 0px;
        }

        p, h1, h2, h3, h4, h5, h6 {
            margin: 0;
        }

        .cart-item .item {
            display: flex;
        }

        .cart-item .item .qty {
            margin-right: 29px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .order-summary {
            border-top: 1px dashed #000;
            padding-top: 15px;
        }

        .order-summary .info {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .order-summary .info.total {
            font-size: 18px;
        }

        .item-name {
            max-width: 190px;
        }

        .serving-method {
            position: absolute;
            border: 2px dashed #000000;
            font-size: 20px;
            font-weight: 500;
            padding: 2px 5px;
            transform: rotate(-54deg);
            top: 46px;
            left: 2px;
        }

        .receipt-meta {
            margin-bottom: 18px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #000;
        }

        .receipt-meta-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .receipt-notes {
            margin-top: 12px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 14px;
        }
    </style>
</head>
<body>

@php
    $receiptItems = [];
    $servingMethodLabels = [
        'on_table' => 'Makan di Tempat',
        'pick_up' => 'Ambil Sendiri',
        'home_delivery' => 'Antar ke Rumah',
    ];
    $paymentStatusLabels = [
        'Pending' => 'Belum Lunas',
        'Completed' => 'Lunas',
    ];
    $subtotalAmount = posCartSubTotal();
    $taxAmount = posTax();
    $shippingAmount = posShipping();
    $totalAmount = $subtotalAmount + $taxAmount + $shippingAmount;
    $cashReceived = null;
    $cashChange = null;
    $discountAmount = 0;
    $paymentMethod = null;
    $paymentStatus = null;
    $orderNumber = null;
    $orderDate = null;
    $orderNotes = null;
    $servingMethod = Session::get('pos_serving_method');
    $cashierName = optional(getRootUser())->username;
    $invoiceFooter = optional(\App\Models\User\BasicExtra::where('user_id', getRootUser()->id)->first())->pos_invoice_footer;

    if (!empty($order)) {
        $receiptItems = $order->orderItems;
        $taxAmount = (float) ($order->tax ?? 0);
        $shippingAmount = (float) ($order->shipping_charge ?? 0);
        $totalAmount = (float) ($order->total ?? 0);
        $discountAmount = (float) ($order->coupon ?? 0);
        $subtotalAmount = $totalAmount - $taxAmount - $shippingAmount + $discountAmount;
        $cashReceived = $order->cash_received;
        $cashChange = $order->cash_change;
        $paymentMethod = $order->method;
        $paymentStatus = $order->payment_status;
        $orderNumber = $order->order_number;
        $orderDate = optional($order->created_at)->format('d-m-Y H:i');
        $orderNotes = $order->order_notes;
        $servingMethod = $order->serving_method;
    } elseif (!empty($cart)) {
        $receiptItems = $cart;
    }
@endphp

<div>
    <div class="receipt-title">
        @if (Session::has('pos_serving_method') && !empty(Session::get('pos_serving_method')))
            <div class="serving-method">{{Session::get('pos_serving_method')}}</div>
        @endif
        <h2 class="my-0">{{$userBs->website_title}}</h2>
        <span class="my-0">(Customer Copy)</span>
        @php
            $addresses = explode(PHP_EOL, $userBs->contact_address);
        @endphp

        <p class="my-0" style="max-width: 200px; margin: 0 auto;">{{$addresses[0]}}</p>
        <p class="my-0">{{ $orderDate ?? \Carbon\Carbon::now() }}</p>
        <p class="my-0">{{request()->getHttpHost()}}</p>
    </div>

    @if (!empty($receiptItems))
        <div class="receipt-meta">
            @if (!empty($orderNumber))
                <div class="receipt-meta-row">
                    <span>No. Transaksi</span>
                    <strong>{{ $orderNumber }}</strong>
                </div>
            @endif
            <div class="receipt-meta-row">
                <span>Kasir</span>
                <strong>{{ $cashierName }}</strong>
            </div>
            @if (!empty($paymentMethod))
                <div class="receipt-meta-row">
                    <span>Pembayaran</span>
                    <strong>{{ $paymentMethod }}</strong>
                </div>
            @endif
            @if (!empty($paymentStatus))
                <div class="receipt-meta-row">
                    <span>Status</span>
                    <strong>{{ $paymentStatusLabels[$paymentStatus] ?? $paymentStatus }}</strong>
                </div>
            @endif
            @if (!empty($servingMethod))
                <div class="receipt-meta-row">
                    <span>Layanan</span>
                    <strong>{{ $servingMethodLabels[$servingMethod] ?? $servingMethod }}</strong>
                </div>
            @endif
        </div>

        <div id="cartTable">

            @foreach ($receiptItems as $key => $item)
                @php
                    $isOrderItem = $item instanceof \App\Models\User\OrderItem;
                    $itemQty = $isOrderItem ? $item->qty : $item['qty'];
                    $itemName = $isOrderItem ? $item->title : $item['name'];
                    $itemTotal = $isOrderItem ? $item->total : $item['total'];
                    $variations = $isOrderItem ? json_decode($item->variations, true) : $item['variations'];
                    $addons = $isOrderItem ? json_decode($item->addons, true) : $item['addons'];
                @endphp
                <div class="cart-item">
                    <div class="item">
                        <div class="qty">
                            {{$itemQty}} X
                        </div>
                        <div class="item-name">
                            <p class="text-white">{{convertUtf8($itemName)}}</p>
                            @if (!empty($variations))
                                <p>{{__("Variation")}}: <br>
                                    @foreach ($variations as $vKey => $variation)
                                        <span class="text-capitalize">{{str_replace("_"," ",$vKey)}}:</span> {{$variation["name"]}}
                                        @if (!$loop->last)
                                            ,
                                        @endif
                                    @endforeach
                                </p>
                            @endif
                            @if (!empty($addons))
                                <p>
                                    {{__("Addons")}}:
                                    @foreach ($addons as $addon)
                                        {{$addon["name"]}}
                                        @if (!$loop->last)
                                            ,
                                        @endif
                                    @endforeach
                                </p>
                            @endif
                        </div>
                    </div>
                    <div class="item-total">
                        {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                        {{$itemTotal}}
                        {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                    </div>
                </div>
            @endforeach

        </div>

        <div class="order-summary">
            <div class="info">
                <div>Subtotal:</div>
                <div>
                    {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                    {{$subtotalAmount}}
                    {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                </div>
            </div>
            <div class="info">
                <div>Tax:</div>
                <div>
                    +
                    {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                    {{$taxAmount}}
                    {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                </div>
            </div>
            <div class="info">
                <div>Delivery Charge:</div>
                <div>
                    +
                    {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                    {{$shippingAmount}}
                    {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                </div>
            </div>
            @if ($discountAmount > 0)
                <div class="info">
                    <div>Diskon:</div>
                    <div>
                        -
                        {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                        {{$discountAmount}}
                        {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                    </div>
                </div>
            @endif
            @if (!is_null($cashReceived))
                <div class="info">
                    <div>Bayar Tunai:</div>
                    <div>
                        {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                        {{$cashReceived}}
                        {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                    </div>
                </div>
            @endif
            @if (!is_null($cashChange))
                <div class="info">
                    <div>Kembalian:</div>
                    <div>
                        {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                        {{$cashChange}}
                        {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                    </div>
                </div>
            @endif
            <div class="info total">
                <div>Total:</div>
                <div>
                    {{$userBe->base_currency_text_position == 'left' ? $userBe->base_currency_text : ''}}
                    {{$totalAmount}}
                    {{$userBe->base_currency_text_position == 'right' ? $userBe->base_currency_text : ''}}
                </div>
            </div>

            @if (!empty($orderNotes))
                <div class="receipt-notes">
                    <strong>Catatan Kasir:</strong>
                    <div>{{ $orderNotes }}</div>
                </div>
            @endif

            @if (!empty($invoiceFooter))
                <div class="receipt-notes">
                    <strong>Catatan Invoice:</strong>
                    <div>{{ $invoiceFooter }}</div>
                </div>
            @endif
        </div>

    @endif
</div>

</body>
</html>
