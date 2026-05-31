@php
    use App\Models\User\Product;
    use Illuminate\Support\Facades\Auth;
@endphp
@extends('user.layout')

@section('sidebar', 'overlay-sidebar')

@section('styles')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/calculator.min.css') }}">
    <style>
        .main-panel,
        .main-panel .content,
        .main-panel .page-inner {
            overflow: visible;
        }

        .pos-shell {
            display: grid;
            gap: 18px;
        }

        .pos-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 24px;
            color: #fff;
            background: linear-gradient(135deg, var(--user-accent-deep) 0%, var(--user-accent-start) 38%, var(--user-accent-mid) 70%, var(--user-accent-end) 100%);
            box-shadow: 0 20px 52px rgba(109, 40, 217, 0.24);
        }

        .pos-hero::after {
            content: "";
            position: absolute;
            inset: auto -60px -70px auto;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);
        }

        .pos-hero-content,
        .pos-hero-stats {
            position: relative;
            z-index: 1;
        }

        .pos-hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .pos-hero h2 {
            margin: 14px 0 8px;
            font-size: clamp(1.9rem, 3vw, 2.6rem);
            font-weight: 800;
        }

        .pos-hero p {
            max-width: 720px;
            margin: 0;
            color: rgba(255, 255, 255, 0.88);
            font-size: 1rem;
        }

        .pos-hero-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .pos-stat {
            padding: 14px 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
        }

        .pos-stat-label {
            display: block;
            margin-bottom: 6px;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.76);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .pos-stat-value {
            display: block;
            font-size: 1.05rem;
            font-weight: 700;
        }

        .pos-panel {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
            overflow: hidden;
        }

        .pos-panel .card-body,
        .pos-panel .card-footer,
        .pos-panel .card-header {
            padding: 18px;
        }

        .pos-search-card {
            margin-bottom: 18px;
            border-radius: 20px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }

        .pos-search-card .input-group-text {
            border: 0;
            background: linear-gradient(135deg, rgba(109, 40, 217, 0.12) 0%, rgba(251, 146, 60, 0.12) 100%);
            color: var(--user-accent-start);
        }

        .pos-search-card .form-control {
            border: 0;
            background: linear-gradient(180deg, #fff 0%, #faf3ff 100%);
            min-height: 52px;
            font-size: 0.98rem;
        }

        .pos-search-card .form-control:focus {
            box-shadow: none;
            background: linear-gradient(180deg, #fff 0%, #f6ecff 100%);
        }

        .pos-panel-title {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .pos-panel-title h4,
        .pos-panel-title h5,
        .pos-panel-title h6 {
            margin: 0;
            font-weight: 800;
        }

        .pos-panel-subtitle {
            margin: 4px 0 0;
            color: #64748b;
            font-size: 0.9rem;
        }

        .pos-shortcut-hint {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }

        .pos-shortcut-hint span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(109, 40, 217, 0.1);
            color: var(--user-accent-start);
            font-size: 0.76rem;
            font-weight: 700;
        }

        .pos-chip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(251, 146, 60, 0.14);
            color: var(--user-orange-deep);
            font-size: 0.82rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .pos-categories-scroll {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            padding-bottom: 6px;
            -webkit-overflow-scrolling: touch;
        }

        .pos-categories-scroll::-webkit-scrollbar {
            height: 6px;
        }

        .pos-categories-scroll::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.7);
            border-radius: 999px;
        }

        .pos-categories .nav {
            display: flex;
            flex-wrap: nowrap;
            gap: 10px;
            width: max-content;
            min-width: 100%;
            padding: 2px 2px 2px;
            scroll-snap-type: x proximity;
        }

        .pos-categories .nav-link {
            display: inline-flex;
            align-items: center;
            justify-content: flex-start;
            gap: 8px;
            flex: 0 0 auto;
            min-width: max-content;
            border-radius: 16px;
            padding: 11px 14px !important;
            font-weight: 700;
            color: #475569;
            background: #ffffff;
            border: 1px solid rgba(168, 85, 247, 0.14);
            box-shadow: 0 10px 22px rgba(109, 40, 217, 0.06);
            white-space: nowrap;
            line-height: 1;
            scroll-snap-align: start;
            transition: all 0.2s ease;
        }

        .pos-categories .nav-link:hover,
        .pos-categories .nav-link.active {
            color: #fff;
            border-color: transparent;
            background: linear-gradient(135deg, var(--user-accent-start) 0%, var(--user-accent-mid) 72%, var(--user-accent-end) 100%);
            box-shadow: 0 16px 30px rgba(109, 40, 217, 0.16);
        }

        .pos-categories .nav-link:hover .pos-category-icon,
        .pos-categories .nav-link.active .pos-category-icon {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }

        .pos-category-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 999px;
            background: #f8fafc;
            color: #64748b;
            font-size: 0.72rem;
            flex: 0 0 24px;
        }

        .pos-category-label {
            display: inline-flex;
            align-items: center;
            font-size: 0.84rem;
            font-weight: 700;
            line-height: 1;
        }

        .pos-categories .nav-link.active,
        .pos-categories .nav-link:hover {
            color: #fff;
            background: linear-gradient(135deg, #6d5dfc 0%, #5b5ce6 100%);
            border-color: transparent;
            box-shadow: 0 14px 28px rgba(109, 93, 252, 0.26);
        }

        .pos-categories .nav-link.active .pos-category-icon,
        .pos-categories .nav-link:hover .pos-category-icon {
            background: rgba(255, 255, 255, 0.18);
            color: #fff;
        }

        a.single-pos-item.pos-product-card {
            display: flex !important;
            flex-direction: column;
            position: relative;
            height: 100%;
            padding: 14px 14px 16px;
            border-radius: 22px;
            background: #ffffff;
            border: 1px solid #eef2f9;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.06);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        a.single-pos-item.pos-product-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 36px rgba(15, 23, 42, 0.1);
            border-color: rgba(109, 93, 252, 0.22);
        }

        .pos-product-favorite {
            position: absolute;
            top: 12px;
            right: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 999px;
            background: #ffffff;
            color: #c0cad8;
            box-shadow: 0 8px 18px rgba(15, 23, 42, 0.08);
            z-index: 1;
        }

        .pos-product-thumb {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 138px;
            margin-bottom: 12px;
            border-radius: 18px;
            background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
            overflow: hidden;
        }

        .pos-product-thumb img {
            width: 124px;
            height: 124px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: none;
        }

        .pos-product-title {
            margin: 0 0 8px;
            color: #0f172a;
            font-size: 0.95rem;
            font-weight: 800;
            line-height: 1.45;
            min-height: 42px;
            text-align: left !important;
        }

        .pos-product-price {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 8px;
            margin: auto 0 0;
            color: #0f766e;
            font-size: 0.98rem;
            font-weight: 800;
            text-align: left !important;
        }

        .pos-product-price del {
            display: inline-block;
            margin-left: 4px;
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pos-product-price-text {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .pos-product-old-price {
            line-height: 1;
        }

        .pos-product-add {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: linear-gradient(135deg, #6d5dfc 0%, #5b5ce6 100%);
            color: #fff;
            font-size: 1rem;
            font-weight: 900;
            box-shadow: 0 12px 22px rgba(109, 93, 252, 0.28);
            flex: 0 0 30px;
        }

        .pos-form-grid {
            display: grid;
            gap: 14px;
        }

        .pos-order-rail {
            position: sticky;
            top: 88px;
        }

        .pos-mini-summary {
            display: grid;
            gap: 10px;
            padding: 14px;
            border-radius: 18px;
            background: linear-gradient(180deg, #f8fafc 0%, #eef6ff 100%);
            border: 1px solid #dbeafe;
        }

        .pos-mini-summary-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            color: #334155;
            font-weight: 700;
        }

        .pos-mini-summary-row strong {
            color: #0f172a;
            font-size: 1.05rem;
        }

        .pos-choice-group {
            display: grid;
            gap: 10px;
        }

        .pos-choice-pills {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .pos-choice-pill {
            display: inline-flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            width: 100%;
            min-height: 58px;
            padding: 12px 14px;
            border: 1px solid #e4e9f3;
            border-radius: 16px;
            background: #fff;
            color: #0f172a;
            font-weight: 700;
            text-align: left;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            transition: all 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            cursor: pointer;
        }

        .pos-choice-main {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            flex: 1 1 auto;
        }

        .pos-choice-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 26px;
            height: 26px;
            border-radius: 999px;
            background: #f8fafc;
            color: #667085;
            font-size: 0.78rem;
            flex: 0 0 26px;
            transition: inherit;
        }

        .pos-choice-label {
            display: inline-flex;
            align-items: center;
            min-width: 0;
            font-size: 0.92rem;
            font-weight: 800;
            line-height: 1.35;
        }

        .pos-choice-check {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 18px;
            height: 18px;
            border-radius: 999px;
            border: 1.5px solid #d6ddea;
            background: #fff;
            color: transparent;
            font-size: 0.58rem;
            flex: 0 0 18px;
            transition: inherit;
        }

        .pos-choice-pill:hover,
        .pos-choice-pill.active {
            border-color: #8b80ff;
            background: linear-gradient(180deg, #fcfbff 0%, #f7f5ff 100%);
            color: #5b5ce6;
            box-shadow: 0 14px 30px rgba(91, 92, 230, 0.12);
        }

        .pos-choice-pill.active .pos-choice-icon {
            background: linear-gradient(135deg, #7c6cff 0%, #5b5ce6 100%);
            color: #fff;
            box-shadow: 0 10px 18px rgba(91, 92, 230, 0.22);
        }

        .pos-choice-pill.active .pos-choice-check {
            border-color: #6d5dfc;
            background: #6d5dfc;
            color: #fff;
        }

        .pos-choice-pill:hover .pos-choice-icon {
            border-color: transparent;
        }

        .pos-choice-pill:hover .pos-choice-check {
            border-color: #b7bff9;
        }

        .pos-native-select {
            position: absolute;
            opacity: 0;
            pointer-events: none;
            width: 1px;
            height: 1px;
        }

        .pos-section-card {
            border: 1px solid #e6ebf5;
            border-radius: 24px;
            background: #fff;
            overflow: hidden;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.05);
        }

        .pos-section-toggle {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 22px 22px 18px;
            border: 0;
            background: transparent;
            color: #0f172a;
            font-weight: 800;
            text-align: left;
        }

        .pos-section-heading {
            display: block;
            font-size: 0.96rem;
            font-weight: 800;
            line-height: 1.3;
        }

        .pos-section-toggle small {
            display: block;
            margin-top: 8px;
            color: #667085;
            font-size: 0.84rem;
            font-weight: 500;
            line-height: 1.45;
        }

        .pos-section-toggle i {
            transition: transform 0.2s ease;
            color: #0f172a;
            font-size: 1rem;
        }

        .pos-section-card.open .pos-section-toggle i {
            transform: rotate(180deg);
        }

        .pos-section-body {
            display: none;
            padding: 0 22px 22px;
            border-top: 1px solid #eef2f7;
        }

        .pos-section-card.open .pos-section-body {
            display: block;
        }

        .pos-service-fields {
            display: grid;
            gap: 18px;
        }

        .pos-finance-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .pos-textarea {
            min-height: 96px;
            resize: vertical;
        }

        .pos-inline-tip {
            display: flex;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 20px;
            background: linear-gradient(180deg, #fffaf5 0%, #fff7ed 100%);
            color: #9a3412;
            font-size: 0.92rem;
            line-height: 1.55;
            border: 1px solid #ffedd5;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.85);
        }

        .pos-inline-tip i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 999px;
            color: #f97316;
            background: #fff;
            box-shadow: 0 8px 18px rgba(249, 115, 22, 0.12);
            flex: 0 0 30px;
        }

        .pos-inline-tip span {
            flex: 1 1 auto;
        }

        .pos-checkout-footer {
            display: grid;
            gap: 14px;
            position: relative;
            z-index: 1;
        }

        .pos-checkout-footer .btn {
            min-height: 64px;
            border-radius: 22px;
            font-size: 1rem;
            font-weight: 800;
            box-shadow: 0 16px 34px rgba(15, 23, 42, 0.08);
        }

        .pos-cash-panel {
            display: none;
            gap: 12px;
            padding: 14px;
            border-radius: 18px;
            background: linear-gradient(180deg, #ecfdf5 0%, #f0fdf4 100%);
            border: 1px solid #bbf7d0;
        }

        .pos-cash-panel.active {
            display: grid;
        }

        .pos-cash-quick {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .pos-cash-quick button {
            min-height: 42px;
            border: 1px solid #86efac;
            border-radius: 12px;
            background: #fff;
            color: #166534;
            font-weight: 800;
        }

        .pos-cash-change {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .pos-cash-box {
            padding: 12px 14px;
            border-radius: 14px;
            background: #fff;
            border: 1px solid #bbf7d0;
        }

        .pos-cash-box span {
            display: block;
            margin-bottom: 6px;
            color: #166534;
            font-size: 0.82rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .pos-cash-box strong {
            display: block;
            color: #14532d;
            font-size: 1.15rem;
            font-weight: 800;
        }

        .pos-form-card label {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 10px;
            font-size: 0.92rem;
        }

        .pos-form-card {
            overflow: visible;
        }

        .pos-form-card .card-body,
        .pos-form-card .card-footer {
            overflow: visible;
        }

        .pos-form-card .form-control,
        .pos-form-card .select2-container--default .select2-selection--single {
            min-height: 62px;
            border-radius: 20px;
            border-color: #dde5f1;
            background: #fff;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8), 0 10px 22px rgba(15, 23, 42, 0.04);
        }

        .pos-form-card .select2-container--default .select2-selection--single {
            display: flex;
            align-items: center;
            padding: 8px 16px;
        }

        .pos-form-card .form-control {
            padding: 16px 18px;
            color: #0f172a;
            font-size: 0.96rem;
        }

        .pos-form-card .form-control::placeholder {
            color: #98a2b3;
        }

        .pos-form-card .form-control:disabled,
        .pos-form-card .form-control[disabled] {
            background: #fff;
            color: #98a2b3;
            opacity: 1;
        }

        .pos-field-shell {
            position: relative;
        }

        .pos-field-icon {
            position: absolute;
            top: 50%;
            left: 18px;
            transform: translateY(-50%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 28px;
            color: #8b80ff;
            font-size: 1.12rem;
            z-index: 2;
            pointer-events: none;
        }

        .pos-field-shell .form-control {
            padding-left: 60px;
        }

        .pos-field-shell.trailing-icon .form-control {
            padding-left: 24px;
            padding-right: 72px;
        }

        .pos-field-shell.trailing-icon .pos-field-icon {
            left: auto;
            right: 18px;
            color: #8b80ff;
            background: linear-gradient(180deg, #f6f7fb 0%, #eef2f8 100%);
            border-radius: 14px;
            width: 44px;
            height: 44px;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }

        .pos-field-shell .select2-container {
            width: 100% !important;
        }

        .pos-field-shell .select2-container--default .select2-selection--single {
            padding-left: 58px;
        }

        .pos-field-shell .select2-container--default .select2-selection--single .select2-selection__rendered {
            color: #0f172a;
            line-height: 1.4;
            padding-left: 0;
            padding-right: 28px;
        }

        .pos-field-shell .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 100%;
            right: 16px;
        }

        .pos-field-shell .select2-container--default .select2-selection--single .select2-selection__arrow b {
            border-color: #667085 transparent transparent transparent;
            border-width: 7px 6px 0 6px;
            margin-left: -6px;
            margin-top: -3px;
        }

        .pos-field-note {
            display: block;
            margin-top: 12px;
            color: #c2410c !important;
            font-size: 0.86rem;
            font-weight: 500;
        }

        .pos-form-card .text-warning,
        .pos-form-card small {
            color: #b45309 !important;
        }

        .pos-action-primary {
            min-height: 64px;
            border-radius: 22px;
            border: 0;
            background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
            box-shadow: 0 18px 36px rgba(34, 197, 94, 0.26);
            font-weight: 800;
            letter-spacing: 0.01em;
        }

        .pos-action-secondary {
            min-height: 64px;
            border-radius: 22px;
            border: 2px solid #d9d6ff;
            background: #fff;
            color: #5b5ce6;
            font-weight: 800;
            box-shadow: none;
        }

        .pos-action-with-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .pos-action-with-icon i {
            font-size: 1.05rem;
        }

        .pos-note {
            margin-top: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            background: #fff7ed;
            color: #9a3412;
            line-height: 1.5;
            font-size: 0.9rem;
            pointer-events: none;
        }

        .pos-cart-card #cartTable {
            height: auto;
            max-height: 52vh;
            padding-right: 4px;
        }

        .pos-cart-card .table thead th {
            border-top: 0;
            color: #64748b;
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .pos-cart-card .table td {
            vertical-align: middle;
        }

        .pos-cart-item-cell h5 {
            margin-bottom: 8px;
            padding-right: 8px;
            font-size: 1rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.35;
        }

        .pos-cart-item-cell p {
            margin-bottom: 8px;
            color: #475569;
            line-height: 1.55;
            font-size: 0.88rem;
        }

        .pos-cart-item-cell p:last-of-type {
            margin-bottom: 0;
        }

        .pos-cart-item-cell p strong {
            display: inline-block;
            margin-bottom: 4px;
            color: #0f172a;
            font-size: 0.76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        .pos-cart-item-meta {
            display: inline-flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .pos-cart-meta-tag {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 999px;
            background: #eef4ff;
            color: #1e40af;
            font-size: 0.78rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .pos-cart-item-cell {
            position: relative;
            padding-top: 18px !important;
            padding-right: 64px !important;
            vertical-align: top;
        }

        .pos-cart-item-cell .item-remove {
            position: absolute;
            top: 14px;
            right: 14px;
            width: 32px;
            min-width: 32px;
            height: 32px;
            display: flex !important;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
            border: 1px solid #fecdd3;
            color: #e11d48 !important;
            font-size: 0.82rem;
            font-weight: 900;
            line-height: 1;
            cursor: pointer;
            box-shadow: 0 10px 18px rgba(225, 29, 72, 0.12);
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
            z-index: 2;
        }

        .pos-cart-item-cell .item-remove:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 22px rgba(225, 29, 72, 0.18);
            background: linear-gradient(135deg, #ffe4e6 0%, #fecdd3 100%);
        }

        .pos-cart-card .input-group {
            flex-wrap: nowrap;
            align-items: center;
            gap: 8px;
            padding: 6px;
            border-radius: 18px;
            background: linear-gradient(180deg, #f8fafc 0%, #eef4ff 100%);
            border: 1px solid #dbe4ef;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.75);
        }

        .pos-cart-card .input-group-text,
        .pos-cart-card input[name='quantity'] {
            min-height: 48px;
            border-color: transparent;
            background: transparent;
        }

        .pos-cart-card .input-group-prepend,
        .pos-cart-card .input-group-append {
            margin: 0;
        }

        .pos-cart-card .input-group-text.pos-qty-btn {
            width: 46px;
            min-width: 46px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px !important;
            background: linear-gradient(135deg, #0f766e 0%, #0b5ed7 100%);
            color: #fff;
            box-shadow: 0 12px 20px rgba(11, 94, 215, 0.18);
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
        }

        .pos-cart-card .input-group-text.pos-qty-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 16px 24px rgba(11, 94, 215, 0.22);
            filter: saturate(1.05);
        }

        .pos-cart-card .input-group-text.pos-qty-btn.sub {
            background: linear-gradient(135deg, #334155 0%, #0f172a 100%);
            box-shadow: 0 12px 20px rgba(15, 23, 42, 0.16);
        }

        .pos-cart-card .input-group-text.pos-qty-btn.add {
            background: linear-gradient(135deg, #0f766e 0%, #16a34a 100%);
            box-shadow: 0 12px 20px rgba(22, 163, 74, 0.18);
        }

        .pos-qty-symbol {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            font-size: 1.35rem;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.03em;
            user-select: none;
        }

        .pos-cart-card input[name='quantity'].pos-qty-input {
            max-width: 72px;
            padding: 0 6px;
            border-radius: 14px !important;
            border: 1px solid #d7e3f4;
            background: #fff;
            color: #0f172a;
            font-size: 1rem;
            font-weight: 800;
            text-align: center;
            box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.04);
        }

        .pos-cart-card input[name='quantity'].pos-qty-input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(96, 165, 250, 0.18);
            outline: none;
        }

        .pos-cart-price-cell {
            color: #0f172a;
            font-size: 1rem;
            font-weight: 800;
        }

        .pos-cart-price-value {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, #eff6ff 0%, #e0f2fe 100%);
            color: #0f3b66;
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.8);
        }

        .pos-summary-list {
            margin-top: 16px;
            border-radius: 18px;
            overflow: hidden;
        }

        .pos-summary-list .list-group-item {
            padding: 14px 16px;
            border-color: #edf2f7;
            font-weight: 700;
        }

        .pos-summary-list .list-group-item span {
            text-align: right;
        }

        .pos-summary-list .list-group-item.total-row {
            background: linear-gradient(135deg, #0f766e 0%, #0b5ed7 100%);
            border-color: transparent;
            color: #fff;
        }

        .pos-action-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .pos-action-grid .btn {
            min-height: 50px;
            border-radius: 14px;
            font-weight: 700;
        }

        .pos-last-order-card {
            margin-top: 10px;
            padding: 24px;
            border-radius: 28px;
            text-align: left;
            background: linear-gradient(180deg, #fffdfa 0%, #fff7ed 100%);
            border: 1px solid rgba(251, 146, 60, 0.24);
            box-shadow: 0 18px 40px rgba(249, 115, 22, 0.1);
        }

        .pos-last-order-card.is-pending {
            background: linear-gradient(180deg, #fffdfa 0%, #fff7ed 100%);
            border-color: rgba(251, 146, 60, 0.24);
        }

        .pos-last-order-head {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            margin-bottom: 16px;
        }

        .pos-last-order-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 58px;
            height: 58px;
            border-radius: 999px;
            background: linear-gradient(180deg, #fff 0%, #ffedd5 100%);
            color: #f97316;
            font-size: 1.4rem;
            flex: 0 0 58px;
        }

        .pos-last-order-copy {
            min-width: 0;
            flex: 1 1 auto;
        }

        .pos-last-order-card h5 {
            margin-bottom: 8px;
            font-size: 1rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.35;
        }

        .pos-last-order-card p {
            margin-bottom: 0;
            color: #475569;
            font-size: 0.92rem;
        }

        .pos-last-order-card p strong {
            color: #ea580c;
        }

        .pos-last-order-actions {
            display: grid;
            gap: 14px;
        }

        .pos-last-order-actions .btn {
            min-height: 64px;
            border-radius: 22px;
            font-weight: 700;
            font-size: 1rem;
        }

        .pos-last-order-actions .btn-warning {
            border: 0;
            color: #fff;
            background: linear-gradient(135deg, #ff8a1f 0%, #ff6b00 100%);
            box-shadow: 0 18px 32px rgba(249, 115, 22, 0.24);
        }

        .pos-last-order-actions .btn-outline-primary {
            border: 2px solid #ff7a1a;
            color: #ff6b00;
            background: #fff;
        }

        .pos-rich-textarea {
            min-height: 170px !important;
            padding: 20px 22px !important;
            border-radius: 24px !important;
            line-height: 1.7;
            resize: vertical;
        }

        .pos-rich-textarea::placeholder {
            color: #98a2b3;
            line-height: 1.7;
        }

        .pos-empty-state {
            padding: 28px 18px;
            border-radius: 20px;
            text-align: center;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            border: 1px dashed #cbd5e1;
            color: #64748b;
        }

        .pos-empty-state h4,
        .pos-empty-state h5 {
            color: #0f172a;
            font-weight: 800;
        }

        @media (max-width: 1199.98px) {
            .pos-hero-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 991.98px) {
            .pos-shell {
                gap: 14px;
            }

            .pos-order-rail {
                position: static;
            }

            .pos-form-card {
                overflow: visible;
            }

            .pos-hero {
                padding: 18px;
                border-radius: 20px;
            }

            .pos-hero-stats,
            .pos-action-grid {
                grid-template-columns: 1fr;
            }

            .pos-categories .nav {
                flex-direction: row !important;
                flex-wrap: nowrap;
                overflow-x: auto;
                padding-bottom: 4px;
            }

            .pos-categories .nav-link {
                white-space: nowrap;
            }

            .pos-cart-card #cartTable {
                max-height: none;
            }
        }

        @media (max-width: 767.98px) {
            .pos-hero {
                padding: 16px;
                border-radius: 18px;
            }

            .pos-form-card .card-body {
                padding-bottom: 22px;
            }

            .pos-hero h2 {
                font-size: 1.55rem;
                line-height: 1.15;
            }

            .pos-hero p {
                max-width: none;
                font-size: 0.92rem;
            }

            .pos-hero-stats {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pos-hero-stats .pos-stat:last-child {
                grid-column: 1 / -1;
            }

            .pos-panel .card-body,
            .pos-panel .card-footer,
            .pos-panel .card-header {
                padding: 14px;
            }

            .pos-panel-title {
                align-items: flex-start;
            }

            .pos-panel-subtitle {
                font-size: 0.84rem;
            }

            .pos-chip {
                white-space: normal;
            }

            .pos-shortcut-hint {
                display: none;
            }

            .pos-categories .nav-link {
                min-height: 44px;
                padding: 10px 12px !important;
                font-size: 0.85rem;
            }

            .pos-category-icon {
                width: 22px;
                height: 22px;
                font-size: 0.68rem;
                flex-basis: 22px;
            }

            .pos-mini-summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
                padding: 10px;
            }

            .pos-mini-summary-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px;
                padding: 10px 12px;
                border-radius: 14px;
                background: #fff;
                border: 1px solid #dbeafe;
            }

            .pos-mini-summary-row strong {
                font-size: 1rem;
            }

            .pos-section-toggle {
                padding: 12px 14px;
            }

            .pos-inline-tip,
            .pos-note {
                font-size: 0.84rem;
            }

            .pos-checkout-footer {
                gap: 10px;
            }

            .pos-choice-pills {
                grid-template-columns: 1fr;
            }

            .pos-cash-quick,
            .pos-cash-change,
            .pos-finance-grid {
                grid-template-columns: 1fr;
            }

            .pos-product-thumb {
                min-height: 110px;
            }

            .pos-product-thumb img {
                width: 98px;
                height: 98px;
            }

            a.single-pos-item.pos-product-card {
                padding: 12px 12px 14px;
                border-radius: 18px;
            }

            .pos-product-title {
                min-height: 38px;
                font-size: 0.85rem;
            }

            .pos-product-price {
                font-size: 0.84rem;
            }

            .pos-product-price del {
                font-size: 0.72rem;
            }

            .pos-product-add {
                width: 28px;
                height: 28px;
            }

            .pos-cart-card #cartTable {
                padding-right: 0;
            }

            .pos-cart-card .table,
            .pos-cart-card .table tbody,
            .pos-cart-card .table tr,
            .pos-cart-card .table td {
                display: block;
                width: 100%;
            }

            .pos-cart-card .table thead {
                display: none;
            }

            .pos-cart-card .table tbody {
                display: grid;
                gap: 12px;
            }

            .pos-cart-card .table tr.cart-item {
                padding: 14px;
                border-radius: 18px;
                background: #fff;
                border: 1px solid #e2e8f0;
                box-shadow: 0 12px 24px rgba(15, 23, 42, 0.06);
            }

            .pos-cart-card .table td {
                padding: 0;
                border: 0;
            }

            .pos-cart-item-cell {
                margin-bottom: 12px;
            }

            .pos-cart-qty-cell,
            .pos-cart-price-cell {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
            }

            .pos-cart-qty-cell {
                margin-bottom: 10px;
            }

            .pos-cart-qty-cell::before,
            .pos-cart-price-cell::before {
                content: attr(data-label);
                color: #64748b;
                font-size: 0.78rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.06em;
            }

            .pos-cart-card .input-group {
                max-width: 188px;
                margin-left: auto;
            }

            .pos-cart-item-cell {
                padding-right: 52px !important;
            }

            .pos-cart-item-cell .item-remove {
                width: 42px;
                min-width: 42px;
                height: 42px;
                font-size: 1.05rem;
            }

            .pos-cart-item-cell h5 {
                font-size: 1.02rem;
            }

            .pos-cart-item-cell p {
                font-size: 0.84rem;
            }

            .pos-cart-meta-tag {
                font-size: 0.75rem;
            }

            .pos-summary-list .list-group-item {
                align-items: flex-start !important;
                gap: 8px;
            }
        }

        @media (max-width: 575.98px) {
            .pos-hero-stats {
                grid-template-columns: 1fr;
            }

            .pos-hero-stats .pos-stat:last-child {
                grid-column: auto;
            }

            .pos-mini-summary {
                grid-template-columns: 1fr;
            }

            .pos-product-thumb {
                min-height: 96px;
            }

            .pos-product-thumb img {
                width: 84px;
                height: 84px;
            }
        }

        .pos-panel {
            border: 1px solid rgba(168, 85, 247, 0.12);
            background: rgba(255, 255, 255, 0.96);
            box-shadow: 0 18px 42px rgba(109, 40, 217, 0.08);
        }

        a.single-pos-item.pos-product-card {
            border-color: rgba(168, 85, 247, 0.14);
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(250, 244, 255, 0.96) 100%);
            box-shadow: 0 14px 28px rgba(109, 40, 217, 0.06);
        }

        a.single-pos-item.pos-product-card:hover {
            border-color: rgba(168, 85, 247, 0.28);
            box-shadow: 0 22px 38px rgba(109, 40, 217, 0.14);
        }

        .pos-order-rail,
        .pos-cart-card,
        .pos-summary-list .list-group-item,
        .pos-checkout-footer,
        .pos-cart-card .table tr.cart-item {
            border-color: rgba(168, 85, 247, 0.12) !important;
        }

        .pos-cart-card .table thead th,
        .pos-summary-list .list-group-item,
        .pos-payment-overview,
        .pos-order-rail {
            background: linear-gradient(180deg, rgba(251, 245, 255, 0.96) 0%, rgba(255, 248, 242, 0.96) 100%) !important;
        }

        .pos-cart-meta-tag,
        .pos-price-badge,
        .pos-item-badge,
        .pos-stock-badge {
            background: rgba(109, 40, 217, 0.1) !important;
            color: var(--user-accent-start) !important;
        }

        .pos-cart-card .input-group-text.pos-qty-btn,
        .pos-summary-list .list-group-item.total-row,
        .pos-checkout-footer .btn-primary,
        .pos-checkout-footer .btn-success,
        .cart-action-btn,
        .pos-submit-btn {
            background: linear-gradient(135deg, var(--user-accent-start) 0%, var(--user-accent-mid) 72%, var(--user-accent-end) 100%) !important;
            border-color: transparent !important;
            color: #fff !important;
            box-shadow: 0 16px 30px rgba(109, 40, 217, 0.16);
        }

        .pos-cart-card .input-group-text.pos-qty-btn.sub,
        .pos-checkout-footer .btn-outline-secondary,
        .pos-checkout-footer .btn-light {
            background: linear-gradient(135deg, rgba(76, 29, 149, 0.92) 0%, rgba(109, 40, 217, 0.92) 100%) !important;
            color: #fff !important;
        }

        .pos-cart-card .input-group-text.pos-qty-btn.add,
        .item-remove,
        .pos-empty-action,
        .btn-remove-item {
            background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%) !important;
            border-color: transparent !important;
            color: #fff !important;
        }

        .pos-cart-card input[name='quantity'].pos-qty-input,
        .pos-cart-card .input-group-text,
        .pos-cart-card .table,
        .pos-cart-card .table td {
            border-color: rgba(168, 85, 247, 0.14) !important;
        }
    </style>
@endsection

@section('content')
    @php
        $servingMethodLabels = [
            'on_table' => 'Makan di Tempat',
            'pick_up' => 'Ambil Sendiri',
            'home_delivery' => 'Antar ke Rumah',
        ];
    @endphp

    <div class="pos-shell">
        <div class="row" id="outsidePrintScreen">
            <div class="col-md-12">
                <div class="row">
                    <div class="col-lg-5 order-1 order-lg-1">
                        <div class="card pos-panel pos-search-card">
                            <div class="card-body">
                                <div class="pos-panel-title">
                                    <div>
                                        <h4>Pilih menu</h4>
                                        <p class="pos-panel-subtitle">Cari produk dengan cepat lalu tambahkan ke pesanan.</p>
                                    </div>
                                    <span class="pos-chip"><i class="fas fa-bolt"></i> Siap kasir</span>
                                </div>
                                <form>
                                    <div class="form-group pt-0 mb-0">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-search"></i></span>
                                            </div>
                                            <input id="posSearchInput" name="search" type="text" class="form-control"
                                                placeholder="Cari nama menu, minuman, atau paket...">
                                        </div>
                                    </div>
                                </form>
                                <div class="pos-shortcut-hint">
                                    <span><i class="fas fa-keyboard"></i> Tekan <strong>/</strong> untuk cari cepat</span>
                                    <span><i class="fas fa-bolt"></i> Tekan <strong>Ctrl + Enter</strong> untuk proses pesanan</span>
                                </div>
                            </div>
                        </div>

                        <div id="posCatItems" style="display: block;">
                            @includeIf('user.pos.partials.cats-items')
                        </div>
                        <div id="posItems" style="display: none;">
                            @includeIf('user.pos.partials.items')
                        </div>
                    </div>

                    <div class="col-lg-3 order-3 order-lg-2">
                        <div class="card pos-panel pos-form-card pos-order-rail">
                            <div class="card-body">
                                <div class="pos-panel-title">
                                    <div>
                                        <h4>Detail transaksi</h4>
                                        <p class="pos-panel-subtitle">Lanjutkan pesanan dengan layanan, pembayaran, dan detail kasir.</p>
                                    </div>
                                </div>

                                <form id="ajaxForm" class="pos-form-grid" action="{{ route('user.pos.placeOrder') }}" method="POST">
                                    @csrf
                                    <div class="pos-choice-group">
                                        <label class="mb-0">Metode layanan **</label>
                                        <div class="pos-choice-pills" data-choice-group="serving_method">
                                            @foreach ($smethods as $smethod)
                                                @if (!empty($packagePermissions) && in_array($smethod->name, $packagePermissions))
                                                    <button type="button" class="pos-choice-pill {{ $smethod->value == old('serving_method', optional($smethods->first())->value) ? 'active' : '' }}"
                                                        data-choice-target="serving_method" data-choice-value="{{ $smethod->value }}">
                                                        <span class="pos-choice-main">
                                                            <span class="pos-choice-icon">
                                                                @if ($smethod->value === 'on_table')
                                                                    <i class="fas fa-utensils"></i>
                                                                @elseif ($smethod->value === 'pick_up')
                                                                    <i class="fas fa-shopping-bag"></i>
                                                                @elseif ($smethod->value === 'home_delivery')
                                                                    <i class="fas fa-motorcycle"></i>
                                                                @else
                                                                    <i class="fas fa-circle"></i>
                                                                @endif
                                                            </span>
                                                            <span class="pos-choice-label">{{ $servingMethodLabels[$smethod->value] ?? $smethod->name }}</span>
                                                        </span>
                                                        <span class="pos-choice-check"><i class="fas fa-check"></i></span>
                                                    </button>
                                                @endif
                                            @endforeach
                                        </div>
                                        <select class="form-control pos-native-select" name="serving_method" required>
                                            @foreach ($smethods as $smethod)
                                                @if (!empty($packagePermissions) && in_array($smethod->name, $packagePermissions))
                                                    <option value="{{ $smethod->value }}"
                                                        {{ $smethod->value == old('serving_method', optional($smethods->first())->value) ? 'selected' : '' }}>
                                                        {{ $servingMethodLabels[$smethod->value] ?? $smethod->name }}
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <input type="hidden" name="payment_status" value="Pending">

                                    <div class="form-group p-0 mb-0">
                                        <div class="ui-widget">
                                            <label for="">Telepon pelanggan</label>
                                            <div class="pos-field-shell">
                                                <span class="pos-field-icon"><i class="fas fa-phone-alt"></i></span>
                                                <input class="form-control" type="text" name="customer_phone"
                                                    placeholder="Masukkan nomor WhatsApp / telepon" value="{{ old('customer_phone') }}"
                                                    onchange="loadCustomerName(this.value)">
                                            </div>
                                        </div>
                                        <div class="pos-inline-tip mt-2">
                                            <i class="fas fa-info-circle"></i>
                                            <span>Nomor pelanggan cukup untuk transaksi cepat. Nama akan terisi otomatis jika sudah pernah disimpan.</span>
                                        </div>
                                    </div>

                                    <div class="pos-section-card open" data-section-card>
                                        <button type="button" class="pos-section-toggle" data-section-toggle>
                                            <span>
                                                <span class="pos-section-heading">Pelanggan</span>
                                                <small>Isi nama pelanggan bila dibutuhkan.</small>
                                            </span>
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="pos-section-body">
                                            <div class="pos-service-fields">
                                                <div class="form-group p-0 mb-0">
                                                    <div class="ui-widget">
                                                        <label for="">Nama pelanggan</label>
                                                        <div class="pos-field-shell">
                                                            <span class="pos-field-icon"><i class="far fa-user"></i></span>
                                                            <input class="form-control" name="customer_name" type="text"
                                                                placeholder="Nama pelanggan" value="{{ old('customer_name') }}" disabled>
                                                        </div>
                                                        <small class="text-warning pos-field-note">Isi nomor telepon terlebih dulu.</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="pos-section-card open" data-section-card>
                                        <button type="button" class="pos-section-toggle" data-section-toggle>
                                            <span>
                                                <span class="pos-section-heading">Pengaturan pesanan</span>
                                                <small>Metode bayar dipilih setelah pesanan berhasil dibuat.</small>
                                            </span>
                                            <i class="fas fa-chevron-down"></i>
                                        </button>
                                        <div class="pos-section-body">
                                            <div class="pos-service-fields">
                                                <div class="form-group p-0 mb-0">
                                                    <label for="">Metode pembayaran</label>
                                                    <div class="pos-field-shell">
                                                        <span class="pos-field-icon"><i class="far fa-credit-card"></i></span>
                                                        <select class="form-control select2" name="payment_method">
                                                            <option value="" selected disabled>Pilih metode pembayaran</option>
                                                            @foreach ($pmethods as $pmethod)
                                                                <option value="{{ $pmethod->name }}"
                                                                    {{ $pmethod->name == old('payment_method') ? 'selected' : '' }}>
                                                                    {{ $pmethod->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="pos-finance-grid">
                                                    <div class="form-group p-0 mb-0">
                                                        <label for="">Pajak manual</label>
                                                        <div class="pos-field-shell">
                                                            <span class="pos-field-icon"><i class="fas fa-percent"></i></span>
                                                            <input type="number" step="0.01" min="0" class="form-control" name="tax_amount"
                                                                placeholder="0" value="{{ old('tax_amount', $defaultTaxAmount ?? posTax()) }}"
                                                                data-tax-auto="1"
                                                                data-tax-type="{{ $abex->pos_tax_type ?? 'fixed' }}"
                                                                data-tax-value="{{ $abex->pos_tax_value ?? 0 }}">
                                                        </div>
                                                    </div>
                                                    <div class="form-group p-0 mb-0">
                                                        <label for="">Diskon manual</label>
                                                        <div class="pos-field-shell trailing-icon">
                                                            <span class="pos-field-icon"><i class="fas fa-percent"></i></span>
                                                            <input type="number" step="0.01" min="0" class="form-control" name="discount_amount"
                                                                placeholder="0" value="{{ old('discount_amount', 0) }}">
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="form-group p-0 mb-0">
                                                    <label for="">Catatan kasir</label>
                                                    <textarea class="form-control pos-textarea pos-rich-textarea" name="order_notes" placeholder="Contoh: tanpa sedotan, pelanggan menunggu pickup, meja dekat jendela">{{ old('order_notes') }}</textarea>
                                                </div>

                                                <div id="on_table" class="d-none extra-fields">
                                                    <div class="form-group p-0 mb-0">
                                                        <label for="">Nomor meja</label>
                                                        <div class="pos-field-shell">
                                                            <span class="pos-field-icon"><i class="fas fa-chair"></i></span>
                                                            <select class="form-control select2" name="table_no">
                                                                <option value="" selected disabled>Pilih nomor meja</option>
                                                                @foreach ($tables as $table)
                                                                    <option value="{{ $table->table_no }}" {{ $table->table_no == old('table_no') ? 'selected' : '' }}>
                                                                        Meja - {{ $table->table_no }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div id="pick_up" class="d-none extra-fields">
                                                    <div class="form-group p-0 mb-0">
                                                        <label for="">Tanggal ambil</label>
                                                        <input name="pick_up_date" type="text" class="form-control pickupdatepicker"
                                                            placeholder="Pilih tanggal ambil" autocomplete="off">
                                                    </div>
                                                    <div class="form-group p-0 mb-0">
                                                        <label for="">Jam ambil</label>
                                                        <input name="pick_up_time" type="text" class="form-control timepicker"
                                                            placeholder="Pilih jam ambil" autocomplete="off">
                                                    </div>
                                                </div>

                                                <div id="home_delivery" class="d-none extra-fields">
                                                    @if ($userBe->delivery_date_time_status == 1)
                                                        <div class="form-group p-0 mb-0">
                                                            <label>Tanggal kirim {{ $userBe->delivery_date_time_required == 1 ? '*' : '' }}</label>
                                                            <div class="field-input cross {{ !empty(old('delivery_date')) ? 'cross-show' : '' }}">
                                                                <input class="form-control delivery-datepicker" type="text" name="delivery_date"
                                                                    autocomplete="off" value="{{ old('delivery_date') }}">
                                                                <i class="far fa-times-circle"></i>
                                                            </div>
                                                        </div>
                                                        <div class="form-group p-0 mb-0">
                                                            <label>Jam kirim {{ $userBe->delivery_date_time_required == 1 ? '*' : '' }}</label>
                                                            <select id="deliveryTime" class="form-control" name="delivery_time" disabled>
                                                                <option value="" selected disabled>Pilih rentang waktu</option>
                                                            </select>
                                                        </div>
                                                    @endif

                                                    <div id="shippingPostCharges">
                                                        @if (
                                                            $userBs->postal_code == 0 ||
                                                                (is_array($packagePermissions) && !in_array('Postal Code Based Delivery Charge', $packagePermissions)))
                                                            @if (count($scharges) > 0)
                                                                <div id="shippingCharges" class="form-group p-0 mb-0">
                                                                    <label>{{ __('Shipping Charges') }}</label>
                                                                    @foreach ($scharges as $scharge)
                                                                        <div class="form-check p-0 pl-4">
                                                                            <input class="form-check-input" type="radio"
                                                                                data="{{ !empty($scharge->free_delivery_amount) && posCartSubTotal() >= $scharge->free_delivery_amount ? 0 : $scharge->charge }}"
                                                                                name="shipping_charge" id="scharge{{ $scharge->id }}"
                                                                                value="{{ $scharge->id }}" {{ $loop->first ? 'checked' : '' }}
                                                                                data-free_delivery_amount="{{ $scharge->free_delivery_amount }}">
                                                                            <label class="form-check-label mb-0" for="scharge{{ $scharge->id }}">{{ $scharge->title }}</label>
                                                                            +
                                                                            <strong>
                                                                                {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $scharge->charge }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                                            </strong>
                                                                        </div>
                                                                        @if (!empty($scharge->free_delivery_amount))
                                                                            <p class="mb-0 pl-2">(@lang('Free Delivery for Orders over')
                                                                                {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $scharge->free_delivery_amount - 1 }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }})</p>
                                                                        @endif
                                                                        <p class="mb-0 text-warning pl-2"><small>{{ $scharge->text }}</small></p>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        @else
                                                            <div class="form-group p-0 mb-0">
                                                                <label>{{ __('Postal Code') }} (Delivery Area)</label>
                                                                <select name="postal_code" class="select2 form-control">
                                                                    @foreach ($postcodes as $postcode)
                                                                        <option value="{{ $postcode->id }}" data="{{ $postcode->charge }}"
                                                                            data-free_delivery_amount="{{ $postcode->free_delivery_amount }}">
                                                                            @if (!empty($postcode->title))
                                                                                {{ $postcode->title }} -
                                                                            @endif
                                                                            {{ $postcode->postcode }}

                                                                            ({{ __('Delivery Charge') }} -
                                                                            {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $postcode->charge }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                                            @if (!empty($postcode->free_delivery_amount))
                                                                                , @lang('Free Delivery for Orders over')
                                                                                {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $postcode->free_delivery_amount - 1 }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                                            @endif)
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <div class="card-footer text-center">
                                @if (!empty($lastPosOrder))
                                    @php
                                        $isLastOrderPending = strtolower((string) $lastPosOrder->payment_status) !== 'completed';
                                        $lastOrderPaymentUrl = route('user.pos.payments', ['search' => $lastPosOrder->order_number]);
                                        $lastOrderDetailUrl = route('user.product.orders.details', $lastPosOrder->id);
                                    @endphp
                                    <div class="pos-last-order-card {{ $isLastOrderPending ? 'is-pending' : '' }} mb-3">
                                        <div class="pos-last-order-head">
                                            <span class="pos-last-order-icon"><i class="far fa-clipboard"></i></span>
                                            <div class="pos-last-order-copy">
                                                <h5>Pesanan terakhir: {{ $lastPosOrder->order_number }}</h5>
                                                <p>Status pembayaran: <strong>{{ $isLastOrderPending ? 'Belum dibayar' : 'Sudah dibayar' }}</strong></p>
                                            </div>
                                        </div>
                                        <div class="pos-last-order-actions">
                                            @if ($isLastOrderPending)
                                                <a href="{{ $lastOrderPaymentUrl }}" class="btn btn-warning btn-block">
                                                    <span class="pos-action-with-icon"><i class="fas fa-wallet"></i><span>Bayar pesanan ini</span></span>
                                                </a>
                                            @endif
                                            <a href="{{ $lastOrderDetailUrl }}" class="btn btn-outline-primary btn-block">
                                                <span class="pos-action-with-icon"><i class="far fa-clipboard"></i><span>Lihat detail pesanan</span></span>
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                <div class="pos-checkout-footer">
                                    <button id="submitBtn" class="btn btn-success btn-block pos-action-primary" type="button">
                                        <span class="pos-action-with-icon"><i class="fas fa-check-circle"></i><span>Proses pesanan</span></span>
                                    </button>
                                    <button type="button" class="btn btn-block pos-action-secondary" data-section-open="all">
                                        <span class="pos-action-with-icon"><i class="fas fa-list-ul"></i><span>Tampilkan semua detail</span></span>
                                    </button>
                                </div>
                                @if (!empty($onTable) && $onTable->pos == 1)
                                    <div class="pos-note">Opsi cetak nomor token untuk pesanan '{{ $servingMethodLabels[$onTable->value] ?? $onTable->name }}' akan muncul setelah pesanan dibuat.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 order-2 order-lg-3">
                        <div class="card pos-panel pos-cart-card">
                            <div class="card-body">
                                <div class="pos-panel-title">
                                    <div>
                                        <h4>Ringkasan pesanan</h4>
                                        <p class="pos-panel-subtitle">Pantau item, jumlah, dan total belanja secara real-time.</p>
                                    </div>
                                    <span class="pos-chip"><i class="fas fa-receipt"></i> Order aktif</span>
                                </div>

                                <div id="divRefresh">
                                    @if (empty($cart))
                                        <div class="pos-empty-state mt-3">
                                            <h4>Belum ada item</h4>
                                            <p class="mb-0">Pilih produk dari panel sebelah kiri untuk mulai membuat pesanan.</p>
                                        </div>
                                    @else
                                        <div id="cartTable">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">Item</th>
                                                        <th scope="col">Qty</th>
                                                        <th scope="col">Harga ({{ $userBe->base_currency_symbol }})</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($cart as $key => $item)
                                                        @php
                                                            $id = $item['id'];
                                                            $user = getRootUser();
                                                            $product = Product::query()->where('user_id', $user->id)->findOrFail($id);
                                                        @endphp
                                                        <tr class="cart-item">
                                                            <td width="55%" class="item pos-cart-item-cell">
                                                                <h5>{{ strlen($item['name']) > 27 ? mb_substr($item['name'], 0, 27, 'UTF-8') . '...' : $item['name'] }}</h5>
                                                                @if (!empty($item['variations']))
                                                                    <p>
                                                                        <strong>{{ __('Variation') }}</strong>
                                                                        <span class="pos-cart-item-meta">
                                                                            @php $variations = $item['variations']; @endphp
                                                                            @foreach ($variations as $vKey => $variation)
                                                                                <span class="pos-cart-meta-tag"><span class="text-capitalize">{{ str_replace('_', ' ', $vKey) }}</span>: {{ $variation['name'] }}</span>
                                                                            @endforeach
                                                                        </span>
                                                                    </p>
                                                                @endif

                                                                @if (!empty($item['addons']))
                                                                    <p>
                                                                        <strong>{{ __('Addons') }}</strong>
                                                                        <span class="pos-cart-item-meta">
                                                                            @php $addons = $item['addons']; @endphp
                                                                            @foreach ($addons as $addon)
                                                                                <span class="pos-cart-meta-tag">{{ $addon['name'] }}</span>
                                                                            @endforeach
                                                                        </span>
                                                                    </p>
                                                                @endif
                                                                <button type="button" class="item-remove" data-href="{{ route('user.cart.item.remove', $key) }}" aria-label="Hapus item">
                                                                    <i class="fas fa-times"></i>
                                                                </button>
                                                            </td>
                                                            <td width="25%" class="pos-cart-qty-cell" data-label="Qty" style="padding-left: 0 !important; padding-right: 0 !important;">
                                                                <div class="input-group mb-3">
                                                                    <div class="input-group-prepend">
                                                                        <span class="input-group-text pos-qty-btn sub decreaseQty" data-key="{{ $key }}" role="button" aria-label="Kurangi jumlah">
                                                                            <span class="pos-qty-symbol">-</span>
                                                                        </span>
                                                                    </div>
                                                                    <input name="quantity" type="number" class="form-control pos-qty-input" value="{{ $item['qty'] }}" data-key="{{ $key }}" aria-label="Jumlah item">
                                                                    <div class="input-group-append">
                                                                        <span class="input-group-text pos-qty-btn add increaseQty" data-key="{{ $key }}" role="button" aria-label="Tambah jumlah">
                                                                            <span class="pos-qty-symbol">+</span>
                                                                        </span>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td width="20%" class="pos-cart-price-cell" data-label="Harga">
                                                                <span class="pos-cart-price-value">
                                                                    {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}
                                                                    {{ $item['total'] }}
                                                                    {{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        <ul class="list-group pos-summary-list">
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                Subtotal
                                                <span>
                                                    {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}
                                                    <span id="subtotal">{{ posCartSubTotal() }}</span>
                                                    {{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                Pajak
                                                <span>
                                                    + {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}
                                                    <span id="tax">{{ old('tax_amount', $defaultTaxAmount ?? posTax()) }}</span>
                                                    {{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                Ongkir
                                                <span>
                                                    + {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}
                                                    <span id="shipping">{{ posShipping() }}</span>
                                                    {{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                Diskon
                                                <span>
                                                    - {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}
                                                    <span id="discount">{{ old('discount_amount', 0) }}</span>
                                                    {{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between align-items-center total-row">
                                                <strong>Total</strong>
                                                <span>
                                                    {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}
                                                    <span class="grandTotal">{{ (posCartSubTotal() + old('tax_amount', $defaultTaxAmount ?? posTax()) + posShipping()) - old('discount_amount', 0) }}</span>
                                                    {{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                                </span>
                                            </li>
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="calcModal" tabindex="-1" role="dialog" aria-labelledby="calcModalTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLongTitle">Kalkulator</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="container">
                            <form>
                                <input readonly id="display1" type="text" class="form-control-lg text-right">
                                <input readonly id="display2" type="text" class="form-control-lg text-right">
                            </form>

                            <div class="d-flex justify-content-between button-row">
                                <button id="left-parenthesis" type="button" class="operator-group">&#40;</button>
                                <button id="right-parenthesis" type="button" class="operator-group">&#41;</button>
                                <button id="square-root" type="button" class="operator-group">&#8730;</button>
                                <button id="square" type="button" class="operator-group">&#120;&#178;</button>
                            </div>

                            <div class="d-flex justify-content-between button-row">
                                <button id="clear" type="button">&#67;</button>
                                <button id="backspace" type="button">&#9003;</button>
                                <button id="ans" type="button" class="operand-group">&#65;&#110;&#115;</button>
                                <button id="divide" type="button" class="operator-group">&#247;</button>
                            </div>

                            <div class="d-flex justify-content-between button-row">
                                <button id="seven" type="button" class="operand-group">&#55;</button>
                                <button id="eight" type="button" class="operand-group">&#56;</button>
                                <button id="nine" type="button" class="operand-group">&#57;</button>
                                <button id="multiply" type="button" class="operator-group">&#215;</button>
                            </div>

                            <div class="d-flex justify-content-between button-row">
                                <button id="four" type="button" class="operand-group">&#52;</button>
                                <button id="five" type="button" class="operand-group">&#53;</button>
                                <button id="six" type="button" class="operand-group">&#54;</button>
                                <button id="subtract" type="button" class="operator-group">&#8722;</button>
                            </div>

                            <div class="d-flex justify-content-between button-row">
                                <button id="one" type="button" class="operand-group">&#49;</button>
                                <button id="two" type="button" class="operand-group">&#50;</button>
                                <button id="three" type="button" class="operand-group">&#51;</button>
                                <button id="add" type="button" class="operator-group">&#43;</button>
                            </div>

                            <label class="switch" style="display: none;">
                                <input type="checkbox">
                                <span class="slider"></span>
                            </label>
                            <div class="d-flex justify-content-between button-row">
                                <button id="percentage" type="button" class="operand-group"></button>
                                <button id="zero" type="button" class="operand-group">&#48;</button>
                                <button id="decimal" type="button" class="operand-group">&#46;</button>
                                <button id="equal" type="button">&#61;</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @includeIf('user.pos.variation-modal')

        <div id="customerCopy">
            <iframe id="customerReceipt" src="{{ url('user/print/customer-copy') }}" style="display:none;"></iframe>
        </div>
        <div id="kitchenCopy">
            <iframe id="kitchenReceipt" src="{{ url('user/print/kitchen-copy') }}" style="display:none;"></iframe>
        </div>
        <div id="tokenNo">
            <iframe id="tokenNoPrintable" src="{{ url('user/print/token-no') }}" style="display:none;"></iframe>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/admin/js/plugin/math.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/plugin/calculator/calculator.min.js') }}"></script>
    <script src="{{ asset('assets/admin/js/plugin/printthis.min.js') }}"></script>
    <script src="{{ asset('assets/front/js/plugin.min.js') }}"></script>

    @if (
        !empty($onTable) &&
            $onTable->pos == 1 &&
            Session::has('success') &&
            Session::has('previous_serving_method') &&
            Session::get('previous_serving_method') == 'on_table')
        <script>
            var tokenFrame = document.getElementById("tokenNoPrintable");
            tokenFrame.focus();
            tokenFrame.contentWindow.print();
        </script>
    @endif

    @if (Session::has('success') && Session::has('pos_last_order_id'))
        <script>
            window.addEventListener('load', function () {
                var customerFrame = document.getElementById('customerReceipt');
                var kitchenFrame = document.getElementById('kitchenReceipt');

                if (customerFrame && customerFrame.contentWindow) {
                    customerFrame.focus();
                    customerFrame.contentWindow.print();
                }

                if (kitchenFrame && kitchenFrame.contentWindow) {
                    kitchenFrame.focus();
                    kitchenFrame.contentWindow.print();
                }
            });
        </script>
    @endif

    <script>
        const postalCode = "{{ $userBs->postal_code }}";
        let getServingMethod = "";
        var cartRoute = "{{ route('user.cart.clear') }}";
        var timeFramesRoute = "{{ route('user.pos.timeframes') }}";
        var shippingChargeRoute = "{{ route('user.pos.shippingCharge') }}";
    </script>
    <script src="{{ asset('assets/tenant/js/pos.js') }}"></script>

    <script>
        var textPosition = "{{ $userBe->base_currency_text_position }}";
        var currText = "{{ $userBe->base_currency_text }}";
        var currSymbol = @json((string) $userBe->base_currency_symbol);
        var currSymbolPosition = @json((string) $userBe->base_currency_symbol_position);
        var defaultPosTaxType = @json((string) ($abex->pos_tax_type ?? 'fixed'));
        var defaultPosTaxValue = @json((float) ($abex->pos_tax_value ?? 0));
        var posAudio = new Audio("{{ asset('assets/front/files/beep-07.mp3') }}");
        var select = "{{ __('Select') }}";
    </script>

    <script src="{{ asset('assets/admin/js/cart.js') }}"></script>
@endsection
