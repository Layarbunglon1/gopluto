@extends('user.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">Pencairan Midtrans</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('user.dashboard') }}">
          <i class="flaticon-home"></i>
        </a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">Manajemen Pesanan</a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">Pencairan Midtrans</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-3 col-6">
      <div class="card card-stats card-success card-round">
        <div class="card-body">
          <p class="card-category mb-1">Siap Dicairkan</p>
          <h4 class="card-title mb-0">{{ number_format($availableAmount, 2) }}</h4>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card card-stats card-warning card-round">
        <div class="card-body">
          <p class="card-category mb-1">Masih Ditahan</p>
          <h4 class="card-title mb-0">{{ number_format($heldAmount, 2) }}</h4>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card card-stats card-info card-round">
        <div class="card-body">
          <p class="card-category mb-1">Menunggu Transfer</p>
          <h4 class="card-title mb-0">{{ number_format($requestedAmount, 2) }}</h4>
        </div>
      </div>
    </div>
    <div class="col-md-3 col-6">
      <div class="card card-stats card-primary card-round">
        <div class="card-body">
          <p class="card-category mb-1">Sudah Dibayar</p>
          <h4 class="card-title mb-0">{{ number_format($paidAmount, 2) }}</h4>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Ajukan Pencairan</div>
          <p class="mb-0 text-muted">Semua order Midtrans platform yang sudah melewati 3 hari kerja akan ikut ke permintaan ini.</p>
        </div>
        <div class="card-body">
          <form action="{{ route('user.payouts.request') }}" method="POST">
            @csrf
            <div class="form-group">
              <label>Total yang akan diajukan</label>
              <input type="text" class="form-control" value="{{ number_format($availableAmount, 2) }}" readonly>
            </div>
            <div class="form-group">
              <label>Nama Bank</label>
              <input type="text" name="bank_name" class="form-control" value="{{ old('bank_name') }}" required>
            </div>
            <div class="form-group">
              <label>Atas Nama</label>
              <input type="text" name="account_name" class="form-control" value="{{ old('account_name') }}" required>
            </div>
            <div class="form-group">
              <label>Nomor Rekening</label>
              <input type="text" name="account_number" class="form-control" value="{{ old('account_number') }}" required>
            </div>
            <div class="form-group mb-0">
              <label>Catatan</label>
              <textarea name="note" class="form-control" rows="4">{{ old('note') }}</textarea>
            </div>
            <div class="mt-4 text-right">
              <button type="submit" class="btn btn-success" {{ $availableAmount <= 0 ? 'disabled' : '' }}>Kirim Permintaan Pencairan</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Order Siap Dicairkan</div>
        </div>
        <div class="card-body">
          @if ($availableOrders->isEmpty())
            <p class="mb-0 text-muted">Belum ada order yang melewati masa tahan 3 hari kerja.</p>
          @else
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Order</th>
                    <th>Total</th>
                    <th>Tersedia Sejak</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($availableOrders as $order)
                    <tr>
                      <td>{{ $order->order_number }}</td>
                      <td>{{ number_format((float) $order->total, 2) }}</td>
                      <td>{{ optional($order->payout_hold_until)->format('d M Y H:i') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Order Masih Ditahan</div>
        </div>
        <div class="card-body">
          @if ($heldOrders->isEmpty())
            <p class="mb-0 text-muted">Tidak ada order Midtrans platform yang sedang dalam masa tahan.</p>
          @else
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Order</th>
                    <th>Total</th>
                    <th>Bisa Dicairkan</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($heldOrders as $order)
                    <tr>
                      <td>{{ $order->order_number }}</td>
                      <td>{{ number_format((float) $order->total, 2) }}</td>
                      <td>{{ optional($order->payout_hold_until)->format('d M Y H:i') }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Riwayat Permintaan Pencairan</div>
        </div>
        <div class="card-body">
          @if ($payoutRequests->count() === 0)
            <p class="mb-0 text-muted">Belum ada permintaan pencairan.</p>
          @else
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Bank</th>
                    <th>Rekening</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($payoutRequests as $payoutRequest)
                    <tr>
                      <td>{{ optional($payoutRequest->created_at)->format('d M Y H:i') }}</td>
                      <td>{{ number_format((float) $payoutRequest->amount, 2) }}</td>
                      <td>{{ $payoutRequest->bank_name }}</td>
                      <td>{{ $payoutRequest->account_number }}<br><small>{{ $payoutRequest->account_name }}</small></td>
                      <td>
                        <span class="badge {{ $payoutRequest->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                          {{ $payoutRequest->status === 'paid' ? 'Dibayar' : 'Menunggu' }}
                        </span>
                      </td>
                      <td>{{ $payoutRequest->admin_note ?: '-' }}</td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <div class="mt-4">{{ $payoutRequests->links() }}</div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection