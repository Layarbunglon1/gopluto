@extends('admin.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">Payout Owner</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}"><i class="flaticon-home"></i></a>
      </li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">Payment Log</a></li>
      <li class="separator"><i class="flaticon-right-arrow"></i></li>
      <li class="nav-item"><a href="#">Payout Owner</a></li>
    </ul>
  </div>

  <div class="row">
    <div class="col-md-6 col-lg-3">
      <div class="card card-stats card-warning card-round">
        <div class="card-body">
          <p class="card-category mb-1">Pending</p>
          <h4 class="card-title mb-0">{{ number_format($pendingAmount, 2) }}</h4>
        </div>
      </div>
    </div>
    <div class="col-md-6 col-lg-3">
      <div class="card card-stats card-success card-round">
        <div class="card-body">
          <p class="card-category mb-1">Sudah Dibayar</p>
          <h4 class="card-title mb-0">{{ number_format($paidAmount, 2) }}</h4>
        </div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card">
        <div class="card-body py-3">
          <form action="{{ route('admin.payouts.index') }}" method="GET" class="d-flex" style="gap: 12px;">
            <select name="status" class="form-control">
              <option value="" {{ $currentStatus === '' ? 'selected' : '' }}>Semua Status</option>
              <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
              <option value="paid" {{ $currentStatus === 'paid' ? 'selected' : '' }}>Paid</option>
            </select>
            <button type="submit" class="btn btn-primary">Filter</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-12">
      <div class="card">
        <div class="card-header">
          <div class="card-title">Daftar Payout Owner</div>
        </div>
        <div class="card-body">
          @if ($requests->count() === 0)
            <p class="mb-0 text-muted">Belum ada permintaan payout owner.</p>
          @else
            <div class="table-responsive">
              <table class="table table-striped">
                <thead>
                  <tr>
                    <th>Owner</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Bank</th>
                    <th>Status</th>
                    <th>Catatan</th>
                    <th class="text-right">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($requests as $requestItem)
                    <tr>
                      <td>
                        {{ optional($requestItem->user)->username ?: '-' }}<br>
                        <small>{{ optional($requestItem->user)->email ?: '-' }}</small>
                      </td>
                      <td>{{ optional($requestItem->created_at)->format('d M Y H:i') }}</td>
                      <td>{{ number_format((float) $requestItem->amount, 2) }}</td>
                      <td>
                        {{ $requestItem->bank_name }}<br>
                        <small>{{ $requestItem->account_name }} - {{ $requestItem->account_number }}</small>
                      </td>
                      <td>
                        <span class="badge {{ $requestItem->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                          {{ strtoupper($requestItem->status) }}
                        </span>
                      </td>
                      <td>
                        {{ $requestItem->note ?: '-' }}
                        @if (!empty($requestItem->admin_note))
                          <hr class="my-2">
                          <strong>Admin:</strong> {{ $requestItem->admin_note }}
                        @endif
                      </td>
                      <td class="text-right">
                        @if ($requestItem->status !== 'paid')
                          <form action="{{ route('admin.payouts.markPaid') }}" method="POST">
                            @csrf
                            <input type="hidden" name="payout_request_id" value="{{ $requestItem->id }}">
                            <textarea name="admin_note" class="form-control mb-2" rows="2" placeholder="Catatan admin (opsional)"></textarea>
                            <button type="submit" class="btn btn-success btn-sm">Tandai Dibayar</button>
                          </form>
                        @else
                          <small>{{ optional($requestItem->processed_at)->format('d M Y H:i') }}</small>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <div class="mt-4">{{ $requests->links() }}</div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection