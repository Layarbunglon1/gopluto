@extends('user-front.layout')

@section('pageHeading')
    Pembayaran Pesanan
@endsection

@section('content')
    <section class="checkout-area py-100">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="shop-title-box mb-4 text-center">
                        <h2>Pembayaran Pesanan</h2>
                        <p class="mb-0">Selesaikan pembayaran untuk pesanan {{ $order->order_number }}. Jika Anda membayar tunai di kasir, pembayaran dapat diproses dari panel POS.</p>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="table">
                        <div class="shop-title-box">
                            <h3>Ringkasan Pesanan</h3>
                        </div>
                        <table class="cart-table">
                            <thead class="cart-header">
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->orderItems as $item)
                                    <tr>
                                        <td>
                                            <strong>{{ $item->title }}</strong>
                                            @if (!empty($item->variations) && $item->variations !== 'null')
                                                @php
                                                    $variations = json_decode($item->variations, true) ?: [];
                                                @endphp
                                                @if (!empty($variations))
                                                    <div><small>Variasi: {{ collect($variations)->pluck('name')->implode(', ') }}</small></div>
                                                @endif
                                            @endif
                                        </td>
                                        <td>{{ $item->qty }}</td>
                                        <td>
                                            {{ $order->currency_symbol_position == 'left' ? $order->currency_symbol : '' }}{{ number_format((float) $item->total, 2) }}{{ $order->currency_symbol_position == 'right' ? $order->currency_symbol : '' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="table">
                        <div class="shop-title-box">
                            <h3>Pilih Pembayaran</h3>
                        </div>

                        @if (session()->has('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif

                        <div class="mb-4">
                            <p class="mb-2"><strong>Nomor Pesanan:</strong> {{ $order->order_number }}</p>
                            <p class="mb-2"><strong>Nama:</strong> {{ $order->billing_fname ?: 'Pelanggan' }}</p>
                            <p class="mb-2"><strong>Status:</strong> <span class="badge badge-danger">Belum Lunas</span></p>
                            <p class="mb-2"><strong>Total Tagihan:</strong></p>
                            <h3>
                                {{ $order->currency_symbol_position == 'left' ? $order->currency_symbol : '' }}{{ number_format((float) $order->total, 2) }}{{ $order->currency_symbol_position == 'right' ? $order->currency_symbol : '' }}
                            </h3>
                        </div>

                        <div class="d-flex flex-column">
                            @foreach ($gateways as $gateway)
                                @if ($gateway['available'])
                                    <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('user.front.order.payment.gateway', [getParam(), 'order' => $order->id, 'gateway' => $gateway['keyword']]) }}" class="main-btn mb-3 text-center">
                                        {{ $gateway['mode'] === 'sandbox' ? 'Bayar Sandbox ' : 'Bayar dengan ' }}{{ $gateway['label'] }}
                                    </a>
                                    @if ($gateway['mode'] === 'sandbox')
                                        <small class="text-muted d-block mb-3">Pembayaran ini khusus testing dan akan langsung menandai order sebagai lunas.</small>
                                    @endif
                                @else
                                    <div class="alert alert-warning mb-3">
                                        <strong>{{ $gateway['label'] }}</strong><br>
                                        {{ $gateway['message'] }}
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="alert alert-warning mb-0">
                            Pembayaran tunai atau pembayaran langsung di kasir tetap bisa diproses dari menu POS atau proses order oleh owner.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
