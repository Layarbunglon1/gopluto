@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
    use App\Models\User\Table;
    use Illuminate\Support\Facades\Auth;
    
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ $userCurrentLang->rtl == 1 ? 'rtl' : ''}}" >

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta-description')">
    <meta name="keywords" content="@yield('meta-keywords')">
    <title>@yield('page-heading') {{ $userBs->website_title !== null ? '|' . ' ' : '' }} {{ $userBs->website_title }}</title>


    <link rel="shortcut icon" href="{{ Uploader::getImageUrl(Constant::WEBSITE_FAVICON, $userBs->favicon, $userBs) }}"
        type="image/png">

    <link rel="stylesheet" href="{{ asset('assets/admin/css/bootstrap.min.css') }}">
    <link type="text/css" rel="stylesheet" href="{{ asset('assets/front/css/qr-plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/qr-menu.css') }}">

    <link rel="stylesheet"
        href="{{ asset('assets/front/css/qr-styles.php?color=' . str_replace('#', '', $userBs->base_color)) }}">
    @if ($userCurrentLang->rtl == 1)
        <link rel="stylesheet" href="{{ asset('assets/front/css/qr-rtl.css') }}">
    @endif

    <script src="{{asset('assets/front/js/jquery.min.js')}}"></script>
    @if ($userBs->is_recaptcha == 1)
        <script type="text/javascript">
            var onloadCallback = function() {
                grecaptcha.render('g-recaptcha', {
                    'sitekey': '{{ $userBs->google_recaptcha_site_key }}'
                });
            };
        </script>
    @endif
    <script type="text/javascript">
        const userChangeLanguageUrl = "{{ route('user.front.change.language', [getParam(), ':lang', 'qr']) }}";
    </script>

    <style>
        @if (empty($showLanguageSwitcher) || $showLanguageSwitcher === false)
        #langForm {
            display: none !important;
        }
        @endif

        @media (max-width: 767.98px) {
            .cart-table,
            .shipping-method,
            .table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .base-btn,
            .form-control,
            .input-group,
            .nice-select {
                width: 100%;
            }

            .header .logo-wrapper img {
                max-width: 100%;
                height: auto;
            }
        }

        .song-request-fab {
            position: fixed;
            right: 18px;
            bottom: 96px;
            z-index: 995;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            max-width: calc(100vw - 36px);
        }

        .song-request-fab.d-none {
            display: none !important;
        }

        .song-request-fab .song-request-trigger {
            width: auto !important;
            min-height: 48px;
            padding: 12px 18px;
            border-radius: 999px;
            box-shadow: 0 18px 34px rgba(0, 0, 0, 0.18);
        }

        .song-request-fab .song-request-dismiss {
            width: 38px;
            min-width: 38px;
            height: 38px;
            min-height: 38px;
            padding: 0;
            border: 0;
            border-radius: 999px;
            background: rgba(17, 24, 39, 0.82);
            color: #fff;
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.18);
        }

        .song-request-fab .song-request-dismiss span {
            font-size: 20px;
            line-height: 1;
        }

        .qr-menu [class*="col-"],
        .qr-menu .row > *,
        .qr-menu .d-flex > *,
        .qr-menu .input-group > *,
        .qr-menu .menu-item,
        .qr-menu .menu-details,
        .qr-menu .content,
        .qr-menu .details,
        .qr-menu .dropdown-menu,
        .qr-menu .modal-content {
            min-width: 0;
        }

        .qr-menu h1,
        .qr-menu h2,
        .qr-menu h3,
        .qr-menu h4,
        .qr-menu h5,
        .qr-menu h6,
        .qr-menu p,
        .qr-menu span,
        .qr-menu a,
        .qr-menu li,
        .qr-menu td,
        .qr-menu th,
        .qr-menu .title,
        .qr-menu .menu-title,
        .qr-menu .item-title,
        .qr-menu .price,
        .qr-menu .qr-page-heading,
        .qr-menu .dropdown-item,
        .qr-menu .nice-select .current,
        .qr-menu .nice-select .option {
            max-width: 100%;
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .qr-menu .btn,
        .qr-menu .base-btn,
        .qr-menu button,
        .qr-menu [type="button"],
        .qr-menu [type="submit"] {
            max-width: 100%;
            white-space: normal;
            text-align: center;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .qr-menu .input-group,
        .qr-menu .dropdown-menu,
        .qr-menu .modal-footer {
            row-gap: 10px;
        }

        @media (max-width: 767.98px) {
            .qr-menu .input-group,
            .qr-menu .modal-footer {
                display: flex;
                width: 100%;
                flex-wrap: wrap;
            }

            .qr-menu .input-group > *,
            .qr-menu .modal-footer > * {
                flex: 1 1 100%;
            }

            .song-request-fab {
                right: 12px;
                bottom: 88px;
                left: auto;
                width: auto;
            }

            .song-request-fab .song-request-trigger {
                max-width: min(240px, calc(100vw - 96px));
            }
        }
    </style>
</head>

<body class="qr-menu">

    <div class="header">
        <div class="container">
            <div class="row no-gutters align-items-center">
                <div class="col-3">
                    <div class="logo-wrapper">
                        @if ($userBs?->logo)
                            <a href="{{ route('user.front.qrmenu', getParam()) }}">
                                <img src="{{ Uploader::getImageUrl(Constant::WEBSITE_LOGO, $userBs->logo, $userBs) }}"
                                    alt="Logo">
                            </a>
                        @else
                            <a class="navbar-brand" href="{{ route('user.front.qrmenu', getParam()) }}">
                                <img src="{{ asset('assets/restaurant/images/logo.png') }}" alt="Logo">
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-9 d-flex justify-content-end">
                    <form id="langForm" action="" class='mr-2'>
                        <select class="form-control form-control-md"
                            onchange="document.getElementById('langForm')
                            .setAttribute('action',userChangeLanguageUrl.replace(':lang',this.value));
                            document.getElementById('langForm').submit()">
                            @foreach ($allLanguageInfos as $lang)
                                <option value="{{ $lang->code }}"
                                    {{ $userCurrentLang->code == $lang->code ? 'selected' : '' }}>
                                    {{ $lang->name }}
                                </option>
                            @endforeach
                        </select>

                    </form>

                    <div class="dropdown">
                        <button class="btn base-btn text-white dropdown-toggle" type="button" id="dropdownMenuButton"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-bars"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                            @if (in_array('Call Waiter', $packagePermissions) && $userBs->qr_call_waiter == 1)
                                <a href="#" class="dropdown-item" data-toggle="modal"
                                    data-target="#callWaiterModal">{{ __($keywords['Call Waiter'] ?? 'Call Waiter') }}
                                </a>
                            @endif
                            @if (session()->has('table') && (int) $userBs->qr_song_request === 1)
                                <a href="#" class="dropdown-item" data-toggle="modal"
                                    data-target="#songRequestModal">Request Lagu
                                </a>
                            @endif
                            @if (Auth::guard('client')->check())
                                <a class="dropdown-item"
                                    href="{{ route('user.client.dashboard', getParam()) }}">{{ $keywords['Dashboard'] ?? __('Dashboard') }}
                                </a>

                                <a class="dropdown-item"
                                    href="{{ route('user.front.qrmenu.logout', getParam()) }}">{{ $keywords['Logout'] ?? __('Logout') }}
                                </a>
                            @else
                                <a class="dropdown-item"
                                    href="{{ route('user.front.qrmenu.login', getParam()) }}">{{ $keywords['Login'] ?? __('Login') }}
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <div class="qr-breadcrumb lazy"
        style="background-image: url('{{ $userBs->breadcrumb ? Uploader::getImageUrl(Constant::WEBSITE_BREADCRUMB, $userBs->breadcrumb, $userBs) : asset('assets/restaurant/images/breadcrum.jpg') }}');background-size:cover;">
        <div class="container">
            <div class="qr-breadcrumb-details">
                <h2>{{ $userBs->website_title }}</h2>
                <small>{{ __($keywords['Working Hours'] ?? 'Working Hours') }}: {{ $userBs->office_time }}</small>
            </div>
            <h4 class="qr-page-heading">
                @yield('page-heading')
            </h4>
        </div>
    </div>

    @yield('content')

    <div class="request-loader">
        <img src="{{ asset('assets/admin/img/loader.gif') }}" alt="">
    </div>

    @if (!empty($packagePermissions) && in_array('Online Order', $packagePermissions))

        <div class="cart-icon">
            <div id="cartQuantity">
                <img src="{{ asset('assets/front/img/static/cart-icon.png') }}" alt="Cart Icon">
                <span class="cart-count">{{ $itemsCount }}</span>
            </div>
        </div>

    @endif

    @includeIf('user-front.qrmenu.partials.qr-cart-sidebar')

    @if (session()->has('table') && (int) $userBs->qr_song_request === 1)
        <div class="song-request-fab" id="songRequestFab">
            <button type="button" class="btn base-btn text-white song-request-trigger" data-toggle="modal"
                data-target="#songRequestModal">
                <i class="fas fa-music mr-2"></i> Request Lagu
            </button>
            <button type="button" class="song-request-dismiss" id="songRequestFabDismiss"
                aria-label="Sembunyikan tombol request lagu">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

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
                        $tables = Table::query()
                            ->where('status', 1)
                            ->where('user_id', $user->id)
                            ->get();
                    @endphp
                    <form id="callWaiterForm" action="{{ route('user.front.call.waiter', getParam()) }}"
                        method="GET">
                        <select class="form-control" name="table" required>
                            <option value="" disabled selected>
                                {{ __($keywords['Select a Table'] ?? 'Select a Table') }}</option>
                            @foreach ($tables as $table)
                                <option value="{{ $table->table_no }}">{{ __($keywords['Table'] ?? 'Table') }}
                                    - {{ $table->table_no }}</option>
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

    @if (session()->has('table') && (int) $userBs->qr_song_request === 1)
        @include('user-front.partials.song-request-modal')
    @endif

    <script>
        const mainurl = "{{ url('/') }}";
        const userCheckoutUrl = "{{ route('user.front.add.cart', [getParam(), ':id']) }}";
        const position = "{{ $userBe->base_currency_symbol_position }}";
        const sessionLang = '{{ $userCurrentLang->code }}';
        const userCurrentLang = '{{ $userCurrentLang->code }}';
        const symbol = "{{ $userBe->base_currency_symbol }}";
        const textPosition = "{{ $userBe->base_currency_text_position }}";
        const currText = "{{ $userBe->base_currency_text }}";
        const select = "{{ __($keywords['Select'] ?? 'Select') }}";
        var demo_mode = "{{ env('DEMO_MODE') }}";
    </script>
    <script src="https://www.google.com/recaptcha/api.js?onload=onloadCallback&render=explicit" async defer></script>

    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="{{ asset('assets/tenant/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/qr-plugins.js') }}"></script>

    <script>
    var datepickerpath = "{{ asset('assets/tenant/js/i18n/'.$userCurrentLang->datepicker_name.'-' . $userCurrentLang->code . '.js') }}";
    </script>

    <script>
        var qrQtyChangeRoute = "{{ route('user.front.qr.qtyChange', getParam()) }}";
        var qrRemoveRoute = "{{ route('user.front.qr.remove', getParam()) }}";
    </script>

    <script src="{{ asset('assets/restaurant/js/custom.js') }}"></script>

    <script src="{{ asset('assets/front/js/qr-cart.js') }}"></script>

    @if (session()->has('table') && (int) $userBs->qr_song_request === 1)
        <script>
            (function() {
                var fab = document.getElementById('songRequestFab');
                var dismissButton = document.getElementById('songRequestFabDismiss');

                if (!fab || !dismissButton) {
                    return;
                }

                var storageKey = 'song-request-fab-hidden-{{ getParam() }}';

                try {
                    if (window.localStorage.getItem(storageKey) === '1') {
                        fab.classList.add('d-none');
                    }
                } catch (error) {
                    // Ignore storage issues and keep the button visible.
                }

                dismissButton.addEventListener('click', function() {
                    fab.classList.add('d-none');

                    try {
                        window.localStorage.setItem(storageKey, '1');
                    } catch (error) {
                        // Ignore storage issues and hide only for the current page.
                    }
                });
            })();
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

    @yield('script')
</body>

</html>
