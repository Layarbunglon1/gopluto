@if ($xendit?->status == 1)
  <div class="option-block">
    <div class="radio-block">
      <div class="checkbox">
        <label>
          <input name="gateway" type="radio" class="input-check" value="xendit" data-tabid="xendit"
            data-action="{{ route('product.xendit.submit', getParam()) }}">
          <span>{{ $keywords['Xendit'] ?? __('Xendit') }}</span>
        </label>
      </div>
    </div>
  </div>
@endif

@if ($midtrans?->status == 1)
  <div class="option-block">
    <div class="radio-block">
      <div class="checkbox">
        <label>
          <input name="gateway" type="radio" class="input-check" value="midtrans" data-tabid="midtrans"
            data-action="{{ route('product.midtrans.submit', getParam()) }}">
          <span>{{ $keywords['Midtrans'] ?? __('Midtrans') }}</span>
          @if (!empty($midtransUsesPlatform))
            <small class="d-block text-muted">Payout owner diproses dari platform setelah 3 hari kerja.</small>
          @endif
        </label>
      </div>
    </div>
  </div>
@endif

@foreach ($ogateways as $ogateway)
  <div class="offline-gateway" id="offline{{ $ogateway->id }}">
    <div class="option-block">
      <div class="checkbox">
        <label>
          <input name="gateway" class="input-check" type="radio" value="{{ $ogateway->id }}"
            data-tabid="{{ $ogateway->id }}"
            data-action="{{ route('product.offline.submit', [getParam(), $ogateway->id]) }}">
          <span>{{ $ogateway->name }}</span>
        </label>
      </div>
    </div>

    @if (!empty($ogateway->short_description))
      <p class="gateway-desc">{{ $ogateway->short_description }}</p>
    @endif

    <div class="gateway-details row" id="tab-{{ $ogateway->id }}">
      @if (!empty($ogateway->bank_name) || !empty($ogateway->account_number) || !empty($ogateway->account_name))
        <div class="col-12 mb-4">
          <div class="gateway-instruction">
            <h6 class="mb-3">Detail transfer bank</h6>
            @if (!empty($ogateway->bank_name))
              <p class="mb-2"><strong>Nama bank:</strong> {{ $ogateway->bank_name }}</p>
            @endif
            @if (!empty($ogateway->account_number))
              <p class="mb-2"><strong>No. rekening:</strong> {{ $ogateway->account_number }}</p>
            @endif
            @if (!empty($ogateway->account_name))
              <p class="mb-0"><strong>Atas nama:</strong> {{ $ogateway->account_name }}</p>
            @endif
          </div>
        </div>
      @endif

      @if (!empty($ogateway->qris_image))
        <div class="col-12 mb-4">
          <div class="gateway-instruction text-center">
            <h6 class="mb-3">Scan QRIS</h6>
            <img src="{{ asset('assets/front/img/offline-gateways/' . $ogateway->qris_image) }}" alt="QRIS {{ $ogateway->name }}" class="img-fluid" style="max-width: 280px; border-radius: 12px;">
          </div>
        </div>
      @endif

      @if (!empty(strip_tags($ogateway->instructions)))
        <div class="col-12">
          <div class="gateway-instruction">
            {!! replaceBaseUrl($ogateway->instructions) !!}
          </div>
        </div>
      @endif

      @if ($ogateway->is_receipt == 1)
        <div class="col-12 mb-4">
          @php
            $gatewayName = \Illuminate\Support\Str::lower((string) $ogateway->name);
            $receiptLabel = \Illuminate\Support\Str::contains($gatewayName, 'qris') ? 'Bukti bayar QRIS' : (\Illuminate\Support\Str::contains($gatewayName, ['bank', 'transfer']) ? 'Bukti transfer bank' : ($keywords['Receipt'] ?? __('Receipt')));
          @endphp
          <label class="d-block">{{ $receiptLabel }} **</label>
          <input type="file" name="receipt">
          <p class="mb-0 text-warning">**
            Upload bukti pembayaran untuk transfer bank atau QRIS. Format gambar: JPG / JPEG / PNG.
          </p>
        </div>
      @endif
    </div>
  </div>
@endforeach

@if ($errors->has('receipt'))
  <p class="text-danger mb-4">{{ $errors->first('receipt') }}</p>
@endif
