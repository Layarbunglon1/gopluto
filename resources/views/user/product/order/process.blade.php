@extends('user.layout')

@section('content')
    @php
        $servingMethodLabels = [
            'on_table' => 'Makan di Tempat',
            'pick_up' => 'Ambil Sendiri',
            'home_delivery' => 'Antar ke Rumah',
        ];

        $orderStatusLabels = [
            'pending' => 'Menunggu',
            'received' => 'Diterima',
            'preparing' => 'Diproses',
            'ready_to_pick_up' => 'Siap Diambil',
            'picked_up' => 'Sudah Diambil',
            'delivered' => 'Sudah Diantar',
            'ready_to_serve' => 'Siap Disajikan',
            'served' => 'Tersaji',
            'cancelled' => 'Dibatalkan',
        ];

        $supportsDirectPayment = !empty($directPaymentGateways);
    @endphp

    <div class="page-header">
        <h4 class="page-title">Proses Order</h4>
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
                <a href="#">Manajemen Pesanan</a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">Proses Order</a>
            </li>
        </ul>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col-lg-8">
                            <div class="card-title mb-1">Antrian pembayaran order</div>
                            <p class="mb-0 text-muted">Menu ini khusus menampilkan order yang belum dibayar. Setelah status pembayaran diubah menjadi lunas, order akan hilang dari daftar ini.</p>
                        </div>
                        <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                            <a href="{{ route('user.product.orders') }}" class="btn btn-outline-primary btn-sm">Lihat semua order</a>
                        </div>
                    </div>
                    <form id="processSearchForm" action="{{ route('user.product.orders.process') }}" method="GET" class="mt-4">
                        <div class="row no-gutters">
                            <div class="col-lg-2">
                                <div class="form-group px-0">
                                    <label for="">Sumber Order</label>
                                    <select name="orders_from" class="form-control" onchange="document.getElementById('processSearchForm').submit()">
                                        <option value="" {{ empty(request()->input('orders_from')) ? 'selected' : '' }}>Semua</option>
                                        @if (!empty($packagePermissions) && in_array('Online Order', $packagePermissions))
                                            <option value="website" {{ request()->input('orders_from') == 'website' ? 'selected' : '' }}>Website</option>
                                        @endif
                                        @if (!empty($packagePermissions) && in_array('QR Menu', $packagePermissions) && in_array('Online Order', $packagePermissions))
                                            <option value="qr" {{ request()->input('orders_from') == 'qr' ? 'selected' : '' }}>QR Menu</option>
                                        @endif
                                        @if (!empty($packagePermissions) && in_array('POS', $packagePermissions))
                                            <option value="pos" {{ request()->input('orders_from') == 'pos' ? 'selected' : '' }}>POS</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group px-0">
                                    <label for="">Metode Layanan</label>
                                    <select name="serving_method" class="form-control" onchange="document.getElementById('processSearchForm').submit()">
                                        <option value="" {{ empty(request()->input('serving_method')) ? 'selected' : '' }}>Semua</option>
                                        @if (!empty($packagePermissions) && in_array('On Table', $packagePermissions))
                                            <option value="on_table" {{ request()->input('serving_method') == 'on_table' ? 'selected' : '' }}>Makan di Tempat</option>
                                        @endif
                                        @if (!empty($packagePermissions) && in_array('Pick Up', $packagePermissions))
                                            <option value="pick_up" {{ request()->input('serving_method') == 'pick_up' ? 'selected' : '' }}>Ambil Sendiri</option>
                                        @endif
                                        @if (!empty($packagePermissions) && in_array('Home Delivery', $packagePermissions))
                                            <option value="home_delivery" {{ request()->input('serving_method') == 'home_delivery' ? 'selected' : '' }}>Antar ke Rumah</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group px-0">
                                    <label for="">Status Order</label>
                                    <select name="order_status" class="form-control" onchange="document.getElementById('processSearchForm').submit()">
                                        <option value="" {{ empty(request()->input('order_status')) ? 'selected' : '' }}>Semua</option>
                                        @foreach ($orderStatusLabels as $statusValue => $statusLabel)
                                            <option value="{{ $statusValue }}" {{ request()->input('order_status') == $statusValue ? 'selected' : '' }}>{{ $statusLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group px-0">
                                    <label for="">Tanggal Order</label>
                                    <input class="form-control datepicker" type="text" name="order_date" onchange="document.getElementById('processSearchForm').submit()" autocomplete="off" value="{{ request()->input('order_date') }}">
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group px-0">
                                    <label for="">Nomor Order</label>
                                    <input class="form-control" type="text" name="search" placeholder="Cari nomor order" value="{{ request()->input('search') ? request()->input('search') : '' }}">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    @if ($orders->count() === 0)
                        <div class="text-center py-5">
                            <h4 class="mb-2">Tidak ada order proses</h4>
                            <p class="mb-0 text-muted">Semua order yang tampil di sini adalah order yang masih menunggu pembayaran.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-striped mt-3">
                                <thead>
                                    <tr>
                                        <th scope="col">Nomor Order</th>
                                        <th scope="col">Pelanggan</th>
                                        <th scope="col">Total</th>
                                        <th scope="col">Layanan</th>
                                        <th scope="col">Status Proses</th>
                                        <th scope="col">Pembayaran</th>
                                        <th scope="col">Sumber</th>
                                        <th scope="col">Waktu</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr>
                                            <td>
                                                <strong>{{ $order->order_number }}</strong>
                                            </td>
                                            <td>
                                                {{ $order->billing_fname ?: '-' }}<br>
                                                <small class="text-muted">{{ $order->billing_number ?: 'Tanpa nomor' }}</small>
                                            </td>
                                            <td>
                                                {{ $userBe->base_currency_symbol_position == 'left' ? $userBe->base_currency_symbol : '' }}{{ $order->total }}{{ $userBe->base_currency_symbol_position == 'right' ? $userBe->base_currency_symbol : '' }}
                                            </td>
                                            <td>
                                                {{ $servingMethodLabels[$order->serving_method] ?? ucfirst(str_replace('_', ' ', $order->serving_method)) }}
                                            </td>
                                            <td>
                                                <span class="badge badge-secondary">{{ $orderStatusLabels[$order->order_status] ?? ucfirst(str_replace('_', ' ', $order->order_status)) }}</span>
                                            </td>
                                            <td>
                                                @if ($order->type == 'pos' || $order->gateway_type == 'offline')
                                                    <form id="paymentProcessForm{{ $order->id }}" class="d-inline-block" action="{{ route('user.product.order.payment') }}" method="post">
                                                        @csrf
                                                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                                                        <select class="form-control form-control-sm bg-warning" name="payment_status" onchange="document.getElementById('paymentProcessForm{{ $order->id }}').submit();">
                                                            <option value="Pending" {{ $order->payment_status == 'Pending' ? 'selected' : '' }}>Belum Lunas</option>
                                                            <option value="Completed">Lunas</option>
                                                        </select>
                                                    </form>
                                                @elseif($supportsDirectPayment && in_array($order->type, ['website', 'qr']))
                                                    <div class="d-flex flex-column">
                                                        <span class="badge badge-warning mb-2">Menunggu pembayaran gateway</span>
                                                        <a class="btn btn-outline-primary btn-sm" target="_blank" href="{{ \Illuminate\Support\Facades\URL::signedRoute('user.front.order.payment', [$paymentLinkParam, 'order' => $order->id]) }}">Buka link bayar</a>
                                                    </div>
                                                @else
                                                    <span class="badge badge-warning">Menunggu pembayaran online</span>
                                                @endif
                                            </td>
                                            <td class="text-capitalize">{{ $order->type ?: '-' }}</td>
                                            <td>{{ Carbon\Carbon::parse($order->created_at)->timezone($userBe->timezone) }}</td>
                                            <td>
                                                <a class="btn btn-outline-primary btn-sm" href="{{ route('user.product.orders.details', $order->id) }}">Detail</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="d-inline-block mx-auto">
                            {{ $orders->appends(['orders_from' => request()->input('orders_from'), 'serving_method' => request()->input('serving_method'), 'order_status' => request()->input('order_status'), 'order_date' => request()->input('order_date'), 'search' => request()->input('search')])->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('assets/tenant/js/popup_blade.js') }}"></script>
@endsection
