@extends('user.layout')

@section('sidebar', 'overlay-sidebar')

@section('styles')
    <style>
        .main-panel,
        .main-panel .content,
        .main-panel .page-inner {
            overflow: visible;
        }

        .pos-after-shell {
            display: grid;
            gap: 20px;
            padding-bottom: 28px;
        }

        .pos-after-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 24px;
            color: #fff;
            background: var(--user-card-highlight);
            box-shadow: 0 20px 48px rgba(109, 40, 217, 0.22);
        }

        .pos-after-hero::after {
            content: "";
            position: absolute;
            right: -48px;
            bottom: -72px;
            width: 210px;
            height: 210px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.14);
        }

        .pos-after-hero > * {
            position: relative;
            z-index: 1;
        }

        .pos-after-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.16);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .pos-after-hero h2 {
            margin: 14px 0 10px;
            font-size: clamp(1.8rem, 3vw, 2.5rem);
            font-weight: 800;
        }

        .pos-after-hero p {
            margin: 0;
            max-width: 760px;
            color: rgba(255, 255, 255, 0.9);
        }

        .pos-after-summary {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .pos-after-summary-card {
            border-radius: 18px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
        }

        .pos-after-summary-card span {
            display: block;
            margin-bottom: 6px;
            color: rgba(255, 255, 255, 0.74);
            font-size: 0.8rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .pos-after-summary-card strong {
            display: block;
            font-size: 1rem;
            font-weight: 700;
        }

        .pos-after-actions {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .pos-after-success {
            border: 1px solid rgba(168, 85, 247, 0.18);
            border-radius: 22px;
            padding: 22px;
            background: linear-gradient(135deg, rgba(248, 241, 255, 0.96) 0%, rgba(255, 243, 232, 0.96) 100%);
            box-shadow: 0 18px 38px rgba(109, 40, 217, 0.1);
        }

        .pos-after-success-head {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 14px;
        }

        .pos-after-success-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            background: rgba(168, 85, 247, 0.14);
            color: var(--user-accent-start);
            font-size: 0.82rem;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .pos-after-success h3 {
            margin: 0;
            color: #0f172a;
            font-size: 1.35rem;
            font-weight: 800;
        }

        .pos-after-success p {
            margin: 0;
            color: #475569;
        }

        .pos-after-success-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
        }

        .pos-after-success-actions .btn {
            min-height: 46px;
            border-radius: 14px;
            font-weight: 700;
        }

        .pos-after-card {
            border: 1px solid #e5e7eb;
            border-radius: 22px;
            padding: 22px;
            background: #fff;
            box-shadow: 0 14px 34px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
        }

        .pos-after-card--pay {
            border-color: rgba(168, 85, 247, 0.22);
        }

        .pos-after-card--pending {
            border-color: rgba(249, 115, 22, 0.24);
        }

        .pos-after-icon {
            width: 52px;
            height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 16px;
            margin-bottom: 16px;
            font-size: 1.25rem;
        }

        .pos-after-card--pay .pos-after-icon {
            background: rgba(168, 85, 247, 0.12);
            color: var(--user-accent-start);
        }

        .pos-after-card--pending .pos-after-icon {
            background: rgba(249, 115, 22, 0.14);
            color: var(--user-orange-deep);
        }

        .pos-after-card h3 {
            margin-bottom: 10px;
            color: #0f172a;
            font-size: 1.3rem;
            font-weight: 800;
        }

        .pos-after-card p {
            margin-bottom: 18px;
            color: #475569;
        }

        .pos-after-card ul {
            margin: 0 0 18px;
            padding-left: 18px;
            color: #475569;
        }

        .pos-after-card li + li {
            margin-top: 8px;
        }

        .pos-after-footer {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .pos-after-actions .pos-after-footer {
            margin-top: auto;
        }

        .pos-after-footer .btn {
            min-height: 46px;
            border-radius: 14px;
            font-weight: 700;
            position: relative;
            z-index: 2;
        }

        @media (max-width: 991.98px) {
            .pos-after-summary,
            .pos-after-actions {
                grid-template-columns: 1fr;
            }

            .pos-after-shell {
                gap: 16px;
                padding-bottom: 36px;
            }

            .pos-after-hero {
                border-radius: 20px;
                padding: 18px;
            }

            .pos-after-hero h2 {
                margin: 12px 0 8px;
                font-size: 1.45rem;
            }

            .pos-after-hero p {
                font-size: 0.94rem;
            }

            .pos-after-summary {
                gap: 10px;
                margin-top: 14px;
            }

            .pos-after-summary-card {
                padding: 12px 14px;
            }

            .pos-after-card {
                border-radius: 20px;
                padding: 18px;
            }

            .pos-after-success {
                border-radius: 20px;
                padding: 18px;
            }

            .pos-after-success h3 {
                font-size: 1.1rem;
            }

            .pos-after-success-actions {
                flex-direction: column;
                margin-top: 14px;
            }

            .pos-after-success-actions .btn {
                width: 100%;
                justify-content: center;
            }

            .pos-after-icon {
                width: 46px;
                height: 46px;
                margin-bottom: 12px;
                font-size: 1.05rem;
            }

            .pos-after-card h3 {
                margin-bottom: 8px;
                font-size: 1.05rem;
            }

            .pos-after-card p {
                margin-bottom: 12px;
                font-size: 0.94rem;
            }

            .pos-after-card ul {
                margin-bottom: 12px;
                padding-left: 16px;
                font-size: 0.92rem;
                order: 2;
            }

            .pos-after-card li + li {
                margin-top: 6px;
            }

            .pos-after-footer {
                gap: 10px;
            }

            .pos-after-actions .pos-after-footer {
                order: 1;
                margin-top: 0;
                margin-bottom: 12px;
            }

            .pos-after-shell > .pos-after-footer {
                margin-top: 4px;
                padding-bottom: 18px;
            }

            .pos-after-shell > .pos-after-footer .btn {
                width: 100%;
                justify-content: center;
            }

            .page-header .breadcrumbs {
                display: none;
            }
        }
    </style>
@endsection

@section('content')
    @php
        $payCurrentOrderUrl = route('user.pos.payments', ['search' => $order->order_number]);
        $unpaidOrdersUrl = route('user.pos.payments');
        $backToPosUrl = route('user.pos');
        $lastPaidPosOrderId = session('pos_last_order_id');
        $lastPaidPosOrderDetailUrl = !empty($lastPaidPosOrderId) ? route('user.product.orders.details', $lastPaidPosOrderId) : null;
    @endphp

    <div class="page-header">
        <h4 class="page-title">Pilihan pembayaran POS</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="{{ $backToPosUrl }}">
                    <i class="flaticon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="{{ $backToPosUrl }}">POS</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <span>Pilihan pembayaran</span>
            </li>
        </ul>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="pos-after-shell">
                <section class="pos-after-hero">
                    <span class="pos-after-kicker"><i class="fas fa-check-circle"></i> Pesanan berhasil dibuat</span>
                    <h2>Pilih tindak lanjut untuk order {{ $order->order_number }}</h2>
                    <p>Order POS disimpan sebagai tagihan belum dibayar. Lanjutkan pembayaran order ini sekarang, atau buka daftar semua order POS yang masih menunggu pembayaran.</p>

                    <div class="pos-after-summary">
                        <div class="pos-after-summary-card">
                            <span>Total order</span>
                            <strong>{{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $order->total }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}</strong>
                        </div>
                        <div class="pos-after-summary-card">
                            <span>Pelanggan</span>
                            <strong>{{ $order->billing_fname ?: 'Pelanggan umum' }}</strong>
                        </div>
                        <div class="pos-after-summary-card">
                            <span>Layanan</span>
                            <strong>{{ ucwords(str_replace('_', ' ', $order->serving_method)) }}</strong>
                        </div>
                    </div>
                </section>

                @if (strtolower((string) $order->payment_status) === 'completed' && !empty($lastPaidPosOrderDetailUrl))
                    <section class="pos-after-success">
                        <div class="pos-after-success-head">
                            <div>
                                <span class="pos-after-success-badge"><i class="fas fa-badge-check"></i> Pembayaran selesai</span>
                                <h3 class="mt-3">Order POS terakhir sudah lunas dan siap dicetak</h3>
                            </div>
                            <p>{{ session('success') ?: 'Cetak ulang struk atau buka detail order terakhir langsung dari halaman ini.' }}</p>
                        </div>
                        <div class="pos-after-success-actions">
                            <button type="button" class="btn btn-success" id="afterOrderPrintReceiptBtn">
                                <i class="fas fa-print mr-2"></i>Cetak struk
                            </button>
                            <a href="{{ $lastPaidPosOrderDetailUrl }}" class="btn btn-outline-primary">
                                <i class="fas fa-file-alt mr-2"></i>Lihat detail
                            </a>
                            <a href="{{ $unpaidOrdersUrl }}" class="btn btn-outline-secondary">
                                <i class="fas fa-wallet mr-2"></i>Buka pembayaran POS
                            </a>
                        </div>
                    </section>
                @endif

                <section class="pos-after-actions">
                    <article class="pos-after-card pos-after-card--pay">
                        <span class="pos-after-icon"><i class="fas fa-wallet"></i></span>
                        <h3>Bayar pesanan ini</h3>
                        <p>Buka daftar pembayaran POS dengan order ini sudah difilter, jadi kasir bisa langsung menyelesaikan pembayaran order terbaru.</p>
                        <ul>
                            <li>Fokus ke order {{ $order->order_number }}</li>
                            <li>Cocok untuk langsung menuntaskan pembayaran setelah checkout</li>
                        </ul>
                        <div class="pos-after-footer">
                            <a href="{{ $payCurrentOrderUrl }}" class="btn btn-primary btn-block">Bayar pesanan ini</a>
                        </div>
                    </article>

                    <article class="pos-after-card pos-after-card--pending">
                        <span class="pos-after-icon"><i class="fas fa-receipt"></i></span>
                        <h3>Belum bayar</h3>
                        <p>Tampilkan semua order POS yang belum lunas agar kasir bisa memilih salah satu order yang ingin ditagih kemudian.</p>
                        <ul>
                            <li>Menampilkan seluruh daftar order POS belum dibayar</li>
                            <li>Cocok untuk pelanggan yang membayar belakangan</li>
                        </ul>
                        <div class="pos-after-footer">
                            <a href="{{ $unpaidOrdersUrl }}" class="btn btn-warning btn-block">Lihat order belum bayar</a>
                        </div>
                    </article>
                </section>

                <div class="pos-after-footer">
                    <a href="{{ $backToPosUrl }}" class="btn btn-outline-secondary">Kembali ke kasir</a>
                </div>
            </div>
        </div>
    </div>

    @if (session()->has('pos_last_order_id'))
        <iframe src="{{ route('user.customer.copy') }}" style="display:none;" id="customerReceipt"></iframe>
        <iframe src="{{ route('user.kitchen.copy') }}" style="display:none;" id="kitchenReceipt"></iframe>
    @endif
@endsection

@section('scripts')
    @if (session()->has('pos_last_order_id'))
        <script>
            function printPosReceipts() {
                var customerFrame = document.getElementById('customerReceipt');
                if (customerFrame) {
                    customerFrame.focus();
                    customerFrame.contentWindow.print();
                }

                var kitchenFrame = document.getElementById('kitchenReceipt');
                if (kitchenFrame) {
                    kitchenFrame.focus();
                    kitchenFrame.contentWindow.print();
                }
            }

            $(window).on('load', function () {
                var printButton = document.getElementById('afterOrderPrintReceiptBtn');
                if (printButton) {
                    printButton.addEventListener('click', function () {
                        printPosReceipts();
                    });
                }

                @if (session()->has('success'))
                    printPosReceipts();
                @endif
            });
        </script>
    @endif
@endsection
