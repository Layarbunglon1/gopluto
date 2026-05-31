@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content='width=device-width, initial-scale=1.0, shrink-to-fit=no' name='viewport' />
    <title>{{ $bs->website_title }} - {{ __('User Dashboard') }}</title>
    <link rel="icon" href="{{ Uploader::getImageUrl(Constant::WEBSITE_FAVICON, $userBs->favicon, $userBs) }}" >

    @includeif('user.partials.styles')
    @php
        $user = getRootUser();
        $setLang = App\Models\User\Language::query()
            ->where('code', request()->input('language'))
            ->where('user_id', $user->id)
            ->first();
    @endphp
    @if (!empty($setLang) && $setLang->rtl == 1)
        <style>
            #editModal form input,
            #editModal form textarea,
            #editModal form select {
                direction: rtl;
            }

            #editModal form .note-editor.note-frame .note-editing-area .note-editable {
                direction: rtl;
                text-align: right;
            }
        </style>
    @endif
    <style>
        :root {
            --user-surface-bg: linear-gradient(180deg, #fcf8ff 0%, #f8f3ff 45%, #fff7f0 100%);
            --user-surface-card: #ffffff;
            --user-text-strong: #251442;
            --user-text-soft: #7a6f92;
            --user-border-soft: rgba(139, 92, 246, 0.14);
            --user-shadow-soft: 0 20px 55px rgba(91, 33, 182, 0.12);
            --user-accent-start: #6d28d9;
            --user-accent-mid: #a855f7;
            --user-accent-end: #fb923c;
            --user-accent-deep: #4c1d95;
            --user-accent-soft: #f3e8ff;
            --user-accent-soft-strong: #ede9fe;
            --user-orange-soft: #fff1e6;
            --user-orange-deep: #ea580c;
            --user-table-head: linear-gradient(180deg, #fbf5ff 0%, #f8edff 100%);
            --user-card-highlight: linear-gradient(135deg, rgba(109, 40, 217, 0.96) 0%, rgba(168, 85, 247, 0.92) 58%, rgba(251, 146, 60, 0.92) 100%);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background: radial-gradient(circle at top, rgba(168, 85, 247, 0.14), transparent 34%), radial-gradient(circle at bottom right, rgba(251, 146, 60, 0.12), transparent 28%), var(--user-surface-bg);
            color: var(--user-text-strong);
        }

        .wrapper {
            min-height: 100vh;
        }

        .main-panel {
            background: transparent;
        }

        .content {
            position: relative;
            min-height: calc(100vh - 148px);
            padding-bottom: 12px;
        }

        .page-inner {
            position: relative;
            padding-top: 20px;
            padding-bottom: 28px;
        }

        .page-inner > * {
            animation: pageFadeUp 0.55s ease both;
        }

        .page-inner > *:nth-child(2) {
            animation-delay: 0.06s;
        }

        .page-inner > *:nth-child(3) {
            animation-delay: 0.12s;
        }

        .page-inner > *:nth-child(4) {
            animation-delay: 0.18s;
        }

        .page-inner > *:nth-child(5) {
            animation-delay: 0.24s;
        }

        .page-header {
            margin-bottom: 18px;
        }

        .page-title {
            color: var(--user-text-strong);
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            color: var(--user-text-strong);
            letter-spacing: -0.02em;
        }

        .text-muted,
        .text-secondary,
        small,
        .form-text {
            color: var(--user-text-soft) !important;
        }

        .breadcrumbs {
            margin-top: 8px;
        }

        .breadcrumbs a,
        .breadcrumbs span,
        .breadcrumbs i {
            color: #8b73b6;
        }

        .card {
            border: 1px solid var(--user-border-soft);
            box-shadow: var(--user-shadow-soft);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 24px 60px rgba(109, 40, 217, 0.14);
            border-color: rgba(168, 85, 247, 0.18);
        }

        .main-header {
            margin: 12px 16px 0;
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.9);
            box-shadow: 0 18px 44px rgba(109, 40, 217, 0.08);
            backdrop-filter: blur(12px);
            overflow: hidden;
        }

        .main-header .logo-header,
        .main-header .navbar-header {
            background: transparent !important;
        }

        .main-header .logo-header {
            border-right: 1px solid rgba(139, 92, 246, 0.08);
        }

        .main-header .navbar-toggler,
        .main-header .topbar-toggler,
        .main-header .btn-toggle {
            position: relative;
            width: 48px;
            height: 48px;
            min-width: 48px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(168, 85, 247, 0.14);
            border-radius: 16px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.96) 0%, rgba(248, 239, 255, 0.96) 68%, rgba(255, 242, 232, 0.94) 100%) !important;
            box-shadow: 0 14px 28px rgba(109, 40, 217, 0.1);
            overflow: hidden;
        }

        .main-header .navbar-toggler::before,
        .main-header .topbar-toggler::before,
        .main-header .btn-toggle::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(109, 40, 217, 0.14) 0%, rgba(251, 146, 60, 0.12) 100%);
            opacity: 0;
            transition: opacity 0.22s ease;
        }

        .main-header .navbar-toggler,
        .main-header .topbar-toggler,
        .main-header .btn-toggle,
        .main-header .btn-round,
        .main-header .profile-pic {
            border-radius: 14px;
        }

        .main-header .navbar-toggler,
        .main-header .topbar-toggler,
        .main-header .btn-toggle {
            color: var(--user-accent-start);
            background: rgba(243, 232, 255, 0.7);
        }

        .main-header .navbar-toggler:hover,
        .main-header .topbar-toggler:hover,
        .main-header .btn-toggle:hover,
        .main-header .navbar-toggler:focus,
        .main-header .topbar-toggler:focus,
        .main-header .btn-toggle:focus {
            transform: translateY(-1px) scale(1.02);
            border-color: rgba(168, 85, 247, 0.24);
            box-shadow: 0 18px 32px rgba(109, 40, 217, 0.16);
            outline: none;
        }

        .main-header .navbar-toggler:hover::before,
        .main-header .topbar-toggler:hover::before,
        .main-header .btn-toggle:hover::before,
        .main-header .navbar-toggler:focus::before,
        .main-header .topbar-toggler:focus::before,
        .main-header .btn-toggle:focus::before {
            opacity: 1;
        }

        .main-header .navbar-toggler i,
        .main-header .topbar-toggler i,
        .main-header .btn-toggle i,
        .main-header .navbar-toggler .navbar-toggler-icon,
        .main-header .btn-toggle .icon-menu {
            position: relative;
            z-index: 1;
            font-size: 1.1rem;
            color: var(--user-accent-start);
            transition: transform 0.22s ease, color 0.22s ease;
        }

        .main-header .navbar-toggler:hover i,
        .main-header .topbar-toggler:hover i,
        .main-header .btn-toggle:hover i,
        .main-header .navbar-toggler:focus i,
        .main-header .topbar-toggler:focus i,
        .main-header .btn-toggle:focus i {
            color: var(--user-accent-deep);
            transform: scale(1.08);
        }

        .main-header .topbar-toggler.more {
            margin-left: 8px;
        }

        .main-header .nav-toggle {
            margin-left: 8px;
        }

        .main-header .navbar-toggler-icon {
            width: auto;
            height: auto;
        }

        .main-header .profile-pic .avatar-img,
        .sidebar .user .avatar-img {
            border: 2px solid rgba(168, 85, 247, 0.18);
            box-shadow: 0 10px 24px rgba(109, 40, 217, 0.12);
        }

        .dropdown-menu,
        .dropdown-user,
        .modal-content {
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 20px;
            box-shadow: 0 24px 60px rgba(109, 40, 217, 0.14);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(14px);
        }

        .modal-header,
        .modal-footer,
        .dropdown-divider {
            border-color: rgba(139, 92, 246, 0.08) !important;
        }

        .sidebar {
            margin: 12px 0 16px 16px;
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.95) 0%, rgba(250, 244, 255, 0.94) 100%) !important;
            box-shadow: 0 22px 50px rgba(109, 40, 217, 0.1);
            overflow: hidden;
        }

        .sidebar .sidebar-wrapper,
        .sidebar .sidebar-content {
            background: transparent !important;
        }

        .sidebar .user {
            margin: 14px;
            padding: 14px;
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(109, 40, 217, 0.08) 0%, rgba(251, 146, 60, 0.1) 100%);
        }

        .sidebar .user .info a,
        .sidebar .user .user-level,
        .sidebar .nav > li > a,
        .sidebar .nav .sub-item,
        .sidebar .nav p {
            color: var(--user-text-strong) !important;
        }

        .sidebar .sidebar-search {
            background: linear-gradient(180deg, #fff 0%, #faf3ff 100%) !important;
            border: 1px solid rgba(139, 92, 246, 0.12) !important;
        }

        .sidebar .nav {
            gap: 4px;
        }

        .sidebar .nav .nav-item {
            margin: 0 10px;
        }

        .sidebar .nav .nav-item > a {
            border-radius: 16px;
            transition: transform 0.22s ease, background 0.22s ease, box-shadow 0.22s ease;
        }

        .sidebar .nav .nav-item > a i {
            color: var(--user-accent-start);
        }

        .sidebar .nav .nav-item.active > a,
        .sidebar .nav .nav-item > a:hover,
        .sidebar .nav .nav-item .collapse.show ~ a {
            background: linear-gradient(135deg, rgba(109, 40, 217, 0.96) 0%, rgba(168, 85, 247, 0.94) 68%, rgba(251, 146, 60, 0.92) 100%) !important;
            box-shadow: 0 16px 28px rgba(109, 40, 217, 0.18);
            transform: translateX(2px);
        }

        .sidebar .nav .nav-item.active > a i,
        .sidebar .nav .nav-item.active > a p,
        .sidebar .nav .nav-item > a:hover i,
        .sidebar .nav .nav-item > a:hover p,
        .sidebar .nav .nav-item.active > a .caret,
        .sidebar .nav .nav-item > a:hover .caret {
            color: #fff !important;
        }

        .sidebar .nav-collapse li a,
        .sidebar .nav-collapse li .sub-item {
            border-radius: 12px;
        }

        .sidebar .nav-collapse li.active > a,
        .sidebar .nav-collapse li a:hover {
            background: rgba(109, 40, 217, 0.08) !important;
            color: var(--user-accent-start) !important;
        }

        .alert {
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 18px;
            box-shadow: 0 12px 28px rgba(109, 40, 217, 0.06);
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(255, 245, 236, 0.98) 0%, rgba(255, 238, 219, 0.96) 100%);
            color: #9a3412;
            border-color: rgba(251, 146, 60, 0.2);
        }

        .alert.border-left.border-primary,
        .alert-primary,
        .alert-info {
            background: linear-gradient(135deg, rgba(248, 241, 255, 0.98) 0%, rgba(255, 244, 235, 0.94) 100%);
            border-color: rgba(168, 85, 247, 0.18) !important;
        }

        .card-stats {
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(139, 92, 246, 0.12);
            border-radius: 24px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(251, 245, 255, 0.96) 100%) !important;
            box-shadow: 0 20px 46px rgba(109, 40, 217, 0.1);
        }

        .card-stats::after {
            content: "";
            position: absolute;
            right: -44px;
            top: -44px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(168, 85, 247, 0.16) 0%, rgba(251, 146, 60, 0.12) 65%, transparent 70%);
        }

        .card-stats .card-body {
            position: relative;
            z-index: 1;
        }

        .card-stats .icon-big {
            width: 72px;
            height: 72px;
            margin: 0 auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(109, 40, 217, 0.94) 0%, rgba(168, 85, 247, 0.92) 72%, rgba(251, 146, 60, 0.9) 100%);
            color: #fff !important;
            box-shadow: 0 18px 30px rgba(109, 40, 217, 0.18);
        }

        .card-stats .card-category {
            color: var(--user-text-soft);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-size: 0.76rem;
        }

        .card-stats .card-title,
        .card-stats .numbers {
            color: var(--user-text-strong);
        }

        .list-group-item {
            border-color: rgba(139, 92, 246, 0.08);
        }

        .btn {
            border-radius: 14px;
            font-weight: 700;
            letter-spacing: 0.01em;
            transition: transform 0.22s ease, box-shadow 0.22s ease, opacity 0.22s ease, border-color 0.22s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary,
        .bg-primary {
            border-color: transparent !important;
            background: linear-gradient(135deg, var(--user-accent-start) 0%, var(--user-accent-mid) 100%) !important;
            box-shadow: 0 16px 32px rgba(109, 40, 217, 0.22);
        }

        .btn-primary:hover,
        .btn-primary:focus {
            box-shadow: 0 18px 36px rgba(109, 40, 217, 0.28) !important;
        }

        .btn-success,
        .badge-success {
            border-color: transparent !important;
            background: linear-gradient(135deg, var(--user-accent-end) 0%, var(--user-orange-deep) 100%) !important;
            box-shadow: 0 16px 32px rgba(234, 88, 12, 0.18);
        }

        .btn-outline-primary {
            color: var(--user-accent-start) !important;
            border-color: rgba(139, 92, 246, 0.28) !important;
            background: rgba(243, 232, 255, 0.72) !important;
        }

        .btn-outline-primary:hover,
        .btn-outline-primary:focus {
            color: #fff !important;
            border-color: transparent !important;
            background: linear-gradient(135deg, var(--user-accent-start) 0%, var(--user-accent-mid) 100%) !important;
        }

        .btn-outline-secondary,
        .btn-light {
            color: var(--user-text-strong) !important;
            border-color: rgba(123, 97, 170, 0.14) !important;
            background: rgba(255, 255, 255, 0.82) !important;
        }

        .btn-warning {
            color: #fff !important;
            border-color: transparent !important;
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%) !important;
        }

        .btn i,
        .input-group-text i,
        .footer-link-list a i,
        .breadcrumbs i,
        .page-title i {
            filter: drop-shadow(0 2px 10px rgba(109, 40, 217, 0.16));
        }

        .form-control,
        .custom-select,
        input[type='text'],
        input[type='email'],
        input[type='number'],
        input[type='search'],
        select,
        textarea {
            min-height: 46px;
            border-radius: 14px !important;
            border: 1px solid rgba(139, 92, 246, 0.16) !important;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(251, 245, 255, 0.98) 100%) !important;
            color: var(--user-text-strong) !important;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: border-color 0.22s ease, box-shadow 0.22s ease, transform 0.22s ease;
        }

        textarea {
            min-height: 120px;
        }

        .form-control:focus,
        .custom-select:focus,
        input:focus,
        select:focus,
        textarea:focus {
            border-color: rgba(168, 85, 247, 0.46) !important;
            box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.12) !important;
            transform: translateY(-1px);
        }

        .input-group-text {
            border-radius: 14px !important;
            border: 1px solid rgba(139, 92, 246, 0.16) !important;
            background: linear-gradient(135deg, rgba(109, 40, 217, 0.1) 0%, rgba(251, 146, 60, 0.14) 100%) !important;
            color: var(--user-accent-start) !important;
        }

        label,
        .form-group label {
            color: var(--user-text-strong);
            font-weight: 700;
        }

        .table {
            border-collapse: separate;
            border-spacing: 0;
            overflow: hidden;
        }

        .table thead th {
            border-top: 0;
            border-bottom: 1px solid rgba(139, 92, 246, 0.12) !important;
            background: var(--user-table-head);
            color: var(--user-accent-deep);
            font-weight: 800;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            font-size: 0.78rem;
        }

        .table td {
            border-color: rgba(139, 92, 246, 0.08) !important;
            color: var(--user-text-strong);
            vertical-align: middle;
        }

        .table tbody tr {
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .table tbody tr:hover {
            background: linear-gradient(180deg, rgba(248, 241, 255, 0.9) 0%, rgba(255, 246, 238, 0.9) 100%);
        }

        .badge,
        .status-badge,
        .nav-pills .nav-link,
        .selectgroup-button {
            border-radius: 999px !important;
        }

        .badge-primary,
        .nav-pills .nav-link.active,
        .selectgroup-input:checked + .selectgroup-button {
            background: linear-gradient(135deg, var(--user-accent-start) 0%, var(--user-accent-mid) 100%) !important;
            border-color: transparent !important;
            color: #fff !important;
            box-shadow: 0 12px 26px rgba(109, 40, 217, 0.2);
        }

        .badge-warning,
        .badge-danger,
        .badge-secondary {
            border: 0 !important;
        }

        .badge-warning {
            background: linear-gradient(135deg, #fb923c 0%, #f97316 100%) !important;
            color: #fff !important;
        }

        .badge-danger {
            background: linear-gradient(135deg, #f472b6 0%, #ec4899 100%) !important;
            color: #fff !important;
        }

        .pagination .page-link {
            border-radius: 12px;
            border: 1px solid rgba(139, 92, 246, 0.12);
            color: var(--user-accent-start);
            background: rgba(255, 255, 255, 0.88);
        }

        .pagination .active .page-link,
        .pagination .page-link:hover {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--user-accent-start) 0%, var(--user-accent-mid) 100%);
            box-shadow: 0 12px 22px rgba(109, 40, 217, 0.18);
        }

        .footer.footer-pro {
            position: relative;
            margin: 0 16px 16px;
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(76, 29, 149, 0.98) 0%, rgba(109, 40, 217, 0.95) 56%, rgba(249, 115, 22, 0.92) 100%);
            box-shadow: 0 20px 44px rgba(91, 33, 182, 0.2);
            overflow: hidden;
        }

        .footer.footer-pro::before,
        .footer.footer-pro::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            pointer-events: none;
        }

        .footer.footer-pro::before {
            width: 180px;
            height: 180px;
            top: -96px;
            right: -64px;
        }

        .footer.footer-pro::after {
            width: 120px;
            height: 120px;
            bottom: -66px;
            left: -28px;
        }

        .footer.footer-pro .container-fluid {
            position: relative;
            z-index: 1;
            padding: 22px 24px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr);
            gap: 16px;
            align-items: center;
        }

        .footer-brand h5,
        .footer-links h6 {
            margin: 0 0 10px;
            color: #f8fafc;
            font-weight: 800;
        }

        .footer-brand p {
            margin: 0;
            color: rgba(226, 232, 240, 0.82);
            line-height: 1.65;
        }

        .footer-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 12px;
            padding: 7px 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .footer-link-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .footer-link-list a {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
            color: rgba(255, 255, 255, 0.86);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .footer-link-list a:hover {
            color: #ffffff;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.14);
        }

        .request-loader {
            animation: pulseFloat 1.8s ease-in-out infinite;
        }

        .footer-bottom {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.14);
            color: rgba(226, 232, 240, 0.78);
            font-size: 0.88rem;
        }

        @keyframes pageFadeUp {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulseFloat {
            0%, 100% {
                transform: translateY(0);
                opacity: 1;
            }

            50% {
                transform: translateY(-4px);
                opacity: 0.86;
            }
        }

        @media (max-width: 991.98px) {
            .main-header {
                margin: 12px 12px 0;
                border-radius: 18px;
            }

            .sidebar {
                margin: 12px;
                border-radius: 20px;
            }

            .main-header .container-fluid {
                padding-left: 12px;
                padding-right: 12px;
            }

            .main-header .navbar-nav.topbar-nav {
                width: 100%;
                gap: 10px;
                align-items: stretch !important;
            }

            .main-header .navbar-nav.topbar-nav > li,
            .main-header .navbar-nav.topbar-nav > form,
            .main-header .navbar-nav.topbar-nav .btn,
            .main-header .navbar-nav.topbar-nav .selectgroup,
            .main-header .navbar-nav.topbar-nav .profile-pic {
                width: 100%;
            }

            .main-header .navbar-nav.topbar-nav .btn-round,
            .main-header .navbar-nav.topbar-nav .btn-secondary,
            .main-header .navbar-nav.topbar-nav .profile-pic {
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .wrapper.sidebar_minimize .sidebar,
            .wrapper.sidebar_minimize_hover .sidebar,
            .sidebar {
                max-width: 100%;
            }

            .sidebar .nav-collapse,
            .sidebar .collapse,
            .sidebar .nav-item a,
            .sidebar .sub-item,
            .sidebar p {
                white-space: normal;
                word-break: break-word;
            }

            .page-inner {
                padding-left: 12px;
                padding-right: 12px;
            }

            .footer.footer-pro {
                margin: 0 12px 12px;
                border-radius: 18px;
            }

            .footer.footer-pro .container-fluid {
                padding: 18px;
            }

            .footer-grid {
                grid-template-columns: 1fr;
                gap: 14px;
            }

            .table-responsive,
            .table {
                overflow-x: auto;
            }
        }

        @media (max-width: 767.98px) {
            .main-header .logo-header,
            .main-header .nav-toggle {
                width: auto;
            }

            .main-header .logo-header .logo img {
                max-width: 110px;
                height: auto;
            }

            .main-header .navbar-nav.topbar-nav > li,
            .main-header .navbar-nav.topbar-nav > form {
                margin-right: 0 !important;
            }

            .content,
            .page-inner {
                padding-top: 12px;
            }

            .footer-bottom {
                flex-direction: column;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            .page-inner > *,
            .btn {
                animation: none !important;
                transition: none !important;
                transform: none !important;
            }
        }
    </style>
    

</head>

<body @if (request()->cookie('user-theme') == 'dark') data-background-color="dark" @endif>
    <div class="wrapper @yield('sidebar')">

  
        @includeif('user.partials.top-navbar')

        @includeif('user.partials.side-navbar')

        <div class="main-panel">
            <div class="content">
                <div class="page-inner">
                    @yield('content')
                </div>
            </div>
            @includeif('user.partials.footer')
        </div>

    </div>
    @includeif('user.partials.scripts')
  
    <div class="request-loader">
        <img src="{{ asset('assets/admin/img/loader.gif') }}" alt="">
    </div>
 
</body>

</html>
