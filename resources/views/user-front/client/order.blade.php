@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
@endphp

@extends('user-front.layout')
@section('pageHeading')
    {{ $keywords['Order'] ?? __('Order') }}
@endsection

@section('styles')
    <style>
        .client-order-page .account-info {
            padding: 32px;
            border-radius: 28px;
            background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
            border: 1px solid rgba(15, 35, 95, 0.08);
            box-shadow: 0 24px 70px rgba(15, 35, 95, 0.12);
        }

        .client-order-page .title h4 {
            font-size: 30px;
            color: #10213a;
            margin-bottom: 8px;
        }

        .client-order-table {
            border-collapse: separate;
            border-spacing: 0 14px;
        }

        .client-order-table thead th {
            border: 0;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #6d7a92;
            padding: 0 18px 10px;
        }

        .client-order-table tbody tr {
            background: #fff;
            box-shadow: 0 14px 30px rgba(15, 35, 95, 0.08);
        }

        .client-order-table tbody td {
            border-top: 1px solid rgba(15, 35, 95, 0.06);
            border-bottom: 1px solid rgba(15, 35, 95, 0.06);
            padding: 18px;
            vertical-align: middle;
            color: #20324d;
        }

        .client-order-table tbody td:first-child {
            border-left: 1px solid rgba(15, 35, 95, 0.06);
            border-radius: 18px 0 0 18px;
        }

        .client-order-table tbody td:last-child {
            border-right: 1px solid rgba(15, 35, 95, 0.06);
            border-radius: 0 18px 18px 0;
        }

        .client-order-number {
            font-weight: 800;
            color: #10213a;
        }

        .client-order-date {
            display: block;
            margin-top: 6px;
            color: #73819b;
            font-size: 13px;
        }

        .client-order-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            line-height: 1;
            white-space: nowrap;
        }

        .client-order-pill--type {
            background: rgba(16, 33, 58, 0.08);
            color: #10213a;
        }

        .client-order-pill--service {
            background: rgba(37, 211, 102, 0.12);
            color: #0f6a3e;
        }

        .client-order-price {
            font-size: 20px;
            font-weight: 800;
            color: #10213a;
        }

        .client-order-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .client-order-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 42px;
            padding: 0 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .client-order-btn:hover {
            transform: translateY(-1px);
        }

        .client-order-btn--primary {
            background: linear-gradient(135deg, #10213a 0%, #1f4b8f 100%);
            color: #fff;
            box-shadow: 0 12px 24px rgba(31, 75, 143, 0.2);
        }

        .client-order-btn--accent {
            background: linear-gradient(135deg, #25d366 0%, #12977d 100%);
            color: #fff;
            box-shadow: 0 12px 24px rgba(18, 151, 125, 0.2);
        }

        @media (max-width: 991.98px) {
            .client-order-page .account-info {
                padding: 24px;
            }

            .client-order-table tbody td {
                min-width: 160px;
            }
        }
    </style>
@endsection

@section('content')
    <section class="page-title-area d-flex align-items-center"
        style="background-image: url('{{ $userBs->breadcrumb ? Uploader::getImageUrl(Constant::WEBSITE_BREADCRUMB, $userBs->breadcrumb, $userBs) : asset('assets/restaurant/images/breadcrum.jpg') }}');background-size:cover;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-item text-center">
                        <h2 class="title">{{ $keywords['My Orders'] ?? __('My Orders') }}</h2>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('user.client.dashboard', getParam()) }}"><i
                                            class="flaticon-home"></i>{{ $keywords['Dashboard'] ?? __('Dashboard') }}</a>
                                </li>
                                <li class="breadcrumb-item active" aria-current="page">
                                    {{ $keywords['My Orders'] ?? __('My Order') }}
                                </li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="user-dashbord content mt-5 client-order-page">
        <div class="container">
            <div class="row">
                @include('user-front.client.inc.site_bar')
                <div class="col-lg-9">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="user-profile-details">
                                <div class="account-info">
                                    <div class="title">
                                        <h4>{{ $keywords['All Orders'] ?? __('All Orders') }}</h4>
                                    </div>
                                    <div class="main-info">
                                        <div class="main-table">
                                            <div class="table-responsive">
                                                <table id="example"
                                                    class="dataTables_wrapper dt-responsive table-striped dt-bootstrap4 w-100 client-order-table">
                                                    <thead>
                                                        <tr>
                                                            <th>{{ $keywords['Order Number'] ?? __('Order Number') }}</th>
                                                            <th>{{ $keywords['Type'] ?? __('Type') }}</th>
                                                            <th>{{ $keywords['Serving_Method'] ?? __('Serving Method') }}
                                                            </th>
                                                            <th>{{ $keywords['Date'] ?? __('Date') }}</th>
                                                            <th>{{ $keywords['Total Price'] ?? __('Total Price') }}</th>
                                                            <th>{{ $keywords['Action'] ?? __('Action') }}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @if (count($orders) > 0)
                                                            @foreach ($orders as $order)
                                                                <tr>
                                                                    <td>
                                                                        <span class="client-order-number">{{ $order->order_number }}</span>
                                                                        <span class="client-order-date">{{ $order->created_at->format('d-m-Y') }}</span>
                                                                    </td>
                                                                    <td>
                                                                        @if ($order->type == 'website')
                                                                            <span class="client-order-pill client-order-pill--type">{{ $keywords['Website'] ?? __('Website') }}</span>
                                                                        @elseif ($order->type == 'qr')
                                                                            <span class="client-order-pill client-order-pill--type">{{ $keywords['QR'] ?? __('QR') }}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if ($order->serving_method == 'on_table')
                                                                            <span class="client-order-pill client-order-pill--service">{{ $keywords['On Table'] ?? __('On Table') }}</span>
                                                                        @elseif ($order->serving_method == 'home_delivery')
                                                                            <span class="client-order-pill client-order-pill--service">{{ $keywords['Home Delivery'] ?? __('Home Delivery') }}</span>
                                                                        @elseif ($order->serving_method == 'pick_up')
                                                                            <span class="client-order-pill client-order-pill--service">{{ $keywords['Pick Up'] ?? __('Pick Up') }}</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                                                    <td class="client-order-price">{{ $order->currency_symbol_position == 'left' ? $order->currency_symbol : '' }}
                                                                        {{ $order->total }}
                                                                        {{ $order->currency_symbol_position == 'right' ? $order->currency_symbol : '' }}
                                                                    </td>
                                                                    <td>
                                                                        <div class="client-order-actions">
                                                                            <a href="{{ route('user.client.orders.details', [getParam(), $order->id]) }}"
                                                                                class="client-order-btn client-order-btn--primary">
                                                                                {{ $keywords['Details'] ?? __('Details') }}
                                                                            </a>
                                                                            @if (strtolower((string) $order->payment_status) != 'completed' && !empty($directPaymentGateways) && in_array($order->type, ['website', 'qr']))
                                                                                <a href="{{ \Illuminate\Support\Facades\URL::signedRoute('user.front.order.payment', [$paymentLinkParam, 'order' => $order->id]) }}"
                                                                                    class="client-order-btn client-order-btn--accent">
                                                                                    Bayar Sekarang
                                                                                </a>
                                                                            @endif
                                                                        </div>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            <tr class="text-center">
                                                                <td colspan="12">
                                                                    {{ $keywords['No Orders'] ?? __('No Orders') }}
                                                                </td>
                                                            </tr>
                                                        @endif
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div>
                                            {{ $orders->links() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
