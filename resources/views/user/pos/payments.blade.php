@extends('user.layout')

@section('styles')
    <style>
        .main-panel,
        .main-panel .content,
        .main-panel .page-inner {
            overflow: visible;
        }

        .pos-payment-shell {
            display: grid;
            gap: 18px;
            padding-bottom: 12px;
        }

        .pos-payment-hero {
            position: relative;
            overflow: hidden;
            border-radius: 24px;
            padding: 24px;
            color: #fff;
            background: linear-gradient(135deg, var(--user-accent-deep) 0%, var(--user-accent-start) 42%, var(--user-accent-mid) 72%, var(--user-accent-end) 100%);
            box-shadow: 0 20px 46px rgba(109, 40, 217, 0.22);
        }

        .pos-payment-hero::after {
            content: "";
            position: absolute;
            right: -56px;
            bottom: -82px;
            width: 230px;
            height: 230px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .pos-payment-hero > * {
            position: relative;
            z-index: 1;
        }

        .pos-payment-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .pos-payment-hero h2 {
            margin: 14px 0 10px;
            font-size: clamp(1.8rem, 3vw, 2.4rem);
            font-weight: 800;
        }

        .pos-payment-hero p {
            margin: 0;
            max-width: 760px;
            color: rgba(255, 255, 255, 0.84);
        }

        .pos-payment-hero-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .pos-payment-hero-stat {
            border-radius: 18px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(8px);
        }

        .pos-payment-hero-stat span {
            display: block;
            margin-bottom: 6px;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.78rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .pos-payment-hero-stat strong {
            display: block;
            font-size: 1rem;
            font-weight: 700;
        }

        .pos-payment-board {
            border-radius: 24px;
            overflow: hidden;
        }

        .pos-payment-board .card-header,
        .pos-payment-board .card-body,
        .pos-payment-board .card-footer {
            padding: 20px;
        }

        .pos-payment-header-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 16px;
            align-items: flex-start;
        }

        .pos-payment-header-note {
            margin: 10px 0 0;
            color: #64748b;
            max-width: 760px;
        }

        .pos-payment-filter {
            margin-top: 18px;
            padding: 16px;
            border: 1px solid rgba(168, 85, 247, 0.14);
            border-radius: 18px;
            background: linear-gradient(180deg, rgba(255, 255, 255, 1) 0%, rgba(249, 243, 255, 0.96) 100%);
        }

        .pos-payment-filter .form-control,
        .pos-payment-filter .btn {
            min-height: 46px;
            border-radius: 14px;
        }

        .pos-payment-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 18px;
        }

        .pos-payment-card {
            border: 1px solid rgba(168, 85, 247, 0.12);
            border-radius: 18px;
            box-shadow: 0 16px 34px rgba(109, 40, 217, 0.08);
        }

        .pos-payment-success {
            display: grid;
            gap: 14px;
            margin-bottom: 18px;
            padding: 18px;
            border: 1px solid rgba(168, 85, 247, 0.18);
            border-radius: 18px;
            background: linear-gradient(135deg, rgba(247, 240, 255, 0.96) 0%, rgba(255, 242, 232, 0.96) 100%);
            box-shadow: 0 16px 30px rgba(109, 40, 217, 0.1);
        }

        .pos-payment-success-head {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            align-items: flex-start;
        }

        .pos-payment-success-kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(168, 85, 247, 0.12);
            color: var(--user-accent-start);
            font-size: 0.76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .pos-payment-success h5 {
            margin: 10px 0 6px;
            color: var(--user-accent-deep);
            font-size: 1.15rem;
            font-weight: 800;
        }

        .pos-payment-success p {
            margin: 0;
            color: var(--user-text-soft);
        }

        .pos-payment-success-meta {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        .pos-payment-success-meta div {
            padding: 12px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.86);
            border: 1px solid rgba(168, 85, 247, 0.12);
        }

        .pos-payment-success-meta span {
            display: block;
            margin-bottom: 4px;
            color: #64748b;
            font-size: 0.78rem;
        }

        .pos-payment-success-meta strong {
            color: #0f172a;
            font-size: 0.95rem;
        }

        .pos-payment-success-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .pos-payment-success-actions .btn {
            min-height: 44px;
            border-radius: 14px;
            font-weight: 800;
        }

        .pos-payment-card .card-body {
            padding: 20px;
        }

        .pos-payment-card .card-body.d-flex.flex-column {
            gap: 16px;
        }

        .pos-payment-label {
            display: inline-flex;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(251, 146, 60, 0.14);
            color: var(--user-orange-deep);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
        }

        .pos-payment-total {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0f172a;
        }

        .pos-payment-meta {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }

        .pos-payment-meta span {
            display: block;
            color: #64748b;
            font-size: 0.8rem;
            margin-bottom: 4px;
        }

        .pos-payment-meta strong {
            color: #0f172a;
            font-size: 0.95rem;
        }

        .pos-payment-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .pos-payment-form {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px dashed #e5e7eb;
        }

        .pos-payment-form.mt-auto {
            margin-top: 18px !important;
        }

        .pos-payment-form .form-group:last-of-type {
            margin-bottom: 0;
        }

        .pos-payment-form .form-control {
            min-height: 44px;
            border-radius: 12px;
        }

        .pos-method-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 10px;
        }

        .pos-method-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background: #fff;
            color: #334155;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pos-method-button:hover,
        .pos-method-button.is-active {
            background: linear-gradient(135deg, var(--user-accent-start) 0%, var(--user-accent-mid) 100%);
            border-color: transparent;
            color: #fff;
            box-shadow: 0 12px 28px rgba(109, 40, 217, 0.18);
        }

        .cash-fields {
            display: none;
        }

        .cash-fields.is-visible {
            display: flex;
        }

        .pos-payment-actions form,
        .pos-payment-actions a {
            flex: 1;
        }

        .pos-payment-actions .btn {
            width: 100%;
            border-radius: 12px;
            min-height: 46px;
            font-weight: 700;
            position: relative;
            z-index: 2;
        }

        @media (max-width: 991.98px) {
            .pos-payment-hero-stats {
                grid-template-columns: 1fr;
            }

            .pos-payment-grid {
                grid-template-columns: 1fr;
            }

            .pos-payment-hero,
            .pos-payment-board {
                border-radius: 20px;
            }

            .pos-payment-hero,
            .pos-payment-board .card-header,
            .pos-payment-board .card-body,
            .pos-payment-board .card-footer {
                padding: 18px;
            }

            .page-header .breadcrumbs {
                display: none;
            }

            .pos-payment-actions {
                flex-direction: column;
                gap: 8px;
                margin-top: 10px;
            }

            .pos-payment-meta {
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                margin-top: 10px;
            }

            .pos-method-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 8px;
            }

            .pos-method-button {
                min-height: 40px;
                padding: 7px 8px;
                font-size: 0.9rem;
            }

            .pos-payment-form small.text-muted {
                display: none !important;
            }

            .pos-payment-actions .btn {
                min-height: 42px;
            }

            .pos-payment-success-head,
            .pos-payment-success-meta {
                grid-template-columns: 1fr;
                display: grid;
            }

            .pos-payment-success-actions {
                flex-direction: column;
            }
        }

        @media (max-width: 575.98px) {
            .pos-payment-grid {
                gap: 14px;
            }

            .pos-payment-card {
                border-radius: 16px;
            }

            .pos-payment-card .card-body {
                padding: 16px;
            }

            .pos-payment-card .card-body.d-flex.flex-column {
                gap: 12px;
            }

            .pos-payment-total {
                font-size: 1.35rem;
            }

            .pos-payment-meta {
                grid-template-columns: 1fr;
                gap: 10px;
                margin-top: 8px;
            }

            .pos-payment-form {
                margin-top: 12px;
                padding-top: 14px;
            }

            .pos-payment-form.mt-auto {
                margin-top: 12px !important;
            }

            .pos-method-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .pos-payment-form small.text-muted {
                margin-top: 8px !important;
                margin-bottom: 0 !important;
                font-size: 0.82rem;
                line-height: 1.4;
            }

            .cash-fields .form-group {
                margin-bottom: 10px !important;
            }

            .pos-payment-actions {
                margin-top: 10px;
            }

            .card-footer {
                padding-bottom: 24px;
            }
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
        $paymentSearchValue = request('search');
    @endphp

    <div class="page-header">
        <h4 class="page-title">Pembayaran POS</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="{{ route('user.dashboard') }}">
                    <i class="flaticon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">POS</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">Pembayaran POS</a>
            </li>
        </ul>
    </div>

    <div class="pos-payment-shell">
        <section class="pos-payment-hero">
            <span class="pos-payment-kicker"><i class="fas fa-wallet"></i> Pembayaran POS</span>
            <h2>Kelola tagihan kasir dengan alur yang lebih detail</h2>
            <p>Semua order POS yang belum lunas dikumpulkan di satu tempat agar kasir bisa cek nominal, pelanggan, layanan, dan menyelesaikan pembayaran tanpa berpindah halaman berkali-kali.</p>

            <div class="pos-payment-hero-stats">
                <div class="pos-payment-hero-stat">
                    <span>Order tertampil</span>
                    <strong>{{ $orders->count() }} order</strong>
                </div>
                <div class="pos-payment-hero-stat">
                    <span>Metode aktif</span>
                    <strong>{{ $pmethods->count() }} metode</strong>
                </div>
                <div class="pos-payment-hero-stat">
                    <span>Filter aktif</span>
                    <strong>{{ $paymentSearchValue ?: 'Semua order' }}</strong>
                </div>
            </div>
        </section>

        <div class="row">
        <div class="col-lg-12">
            <div class="card pos-payment-board">
                <div class="card-header">
                    <div class="pos-payment-header-row">
                        <div>
                            <div class="card-title mb-1">Daftar order POS belum lunas</div>
                            <p class="mb-0 pos-payment-header-note">Halaman ini langsung fokus ke pembayaran. Setiap kartu menampilkan informasi yang lebih lengkap agar pengecekan order, nominal, metode, dan pelanggan bisa selesai lebih cepat.</p>
                        </div>
                        <div class="mt-3 mt-lg-0">
                            <a href="{{ route('user.product.orders.process', ['orders_from' => 'pos']) }}" class="btn btn-outline-primary btn-sm">Lihat antrian lengkap</a>
                        </div>
                    </div>

                    <form action="{{ route('user.pos.payments') }}" method="GET" class="pos-payment-filter">
                        <div class="row">
                            <div class="col-lg-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari nomor order, nama pelanggan, atau nomor HP" value="{{ request('search') }}">
                            </div>
                            <div class="col-lg-2 mt-2 mt-lg-0">
                                <button type="submit" class="btn btn-primary btn-block">Cari</button>
                            </div>
                            <div class="col-lg-2 mt-2 mt-lg-0">
                                <a href="{{ route('user.pos.payments') }}" class="btn btn-light btn-block">Reset</a>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    @if (session()->has('success') && !empty($lastPaidPosOrder) && strtolower((string) $lastPaidPosOrder->payment_status) === 'completed')
                        @php
                            $lastPaidCurrencyLeft = $lastPaidPosOrder->currency_symbol_position == 'left' ? $lastPaidPosOrder->currency_symbol : '';
                            $lastPaidCurrencyRight = $lastPaidPosOrder->currency_symbol_position == 'right' ? $lastPaidPosOrder->currency_symbol : '';
                        @endphp
                        <div class="pos-payment-success">
                            <div class="pos-payment-success-head">
                                <div>
                                    <span class="pos-payment-success-kicker"><i class="fas fa-check-circle"></i> Pembayaran selesai</span>
                                    <h5>{{ $lastPaidPosOrder->order_number }} sudah lunas</h5>
                                    <p>Struk siap dicetak kembali atau detail order bisa dibuka untuk pengecekan akhir.</p>
                                </div>
                            </div>
                            <div class="pos-payment-success-meta">
                                <div>
                                    <span>Total dibayar</span>
                                    <strong>{{ $lastPaidCurrencyLeft }}{{ $lastPaidPosOrder->total }}{{ $lastPaidCurrencyRight }}</strong>
                                </div>
                                <div>
                                    <span>Metode</span>
                                    <strong>{{ $lastPaidPosOrder->method ?: 'POS' }}</strong>
                                </div>
                                <div>
                                    <span>Pelanggan</span>
                                    <strong>{{ $lastPaidPosOrder->billing_fname ?: 'Pelanggan umum' }}</strong>
                                </div>
                            </div>
                            <div class="pos-payment-success-actions">
                                <button type="button" class="btn btn-success" id="posPrintReceiptBtn">
                                    <i class="fas fa-print mr-2"></i>Cetak struk
                                </button>
                                <a href="{{ route('user.product.orders.details', $lastPaidPosOrder->id) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-file-alt mr-2"></i>Lihat detail
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($pmethods->isEmpty())
                        <div class="alert alert-warning mb-4">
                            Metode pembayaran POS belum tersedia. Tambahkan dulu di menu metode pembayaran agar kasir bisa menutup transaksi dari halaman ini.
                        </div>
                    @endif
                    @if ($orders->isEmpty())
                        <div class="text-center py-5">
                            <h4 class="mb-2">Tidak ada tagihan POS</h4>
                            <p class="mb-0 text-muted">Semua order POS sudah lunas atau belum ada transaksi baru.</p>
                        </div>
                    @else
                        <div class="pos-payment-grid">
                            @foreach ($orders as $order)
                                @php
                                    $currencyLeft = $order->currency_symbol_position == 'left' ? $order->currency_symbol : '';
                                    $currencyRight = $order->currency_symbol_position == 'right' ? $order->currency_symbol : '';
                                @endphp
                                <div class="card pos-payment-card h-100">
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <div>
                                                <span class="pos-payment-label">Belum Lunas</span>
                                                <h5 class="mt-3 mb-1">{{ $order->order_number }}</h5>
                                                <p class="mb-0 text-muted">{{ $order->billing_fname ?: 'Pelanggan umum' }}</p>
                                            </div>
                                            <div class="text-right">
                                                <div class="pos-payment-total">{{ $currencyLeft }}{{ $order->total }}{{ $currencyRight }}</div>
                                                <small class="text-muted">{{ \Carbon\Carbon::parse($order->created_at)->timezone($userBe->timezone)->format('d M Y H:i') }}</small>
                                            </div>
                                        </div>

                                        <div class="pos-payment-meta">
                                            <div>
                                                <span>Layanan</span>
                                                <strong>{{ $servingMethodLabels[$order->serving_method] ?? ucfirst(str_replace('_', ' ', $order->serving_method)) }}</strong>
                                            </div>
                                            <div>
                                                <span>No. HP</span>
                                                <strong>{{ $order->billing_number ?: '-' }}</strong>
                                            </div>
                                            <div>
                                                <span>Status Order</span>
                                                <strong>{{ ucfirst(str_replace('_', ' ', $order->order_status ?: 'pending')) }}</strong>
                                            </div>
                                            <div>
                                                <span>Metode Bayar</span>
                                                <strong>{{ $order->method ?: 'Tunai / POS' }}</strong>
                                            </div>
                                        </div>

                                        <form action="{{ route('user.pos.payment') }}" method="POST" class="pos-payment-form mt-auto js-pos-payment-form" data-total="{{ $order->total }}">
                                                @csrf
                                                <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                <div class="form-group mb-3">
                                                    <label class="mb-2">Metode Pembayaran</label>
                                                    <input type="hidden" name="payment_method" class="js-payment-method" value="{{ old('order_id') == $order->id ? old('payment_method') : '' }}" {{ $pmethods->isEmpty() ? 'disabled' : '' }}>
                                                    <div class="pos-method-grid">
                                                        @foreach ($pmethods as $pmethod)
                                                            @php
                                                                $isActiveMethod = old('order_id') == $order->id && old('payment_method') == $pmethod->name;
                                                            @endphp
                                                            <button type="button" class="pos-method-button js-method-button {{ $isActiveMethod ? 'is-active' : '' }}" data-method="{{ $pmethod->name }}">{{ $pmethod->name }}</button>
                                                        @endforeach
                                                    </div>
                                                    <small class="text-muted d-block mt-2">Pilih salah satu metode lalu tekan tombol selesaikan pembayaran.</small>
                                                </div>

                                                @php
                                                    $oldPaymentMethod = strtolower(trim((string) old('payment_method')));
                                                    $showCashFields = old('order_id') == $order->id && (str_contains($oldPaymentMethod, 'cash') || str_contains($oldPaymentMethod, 'tunai'));
                                                @endphp
                                                <div class="row cash-fields js-cash-fields {{ $showCashFields ? 'is-visible' : '' }}">
                                                    <div class="col-md-6">
                                                        <div class="form-group mb-3">
                                                            <label class="mb-2">Uang Diterima</label>
                                                            <input type="number" step="0.01" min="{{ $order->total }}" name="cash_received" class="form-control js-cash-received" value="{{ old('order_id') == $order->id ? old('cash_received') : '' }}" placeholder="{{ $order->total }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group mb-3">
                                                            <label class="mb-2">Kembalian</label>
                                                            <input type="number" step="0.01" min="0" name="cash_change" class="form-control js-cash-change" value="{{ old('order_id') == $order->id ? old('cash_change') : '' }}" placeholder="Otomatis dihitung">
                                                        </div>
                                                    </div>
                                                </div>

                                                @if ($errors->any() && old('order_id') == $order->id)
                                                    <div class="alert alert-danger py-2">
                                                        @foreach ($errors->all() as $error)
                                                            <div>{{ $error }}</div>
                                                        @endforeach
                                                    </div>
                                                @endif

                                                <div class="pos-payment-actions">
                                                    <button type="submit" class="btn btn-success" {{ $pmethods->isEmpty() ? 'disabled' : '' }}>Selesaikan Pembayaran</button>
                                                    <a href="{{ route('user.product.orders.details', $order->id) }}" class="btn btn-outline-primary">Detail</a>
                                                </div>
                                            </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="card-footer">
                    <div class="d-flex justify-content-center">
                        {{ $orders->appends(['search' => request('search')])->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <div id="customerCopy">
        <iframe id="customerReceipt" src="{{ url('user/print/customer-copy') }}" style="display:none;"></iframe>
    </div>
    <div id="kitchenCopy">
        <iframe id="kitchenReceipt" src="{{ url('user/print/kitchen-copy') }}" style="display:none;"></iframe>
    </div>
@endsection

@section('scripts')
    @if (Session::has('success') && Session::has('pos_last_order_id'))
        <script>
            function printPosReceipts() {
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
            }

            window.addEventListener('load', function () {
                var printButton = document.getElementById('posPrintReceiptBtn');
                if (printButton) {
                    printButton.addEventListener('click', function () {
                        printPosReceipts();
                    });
                }

                printPosReceipts();
            });
        </script>
    @endif

    <script>
        (function () {
            function toggleCashFields(form) {
                const methodField = form.querySelector('.js-payment-method');
                const methodButtons = form.querySelectorAll('.js-method-button');
                const cashFields = form.querySelector('.js-cash-fields');
                const cashReceived = form.querySelector('.js-cash-received');
                const cashChange = form.querySelector('.js-cash-change');

                if (!methodField || !cashFields) {
                    return;
                }

                const method = (methodField.value || '').trim().toLowerCase();
                const isCash = method.includes('cash') || method.includes('tunai');

                methodButtons.forEach(function (button) {
                    button.classList.toggle('is-active', button.dataset.method === methodField.value);
                });

                cashFields.classList.toggle('is-visible', isCash);

                if (cashReceived) {
                    cashReceived.required = isCash;
                }

                if (!isCash && cashReceived) {
                    cashReceived.value = '';
                }

                if (!isCash && cashChange) {
                    cashChange.value = '';
                }
            }

            document.querySelectorAll('.js-pos-payment-form').forEach(function (form) {
                const methodField = form.querySelector('.js-payment-method');
                const methodButtons = form.querySelectorAll('.js-method-button');
                const cashReceived = form.querySelector('.js-cash-received');
                const cashChange = form.querySelector('.js-cash-change');
                const total = Number(form.dataset.total || 0);

                toggleCashFields(form);

                methodButtons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        methodField.value = button.dataset.method || '';
                        toggleCashFields(form);
                    });
                });

                if (cashReceived && cashChange) {
                    cashReceived.addEventListener('input', function () {
                        const received = Number(cashReceived.value || 0);
                        if (!Number.isNaN(received) && received >= total) {
                            cashChange.value = (received - total).toFixed(2);
                        } else {
                            cashChange.value = '';
                        }
                    });
                }
            });
        })();
    </script>
@endsection