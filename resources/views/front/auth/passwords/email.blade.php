@extends('front.layout')

@section('pagename')
    - {{__("Reset Password")}}
@endsection

@section('meta-description', !empty($seo) ? $seo->forget_password_meta_description : '')
@section('meta-keywords', !empty($seo) ? $seo->forget_password_meta_keywords : '')

@section('breadcrumb-title')
    {{__("Reset Password")}}
@endsection
@section('breadcrumb-link')
    {{__("Reset Password")}}
@endsection

@section('content')
   
    <div class="authentication-area ptb-120">
        <div class="container">
            <div class="main-form">
                <div class="title">
                    <h3>{{__("Reset Password")}}</h3>
                </div>
                @if (session('success'))
                    <div class="alert alert-success text-center" role="alert">
                        {{ session('success') }}
                    </div>
                @endif
                @if (session('warning'))
                    <div class="alert alert-warning text-center" role="alert">
                        {{ session('warning') }}
                    </div>
                @endif
                <form action="{{ route('user.forgot.password.submit') }}" method="post"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="form-group mb-30">
                        <span>{{__('Owner WhatsApp Number')}}*</span>
                        <input type="text" name="phone" class="form-control" value="{{Request::old('phone')}}" placeholder="{{ __('WhatsApp Number') }}">
                        <small class="text-muted d-block mt-2">{{ __('Reset link is sent by the server to the owner WhatsApp number. If automatic delivery fails, a manual WhatsApp button will appear below.') }}</small>
                        @error('phone')
                        <p class="text-danger mb-0 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <button class="btn primary-btn w-100">{{ __('Send Reset Link to WhatsApp') }}</button>
                </form>
                @if (session('wa_redirect_url'))
                    <a href="{{ session('wa_redirect_url') }}" class="btn btn-outline-success w-100 mt-3" target="_blank" rel="noopener noreferrer">
                        {{ __('Open WhatsApp Manually') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
