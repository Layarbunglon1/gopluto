@extends('user.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">Request Lagu</h4>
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
        <a href="#">Cafe</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">Request Lagu</a>
      </li>
    </ul>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
          <div>
            <div class="card-title mb-1">Status Fitur Request Lagu</div>
            <p class="mb-0 text-muted">Atur apakah pelanggan yang scan QR meja bisa mengirim request lagu.</p>
          </div>
          <span class="badge {{ $songRequestFeatureEnabled ? 'badge-success' : 'badge-secondary' }} px-3 py-2">
            {{ $songRequestFeatureEnabled ? 'Aktif' : 'Nonaktif' }}
          </span>
        </div>
        <div class="card-body pt-4">
          <form action="{{ route('user.song.requests.feature.status') }}" method="POST">
            @csrf
            <div class="selectgroup w-100">
              <label class="selectgroup-item">
                <input type="radio" name="qr_song_request" value="1" class="selectgroup-input" {{ $songRequestFeatureEnabled ? 'checked' : '' }}>
                <span class="selectgroup-button">Aktifkan di QR Meja</span>
              </label>
              <label class="selectgroup-item">
                <input type="radio" name="qr_song_request" value="0" class="selectgroup-input" {{ !$songRequestFeatureEnabled ? 'checked' : '' }}>
                <span class="selectgroup-button">Nonaktifkan</span>
              </label>
            </div>
            <div class="mt-3 d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
              <p class="mb-0 text-muted">Saat nonaktif, tombol request lagu hilang dari QR menu dan submit baru akan ditolak.</p>
              <button type="submit" class="btn btn-success">Simpan Status</button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="col-12">
      <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center" style="gap: 12px;">
          <div>
            <div class="card-title mb-1">Daftar Request Lagu</div>
            <p class="mb-0 text-muted">Permintaan lagu dari pengunjung untuk penyanyi cafe.</p>
          </div>
          <form action="{{ route('user.song.requests') }}" method="GET">
            <select name="status" class="form-control" onchange="this.form.submit()" style="min-width: 220px;">
              <option value="0" {{ $currentStatus === 0 ? 'selected' : '' }}>Semua Status</option>
              <option value="1" {{ $currentStatus === 1 ? 'selected' : '' }}>Menunggu</option>
              <option value="2" {{ $currentStatus === 2 ? 'selected' : '' }}>Diproses</option>
              <option value="3" {{ $currentStatus === 3 ? 'selected' : '' }}>Selesai</option>
            </select>
          </form>
        </div>
        <div class="card-body" id="refreshSongRequest">
          @if ($songRequests->count() === 0)
            <div class="py-5 text-center">
              <h3 class="mb-2">Belum ada request lagu</h3>
              <p class="mb-0 text-muted">Request lagu baru akan muncul di sini.</p>
            </div>
          @else
            <div class="table-responsive">
              <table class="table table-striped align-middle">
                <thead>
                  <tr>
                    <th>Pengunjung</th>
                    <th>Penyanyi</th>
                    <th>Judul Lagu</th>
                    <th>Meja</th>
                    <th>Pesan</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th class="text-right">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($songRequests as $songRequest)
                    <tr>
                      <td>{{ $songRequest->customer_name }}</td>
                      <td>{{ $songRequest->singer_name ?: '-' }}</td>
                      <td>{{ $songRequest->song_title }}</td>
                      <td>{{ $songRequest->table_number ?: '-' }}</td>
                      <td>{{ $songRequest->message ? \Illuminate\Support\Str::limit($songRequest->message, 60) : '-' }}</td>
                      <td style="min-width: 180px;">
                        <form action="{{ route('user.song.requests.status') }}" method="POST">
                          @csrf
                          <input type="hidden" name="song_request_id" value="{{ $songRequest->id }}">
                          <select name="status" class="form-control @if ($songRequest->status == 1) bg-warning text-dark @elseif($songRequest->status == 2) bg-info text-white @else bg-success text-white @endif" onchange="this.form.submit()">
                            <option value="1" {{ $songRequest->status == 1 ? 'selected' : '' }}>Menunggu</option>
                            <option value="2" {{ $songRequest->status == 2 ? 'selected' : '' }}>Diproses</option>
                            <option value="3" {{ $songRequest->status == 3 ? 'selected' : '' }}>Selesai</option>
                          </select>
                        </form>
                      </td>
                      <td>{{ optional($songRequest->created_at)->format('d M Y H:i') }}</td>
                      <td class="text-right">
                        <button class="btn btn-sm btn-outline-primary mr-2" type="button" data-toggle="modal" data-target="#songRequestModal{{ $songRequest->id }}">Detail</button>
                        <form action="{{ route('user.song.requests.delete') }}" method="POST" class="d-inline-block">
                          @csrf
                          <input type="hidden" name="song_request_id" value="{{ $songRequest->id }}">
                          <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                      </td>
                    </tr>

                    <div class="modal fade" id="songRequestModal{{ $songRequest->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                      <div class="modal-dialog modal-dialog-centered" role="document">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Detail Request Lagu</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                              <span aria-hidden="true">&times;</span>
                            </button>
                          </div>
                          <div class="modal-body">
                            <div class="row mb-2"><div class="col-5 font-weight-bold">Nama Pengunjung</div><div class="col-7">{{ $songRequest->customer_name }}</div></div>
                            <div class="row mb-2"><div class="col-5 font-weight-bold">Penyanyi Tujuan</div><div class="col-7">{{ $songRequest->singer_name ?: '-' }}</div></div>
                            <div class="row mb-2"><div class="col-5 font-weight-bold">Judul Lagu</div><div class="col-7">{{ $songRequest->song_title }}</div></div>
                            <div class="row mb-2"><div class="col-5 font-weight-bold">Nomor Meja</div><div class="col-7">{{ $songRequest->table_number ?: '-' }}</div></div>
                            <div class="row mb-2"><div class="col-5 font-weight-bold">Pesan Tambahan</div><div class="col-7">{{ $songRequest->message ?: '-' }}</div></div>
                          </div>
                        </div>
                      </div>
                    </div>
                  @endforeach
                </tbody>
              </table>
            </div>

            <div class="mt-4">
              {{ $songRequests->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection