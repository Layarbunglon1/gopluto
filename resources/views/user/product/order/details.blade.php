@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
@endphp

@extends('user.layout')

@section('styles')
    <style>
        .main-panel,
        .main-panel .content,
        .main-panel .page-inner {
            overflow: visible;
        }

        .order-detail-shell {
            display: grid;
            gap: 18px;
        }

        .order-detail-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .order-detail-actions .btn {
            min-height: 44px;
            border-radius: 14px;
            font-weight: 700;
        }

        .order-detail-card {
            border: 1px solid rgba(168, 85, 247, 0.14);
            border-radius: 20px;
            box-shadow: 0 18px 38px rgba(109, 40, 217, 0.08);
            overflow: hidden;
        }

        .order-detail-overview {
            position: relative;
            overflow: hidden;
            border: 0;
            border-radius: 24px;
            padding: 24px;
            color: #fff;
            background: linear-gradient(135deg, var(--user-accent-deep) 0%, var(--user-accent-start) 46%, var(--user-accent-mid) 76%, var(--user-accent-end) 100%);
            box-shadow: 0 20px 46px rgba(109, 40, 217, 0.2);
        }

        .order-detail-overview::after {
            content: "";
            position: absolute;
            right: -54px;
            bottom: -70px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
        }

        .order-detail-overview > * {
            position: relative;
            z-index: 1;
        }

        .order-detail-overview-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .order-detail-overview-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 14px;
            margin-top: 16px;
        }

        .order-detail-overview-head h5 {
            margin: 0;
            font-size: clamp(1.4rem, 3vw, 2rem);
            font-weight: 800;
        }

        .order-detail-overview-head p {
            margin: 8px 0 0;
            color: rgba(255, 255, 255, 0.82);
        }

        .order-detail-overview-total {
            text-align: right;
        }

        .order-detail-overview-total span {
            display: block;
            color: rgba(255, 255, 255, 0.74);
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .order-detail-overview-total strong {
            display: block;
            margin-top: 6px;
            font-size: 1.6rem;
            font-weight: 800;
        }

        .order-detail-overview-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .order-detail-overview-item {
            border-radius: 18px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(8px);
        }

        .order-detail-overview-item span {
            display: block;
            margin-bottom: 6px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.78rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .order-detail-overview-item strong {
            display: block;
            font-size: 1rem;
            font-weight: 700;
        }

        .order-detail-card .card-header {
            padding: 18px 20px;
            background: linear-gradient(180deg, #ffffff 0%, #faf3ff 100%);
            border-bottom: 1px solid rgba(168, 85, 247, 0.12);
        }

        .order-detail-card .card-body {
            padding: 20px;
        }

        .order-detail-section-title {
            font-size: 1.05rem;
            font-weight: 800;
            color: #0f172a;
        }

        .payment-information .row {
            margin-bottom: 12px !important;
            padding: 10px 0;
            border-bottom: 1px dashed rgba(168, 85, 247, 0.14);
        }

        .payment-information .row:last-child {
            margin-bottom: 0 !important;
            border-bottom: 0;
            padding-bottom: 0;
        }

        .product-list {
            border-radius: 16px;
        }

        .product-list table {
            margin-bottom: 0;
        }

        .product-list .table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .product-list th {
            background: linear-gradient(180deg, #fbf5ff 0%, #f8edff 100%);
            color: var(--user-accent-deep);
            font-weight: 800;
        }

        .product-list td,
        .product-list th {
            vertical-align: top;
        }

        .product-list tbody tr:nth-child(even) {
            background: #fdf9ff;
        }

        .order-product-cell {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            min-width: 250px;
        }

        .order-product-media {
            width: 78px;
            height: 78px;
            flex: 0 0 78px;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid rgba(168, 85, 247, 0.12);
            background: #fff;
        }

        .order-product-media img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .order-product-title {
            margin: 0;
            color: #0f172a;
            font-size: 1rem;
            font-weight: 800;
        }

        .order-product-meta {
            margin-top: 8px;
            color: #475569;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .order-product-meta strong {
            color: #0f172a;
        }

        .order-price-stack {
            display: grid;
            gap: 8px;
            min-width: 150px;
        }

        .order-price-stack div {
            color: #334155;
            font-size: 0.92rem;
        }

        .order-price-stack strong {
            color: #0f172a;
        }

        .order-line-total {
            font-size: 1rem;
            font-weight: 800;
            color: var(--user-orange-deep);
            white-space: nowrap;
        }

        @media only screen and (max-width: 1500px) {
            .card-title {
                font-size: 15px;
            }
        }

        @media (max-width: 991.98px) {
            .order-detail-actions {
                flex-direction: column;
            }

            .order-detail-overview {
                border-radius: 20px;
                padding: 18px;
            }

            .order-detail-overview-head {
                flex-direction: column;
                align-items: flex-start;
            }

            .order-detail-overview-total {
                text-align: left;
            }

            .order-detail-overview-grid {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-top: 14px;
            }

            .order-detail-actions .btn {
                width: 100%;
            }

            .order-detail-card .card-header,
            .order-detail-card .card-body {
                padding: 16px;
            }

            .page-header .breadcrumbs {
                display: none;
            }

            .payment-information .row {
                padding: 8px 0;
            }

            .order-product-cell {
                min-width: 0;
            }

            .order-product-media {
                width: 64px;
                height: 64px;
                flex-basis: 64px;
            }

            .order-price-stack {
                min-width: 0;
            }
        }

        @media (max-width: 767.98px) {
            .product-list thead {
                display: none;
            }

            .product-list table,
            .product-list tbody,
            .product-list tr,
            .product-list td {
                display: block;
                width: 100%;
            }

            .product-list tbody {
                display: grid;
                gap: 14px;
            }

            .product-list tbody tr {
                border: 1px solid #e5e7eb;
                border-radius: 18px;
                padding: 14px;
                background: #fff;
                box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
            }

            .product-list td {
                border: 0;
                padding: 6px 0;
            }

            .product-list td[data-label]::before {
                content: attr(data-label);
                display: block;
                margin-bottom: 4px;
                color: #64748b;
                font-size: 0.76rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .product-list td[data-label='#'] {
                padding-top: 0;
            }

            .product-list td[data-label='#']::before {
                margin-bottom: 2px;
            }
        }

        @media only screen and (max-width: 1500px) {
            .card-title {
                font-size: 15px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="order-detail-shell">
    <div class="page-header">
        <h4 class="page-title">{{__('Order Details')}}</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="{{route('user.dashboard')}}">
                    <i class="flaticon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="{{url()->previous()}}">{{__('Order Management')}}</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="{{url()->previous()}}">{{__('Orders')}}</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">{{__('Details')}}</a>
            </li>
        </ul>
    </div>

    <div class="order-detail-actions">
        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
        @if (!empty($order->billing_number))
            <form action="{{ route('user.product.order.whatsapp.resend') }}" method="POST" class="d-inline-block">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <input type="hidden" name="notification_type" value="order">
                <button type="submit" class="btn btn-outline-success">
                    <i class="fab fa-whatsapp mr-2"></i>Kirim ulang ringkasan WA
                </button>
            </form>
            <form action="{{ route('user.product.order.whatsapp.resend') }}" method="POST" class="d-inline-block">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <input type="hidden" name="notification_type" value="status">
                <button type="submit" class="btn btn-outline-info">
                    <i class="fas fa-shipping-fast mr-2"></i>Kirim ulang status WA
                </button>
            </form>
            <form action="{{ route('user.product.order.whatsapp.resend') }}" method="POST" class="d-inline-block">
                @csrf
                <input type="hidden" name="order_id" value="{{ $order->id }}">
                <input type="hidden" name="notification_type" value="payment">
                <button type="submit" class="btn btn-outline-warning">
                    <i class="fas fa-money-check-alt mr-2"></i>Kirim ulang pembayaran WA
                </button>
            </form>
        @endif
        @if ($order->type === 'pos' && strtolower((string) $order->payment_status) === 'completed')
            <button type="button" class="btn btn-success" id="orderDetailPrintReceiptBtn">
                <i class="fas fa-print mr-2"></i>Cetak struk
            </button>
        @endif
    </div>

    <section class="order-detail-overview">
        <span class="order-detail-overview-kicker"><i class="fas fa-receipt"></i> Ringkasan order</span>
        <div class="order-detail-overview-head">
            <div>
                <h5>{{ $order->order_number }}</h5>
                <p>{{ ucfirst(str_replace('_', ' ', $order->type)) }} · {{ ucfirst(str_replace('_', ' ', $order->serving_method)) }}</p>
            </div>
            <div class="order-detail-overview-total">
                <span>Total pembayaran</span>
                <strong>{{ $order->currency_symbol_position == 'left' ? $order->currency_symbol : '' }}{{ $order->total }}{{ $order->currency_symbol_position == 'right' ? $order->currency_symbol : '' }}</strong>
            </div>
        </div>
        <div class="order-detail-overview-grid">
            <div class="order-detail-overview-item">
                <span>Status bayar</span>
                <strong>{{ convertUtf8($order->payment_status) }}</strong>
            </div>
            <div class="order-detail-overview-item">
                <span>Status order</span>
                <strong>{{ convertUtf8(str_replace('_', ' ', $order->order_status)) }}</strong>
            </div>
            <div class="order-detail-overview-item">
                <span>Pelanggan</span>
                <strong>{{ $order->billing_fname ?: 'Pelanggan umum' }}</strong>
            </div>
        </div>
    </section>

    <div class="row">
        <div class="col-md-4">
            <div class="card order-detail-card">
                <div class="card-header">
                    <div class="card-title d-flex justify-content-between">
                        <span>{{__('Order')}}  [ {{ $order->order_number}} ]</span>
                        @if (!empty($order->token_no))
                            <span>Token No. {{$order->token_no}}</span>
                        @endif
                    </div>

                </div>
                <div class="card-body pt-5 pb-5">
                    <div class="payment-information">

                        @if (!empty($order->type))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Ordered From')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    @if(strtolower($order->type) =='website')
                                        Website Menu
                                    @elseif(strtolower($order->type) =='qr')
                                        QR Menu
                                    @elseif(strtolower($order->type) =='pos')
                                        POS
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if (!empty($order->serving_method))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Serving Method')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    @if(strtolower($order->serving_method) == 'on_table')
                                        {{__('On Table')}}
                                    @elseif(strtolower($order->serving_method) == 'home_delivery')
                                        {{__('Home Delivery')}}
                                    @elseif(strtolower($order->serving_method) == 'pick_up')
                                        {{__('Pick up')}}
                                    @endif
                                </div>
                            </div>
                        @endif


                        @if ($order->postal_code_status == 0)

                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Shipping Method')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    @if (!empty($order->shipping_method))
                                        {{$order->shipping_method}}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        @elseif ($order->postal_code_status == 1)

                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Postal Code')}} (Delivery Area) :</strong>
                                </div>
                                <div class="col-lg-6">
                                    @if (!empty($order->postal_code))
                                        {{$order->postal_code}}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        @endif
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Cart Total')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{$order->currency_symbol_position == 'left' ? $order->currency_symbol : ''}} {{$order->coupon - $order->tax - $order->shipping_charge + $order->total}} {{$order->currency_symbol_position == 'right' ? $order->currency_symbol : ''}}
                                </div>
                            </div>
                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Discount')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                {{$order->currency_symbol_position == 'left' ? $order->currency_symbol : ''}} {{$order->coupon}} {{$order->currency_symbol_position == 'right' ? $order->currency_symbol : ''}}
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Tax')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                {{$order->currency_symbol_position == 'left' ? $order->currency_symbol : ''}} {{$order->tax}} {{$order->currency_symbol_position == 'right' ? $order->currency_symbol : ''}}

                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Shipping Charge')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                @if (!empty($order->shipping_charge))
                                    {{$order->currency_symbol_position == 'left' ? $order->currency_symbol : ''}} {{$order->shipping_charge}} {{$order->currency_symbol_position == 'right' ? $order->currency_symbol : ''}}
                                @else
                                    {{$order->currency_symbol_position == 'left' ? $order->currency_symbol : ''}}
                                    0 {{$order->currency_symbol_position == 'right' ? $order->currency_symbol : ''}}
                                @endif

                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Total')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                {{$order->currency_symbol_position == 'left' ? $order->currency_symbol : ''}} {{$order->total}} {{$order->currency_symbol_position == 'right' ? $order->currency_symbol : ''}}
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Payment Gateway')}} :</strong>
                            </div>
                            <div class="col-lg-6 text-capitalize">
                                {{convertUtf8($order->method)}}
                            </div>
                        </div>

                        @if (!empty($order->receipt))
                            <div class="row mb-3">
                                <div class="col-lg-6">
                                    <strong>Bukti pembayaran :</strong>
                                </div>
                                <div class="col-lg-6 text-capitalize">
                                    <a href="#" data-toggle="modal" data-target="#receiptModal">Lihat bukti bayar</a>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-12">
                                    <div class="card border shadow-sm">
                                        <div class="card-body">
                                            <h5 class="mb-3">Preview bukti bayar pelanggan</h5>
                                            <a href="#" data-toggle="modal" data-target="#receiptModal">
                                                <img src="{{Uploader::getImageUrl(Constant::WEBSITE_PRODUCT_RECEIPT,$order->receipt,$userBs)}}" alt="Receipt" style="max-width: 260px; width: 100%; border-radius: 12px; border: 1px solid #e5e7eb;">
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Payment Status')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                @if($order->payment_status =='Pending' || $order->payment_status == 'pending')
                                    <span class="badge badge-danger">{{convertUtf8($order->payment_status)}}  </span>
                                @else
                                    <span class="badge badge-success">{{convertUtf8($order->payment_status)}}  </span>
                                @endif
                            </div>
                        </div>

                        @if (strtolower((string) $order->payment_status) != 'completed' && !empty($directPaymentGateways) && in_array($order->type, ['website', 'qr']))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>Pembayaran Pelanggan :</strong>
                                </div>
                                <div class="col-lg-6">
                                    <a class="btn btn-outline-primary btn-sm" target="_blank" href="{{ \Illuminate\Support\Facades\URL::signedRoute('user.front.order.payment', [$paymentLinkParam, 'order' => $order->id]) }}">Buka link bayar gateway</a>
                                </div>
                            </div>
                        @endif

                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Order Status')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                @php
                                    if($order->order_status == 'pending') {
                                        $badge = 'default';
                                    } elseif($order->order_status == 'received') {
                                        $badge = 'secondary';
                                    } elseif($order->order_status == 'preparing') {
                                        $badge = 'warning';
                                    } elseif($order->order_status == 'ready_to_pick_up') {
                                        $badge = 'primary';
                                    } elseif($order->order_status == 'picked_up') {
                                        $badge = 'info';
                                    } elseif($order->order_status == 'delivered') {
                                        $badge = 'success';
                                    } elseif($order->order_status == 'cancelled') {
                                        $badge = 'danger';
                                    } elseif($order->order_status == 'ready_to_serve') {
                                        $badge = 'white';
                                    } elseif($order->order_status == 'served') {
                                        $badge = 'light';
                                    }
                                @endphp

                                <span
                                    class="badge badge-{{$badge}} text-capitalize">{{convertUtf8(str_replace("_", " ", $order->order_status))}}</span>
                            </div>
                        </div>

                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Complete')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                @if(strtolower($order->completed) =='yes')
                                    <span class="badge badge-success">{{__('Yes')}}  </span>
                                @else
                                    <span class="badge badge-danger">{{__('No')}}  </span>
                                @endif
                            </div>
                        </div>

                        @if ($order->serving_method == 'home_delivery')
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Preferred Delivery Date')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{$order->delivery_date ? $order->delivery_date : '-'}}
                                </div>
                            </div>


                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Preferred Delivery Time Frame')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{$order->delivery_time_start}} - {{$order->delivery_time_end}}
                                </div>
                            </div>
                        @endif


                        <div class="row mb-2">
                            <div class="col-lg-6">
                                <strong>{{__('Time')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                {{
                                Carbon\Carbon::parse($order->created_at)->timezone($userBe->timezone)}}
                            </div>
                        </div>
                        <div class="row mb-0">
                            <div class="col-lg-6">
                                <strong>{{__('Order Notes')}} :</strong>
                            </div>
                            <div class="col-lg-6">
                                @if (!empty($order->order_notes))
                                    <button class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalNotes">
                                        Show
                                    </button>
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div class="modal fade" id="modalNotes" tabindex="-1" role="dialog"
                             aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLongTitle">Order Notes</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        {{$order->order_notes}}
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        @if ($order->serving_method == 'home_delivery' && $order->type != 'pos')
            <div class="col-md-4">
                <div class="card order-detail-card">
                    <div class="card-header">
                        <div class="card-title d-inline-block">Shipping Details</div>

                    </div>
                    <div class="card-body pt-5 pb-5">
                        <div class="payment-information">
                            @if (!empty($order->shipping_fname))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Name')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{convertUtf8($order->shipping_fname)}}
                                    </div>
                                </div>
                            @endif
                            @if (!empty($order->shipping_email))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Email')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{convertUtf8($order->shipping_email)}}
                                    </div>
                                </div>
                            @endif
                            @if (!empty($order->shipping_number))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Phone')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{$order->shipping_country_code}}{{$order->shipping_number}}
                                    </div>
                                </div>
                            @endif
                            @if (!empty($order->shipping_city))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('City')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{convertUtf8($order->shipping_city)}}
                                    </div>
                                </div>
                            @endif
                            @if (!empty($order->shipping_address))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Address')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{convertUtf8($order->shipping_address)}}
                                    </div>
                                </div>
                            @endif
                            @if (!empty($order->shipping_country))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Country')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{convertUtf8($order->shipping_country)}}
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>

            </div>

        @endif

        <div class="col-md-4">
            <div class="card order-detail-card">
                <div class="card-header">
                    <div class="card-title d-inline-block">
                        @if ($order->serving_method == 'home_delivery')
                            Billing Details
                        @else
                            Information
                        @endif
                    </div>
                </div>
                <div class="card-body pt-5 pb-5">
                    <div class="payment-information">
                        @if (!empty($order->billing_fname))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Name')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{convertUtf8($order->billing_fname)}}
                                </div>
                            </div>
                        @endif
                        @if (!empty($order->billing_email))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Email')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{convertUtf8($order->billing_email)}}
                                </div>
                            </div>
                        @endif
                        @if (!empty($order->billing_number))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Phone')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{$order->billing_country_code}}{{$order->billing_number}}
                                </div>
                            </div>
                        @endif
                        @if (!empty($order->billing_city))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('City')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{convertUtf8($order->billing_city)}}
                                </div>
                            </div>
                        @endif
                        @if (!empty($order->billing_address))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Address')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{convertUtf8($order->billing_address)}}
                                </div>
                            </div>
                        @endif
                        @if (!empty($order->billing_country))
                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Country')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    {{convertUtf8($order->billing_country)}}
                                </div>
                            </div>
                        @endif

                        @if ($order->serving_method == 'on_table')
                            @if (!empty($order->table_number))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Table Number')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{convertUtf8($order->table_number)}}
                                    </div>
                                </div>
                            @endif

                            <div class="row mb-2">
                                <div class="col-lg-6">
                                    <strong>{{__('Waiter Name')}} :</strong>
                                </div>
                                <div class="col-lg-6">
                                    @if (!empty($order->waiter_name))
                                        {{convertUtf8($order->waiter_name)}}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if ($order->serving_method == 'pick_up')
                            @if (!empty($order->pick_up_date))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Pick up Date')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{date("jS F, Y", strtotime($order->pick_up_date))}}
                                    </div>
                                </div>
                            @endif
                            @if (!empty($order->pick_up_time))
                                <div class="row mb-2">
                                    <div class="col-lg-6">
                                        <strong>{{__('Pick up Time')}} :</strong>
                                    </div>
                                    <div class="col-lg-6">
                                        {{convertUtf8($order->pick_up_time)}}
                                    </div>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-12">
            <div class="card order-detail-card">
                <div class="card-header">
                    <h4 class="card-title">{{__('Ordered Products')}}</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive product-list">
                        <table class="table table-bordered">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>{{__('Product')}}</th>
                                <th>{{__('Price')}}</th>
                                <th>{{__('Quantity')}}</th>
                                <th>{{__('Total')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($order->orderItems as $key => $item)
                                @php
                                    $variations = json_decode($item->variations, true);
                                    $addons = json_decode($item->addons, true);
                                @endphp
                                <tr>
                                    <td data-label="#">{{$key+1}}</td>
                                    <td data-label="{{ __('Product') }}">
                                        <div class="order-product-cell">
                                            <div class="order-product-media">
                                                <img
                                                    src="{{Uploader::getImageUrl(Constant::WEBSITE_PRODUCT_FEATURED_IMAGE,$item->product->feature_image,$userBs)}}"
                                                    alt="product">
                                            </div>
                                            <div>
                                                <p class="order-product-title">{{$item->productInfromation->title}}</p>
                                                <div class="order-product-meta">
                                                    @if (!empty($variations))
                                                        <div>
                                                            <strong>{{__('Variation')}}:</strong>
                                                            @foreach ($variations as $vKey => $variation)
                                                                <span class="text-capitalize">{{ str_replace('_', ' ', $vKey) }}:</span> {{ $variation['name'] }}@if (!$loop->last), @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                    @if (!empty($addons))
                                                        <div>
                                                            <strong>Addons:</strong>
                                                            @foreach ($addons as $addon)
                                                                {{ $addon['name'] }}@if (!$loop->last), @endif
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="{{ __('Price') }}">
                                        <div class="order-price-stack">
                                            <div>
                                                <strong>{{__('Product')}}:</strong>
                                                {{$order->currency_code_position == 'left' ? $order->currency_code : ''}}
                                                <span>{{(float)$item->product_price}}</span>
                                                {{$order->currency_code_position == 'right' ? $order->currency_code : ''}}
                                            </div>
                                        @if (is_array($variations))
                                                <div>
                                                    <strong>{{__('Variation')}}:</strong>
                                                    {{$order->currency_code_position == 'left' ? $order->currency_code : ''}}
                                                    <span>{{(float)$item->variations_price}}</span>
                                                    {{$order->currency_code_position == 'right' ? $order->currency_code : ''}}
                                                </div>
                                        @endif
                                        @if (is_array($addons))
                                                <div>
                                                    <strong>{{__('Addons')}}:</strong>
                                                    {{$order->currency_code_position == 'left' ? $order->currency_code : ''}}
                                                    <span>{{(float)$item->addons_price}}</span>
                                                    {{$order->currency_code_position == 'right' ? $order->currency_code : ''}}
                                                </div>
                                        @endif
                                        </div>
                                    </td>
                                    <td data-label="{{ __('Quantity') }}">{{$item->qty}}</td>
                                    <td data-label="{{ __('Total') }}">
                                        <span class="order-line-total">{{$order->currency_code_position == 'left' ? $order->currency_code : ''}} {{$item->total}} {{$order->currency_code_position == 'right' ? $order->currency_code : ''}}</span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="receiptModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
         aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Bukti Pembayaran Pelanggan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="{{Uploader::getImageUrl(Constant::WEBSITE_PRODUCT_RECEIPT,$order->receipt,$userBs)}}" alt="Receipt" style="width: 100%; border-radius: 12px;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @if ($order->type === 'pos')
        <iframe id="customerReceipt" src="{{ route('user.customer.copy') }}" style="display:none;"></iframe>
        <iframe id="kitchenReceipt" src="{{ route('user.kitchen.copy') }}" style="display:none;"></iframe>
    @endif

    </div>
@endsection

@section('scripts')
    @if ($order->type === 'pos' && strtolower((string) $order->payment_status) === 'completed')
        <script>
            (function () {
                function printPosReceipts() {
                    var customerFrame = document.getElementById('customerReceipt');
                    var kitchenFrame = document.getElementById('kitchenReceipt');

                    if (customerFrame && customerFrame.contentWindow) {
                        customerFrame.focus();
                        customerFrame.contentWindow.print();
                    }

                    if (kitchenFrame && kitchenFrame.contentWindow) {
                        kitchenFrame.focus();
                        kitchenFrame.contentWindow.print();
                    }
                }

                var printButton = document.getElementById('orderDetailPrintReceiptBtn');
                if (printButton) {
                    printButton.addEventListener('click', function () {
                        printPosReceipts();
                    });
                }
            })();
        </script>
    @endif
@endsection
