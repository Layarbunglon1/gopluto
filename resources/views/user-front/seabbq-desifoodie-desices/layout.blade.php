<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $userCurrentLang->rtl == 1 ? 'rtl' : '' }}">

<head>
    @php
        use App\Constants\Constant;
        use App\Http\Helpers\Uploader;
        use App\Models\User\Table;
        use App\Models\User\Ulink;
        use Illuminate\Support\Facades\Auth;
    @endphp
    <meta charset="UTF-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="@yield('meta-description')">
    <meta name="keywords" content="@yield('meta-keywords')">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('pageHeading') {{ $userBs->website_title !== null ? '|' . ' ' : '' }} {{ $userBs->website_title }}</title>

    <link rel="shortcut icon"
        href="{{ $userBs->favicon ? Uploader::getImageUrl(Constant::WEBSITE_FAVICON, $userBs->favicon, $userBs) : '' }}"
        type="image/png">

    @yield('style')
    <link rel="stylesheet" href="{{ asset('assets/front/css/whatsapp.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/mobile-optimization.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/restaurant/seabbq-desifoodie-desices/css/plugin_css/all.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/toastr.min.css') }}">
    @php
        $primaryColor = $userBs->base_color;
        // if, primary color value does not contain '#', then add '#' before color value
        if (isset($primaryColor) && checkColorCode($primaryColor) == 0) {
            $primaryColor = '#' . $primaryColor;
        }
    @endphp

    <style>
        :root {
            --bs-primary: {{ $primaryColor }};
            --bs-primary-rgb: {{ hexToRgba($primaryColor) }};
            --ufx-text-strong: #2f3441;
            --ufx-text-soft: #6f7787;
            --ufx-card-bg: rgba(255, 255, 255, 0.94);
            --ufx-card-border: rgba(28, 38, 65, 0.08);
            --ufx-shadow: 0 20px 46px rgba(28, 38, 65, 0.08);
        }

        @if (empty($showLanguageSwitcher) || $showLanguageSwitcher === false)
        .language,
        .languageChange,
        #langForm {
            display: none !important;
        }
        @endif

        body[class*="theme-"] {
            color: var(--ufx-text-strong);
        }

        body[class*="theme-"] .header-top .container,
        body[class*="theme-"] .navbar .container {
            position: relative;
            z-index: 2;
        }

        body[class*="theme-"] .header-top .nice-select,
        body[class*="theme-"] .header-top .dropdown-toggle,
        body[class*="theme-"] .offcanvas .nice-select,
        body[class*="theme-"] .offcanvas .dropdown-toggle,
        body[class*="theme-"] .footer-subscribe-widget input,
        body[class*="theme-"] .footer-subscribe-widget .subscribe-btn,
        body[class*="theme-"] #callWaiterModal .form-control,
        body[class*="theme-"] #songRequestModal .form-control,
        body[class*="theme-"] .modal-content,
        body[class*="theme-"] .cookie,
        body[class*="theme-"] .btn-icon,
        body[class*="theme-"] .progress-wrap {
            border-radius: 18px;
        }

        body[class*="theme-"] .header-top .nice-select,
        body[class*="theme-"] .offcanvas .nice-select,
        body[class*="theme-"] #callWaiterModal .form-control,
        body[class*="theme-"] #songRequestModal .form-control,
        body[class*="theme-"] .footer-subscribe-widget input {
            min-height: 48px;
            border: 1px solid rgba(28, 38, 65, 0.12) !important;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(247, 249, 253, 0.98) 100%) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
            color: var(--ufx-text-strong) !important;
        }

        body[class*="theme-"] .header-top .nice-select:focus,
        body[class*="theme-"] .offcanvas .nice-select:focus,
        body[class*="theme-"] #callWaiterModal .form-control:focus,
        body[class*="theme-"] #songRequestModal .form-control:focus,
        body[class*="theme-"] .footer-subscribe-widget input:focus {
            border-color: rgba({{ hexToRgba($primaryColor) }}, 0.34) !important;
            box-shadow: 0 0 0 4px rgba({{ hexToRgba($primaryColor) }}, 0.12) !important;
            outline: none;
        }


        body[class*="theme-"] .btn.thm-btn,
        body[class*="theme-"] .btn.thm-btn-dark,
        body[class*="theme-"] .btn.thm-btn-light,
        body[class*="theme-"] .btn.thm-btn-outline,
        body[class*="theme-"] .subscribe-btn,
        body[class*="theme-"] .reservation-btn .btn {
            border-radius: 18px !important;
            box-shadow: 0 16px 30px rgba({{ hexToRgba($primaryColor) }}, 0.18);
            transition: transform 0.24s ease, box-shadow 0.24s ease, opacity 0.24s ease;
        }

        body[class*="theme-"] .btn.thm-btn:hover,
        body[class*="theme-"] .btn.thm-btn-dark:hover,
        body[class*="theme-"] .btn.thm-btn-light:hover,
        body[class*="theme-"] .btn.thm-btn-outline:hover,
        body[class*="theme-"] .subscribe-btn:hover,
        body[class*="theme-"] .reservation-btn .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 36px rgba({{ hexToRgba($primaryColor) }}, 0.24);
        }

        body[class*="theme-"] .btn-icon,
        body[class*="theme-"] .user-btn .dropdown-toggle,
        body[class*="theme-"] .cartQuantity .btn-icon {
            box-shadow: 0 14px 28px rgba(28, 38, 65, 0.08);
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }

        body[class*="theme-"] .btn-icon:hover,
        body[class*="theme-"] .user-btn .dropdown-toggle:hover,
        body[class*="theme-"] .cartQuantity .btn-icon:hover {
            transform: translateY(-2px);
            box-shadow: 0 18px 34px rgba({{ hexToRgba($primaryColor) }}, 0.18);
        }

        body[class*="theme-"] .cart-quantity {
            box-shadow: 0 10px 22px rgba({{ hexToRgba($primaryColor) }}, 0.18);
        }

        @media (max-width: 991.98px) {
            body[class*="theme-"] .hero-content,
            body[class*="theme-"] .banner-content,
            body[class*="theme-"] .section-title,
            body[class*="theme-"] .section-content {
                text-align: center;
            }

            body[class*="theme-"] .table,
            body[class*="theme-"] .cart-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            body[class*="theme-"] .nice-select,
            body[class*="theme-"] .form-control,
            body[class*="theme-"] .btn,
            body[class*="theme-"] .input-group {
                width: 100%;
            }
        }

        body[class*="theme-"] .product-card,
        body[class*="theme-"] .pricing-card,
        body[class*="theme-"] .blog-card,
        body[class*="theme-"] .banner-md-card,
        body[class*="theme-"] .footer-widget,
        body[class*="theme-"] .modal-content,
        body[class*="theme-"] .cookie {
            position: relative;
            border: 1px solid var(--ufx-card-border);
            border-radius: 24px;
            background: var(--ufx-card-bg);
            box-shadow: var(--ufx-shadow);
            overflow: hidden;
        }

        body[class*="theme-"] .product-card::before,
        body[class*="theme-"] .pricing-card::before,
        body[class*="theme-"] .blog-card::before,
        body[class*="theme-"] .banner-md-card::before,
        body[class*="theme-"] .footer-widget::before,
        body[class*="theme-"] .modal-content::before,
        body[class*="theme-"] .cookie::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 1px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.78), rgba({{ hexToRgba($primaryColor) }}, 0.24), rgba(255, 255, 255, 0.16));
            pointer-events: none;
            z-index: 1;
        }

        body[class*="theme-"] .product-card,
        body[class*="theme-"] .pricing-card,
        body[class*="theme-"] .blog-card,
        body[class*="theme-"] .banner-md-card {
            transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        }

        body[class*="theme-"] .product-card:hover,
        body[class*="theme-"] .pricing-card:hover,
        body[class*="theme-"] .blog-card:hover,
        body[class*="theme-"] .banner-md-card:hover {
            transform: translateY(-3px);
            border-color: rgba({{ hexToRgba($primaryColor) }}, 0.2);
            box-shadow: 0 24px 52px rgba({{ hexToRgba($primaryColor) }}, 0.12);
        }

        body[class*="theme-"] .product-card .card-image,
        body[class*="theme-"] .pricing-card .card-image,
        body[class*="theme-"] .blog-card .card-image,
        body[class*="theme-"] .banner-md-card .card-img,
        body[class*="theme-"] .banner-md-card .card-image img {
            border-radius: 20px;
            overflow: hidden;
        }

        body[class*="theme-"] .product-card .card-image img,
        body[class*="theme-"] .blog-card .card-image img,
        body[class*="theme-"] .banner-md-card .card-img,
        body[class*="theme-"] .banner-md-card .card-image img {
            transition: transform 0.3s ease;
        }

        body[class*="theme-"] .product-card:hover .card-image img,
        body[class*="theme-"] .blog-card:hover .card-image img,
        body[class*="theme-"] .banner-md-card:hover .card-img,
        body[class*="theme-"] .banner-md-card:hover .card-image img {
            transform: scale(1.03);
        }

        body[class*="theme-"] .product-card .card-content,
        body[class*="theme-"] .pricing-card .pricing-content,
        body[class*="theme-"] .blog-card .card-text,
        body[class*="theme-"] .banner-md-card .card-text,
        body[class*="theme-"] .footer-widget-item,
        body[class*="theme-"] .footer-widget-item2,
        body[class*="theme-"] .footer-subscribe-widget {
            position: relative;
            z-index: 1;
        }

        body[class*="theme-"] .product-card .title,
        body[class*="theme-"] .pricing-card .title,
        body[class*="theme-"] .blog-card .title,
        body[class*="theme-"] .footer-widget .title,
        body[class*="theme-"] .section-title .title {
            letter-spacing: -0.02em;
        }

        body[class*="theme-"] .product-card p,
        body[class*="theme-"] .pricing-card p,
        body[class*="theme-"] .blog-card p,
        body[class*="theme-"] .footer-widget p,
        body[class*="theme-"] .footer-widget li,
        body[class*="theme-"] .header-top span {
            color: var(--ufx-text-soft);
        }

        body[class*="theme-"] .footer-widget ul li + li,
        body[class*="theme-"] .footer-widget .footer-links li + li {
            margin-top: 8px;
        }

        body[class*="theme-"] .modal-header,
        body[class*="theme-"] .modal-footer {
            border-color: rgba(28, 38, 65, 0.08);
        }

        body[class*="theme-"] .request-loader {
            animation: userFrontFloat 1.8s ease-in-out infinite;
        }

        @keyframes userFrontFloat {
            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            body[class*="theme-"] .btn.thm-btn,
            body[class*="theme-"] .btn.thm-btn-dark,
            body[class*="theme-"] .btn.thm-btn-light,
            body[class*="theme-"] .btn.thm-btn-outline,
            body[class*="theme-"] .subscribe-btn,
            body[class*="theme-"] .reservation-btn .btn,
            body[class*="theme-"] .btn-icon,
            body[class*="theme-"] .user-btn .dropdown-toggle,
            body[class*="theme-"] .cartQuantity .btn-icon,
            body[class*="theme-"] .product-card,
            body[class*="theme-"] .pricing-card,
            body[class*="theme-"] .blog-card,
            body[class*="theme-"] .banner-md-card,
            body[class*="theme-"] .request-loader {
                animation: none !important;
                transition: none !important;
                transform: none !important;
            }
        }

        @media (max-width: 991.98px) {
            .header-top .container {
                gap: 12px;
            }

            .header-top-left,
            .header-top-center,
            .header-top-right {
                width: 100%;
                text-align: center;
                justify-content: center;
            }

            .navbar .container {
                row-gap: 12px;
            }

            .theme-desifoodie .hero-area,
            .theme-desifoodie .hero-area .container,
            .theme-desifoodie .hero-area .row,
            .theme-desifoodie .about-section,
            .theme-desifoodie .about-section .container,
            .theme-desifoodie .about-section .row,
            .theme-desifoodie .about-section .real-slider,
            .theme-desifoodie .about-section .swiper,
            .theme-desifoodie .categori-section,
            .theme-desifoodie .categori-section .container,
            .theme-desifoodie .categori-slider-area,
            .theme-desifoodie #default-slider-categori,
            .theme-desifoodie .featured-section,
            .theme-desifoodie .featured-section .container,
            .theme-desifoodie .featured-section .swiper {
                overflow: hidden;
            }

            .theme-desifoodie .hero-area .row,
            .theme-desifoodie .about-section .row {
                row-gap: 24px;
            }

            .theme-desifoodie .hero-area .row > [class*="col-"],
            .theme-desifoodie .about-section .row > [class*="col-"] {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .theme-desifoodie .hero-area .content,
            .theme-desifoodie .about-section .content,
            .theme-desifoodie .about-section .about-content,
            .theme-desifoodie .featured-section .section-title {
                max-width: 100%;
            }

            .theme-desifoodie .hero-area .hero-image {
                position: static !important;
                right: auto !important;
                top: auto !important;
                bottom: auto !important;
                width: 100% !important;
                margin-inline: auto;
                display: flex;
                justify-content: center;
                text-align: center;
            }

            .theme-desifoodie .hero-area .hero-image img {
                display: block;
                width: min(100%, 420px) !important;
                max-width: 100%;
                height: auto !important;
                margin-inline: auto;
            }

            .theme-desifoodie .about-section .about-image {
                margin-inline-start: 0 !important;
                display: flex;
                justify-content: center;
            }

            .theme-desifoodie .about-section .about-image img {
                width: min(100%, 420px);
                max-width: 100%;
                height: auto;
            }

            .theme-desifoodie #default-slider-categori .swiper-wrapper {
                max-width: 100%;
                transform: none !important;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .theme-desifoodie #default-slider-categori .swiper-slide {
                width: auto !important;
            }

            .theme-desifoodie .about-section .real-slider .swiper-wrapper,
            .theme-desifoodie .featured-section .swiper-wrapper {
                max-width: 100%;
                transform: none !important;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 16px;
            }

            .theme-desifoodie .about-section .real-slider .swiper-slide,
            .theme-desifoodie .featured-section .swiper-slide {
                width: auto !important;
                margin-right: 0 !important;
            }

            .theme-desifoodie .about-section .real-slider .swiper-button-prev,
            .theme-desifoodie .about-section .real-slider .swiper-button-next,
            .theme-desifoodie .featured-section .swiper-button-prev,
            .theme-desifoodie .featured-section .swiper-button-next,
            .theme-desifoodie .featured-section .swiper-pagination {
                display: none;
            }

            .theme-desifoodie .featured-section .product-card,
            .theme-desifoodie .featured-section .product-card .card-image,
            .theme-desifoodie .featured-section .product-card .card-image img {
                width: 100%;
                max-width: 100%;
            }

            .theme-desifoodie .product-tab-section .shape-area,
            .theme-desifoodie .product-tab-section .shape-1,
            .theme-desifoodie .product-tab-section .shape-2,
            .theme-desifoodie .featured-section .shape-area,
            .theme-desifoodie .featured-section .shape-1,
            .theme-desifoodie .featured-section .shape-2 {
                display: none !important;
            }

            .theme-desifoodie #default-slider-categori .swiper-pagination {
                display: none;
            }

            body[class*="theme-"] [class*="col-"],
            body[class*="theme-"] .row > *,
            body[class*="theme-"] .d-flex > *,
            body[class*="theme-"] .input-group > *,
            body[class*="theme-"] .hero-area .content,
            body[class*="theme-"] .product-card,
            body[class*="theme-"] .food-card,
            body[class*="theme-"] .content,
            body[class*="theme-"] .content-box,
            body[class*="theme-"] .details,
            body[class*="theme-"] .info,
            body[class*="theme-"] .text,
            body[class*="theme-"] .btn-icon,
            body[class*="theme-"] .thm-btn {
                min-width: 0;
            }

            body[class*="theme-"] h1,
            body[class*="theme-"] h2,
            body[class*="theme-"] h3,
            body[class*="theme-"] h4,
            body[class*="theme-"] h5,
            body[class*="theme-"] h6,
            body[class*="theme-"] p,
            body[class*="theme-"] span,
            body[class*="theme-"] a,
            body[class*="theme-"] li,
            body[class*="theme-"] .title,
            body[class*="theme-"] .section-title,
            body[class*="theme-"] .card-title,
            body[class*="theme-"] .food-title,
            body[class*="theme-"] .product-title,
            body[class*="theme-"] .theme-name,
            body[class*="theme-"] .price,
            body[class*="theme-"] .disc,
            body[class*="theme-"] .description,
            body[class*="theme-"] .nice-select .current,
            body[class*="theme-"] .nice-select .option {
                max-width: 100%;
                white-space: normal;
                overflow-wrap: anywhere;
                word-break: break-word;
            }

            body[class*="theme-"] .btn,
            body[class*="theme-"] .thm-btn,
            body[class*="theme-"] .btn-icon,
            body[class*="theme-"] .reservation-btn .btn,
            body[class*="theme-"] button,
            body[class*="theme-"] [type="button"],
            body[class*="theme-"] [type="submit"] {
                max-width: 100%;
                white-space: normal;
                text-align: center;
                justify-content: center;
                align-items: center;
                gap: 8px;
            }

            body[class*="theme-"] .btn-area,
            body[class*="theme-"] .button-group,
            body[class*="theme-"] .cta-btns,
            body[class*="theme-"] .reservation-btn,
            body[class*="theme-"] .nav,
            body[class*="theme-"] .nav-tabs,
            body[class*="theme-"] .nav-pills,
            body[class*="theme-"] .input-group {
                flex-wrap: wrap;
                row-gap: 10px;
            }

            @media (max-width: 767.98px) {
                body[class*="theme-"] .btn-area,
                body[class*="theme-"] .button-group,
                body[class*="theme-"] .cta-btns,
                body[class*="theme-"] .reservation-btn,
                body[class*="theme-"] .input-group {
                    display: flex;
                    width: 100%;
                }

                body[class*="theme-"] .btn-area > *,
                body[class*="theme-"] .button-group > *,
                body[class*="theme-"] .cta-btns > *,
                body[class*="theme-"] .reservation-btn > *,
                body[class*="theme-"] .input-group > * {
                    flex: 1 1 100%;
                }
            }
        }
    </style>

</head>

<body class="theme-{{ $activeTheme }}">
    <div class="pages">

        <!-- Start preloader  -->
        <div class="preloader">
            <div class="preloader-content">
                <img src="{{ Uploader::getImageUrl(Constant::WEBSITE_PRELOADER, $userBs->preloader, $userBs) }}"
                    alt="looder">
            </div>
        </div>
        <!-- End preloader  -->
        <div class="request-loader">
            <img src="{{ asset('assets/admin/img/loader.gif') }}" alt="">
        </div>


        @if ($activeTheme == 'seabbq')
            @include('user-front.seabbq-desifoodie-desices.seabbq.partials.header')
        @endif
        @if ($activeTheme == 'desifoodie')
            @include('user-front.seabbq-desifoodie-desices.desifoodie.partials.header')
        @endif
        @if ($activeTheme == 'desices')
            @include('user-front.seabbq-desifoodie-desices.desices.partials.header')
        @endif
        @yield('content')

        <!--whatsapp button-->
        <div id="WAButton"></div>

        <!-- cookie alert -->
        @if ($userBe->cookie_alert_status == 1)
            <div class="cookie">
                @include('cookie-consent::index')
            </div>
        @endif

        <div class="progress-wrap">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
        </div>
        @if ($activeTheme == 'seabbq')
            @include('user-front.seabbq-desifoodie-desices.seabbq.partials.footer')
        @endif
        @if ($activeTheme == 'desifoodie')
            @include('user-front.seabbq-desifoodie-desices.desifoodie.partials.footer')
        @endif
        @if ($activeTheme == 'desices')
            @include('user-front.seabbq-desifoodie-desices.desices.partials.footer')
        @endif

        @include('user-front.partials.variation-modal')
        @include('user-front.seabbq-desifoodie-desices.call-waiter-modal')
    </div>

    <script>
        "use strict";
        function onloadCallback() {}
        const mainurl = "{{ url('/') }}";
        let userCheckoutUrl = "{{ route('user.front.add.cart', [getParam(), ':id']) }}";
        const lat = '{{ $userBs->latitude }}';
        const sessionLang = '{{ session()->get('user_lang') }}';
        const currentLang = '{{ $userCurrentLang->code }}';
        const lng = '{{ $userBs->longitude }}';
        const rtl = {{ $rtl }};
        const position = "{{ $userBe->base_currency_symbol_position }}";
        const symbol = "{{ $userBe->base_currency_symbol }}";
        const textPosition = "{{ $userBe->base_currency_text_position }}";
        const currText = "{{ $userBe->base_currency_text }}";
        const vap_pub_key = "{{ $userBex->VAPID_PUBLIC_KEY }}";
        const pathName = "{{ getParam() }}";
        var pusherAppKey = "{{ $userBe->pusher_app_key ?? '' }}";
        var pusherCluster = "{{ $userBe->pusher_app_cluster ?? '' }}";
        var demo_mode = "{{ env('DEMO_MODE') }}";

        const offlineImg = "{{ asset('assets/front/img/offline.png') }}";
        let select = "{{ $keywords['Select'] ?? __('Select') }}";
    </script>

    @yield('script')
    <script src="{{ asset('assets/restaurant/seabbq-desifoodie-desices') }}/js/vendor/toastr.min.js"></script>
    <script src="{{ asset('assets/front/js/cart.js') }}"></script>
    <script src="{{ asset('assets/front/js/whatsapp.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/pusher.js') }}"></script>

    <!-- Toastr Script -->
    @if (session()->has('success'))
        <script>
            "use strict";
            toastr["success"]("{{ __(session('success')) }}");
        </script>
    @endif

    @if (session()->has('warning'))
        <script>
            "use strict";
            toastr["warning"]("{{ __(session('warning')) }}");
        </script>
    @endif

    @if (session()->has('error'))
        <script>
            "use strict";
            toastr["error"]("{{ __(session('error')) }}");
        </script>
    @endif

    @include('user-front.seabbq-desifoodie-desices.plugins')
</body>

</html>
