@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
@endphp

@extends('user-front.layout')
@section('pageHeading')
 {{ __($keywords['Success'] ?? 'Success') }}
@endsection

@section('styles')
    <style>
        .order-success-page .checkout-success {
            position: relative;
            overflow: hidden;
            padding: 48px 32px;
            border-radius: 32px;
            background: linear-gradient(145deg, #ffffff 0%, #f5fbff 100%);
            border: 1px solid rgba(16, 33, 58, 0.08);
            box-shadow: 0 28px 80px rgba(16, 33, 58, 0.12);
        }

        .order-success-page .checkout-success::before {
            content: '';
            position: absolute;
            inset: auto -120px -120px auto;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 211, 102, 0.18), transparent 68%);
        }

        .order-success-page .icon {
            font-size: 64px;
        }

        .order-success-page h2 {
            margin: 16px 0 12px;
            color: #10213a;
            font-size: 36px;
            font-weight: 800;
        }

        .order-success-kicker {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(37, 211, 102, 0.12);
            color: #0f6a3e;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .order-success-copy {
            color: #66758f;
            font-size: 16px;
            line-height: 1.8;
        }

        .order-success-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 26px;
            text-align: left;
        }

        .order-success-card {
            padding: 18px;
            border-radius: 20px;
            background: #fff;
            border: 1px solid rgba(16, 33, 58, 0.08);
        }

        .order-success-card strong {
            display: block;
            margin-top: 8px;
            color: #10213a;
            font-size: 18px;
        }

        .order-success-note {
            margin-top: 24px;
            padding: 18px 20px;
            border-radius: 18px;
            background: rgba(16, 33, 58, 0.05);
            color: #53627c;
            line-height: 1.7;
        }

        @media (max-width: 767.98px) {
            .order-success-page .checkout-success {
                padding: 34px 22px;
            }

            .order-success-grid {
                grid-template-columns: 1fr;
            }

            .order-success-page h2 {
                font-size: 30px;
            }
        }
    </style>
@endsection
@section('content')


     <section class="page-title-area d-flex align-items-center lazy"
             data-bg="{{$userBs->breadcrumb ? Uploader::getImageUrl(Constant::WEBSITE_BREADCRUMB,$userBs->breadcrumb,$userBs) : asset('assets/restaurant/images/breadcrum.jpg')}}">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-item text-center">
                        <h2 class="title">{{ __($keywords['Success'] ?? 'Success') }}</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('user.front.index',getParam())}}"><i
                                            class="flaticon-home"></i>{{$keywords['Home'] ?? __('Home')}}</a></li>
                                <li class="breadcrumb-item active" aria-current="page">{{ __($keywords['Success'] ?? 'Success') }}</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="checkout-message order-success-page">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="checkout-success">
                        <div class="order-success-kicker">{{ __('Order confirmed') }}</div>
                        <div class="icon text-success"><i class="far fa-check-circle"></i></div>
                        <h2>{{ __($keywords['Success'] ?? 'Success') }}!</h2>
                        <p class="order-success-copy mb-0">{{ __('Pesanan Anda sudah berhasil dibuat. Ringkasan order, update status, dan invoice PDF akan tersedia melalui halaman order pelanggan serta notifikasi WhatsApp bila nomor pelanggan tersedia.') }}</p>
                        <div class="order-success-grid">
                            <div class="order-success-card">
                                {{ __($keywords['Order Number'] ?? 'Order Number') }}
                                <strong>#{{$orderNum ?? ''}}</strong>
                            </div>
                            @if (!empty($order->token_no))
                                <div class="order-success-card">
                                    {{ __($keywords['Token No'] ?? 'Token No') }}
                                    <strong>{{$order->token_no}}</strong>
                                </div>
                            @endif
                            <div class="order-success-card">
                                {{ __('Invoice') }}
                                <strong>{{ !empty($order->invoice_number) ? $order->invoice_number : __('Preparing') }}</strong>
                            </div>
                        </div>
                        <div class="order-success-note">
                            {{ __('Simpan nomor order ini. Anda bisa membuka detail order untuk memantau progres restoran, pembayaran, dan mengunduh invoice kapan saja.') }}
                        </div>
                        <a class="main-btn main-btn-2 mt-4"
                           href="{{route('user.front.index',getParam())}}">{{$keywords['Return_to_Website'] ?? __('Return to Website')}}</a>

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection
