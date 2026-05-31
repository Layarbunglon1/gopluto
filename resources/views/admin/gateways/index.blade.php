@extends('admin.layout')

@section('content')
  @php
    $xenditInfo = !empty($xendit?->information) ? json_decode($xendit->information, true) : [];
    $midtransInfo = !empty($midtrans?->information) ? json_decode($midtrans->information, true) : [];
  @endphp

  <div class="page-header">
    <h4 class="page-title">{{ __('Payment Gateways') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{ route('admin.dashboard') }}">
          <i class="flaticon-home"></i>
        </a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ __('Payment Gateways') }}</a>
      </li>
    </ul>
  </div>

  <div class="row">
    <div class="col-lg-4">
      <div class="card">
        <form action="{{ route('admin.xendit.update') }}" method="post">
          @csrf
          <div class="card-header">
            <div class="card-title">{{ __('Xendit') }}</div>
          </div>
          <div class="card-body">
            <div class="form-group">
              <label>{{ __('Xendit Status') }}</label>
              <div class="selectgroup w-100">
                <label class="selectgroup-item">
                  <input type="radio" name="status" value="1" class="selectgroup-input" {{ $xendit?->status == 1 ? 'checked' : '' }}>
                  <span class="selectgroup-button">{{ __('Active') }}</span>
                </label>
                <label class="selectgroup-item">
                  <input type="radio" name="status" value="0" class="selectgroup-input" {{ $xendit?->status != 1 ? 'checked' : '' }}>
                  <span class="selectgroup-button">{{ __('Deactive') }}</span>
                </label>
              </div>
            </div>
            <div class="form-group">
              <label>{{ __('Secret Key') }}</label>
              <input type="text" class="form-control" name="secret_key" value="{{ $xenditInfo['secret_key'] ?? '' }}">
              @if ($errors->has('secret_key'))
                <p class="mt-1 mb-0 text-danger">{{ $errors->first('secret_key') }}</p>
              @endif
            </div>
          </div>
          <div class="card-footer text-center">
            <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
          </div>
        </form>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <form action="{{ route('admin.midtrans.update') }}" method="post">
          @csrf
          <div class="card-header">
            <div class="card-title">{{ __('Midtrans') }}</div>
          </div>
          <div class="card-body">
            <div class="form-group">
              <label>{{ __('Midtrans Status') }}</label>
              <div class="selectgroup w-100">
                <label class="selectgroup-item">
                  <input type="radio" name="status" value="1" class="selectgroup-input" {{ $midtrans?->status == 1 ? 'checked' : '' }}>
                  <span class="selectgroup-button">{{ __('Active') }}</span>
                </label>
                <label class="selectgroup-item">
                  <input type="radio" name="status" value="0" class="selectgroup-input" {{ $midtrans?->status != 1 ? 'checked' : '' }}>
                  <span class="selectgroup-button">{{ __('Deactive') }}</span>
                </label>
              </div>
            </div>
            <div class="form-group">
              <label>{{ __('Mode Produksi') }}</label>
              <div class="selectgroup w-100">
                <label class="selectgroup-item">
                  <input type="radio" name="is_production" value="1" class="selectgroup-input" {{ ($midtransInfo['is_production'] ?? 0) == 1 ? 'checked' : '' }}>
                  <span class="selectgroup-button">{{ __('Active') }}</span>
                </label>
                <label class="selectgroup-item">
                  <input type="radio" name="is_production" value="0" class="selectgroup-input" {{ ($midtransInfo['is_production'] ?? 0) == 0 ? 'checked' : '' }}>
                  <span class="selectgroup-button">{{ __('Deactive') }}</span>
                </label>
              </div>
            </div>
            <div class="form-group">
              <label>{{ __('Server Key') }}</label>
              <input type="text" class="form-control" name="server_key" value="{{ $midtransInfo['server_key'] ?? '' }}">
              @if ($errors->has('server_key'))
                <p class="mt-1 mb-0 text-danger">{{ $errors->first('server_key') }}</p>
              @endif
            </div>
            <div class="form-group">
              <label>{{ __('Client Key') }}</label>
              <input type="text" class="form-control" name="client_key" value="{{ $midtransInfo['client_key'] ?? '' }}">
            </div>
            <div class="alert alert-light border mb-0">
              <strong class="d-block text-dark mb-2">URL Midtrans aplikasi</strong>
              <div class="small text-break mb-2">Membership finish redirect URL: {{ route('membership.midtrans.success') }}</div>
              <div class="small text-break mb-2">Membership payment notification URL: {{ route('membership.midtrans.notify') }}</div>
              <div class="small text-break mb-2">Legacy fallback URL: {{ route('midtrans.bank_notify') }}</div>
              <div class="small text-muted">Untuk webhook production, Midtrans harus mengakses domain publik atau tunnel HTTPS. Jika masih memakai localhost, browser redirect bisa jalan di mesin lokal tetapi notifikasi server-ke-server dari Midtrans tidak akan sampai.</div>
            </div>
          </div>
          <div class="card-footer text-center">
            <button type="submit" class="btn btn-success">{{ __('Update') }}</button>
          </div>
        </form>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">
          <div class="card-title">{{ __('Offline Gateways') }}</div>
        </div>
        <div class="card-body">
          <p class="mb-3">{{ __('Only Bank Transfer should remain active for offline payments.') }}</p>
          <a href="{{ route('admin.gateway.offline') }}" class="btn btn-primary">{{ __('Manage Offline Gateways') }}</a>
        </div>
      </div>
    </div>
  </div>
@endsection
