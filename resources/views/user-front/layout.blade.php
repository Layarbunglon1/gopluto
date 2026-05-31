@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
    use App\Models\User\Table;
    use App\Models\User\Ulink;
    use Illuminate\Support\Facades\Auth;
    $oldThemes = ['fastfood', 'bakery', 'pizza', 'coffee', 'medicine', 'grocery', 'beverage'];
    $newThemes = ['seabbq', 'desifoodie', 'desices'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $userCurrentLang->rtl == 1 ? 'rtl' : '' }}">

<head>
    @if ($userBs->is_analytics == 1)
        <script async src="//www.googletagmanager.com/gtag/js?id={{ $userBs->measurement_id }}"></script>
        <script>
            "use strict";
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', '{{ $userBs->measurement_id }}');
        </script>
    @endif

    <meta charset="utf-8">
    @if (is_array($packagePermissions) && in_array('PWA Installability', $packagePermissions))
        <link rel="manifest" crossorigin="use-credentials" href="{{ request()->root() . '/assets/pwa/manifest.json' }}" />
    @endif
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


    @if ($userBs->is_recaptcha == 1)
        <script type="text/javascript">
            var onloadCallback = function() {
                if ($("#g-recaptcha").length > 0) {
                    grecaptcha.render('g-recaptcha', {
                        'sitekey': '{{ $userBs->google_recaptcha_site_key }}'
                    });
                }
            };
        </script>
    @endif
    @include('user-front.partials.dynamic-css')
    <!--plugin css start -->
    @includeIf('user-front.plugin_css')
    <!--plugin css end -->

    <!--fastfood theme css start-->
    @includeIf('user-front.themes_css')
    <!--fastfood theme css end-->

    @yield('style')

    <!-- Theme wise Header & Footer css start-->
    @include('user-front.themes_header_footer_css')
    <!-- Theme wise Header & Footer css end-->

    @includeIf('user-front.plugin_js')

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
            --color-primary: {{ $primaryColor }};
            --color-primary-rgb: {{ hexToRgba($primaryColor) }};
            --uf-accent-start: {{ $primaryColor }};
            --uf-accent-mid: rgba({{ hexToRgba($primaryColor) }}, 0.88);
            --uf-accent-end: rgba({{ hexToRgba($primaryColor) }}, 0.62);
            --uf-accent-deep: #2b2437;
            --uf-surface-top: #fbfbfd;
            --uf-surface-bottom: #f4f6fb;
            --uf-card-bg: rgba(255, 255, 255, 0.94);
            --uf-card-border: rgba(28, 38, 65, 0.08);
            --uf-text-strong: #2f3441;
            --uf-text-soft: #6f7787;
            --uf-shadow-soft: 0 20px 46px rgba(28, 38, 65, 0.08);
        }

        @if (empty($showLanguageSwitcher) || $showLanguageSwitcher === false)
        .language,
        .languageChange,
        #langForm {
            display: none !important;
        }
        @endif
    </style>
    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            background: radial-gradient(circle at top, rgba({{ hexToRgba($primaryColor) }}, 0.08), transparent 28%), linear-gradient(180deg, var(--uf-surface-top) 0%, var(--uf-surface-bottom) 100%);
            color: var(--uf-text-strong);
        }

        body > * {
            animation: userFrontFadeUp 0.6s ease both;
        }

        .page-title-area,
        .breadcrumb-area,
        .shop-bar-area,
        .user-dashbord,
        .pricing-area,
        .cart-area,
        .checkout-area,
        .contact-area,
        .blog-standard-area {
            position: relative;
        }

        .page-title-area .container,
        .breadcrumb-area .container {
            position: relative;
            z-index: 1;
        }

        body[class*="theme-"] .page-title-area .title,
        body[class*="theme-"] .breadcrumb-area h2,
        body[class*="theme-"] .breadcrumb-area .title {
            max-width: 16ch;
            line-height: 1.08;
        }

        body[class*="theme-"] .page-title-area .breadcrumb-item,
        body[class*="theme-"] .page-title-area .breadcrumb-item a,
        body[class*="theme-"] .breadcrumb-area .breadcrumb-item,
        body[class*="theme-"] .breadcrumb-area .breadcrumb-item a {
            text-wrap: balance;
        }

        .page-title-area .title,
        .breadcrumb-area h2,
        .breadcrumb-area .title {
            letter-spacing: -0.03em;
        }

        .user-dashbord .main-btn,
        .user-dashbord .base-btn,
        .pricing-area .main-btn,
        .cart-area .main-btn,
        .checkout-area .main-btn,
        .contact-area .main-btn,
        .blog-standard-area .main-btn,
        .shop-bar-area .main-btn,
        .shop-bar-area .filter-button,
        .shop-bar-area .shop-search .input-search-btn {
            border: 0 !important;
            border-radius: 16px !important;
            background: linear-gradient(135deg, var(--uf-accent-start) 0%, var(--uf-accent-mid) 100%) !important;
            color: #fff !important;
            box-shadow: 0 16px 30px rgba({{ hexToRgba($primaryColor) }}, 0.18);
            transition: transform 0.24s ease, box-shadow 0.24s ease, opacity 0.24s ease;
        }

        @media (max-width: 991.98px) {
            .hero-content,
            .banner-content,
            .section-title,
            .section-content,
            .page-title-area .title,
            .breadcrumb-area .title {
                text-align: center;
                max-width: 100%;
            }

            .cart-table,
            .shipping-method,
            .table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .nice-select,
            .form-control,
            .btn,
            .input-group {
                width: 100%;
            }
        }

        .user-dashbord .main-btn:hover,
        .user-dashbord .base-btn:hover,
        .pricing-area .main-btn:hover,
        .cart-area .main-btn:hover,
        .checkout-area .main-btn:hover,
        .contact-area .main-btn:hover,
        .blog-standard-area .main-btn:hover,
        .shop-bar-area .main-btn:hover,
        .shop-bar-area .filter-button:hover,
        .shop-bar-area .shop-search .input-search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 36px rgba({{ hexToRgba($primaryColor) }}, 0.24);
        }

        .user-dashbord .form-control,
        .shop-bar-area .shop-search .input-search,
        .shop-bar-area .shop-dropdown .form-control,
        .cart-area input,
        .cart-area select,
        .cart-area textarea,
        .checkout-area input,
        .checkout-area select,
        .checkout-area textarea,
        .contact-area input,
        .contact-area select,
        .contact-area textarea,
        #callWaiterModal .form-control,
        #songRequestModal .form-control {
            border-radius: 16px !important;
            border: 1px solid rgba(28, 38, 65, 0.12) !important;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(247, 249, 253, 0.98) 100%) !important;
            color: var(--uf-text-strong) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
        }

        .user-dashbord .form-control:focus,
        .shop-bar-area .shop-search .input-search:focus,
        .shop-bar-area .shop-dropdown .form-control:focus,
        .cart-area input:focus,
        .cart-area select:focus,
        .cart-area textarea:focus,
        .checkout-area input:focus,
        .checkout-area select:focus,
        .checkout-area textarea:focus,
        .contact-area input:focus,
        .contact-area select:focus,
        .contact-area textarea:focus,
        #callWaiterModal .form-control:focus,
        #songRequestModal .form-control:focus {
            border-color: rgba({{ hexToRgba($primaryColor) }}, 0.34) !important;
            box-shadow: 0 0 0 4px rgba({{ hexToRgba($primaryColor) }}, 0.12) !important;
            transform: translateY(-1px);
            outline: none;
        }


        .shop-box,
        .single-pricing,
        .user-sidebar,
        .account-info,
        .user-profile-details,
        .main-table,
        .table,
        .modal-content,
        .cookie,
        .nice-select,
        .shop-search,
        .shop-dropdown,
        .price-range-box,
        .shopping-cart,
        .cart-table-wrapper {
            border: 1px solid var(--uf-card-border);
            border-radius: 24px;
            background: var(--uf-card-bg);
            box-shadow: var(--uf-shadow-soft);
            backdrop-filter: blur(14px);
        }

        body[class*="theme-"] .user-dashbord,
        body[class*="theme-"] .cart-area,
        body[class*="theme-"] .checkout-area,
        body[class*="theme-"] .contact-area,
        body[class*="theme-"] .blog-standard-area,
        body[class*="theme-"] .pricing-area {
            isolation: isolate;
        }

        body[class*="theme-"] .user-dashbord .row,
        body[class*="theme-"] .cart-area .row,
        body[class*="theme-"] .checkout-area .row,
        body[class*="theme-"] .contact-area .row,
        body[class*="theme-"] .blog-standard-area .row,
        body[class*="theme-"] .pricing-area .row {
            row-gap: 24px;
        }

        .shop-box,
        .user-sidebar,
        .account-info,
        .main-table,
        .shopping-cart,
        .cart-table-wrapper {
            overflow: hidden;
        }

        .shop-box,
        .single-pricing,
        .account-info,
        .user-profile-details,
        .main-table,
        .shop-search,
        .shop-dropdown,
        .user-sidebar {
            transition: transform 0.26s ease, box-shadow 0.26s ease, border-color 0.26s ease;
        }

        .shop-box:hover,
        .single-pricing:hover,
        .account-info:hover,
        .main-table:hover,
        .user-sidebar:hover {
            transform: translateY(-3px);
            box-shadow: 0 26px 58px rgba({{ hexToRgba($primaryColor) }}, 0.14);
            border-color: rgba({{ hexToRgba($primaryColor) }}, 0.2);
        }

        body[class*="theme-"] .shop-box,
        body[class*="theme-"] .single-pricing,
        body[class*="theme-"] .account-info,
        body[class*="theme-"] .user-profile-details,
        body[class*="theme-"] .main-table,
        body[class*="theme-"] .shopping-cart,
        body[class*="theme-"] .cart-table-wrapper,
        body[class*="theme-"] .modal-content,
        body[class*="theme-"] .cookie,
        body[class*="theme-"] .nice-select,
        body[class*="theme-"] .shop-search,
        body[class*="theme-"] .shop-dropdown,
        body[class*="theme-"] .price-range-box,
        body[class*="theme-"] .user-sidebar {
            position: relative;
        }

        body[class*="theme-"] .shop-box::before,
        body[class*="theme-"] .single-pricing::before,
        body[class*="theme-"] .account-info::before,
        body[class*="theme-"] .user-profile-details::before,
        body[class*="theme-"] .main-table::before,
        body[class*="theme-"] .shopping-cart::before,
        body[class*="theme-"] .cart-table-wrapper::before,
        body[class*="theme-"] .modal-content::before,
        body[class*="theme-"] .cookie::before,
        body[class*="theme-"] .shop-search::before,
        body[class*="theme-"] .shop-dropdown::before,
        body[class*="theme-"] .price-range-box::before,
        body[class*="theme-"] .user-sidebar::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 1px;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.78), rgba({{ hexToRgba($primaryColor) }}, 0.24), rgba(255, 255, 255, 0.16));
            pointer-events: none;
        }

        .sidebar-title,
        .account-info .title {
            padding: 20px 24px 0;
        }

        .sidebar-title .title,
        .account-info .title h4,
        .single-pricing .title,
        .user-profile-details h4,
        .page-title-item .title {
            color: var(--uf-text-strong);
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .shop-box .category-item,
        .shop-box .filter-item,
        .shop-box .price-item,
        .account-info .main-info,
        .single-pricing,
        .user-sidebar {
            padding: 20px 24px 24px;
        }

        .shop-category .category-item ul li a,
        .user-sidebar .links li a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 46px;
            padding: 12px 14px;
            border-radius: 14px;
            color: var(--uf-text-strong);
            transition: all 0.22s ease;
        }

        body[class*="theme-"] .shop-category .category-item ul li + li,
        body[class*="theme-"] .user-sidebar .links li + li {
            margin-top: 8px;
        }

        .shop-category .category-item ul li.active-search > a,
        .shop-category .category-item ul li a:hover,
        .user-sidebar .links li a.active,
        .user-sidebar .links li a:hover {
            background: linear-gradient(135deg, var(--uf-accent-start) 0%, var(--uf-accent-mid) 100%);
            color: #fff !important;
            box-shadow: 0 16px 28px rgba({{ hexToRgba($primaryColor) }}, 0.16);
            transform: translateX(2px);
        }

        .single-pricing {
            position: relative;
            overflow: hidden;
            text-align: left !important;
        }

        .single-pricing::after {
            content: "";
            position: absolute;
            right: -42px;
            top: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba({{ hexToRgba($primaryColor) }}, 0.16) 0%, rgba({{ hexToRgba($primaryColor) }}, 0.06) 68%, transparent 72%);
        }

        .single-pricing .pricing-thumb img,
        .single-pricing .pricing-thumb .lazy {
            border-radius: 18px;
            transition: transform 0.3s ease;
        }

        .single-pricing:hover .pricing-thumb img,
        .single-pricing:hover .pricing-thumb .lazy {
            transform: scale(1.04);
        }

        .single-pricing .flag span {
            border-radius: 999px;
            background: linear-gradient(135deg, var(--uf-accent-start) 0%, var(--uf-accent-mid) 100%);
            color: #fff;
            box-shadow: 0 12px 22px rgba({{ hexToRgba($primaryColor) }}, 0.18);
        }

        body[class*="theme-"] .single-pricing .pricing-thumb,
        body[class*="theme-"] .single-pricing .thumb,
        body[class*="theme-"] .single-pricing .img,
        body[class*="theme-"] .account-info .main-info,
        body[class*="theme-"] .user-profile-details,
        body[class*="theme-"] .shopping-cart,
        body[class*="theme-"] .cart-table-wrapper,
        body[class*="theme-"] .main-table {
            position: relative;
            z-index: 1;
        }

        body[class*="theme-"] .shopping-cart .table,
        body[class*="theme-"] .cart-table,
        body[class*="theme-"] .main-table table {
            margin-bottom: 0;
        }

        body[class*="theme-"] .quantity,
        body[class*="theme-"] .qty,
        body[class*="theme-"] .quantity-input,
        body[class*="theme-"] .number-input {
            border-radius: 14px;
        }

        body[class*="theme-"] .form-group,
        body[class*="theme-"] .input-box,
        body[class*="theme-"] .single-form,
        body[class*="theme-"] .checkout-form .form_group {
            margin-bottom: 18px;
        }

        body[class*="theme-"] .nice-select,
        body[class*="theme-"] .nice-select .list {
            border-radius: 16px;
        }

        body[class*="theme-"] .nice-select .list {
            border: 1px solid rgba(28, 38, 65, 0.1);
            box-shadow: 0 18px 34px rgba(28, 38, 65, 0.12);
        }

        body[class*="theme-"] .alert,
        body[class*="theme-"] .woocommerce-message,
        body[class*="theme-"] .woocommerce-error,
        body[class*="theme-"] .woocommerce-info {
            border: 1px solid rgba(28, 38, 65, 0.08);
            border-radius: 18px;
            box-shadow: 0 14px 28px rgba(28, 38, 65, 0.08);
        }

        body[class*="theme-"] .modal-content {
            overflow: hidden;
        }

        body[class*="theme-"] .modal-header,
        body[class*="theme-"] .modal-footer {
            border-color: rgba(28, 38, 65, 0.08);
        }

        .single-pricing p,
        .account-info p,
        .account-info li,
        .shop-box label,
        .user-sidebar li,
        .main-table td,
        .main-table th {
            color: var(--uf-text-soft);
        }

        .single-pricing .title,
        .single-pricing span,
        .single-pricing h3,
        .account-info h5,
        .account-info li span,
        .main-table td,
        .main-table th {
            color: var(--uf-text-strong);
        }

        .main-table table,
        .dataTables_wrapper table,
        .cart-table,
        .shopping-cart table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
        }

        .main-table thead th,
        .dataTables_wrapper thead th,
        .cart-table th,
        .shopping-cart thead th {
            border: 0;
            background: linear-gradient(180deg, rgba({{ hexToRgba($primaryColor) }}, 0.08) 0%, rgba(247, 249, 253, 0.98) 100%);
            color: var(--uf-accent-deep);
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .main-table td,
        .dataTables_wrapper td,
        .cart-table td,
        .shopping-cart td {
            border-color: rgba(139, 92, 246, 0.08) !important;
            vertical-align: middle;
        }

        .main-table tbody tr:hover,
        .dataTables_wrapper tbody tr:hover,
        .cart-table tbody tr:hover,
        .shopping-cart tbody tr:hover {
            background: linear-gradient(180deg, rgba({{ hexToRgba($primaryColor) }}, 0.05) 0%, rgba(247, 249, 253, 0.92) 100%);
        }

        .pagination,
        .page-item,
        .page-link {
            border-radius: 14px;
        }

        .pagination .page-link {
            border: 1px solid rgba(28, 38, 65, 0.12);
            color: var(--uf-accent-start);
            background: rgba(255, 255, 255, 0.88);
        }

        .pagination .active .page-link,
        .pagination .page-link:hover {
            background: linear-gradient(135deg, var(--uf-accent-start) 0%, var(--uf-accent-mid) 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 14px 26px rgba({{ hexToRgba($primaryColor) }}, 0.16);
        }

        .go-top,
        .go-top-btn,
        .progress-wrap {
            box-shadow: 0 18px 30px rgba(109, 40, 217, 0.18);
        }

        .go-top,
        .go-top-btn,
        .progress-wrap,
        #WAButton .floating-wpp {
            border-radius: 18px;
        }

        body.theme-dark {
            --uf-card-bg: rgba(30, 28, 38, 0.92);
            --uf-card-border: rgba(255, 255, 255, 0.08);
            --uf-text-strong: #f4f1f8;
            --uf-text-soft: rgba(244, 241, 248, 0.72);
            --uf-shadow-soft: 0 22px 52px rgba(0, 0, 0, 0.28);
        }

        body.theme-dark {
            background: radial-gradient(circle at top, rgba({{ hexToRgba($primaryColor) }}, 0.12), transparent 24%), linear-gradient(180deg, #17141d 0%, #111016 100%);
        }

        body.theme-dark .shop-box::before,
        body.theme-dark .single-pricing::before,
        body.theme-dark .account-info::before,
        body.theme-dark .user-profile-details::before,
        body.theme-dark .main-table::before,
        body.theme-dark .shopping-cart::before,
        body.theme-dark .cart-table-wrapper::before,
        body.theme-dark .modal-content::before,
        body.theme-dark .cookie::before,
        body.theme-dark .shop-search::before,
        body.theme-dark .shop-dropdown::before,
        body.theme-dark .price-range-box::before,
        body.theme-dark .user-sidebar::before {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.12), rgba({{ hexToRgba($primaryColor) }}, 0.38), rgba(255, 255, 255, 0.04));
        }

        body.theme-dark .user-dashbord .form-control,
        body.theme-dark .shop-bar-area .shop-search .input-search,
        body.theme-dark .shop-bar-area .shop-dropdown .form-control,
        body.theme-dark .cart-area input,
        body.theme-dark .cart-area select,
        body.theme-dark .cart-area textarea,
        body.theme-dark .checkout-area input,
        body.theme-dark .checkout-area select,
        body.theme-dark .checkout-area textarea,
        body.theme-dark .contact-area input,
        body.theme-dark .contact-area select,
        body.theme-dark .contact-area textarea,
        body.theme-dark #callWaiterModal .form-control {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.04) 100%) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
            color: #f4f1f8 !important;
        }

        body.theme-dark .main-table thead th,
        body.theme-dark .dataTables_wrapper thead th,
        body.theme-dark .cart-table th,
        body.theme-dark .shopping-cart thead th {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.03) 100%);
            color: #f4f1f8;
        }

        body.theme-dark .main-table tbody tr:hover,
        body.theme-dark .dataTables_wrapper tbody tr:hover,
        body.theme-dark .cart-table tbody tr:hover,
        body.theme-dark .shopping-cart tbody tr:hover {
            background: rgba(255, 255, 255, 0.04);
        }

        body.theme-dark .pagination .page-link {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(255, 255, 255, 0.1);
            color: #f4f1f8;
        }

        .request-loader {
            animation: userFrontFloat 1.8s ease-in-out infinite;
        }

        @keyframes userFrontFadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        @media (max-width: 991.98px) {
            .shop-box,
            .single-pricing,
            .account-info,
            .user-sidebar,
            .main-table {
                border-radius: 20px;
            }

            .shop-box .category-item,
            .shop-box .filter-item,
            .shop-box .price-item,
            .account-info .main-info,
            .single-pricing,
            .user-sidebar {
                padding: 18px;
            }
        }

        @media (min-width: 768px) and (max-width: 991.98px) {
            .theme-fastfood .header-area .navbar {
                flex-wrap: wrap;
                row-gap: 14px;
            }

            .theme-fastfood .header-area .navbar-toggler {
                display: none;
            }

            .theme-fastfood .header-area .navbar-collapse.sub-menu-bar {
                display: block !important;
                flex-basis: 100%;
                width: 100%;
                order: 3;
                margin-top: 2px;
            }

            .theme-fastfood .header-area .navbar-nav {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                gap: 10px 18px;
                width: 100%;
            }

            .theme-fastfood .header-area .navbar-nav .nav-item {
                float: none;
            }

            .theme-fastfood .header-area .navbar-nav .nav-item > a {
                display: inline-flex;
                align-items: center;
                min-height: 42px;
            }

            .theme-fastfood .header-area .navbar-btns {
                margin-left: auto;
                flex-wrap: wrap;
                justify-content: flex-end;
                gap: 10px;
            }
        }

        @media (max-width: 767.98px) {
            .theme-fastfood .header-area .support-bar {
                display: none;
            }

            .theme-fastfood .header-area .navbar {
                position: relative;
                display: flex;
                align-items: center;
                flex-wrap: nowrap;
                gap: 12px;
                padding: 14px 16px;
                overflow: visible;
            }

            .theme-fastfood .header-area .navbar-brand {
                order: 1;
                margin-right: auto;
            }

            .theme-fastfood .header-area .navbar-brand img {
                max-height: 44px;
                width: auto;
            }

            .theme-fastfood .header-area .navbar-toggler {
                order: 2;
                margin-left: 0;
                padding: 8px 10px;
                border-radius: 14px;
                background: rgba(11, 11, 15, 0.22);
                border: 1px solid rgba(211, 169, 113, 0.34);
            }

            .theme-fastfood .header-area .navbar-btns {
                display: none !important;
            }

            .theme-fastfood .header-area .header-times {
                display: none;
            }

            .theme-fastfood .header-area .navbar-collapse.sub-menu-bar {
                position: absolute !important;
                left: 0 !important;
                right: 0 !important;
                top: calc(100% + 10px) !important;
                bottom: auto !important;
                order: 3;
                width: 100% !important;
                height: auto !important;
                min-height: 0 !important;
                margin-top: 0 !important;
                padding: 12px !important;
                max-height: none !important;
                min-width: 0 !important;
                overflow: visible !important;
                overflow-y: visible !important;
                border-radius: 18px !important;
                border: 1px solid rgba(211, 169, 113, 0.18);
                background: rgba(26, 26, 30, 0.96);
                box-shadow: 0 18px 32px rgba(0, 0, 0, 0.16);
                z-index: 30;
                transform: none !important;
            }

            .theme-fastfood .header-area .navbar-collapse.sub-menu-bar.collapse:not(.show) {
                display: none !important;
            }

            .theme-fastfood .header-area .navbar-collapse.sub-menu-bar.collapse.show,
            .theme-fastfood .header-area .navbar-collapse.sub-menu-bar.collapsing {
                display: block !important;
            }

            .theme-fastfood .header-area .navbar-nav {
                display: flex;
                flex-direction: column;
                gap: 4px;
                width: 100%;
                margin: 0 !important;
                padding: 0 !important;
            }

            .theme-fastfood .header-area .navbar-nav .nav-item {
                width: 100%;
            }

            .theme-fastfood .header-area .navbar-nav .nav-item > a {
                display: flex;
                align-items: center;
                justify-content: space-between;
                width: 100%;
                min-height: 0;
                padding: 7px 12px;
                border-radius: 12px;
                font-size: 13px;
                line-height: 1.25 !important;
                font-weight: 700;
            }

            .theme-fastfood .header-area .navbar-nav .nav-item > a:hover {
                background: rgba(211, 169, 113, 0.14);
            }

            .theme-fastfood .header-area .navbar-nav .sub-menu {
                position: static;
                width: 100%;
                margin-top: 4px;
                padding: 4px;
                border-radius: 12px;
                background: rgba(255, 255, 255, 0.05);
                box-shadow: none;
            }

            .theme-fastfood .header-area .navbar-nav .sub-menu .nav-item > a {
                padding: 6px 10px;
                font-size: 12px;
                font-weight: 600;
            }
        }

        .theme-fastfood .header-area {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 20;
        }

        .theme-fastfood .header-area .navigation {
            position: relative;
            z-index: 2;
        }

        .theme-fastfood .header-area + * {
            margin-top: 0 !important;
        }

        .theme-fastfood .header-area .support-bar,
        .theme-fastfood .header-area .navbar {
            background: transparent;
            backdrop-filter: none;
        }

        .theme-fastfood .header-area .infos span,
        .theme-fastfood .header-area .infos i,
        .theme-fastfood .header-area .links a,
        .theme-fastfood .header-area .login a,
        .theme-fastfood .header-area .language-btn,
        .theme-fastfood .header-area .language-dropdown a,
        .theme-fastfood .header-area .navbar-nav .nav-item > a,
        .theme-fastfood .header-area .navbar-nav .nav-item > a i,
        .theme-fastfood .header-area .header-times span,
        .theme-fastfood .header-area .header-times p,
        .theme-fastfood .header-area #cartQuantity a,
        .theme-fastfood .header-area #cartQuantity i {
            color: rgba(255, 255, 255, 0.94) !important;
        }

        .theme-fastfood .header-area .navbar-nav .nav-item > a:hover,
        .theme-fastfood .header-area .navbar-nav .nav-item.active > a,
        .theme-fastfood .header-area .links a:hover,
        .theme-fastfood .header-area .login a:hover,
        .theme-fastfood .header-area .language-dropdown a:hover {
            color: #d3a971 !important;
        }

        .theme-fastfood .header-area .navbar-brand,
        .theme-fastfood .header-area .navbar-btns,
        .theme-fastfood .header-area .sub-menu-bar {
            position: relative;
            z-index: 2;
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            body > *,
            .shop-box,
            .single-pricing,
            .account-info,
            .user-sidebar,
            .user-dashbord .main-btn,
            .user-dashbord .base-btn,
            .shop-bar-area .filter-button,
            .request-loader {
                animation: none !important;
                transition: none !important;
                transform: none !important;
            }
        }

        body[class*="theme-"] [class*="col-"],
        body[class*="theme-"] .row > *,
        body[class*="theme-"] .d-flex > *,
        body[class*="theme-"] .input-group > *,
        body[class*="theme-"] .media > *,
        body[class*="theme-"] .shop-box,
        body[class*="theme-"] .single-pricing,
        body[class*="theme-"] .single-product,
        body[class*="theme-"] .product-content,
        body[class*="theme-"] .item-content,
        body[class*="theme-"] .content,
        body[class*="theme-"] .details,
        body[class*="theme-"] .text,
        body[class*="theme-"] .info,
        body[class*="theme-"] .desc,
        body[class*="theme-"] .cart-table-wrapper,
        body[class*="theme-"] .shopping-cart,
        body[class*="theme-"] .modal-content,
        body[class*="theme-"] .nice-select {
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
        body[class*="theme-"] label,
        body[class*="theme-"] td,
        body[class*="theme-"] th,
        body[class*="theme-"] .title,
        body[class*="theme-"] .section-title,
        body[class*="theme-"] .card-title,
        body[class*="theme-"] .product-title,
        body[class*="theme-"] .product-name,
        body[class*="theme-"] .theme-name,
        body[class*="theme-"] .menu-title,
        body[class*="theme-"] .item-title,
        body[class*="theme-"] .item-name,
        body[class*="theme-"] .price,
        body[class*="theme-"] .summery,
        body[class*="theme-"] .summary,
        body[class*="theme-"] .description,
        body[class*="theme-"] .breadcrumb-title,
        body[class*="theme-"] .hero-content,
        body[class*="theme-"] .banner-content,
        body[class*="theme-"] .page-title-item,
        body[class*="theme-"] .modal-body,
        body[class*="theme-"] .table-responsive,
        body[class*="theme-"] .nice-select .current,
        body[class*="theme-"] .nice-select .option {
            max-width: 100%;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        body[class*="theme-"] .btn,
        body[class*="theme-"] .main-btn,
        body[class*="theme-"] .base-btn,
        body[class*="theme-"] .border-btn,
        body[class*="theme-"] .cart-btn,
        body[class*="theme-"] .menu-btn,
        body[class*="theme-"] .banner-btn,
        body[class*="theme-"] .hero-btns a,
        body[class*="theme-"] .cta-btns a,
        body[class*="theme-"] .input-group-text,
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

        body[class*="theme-"] .hero-btns,
        body[class*="theme-"] .cta-btns,
        body[class*="theme-"] .banner-btns,
        body[class*="theme-"] .btns,
        body[class*="theme-"] .action-buttons,
        body[class*="theme-"] .product-action,
        body[class*="theme-"] .cart-action,
        body[class*="theme-"] .wishlist-compare,
        body[class*="theme-"] .pagination,
        body[class*="theme-"] .input-group,
        body[class*="theme-"] .nav,
        body[class*="theme-"] .nav-tabs,
        body[class*="theme-"] .nav-pills {
            flex-wrap: wrap;
            row-gap: 10px;
        }

        @media (max-width: 767.98px) {
            body[class*="theme-"] .hero-btns,
            body[class*="theme-"] .cta-btns,
            body[class*="theme-"] .banner-btns,
            body[class*="theme-"] .btns,
            body[class*="theme-"] .action-buttons,
            body[class*="theme-"] .product-action,
            body[class*="theme-"] .cart-action,
            body[class*="theme-"] .wishlist-compare,
            body[class*="theme-"] .input-group {
                display: flex;
                width: 100%;
            }

            body[class*="theme-"] .hero-btns > *,
            body[class*="theme-"] .cta-btns > *,
            body[class*="theme-"] .banner-btns > *,
            body[class*="theme-"] .btns > *,
            body[class*="theme-"] .action-buttons > *,
            body[class*="theme-"] .product-action > *,
            body[class*="theme-"] .cart-action > *,
            body[class*="theme-"] .wishlist-compare > *,
            body[class*="theme-"] .input-group > * {
                flex: 1 1 100%;
            }
        }
    </style>
    @if ($activeTheme == 'desices')
        <link rel="stylesheet" href="{{ asset('assets/restaurant/seabbq-desifoodie-desices') }}/css/theme-12-common.css">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/front/css/mobile-optimization.css') }}">
</head>


<body class="{{ $activeTheme == 'bakery' ? 'theme-dark' : '' }} theme-{{ $userBs->theme }}">
    @if (in_array($userBs->theme, $newThemes))
        <div class="pages">
    @endif

    <!------- preloader start -->
    @if ($userBs->preloader_status == 1)
        <div id="preloader">
            <div class="loader revolve">
                <img src="{{ Uploader::getImageUrl(Constant::WEBSITE_PRELOADER, $userBs->preloader, $userBs) }}"
                    alt="">
            </div>
        </div>
    @endif
    <div class="request-loader">
        <img src="{{ asset('assets/admin/img/loader.gif') }}" alt="">
    </div>
    <!------- preloader end -->


    <!-- theme wise header start-->
    @include('user-front.themes_header')
    <!-- theme wise header end-->

    @yield('content')

    <!-- theme wise footer start-->
    @include('user-front.themes_footer')
    <!-- theme wise footer end-->

    @includeIf('user-front.partials.popups')

    <!-- variation modal start-->
    @include('user-front.partials.variation-modal')
    <!-- variation modal end-->


    <!-- go-top start-->
    @if ($activeTheme == 'fastfood')
        <div class="go-top-area">
            <div class="go-top-wrap">
                <div class="go-top-btn-wrap">
                    <div class="go-top go-top-btn">
                        <i class="fa fa-angle-double-up"></i>
                        <i class="fa fa-angle-double-up"></i>
                    </div>
                </div>
            </div>
        </div>
    @elseif(in_array($userBs->theme, $newThemes))
        <div class="progress-wrap">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
        </div>
    @else
        <div class="go-top"><i class="fal fa-angle-up"></i></div>
    @endif
    <!-- go-top end-->

    <!-- whatsapp button start-->
    <div id="WAButton"></div>
    <!-- whatsapp button end-->

    <!-- cookie alert start-->
    @if ($userBe->cookie_alert_status == 1)
        <div class="cookie">
            @include('cookie-consent::index')
        </div>
    @endif
    <!-- cookie alert end-->

    <!-- call waiter modal start-->
    <div class="modal fade" id="callWaiterModal" tabindex="-1" role="dialog" aria-labelledby="callWaiterModalTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">
                        {{ __($keywords['Call Waiter'] ?? 'Call Waiter') }}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    @php
                        $tables = Table::query()->where('status', 1)->where('user_id', $user->id)->get();
                    @endphp
                    <form id="callWaiterForm" action="{{ route('user.front.call.waiter', getParam()) }}"
                        method="GET">
                        <select class="form-control" name="table" required>
                            <option value="" disabled selected>
                                {{ __($keywords['Select a Table'] ?? 'Select a Table') }}
                            </option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->table_no }}">{{ __($keywords['Table'] ?? 'Table') }} -
                                    {{ $table->table_no }}
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="submit" form="callWaiterForm" class="btn base-btn text-white">
                        {{ __($keywords['Call Waiter'] ?? 'Call Waiter') }}
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- call waiter modal end-->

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
    @include('user-front.themes_js')


    <!-- Theme wise Header & Footer js start-->
    @include('user-front.themes_header_footer_js')
    <!-- Theme wise Header & Footer js end-->


    @if ($userCurrentLang?->datepicker_name)
        <script>
            var datepickerpath =
                "{{ asset('assets/tenant/js/i18n/' . $userCurrentLang->datepicker_name . '-' . $userCurrentLang->code . '.js') }}";
            $(function() {

                $.getScript(datepickerpath)
                    .done(function() {

                        $("input.datepicker").datepicker({
                            minDate: 0,
                            dayNames: $.datepicker.regional[currentLang].dayNames,
                            monthNames: $.datepicker.regional[currentLang].monthNames,

                        });
                    })
                    .fail(function() {

                    });

            });
        </script>
    @endif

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

    @if ($userBs->is_facebook_pixel == 1)
        <!-- Meta Pixel Code -->
        <script>
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script',
                'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $userBs->pixel_id }}');
            fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
                src="https://www.facebook.com/tr?id={{ $userBs->pixel_id }}&ev=PageView&noscript=1" /></noscript>
        <!-- End Meta Pixel Code -->
    @endif

    {{-- whatsapp init code --}}
    @if ($userBs->is_whatsapp == 1)
        <script type="text/javascript">
            "use strict";
            var whatsapp_popup = {{ $userBs->whatsapp_popup }};
            var whatsappImg = "{{ asset('assets/front/img/whatsapp.svg') }}";
            $(function() {
                $('#WAButton').floatingWhatsApp({
                    phone: "{{ $userBs->whatsapp_number }}", //WhatsApp Business phone number
                    headerTitle: "{{ $userBs->whatsapp_header_title }}", //Popup Title
                    popupMessage: `{!! !empty($userBs->whatsapp_popup_message) ? nl2br($userBs->whatsapp_popup_message) : '' !!}`, //Popup Message
                    showPopup: whatsapp_popup == 1 ? true : false, //Enables popup display
                    buttonImage: '<img src="' + whatsappImg + '" />', //Button Image
                    position: "left" //Position: left | right

                });
            });
        </script>
    @endif

    @if ($userBs->is_tawkto == 1)
        <!--Start of Tawk.to Script-->
        @php
            $directLink = str_replace('tawk.to', 'embed.tawk.to', $userBs->tawkto_direct_chat_link);
            $directLink = str_replace('chat/', '', $directLink);
        @endphp
        <script type="text/javascript">
            "use strict";
            var Tawk_API = Tawk_API || {},
                Tawk_LoadStart = new Date();
            (function() {
                var s1 = document.createElement("script"),
                    s0 = document.getElementsByTagName("script")[0];
                s1.async = true;
                s1.src = '{{ $directLink }}';
                s1.charset = 'UTF-8';
                s1.setAttribute('crossorigin', '*');
                s0.parentNode.insertBefore(s1, s0);
            })();
        </script>

        <!--End of Tawk.to Script-->
    @endif

    @if (in_array($userBs->theme, $newThemes))
        </div>
    @endif

</body>

</html>
