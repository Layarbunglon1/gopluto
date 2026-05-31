@extends('user-front.qrmenu.layout')

@section('page-heading')
    {{ __($keywords['Success'] ?? 'Success') }}
@endsection

@section('content')
<div class="content">

    <style>
        .qr-order-success .checkout-success {
            padding: 36px 28px;
            border-radius: 28px;
            background: linear-gradient(145deg, #ffffff 0%, #f8fcff 100%);
            border: 1px solid rgba(16, 33, 58, 0.08);
            box-shadow: 0 24px 64px rgba(16, 33, 58, 0.12);
        }

        .qr-order-success .success-badge {
            display: inline-flex;
            padding: 9px 14px;
            border-radius: 999px;
            background: rgba(37, 211, 102, 0.12);
            color: #0f6a3e;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .qr-order-success .summary-box {
            margin-top: 22px;
            padding: 18px;
            border-radius: 18px;
            background: rgba(16, 33, 58, 0.05);
            color: #52627d;
            line-height: 1.7;
        }
    </style>
 
    <section class="hidden-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6 p-4 bg-light">
                    <div class="checkout-success qr-order-success">
                        <div class="success-badge">{{ __('QR Order Confirmed') }}</div>
                        <div class="icon text-success"><i class="far fa-check-circle"></i></div>
                        <h2>{{ __($keywords['Success'] ?? 'Success') }}!</h2>
                        @if (!empty($order->token_no))
                        <p class="mb-0">{{ __($keywords['Token No'] ?? 'Token No') }}:
                            <strong class="text-danger">
                                {{$order->token_no}}
                            </strong>
                        </p>
                        @endif
                        <p class="mb-0">{{ __($keywords['Order Number'] ?? 'Order Number') }}: <strong class="text-danger">#{{$orderNum ?? ''}}</strong></p>
                            <div class="summary-box">
                                {{ __('Pesanan QR Anda sudah masuk ke restoran. Jika nomor pelanggan tersedia, ringkasan order dan invoice akan ikut terkirim melalui WhatsApp. Anda juga bisa lanjut memantau dari detail order pelanggan.') }}
                            </div>
                            <p class="mt-3">{{ __($keywords['Thank you.'] ?? 'Thank you.') }}</p>
                        <a class="main-btn main-btn-2 mt-4" href="{{route('user.front.qrmenu',getParam())}}">{{ __($keywords['Return to Menu'] ?? 'Return to Menu') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>

@endsection

