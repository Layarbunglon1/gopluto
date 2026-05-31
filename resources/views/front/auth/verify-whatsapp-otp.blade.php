@extends('front.layout')

@section('styles')
    <style>
        .wa-otp-section {
            position: relative;
            overflow: hidden;
        }

        .wa-otp-section::before,
        .wa-otp-section::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            pointer-events: none;
        }

        .wa-otp-section::before {
            width: 340px;
            height: 340px;
            top: -120px;
            left: -100px;
            background: radial-gradient(circle, rgba(37, 211, 102, 0.18), rgba(37, 211, 102, 0));
        }

        .wa-otp-section::after {
            width: 300px;
            height: 300px;
            right: -120px;
            bottom: -140px;
            background: radial-gradient(circle, rgba(11, 31, 58, 0.12), rgba(11, 31, 58, 0));
        }

        .wa-otp-shell {
            position: relative;
            z-index: 1;
        }

        .wa-otp-card {
            padding: 42px;
            border-radius: 28px;
            background: linear-gradient(145deg, #ffffff 0%, #f6fbf8 100%);
            border: 1px solid rgba(11, 31, 58, 0.08);
            box-shadow: 0 24px 80px rgba(11, 31, 58, 0.12);
        }

        .wa-otp-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(37, 211, 102, 0.12);
            color: #0f5132;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .wa-otp-badge::before {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #25d366;
            box-shadow: 0 0 0 6px rgba(37, 211, 102, 0.16);
        }

        .wa-otp-title {
            margin: 18px 0 10px;
            font-size: 38px;
            line-height: 1.1;
            color: #0b1f3a;
        }

        .wa-otp-subtitle {
            max-width: 560px;
            margin-bottom: 26px;
            color: #5d6b82;
            font-size: 17px;
            line-height: 1.7;
        }

        .wa-otp-alert {
            border: 0;
            border-radius: 16px;
            padding: 16px 18px;
            margin-bottom: 20px;
        }

        .wa-otp-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .wa-otp-field {
            margin-bottom: 18px;
        }

        .wa-otp-field--full {
            grid-column: 1 / -1;
        }

        .wa-otp-label {
            display: block;
            margin-bottom: 10px;
            color: #0b1f3a;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .wa-otp-input {
            width: 100%;
            height: 58px;
            border: 1px solid rgba(11, 31, 58, 0.12);
            border-radius: 16px;
            background: #fff;
            padding: 0 18px;
            color: #0b1f3a;
            font-size: 16px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
        }

        .wa-otp-input:focus {
            outline: none;
            border-color: #25d366;
            box-shadow: 0 0 0 4px rgba(37, 211, 102, 0.14);
            transform: translateY(-1px);
        }

        .wa-otp-hint {
            margin-top: 10px;
            color: #73829a;
            font-size: 14px;
            line-height: 1.6;
        }

        .wa-otp-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 10px;
        }

        .wa-otp-primary,
        .wa-otp-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 56px;
            padding: 0 24px;
            border-radius: 16px;
            font-size: 15px;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .wa-otp-primary {
            min-width: 220px;
            border: 0;
            background: linear-gradient(135deg, #25d366 0%, #128c7e 100%);
            color: #fff;
            box-shadow: 0 16px 32px rgba(18, 140, 126, 0.24);
        }

        .wa-otp-secondary {
            min-width: 180px;
            border: 1px solid rgba(11, 31, 58, 0.12);
            background: #fff;
            color: #0b1f3a;
        }

        .wa-otp-primary:hover,
        .wa-otp-secondary:hover {
            transform: translateY(-2px);
        }

        .wa-otp-secondary:hover {
            border-color: rgba(37, 211, 102, 0.5);
            box-shadow: 0 12px 24px rgba(11, 31, 58, 0.08);
        }

        .wa-otp-note {
            margin-top: 22px;
            padding: 18px 20px;
            border-radius: 18px;
            background: rgba(11, 31, 58, 0.04);
            color: #4e5d75;
            font-size: 14px;
            line-height: 1.7;
        }

        @media (max-width: 991.98px) {
            .wa-otp-card {
                padding: 32px 24px;
            }

            .wa-otp-title {
                font-size: 30px;
            }
        }

        @media (max-width: 767.98px) {
            .wa-otp-grid {
                grid-template-columns: 1fr;
            }

            .wa-otp-actions {
                flex-direction: column;
            }

            .wa-otp-primary,
            .wa-otp-secondary {
                width: 100%;
            }
        }
    </style>
@endsection

@section('pagename')
    - {{ __('Verifikasi OTP WhatsApp') }}
@endsection

@section('breadcrumb-title')
    {{ __('Verifikasi OTP WhatsApp') }}
@endsection

@section('breadcrumb-link')
    {{ __('Verifikasi OTP WhatsApp') }}
@endsection

@section('content')
    <div class="authentication-area ptb-120 wa-otp-section">
        <div class="container">
            <div class="row justify-content-center wa-otp-shell">
                <div class="col-lg-10 col-xl-8">
                    <div class="wa-otp-card">
                        <div class="wa-otp-badge">{{ __('Akses owner diamankan lewat WhatsApp') }}</div>
                        <h3 class="wa-otp-title">{{ __('Verifikasi OTP WhatsApp') }}</h3>
                        <p class="wa-otp-subtitle">{{ __('Masukkan kode OTP yang dikirim ke nomor WhatsApp Anda untuk menyelesaikan pendaftaran owner dan membuka akses dashboard.') }}</p>

                        @if (session()->has('err'))
                            <div class="alert alert-danger wa-otp-alert">{{ session('err') }}</div>
                        @endif
                        @if (session()->has('success'))
                            <div class="alert alert-success wa-otp-alert">{{ session('success') }}</div>
                        @endif

                        <form action="{{ route('user.register.whatsapp.verify') }}" method="POST">
                            @csrf
                            <div class="wa-otp-grid">
                                <div class="wa-otp-field">
                                    <label class="wa-otp-label" for="owner-whatsapp-number">{{ __('Nomor WhatsApp Owner') }} *</label>
                                    <input id="owner-whatsapp-number" class="wa-otp-input" type="text" name="phone" value="{{ old('phone', $phone ?? '') }}" required>
                                    <p class="wa-otp-hint">{{ __('Gunakan nomor WhatsApp yang sama seperti saat pendaftaran owner.') }}</p>
                                    @error('phone')
                                        <p class="text-danger mb-0 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="wa-otp-field">
                                    <label class="wa-otp-label" for="owner-whatsapp-otp">{{ __('WhatsApp OTP') }} *</label>
                                    <input id="owner-whatsapp-otp" class="wa-otp-input" type="text" name="otp" value="{{ old('otp') }}" required>
                                    <p class="wa-otp-hint">{{ __('Cek chat WhatsApp Anda, lalu masukkan kode OTP terbaru di sini.') }}</p>
                                    @error('otp')
                                        <p class="text-danger mb-0 mt-2">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <div class="wa-otp-actions">
                                <button type="submit" class="wa-otp-primary">{{ __('Verifikasi OTP') }}</button>
                            </div>
                            <div class="wa-otp-note">
                                {{ __('Jika kode sudah kedaluwarsa, minta OTP baru. Hanya OTP terbaru yang dikirim ke nomor WhatsApp Anda yang bisa dipakai untuk verifikasi.') }}
                            </div>
                        </form>

                        <form action="{{ route('user.register.whatsapp.resend') }}" method="POST" class="mt-3">
                            @csrf
                            <input type="hidden" name="phone" value="{{ old('phone', $phone ?? '') }}">
                            <div class="wa-otp-actions">
                                <button type="submit" class="wa-otp-secondary">{{ __('Kirim Ulang OTP') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection