@php use App\Models\User\Product;use Carbon\Carbon;use Illuminate\Support\Facades\Auth; @endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kitchen Copy</title>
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
            font-size: 16px;
        }

        .order-summary {
            border-top: 1px dashed #000;
            padding-top: 15px;
        }

        .order-summary .info {
            display: flex;
            justify-content: space-between;
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .order-summary .info.total {
            font-size: 24px;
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
            font-size: 15px;
            margin-bottom: 5px;
        }

        .receipt-notes {
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px dashed #000;
            font-size: 15px;
        }
    </style>
</head>
<body>

@php
    $receiptItems = !empty($order) ? $order->orderItems : $cart;
    $servingMethodLabels = [
        'on_table' => 'Makan di Tempat',
        'pick_up' => 'Ambil Sendiri',
        'home_delivery' => 'Antar ke Rumah',
    ];
    $orderNumber = !empty($order) ? $order->order_number : null;
    $orderDate = !empty($order) ? optional($order->created_at)->format('d-m-Y H:i') : Carbon::now();
    $servingMethod = !empty($order) ? $order->serving_method : Session::get('pos_serving_method');
    $tableNumber = !empty($order) ? $order->table_number : null;
    $orderNotes = !empty($order) ? $order->order_notes : null;
@endphp

<div>
    <div class="receipt-title">
        <h2 class="my-0">{{$userBs->website_title}}</h2>
        <span class="my-0">(Kitchen Copy)</span>
        <p class="my-0">{{ $orderDate }}</p>
    </div>

    @if (!empty($receiptItems))
        <div class="receipt-meta">
            @if (!empty($orderNumber))
                <div class="receipt-meta-row">
                    <span>No. Order</span>
                    <strong>{{ $orderNumber }}</strong>
                </div>
            @endif
            @if (!empty($servingMethod))
                <div class="receipt-meta-row">
                    <span>Layanan</span>
                    <strong>{{ $servingMethodLabels[$servingMethod] ?? $servingMethod }}</strong>
                </div>
            @endif
            @if (!empty($tableNumber))
                <div class="receipt-meta-row">
                    <span>Meja</span>
                    <strong>{{ $tableNumber }}</strong>
                </div>
            @endif
        </div>

        <div id="cartTable">

            @foreach ($receiptItems as $key => $item)
                @php
                    $isOrderItem = $item instanceof \App\Models\User\OrderItem;
                    $itemQty = $isOrderItem ? $item->qty : $item['qty'];
                    $itemName = $isOrderItem ? $item->title : $item['name'];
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
                                        <span
                                            class="text-capitalize">{{str_replace("_"," ",$vKey)}}:</span> {{$variation["name"]}}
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
                </div>
            @endforeach

        </div>

        @if (!empty($orderNotes))
            <div class="receipt-notes">
                <strong>Catatan:</strong>
                <div>{{ $orderNotes }}</div>
            </div>
        @endif

    @endif
</div>

</body>
</html>
