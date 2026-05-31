@extends('front.layout')

@section('pagename')
    - {{__('Success')}}
@endsection
@section('breadcrumb-title')
    {{__('Success')}}
@endsection
@section('breadcrumb-link')
    {{__('Success')}}
@endsection

@section('content')
    <div class="container ptb-120">
        <div class="row align-items-center gx-xl-5">
            <div class="col-md-6 mx-auto">
                <div class="payment-img mb-30">
                    <img src="{{asset('assets/front/images/success.svg')}}" alt="Success Illustration"
                         >
                </div>
            </div>
            <div class="col-md-6 mx-auto" id="mt">
                <div class="payment mb-30">
                    <div class="content">
                        @auth
                            <h2 class="mb-4">{{__('offline_payment_success')}}</h2>
                            <p class="paragraph-text mb-4">
                                {{__('offline_payment_success_msg')}}
                            </p>
                            <a href="{{route('user.dashboard')}}" class="btn primary-btn">{{__('Go To Dashboard')}}</a>
                        @endauth
                        @guest
                            <h2 class="mb-4">{{__('offline_payment_success')}}</h2>
                            <p class="paragraph-text mb-4">
                                {{ __('Pendaftaran owner berhasil. Setelah pembayaran offline dicatat, owner tetap perlu verifikasi OTP WhatsApp untuk login.') }}
                            </p>
                            @if(session('owner_register_phone'))
                                <a href="{{ route('user.register.whatsapp.form', ['phone' => session('owner_register_phone')]) }}" class="btn primary-btn mb-3">{{ __('Verify WhatsApp OTP') }}</a>
                            @endif
                            <a href="{{ rtrim(request()->root(), '/') . parse_url(route('front.index'), PHP_URL_PATH) }}" class="btn primary-btn">{{__('Go To Home')}}</a>
                        @endguest

                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection


