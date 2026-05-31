@extends('admin.layout')

@section('content')
  <div class="page-header">
    <h4 class="page-title">{{ ($currentSettingsSection ?? 'general') === 'planetwa' ? __('WhatsApp Mandiri') : __('Basic Informations') }}</h4>
    <ul class="breadcrumbs">
      <li class="nav-home">
        <a href="{{route('admin.dashboard')}}">
          <i class="flaticon-home"></i>
        </a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{__('Basic Settings')}}</a>
      </li>
      <li class="separator">
        <i class="flaticon-right-arrow"></i>
      </li>
      <li class="nav-item">
        <a href="#">{{ ($currentSettingsSection ?? 'general') === 'planetwa' ? __('WhatsApp Mandiri') : __('Basic Informations') }}</a>
      </li>
    </ul>
  </div>
  <div class="row">
    <div class="col-md-12">
      <div class="card">
        <form class="" action="{{route('admin.basicinfo.update')}}" method="post">
          @csrf
          <div class="card-header">
              <div class="row">
                  <div class="col-lg-10">
                      <div class="card-title">{{__('Update Basic Informations')}}</div>
                  </div>
              </div>
          </div>
          <div class="card-body pt-5 pb-5">
            <div class="row">
              <div class="col-lg-8 offset-lg-2">
                @csrf
                <div class="form-group">
                  <h3 class="text-warning">{{__('Information')}}</h3>
                  <hr class="divider"><br>

                  <label>{{__('Website Title')}} **</label>
                  <input class="form-control" name="website_title" value="{{$abs->website_title}}">
                  @if ($errors->has('website_title'))
                    <p class="mb-0 text-danger">{{$errors->first('website_title')}}</p>
                  @endif
                </div>
                  <div class="form-group">
                      <label>{{__('Timezone')}} **</label>
                      <select name="timezone" class="form-control select2">
                          @foreach($timezones as $timezone)
                              <option value="{{$timezone->timezone}}" {{$timezone->timezone == $abe->timezone ? "selected" : "" }}>{{$timezone->timezone}}</option>
                          @endforeach
                      </select>
                      @if ($errors->has('timezone'))
                          <p class="mb-0 text-danger">{{$errors->first('timezone')}}</p>
                      @endif
                  </div>

                <div class="form-group">
                  <br>
                  <h3 class="text-warning">{{__('Website Appearance')}}</h3>
                  <hr class="divider"><br>

                    <div class="row">
                        <div class="col-lg-6">
                            <label>{{__('Base Color Code 1')}} **</label>
                            <input class="jscolor form-control ltr" name="base_color" value="{{$abs->base_color}}">
                            @if ($errors->has('base_color'))
                                <p class="mb-0 text-danger">{{$errors->first('base_color')}}</p>
                            @endif
                        </div>
                        <div class="col-lg-6">
                            <label>{{__('Base Color Code 2')}} **</label>
                            <input class="jscolor form-control ltr" name="base_color2" value="{{$abs->base_color2}}">
                            @if ($errors->has('base_color'))
                                <p class="mb-0 text-danger">{{$errors->first('base_color')}}</p>
                            @endif
                        </div>
                    </div>




                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <br>
                            <h3 class="text-warning">{{__('Currency Settings')}}</h3>
                            <hr class="divider">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group">

                            <label>{{__('Base Currency Symbol')}} **</label>
                            <input type="text" class="form-control ltr" name="base_currency_symbol" value="{{$abe->base_currency_symbol}}">
                            @if ($errors->has('base_currency_symbol'))
                              <p class="mb-0 text-danger">{{$errors->first('base_currency_symbol')}}</p>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="form-group">
                            <label>{{__('Base Currency Symbol Position')}} **</label>
                            <select name="base_currency_symbol_position" class="form-control ltr">
                                <option value="left" {{$abe->base_currency_symbol_position == 'left' ? 'selected' : ''}}>{{__('Left')}}</option>
                                <option value="right" {{$abe->base_currency_symbol_position == 'right' ? 'selected' : ''}}>{{__('Right')}}</option>
                            </select>
                            @if ($errors->has('base_currency_symbol_position'))
                              <p class="mb-0 text-danger">{{$errors->first('base_currency_symbol_position')}}</p>
                            @endif
                        </div>
                    </div>
                </div>



                <div class="row">
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{__('Base Currency Text')}} **</label>
                            <input type="text" class="form-control ltr" name="base_currency_text" value="{{$abe->base_currency_text}}">
                            @if ($errors->has('base_currency_text'))
                              <p class="mb-0 text-danger">{{$errors->first('base_currency_text')}}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{__('Base Currency Text Position')}} **</label>
                            <select name="base_currency_text_position" class="form-control ltr">
                                <option value="left" {{$abe->base_currency_text_position == 'left' ? 'selected' : ''}}>{{__('Left')}}</option>
                                <option value="right" {{$abe->base_currency_text_position == 'right' ? 'selected' : ''}}>{{__('Right')}}</option>
                            </select>
                            @if ($errors->has('base_currency_text_position'))
                              <p class="mb-0 text-danger">{{$errors->first('base_currency_text_position')}}</p>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="form-group">
                            <label>{{__('Base Currency Rate')}} **</label>
                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                  <span class="input-group-text">{{__('1 USD')}} =</span>
                                </div>
                                <input type="text" name="base_currency_rate" class="form-control ltr" value="{{$abe->base_currency_rate}}">
                                <div class="input-group-append">
                                  <span class="input-group-text">{{$abe->base_currency_text}}</span>
                                </div>
                            </div>

                            @if ($errors->has('base_currency_rate'))
                              <p class="mb-0 text-danger">{{$errors->first('base_currency_rate')}}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="form-group">
                            <br>
                            <h3 class="text-warning">{{__('File & Video Upload Size')}}</h3>
                            <hr class="divider">
                        </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>{{ __('Maximum Size of Single Video') . '*' }}</label>
                        <div class="input-group mb-2">
                          <input type="text" step="0.01" name="max_video_size" class="form-control" value="{{ $abe->max_video_size }}">
                          <div class="input-group-append">
                            <span class="input-group-text">{{ __('MB') }}</span>
                          </div>
                        </div>
                        <p class="text-warning mb-0">{{__('Please increase the file upload size from Hosting')}}</p>
                        @if ($errors->has('max_video_size'))
                          <p class="mb-0 text-danger">{{ $errors->first('max_video_size') }}</p>
                        @endif
                      </div>
                    </div>
                    <div class="col-lg-6">
                      <div class="form-group">
                        <label>{{ __('Maximum Size of Single File') . '*' }}</label>
                        <div class="input-group mb-2">
                          <input type="text" step="0.01" name="max_file_size" class="form-control" value="{{ $abe->max_file_size }}">
                          <div class="input-group-append">
                            <span class="input-group-text">{{ __('MB') }}</span>
                          </div>
                        </div>
                        <p class="text-warning mb-0">{{__('Please increase the file upload size from Hosting')}}</p>
                        @if ($errors->has('max_file_size'))
                          <p class="mb-0 text-danger">{{ $errors->first('max_file_size') }}</p>
                        @endif
                      </div>
                    </div>
                </div>

                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <br>
                      <h3 class="text-warning" id="planetwa-settings">{{ __('WhatsApp Mandiri / PlanetWA Settings') }}</h3>
                      <hr class="divider">
                      <p class="text-muted mb-0">Gunakan gateway PlanetWA lokal untuk OTP dan notifikasi WhatsApp dari aplikasi resto.</p>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="alert alert-info">
                      <strong>{{ __('Barcode / QR WhatsApp Mandiri') }}</strong>
                      <p class="mb-2 mt-2">{{ __('Scan barcode atau QR WhatsApp tidak dilakukan di panel resto. QR diambil dari dashboard PlanetWA yang berjalan di localhost:3010, lalu nomor aktifnya diisikan kembali ke setting ini.') }}</p>
                      <p class="mb-2">{{ __('Urutan pakai:') }} 1. {{ __('Buka dashboard PlanetWA') }} 2. {{ __('Tambahkan WhatsApp dengan QR') }} 3. {{ __('Setelah nomor aktif, isi Nomor Pengirim WhatsApp di panel ini') }}</p>
                      <a href="http://localhost:3010" target="_blank" class="btn btn-sm btn-primary">{{ __('Open PlanetWA Dashboard') }}</a>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Aktifkan PlanetWA') }}</label>
                      <div class="selectgroup w-100">
                        <label class="selectgroup-item">
                          <input type="checkbox" name="planetwa_enabled" value="1" class="selectgroup-input" {{ (int) ($abe->planetwa_enabled ?? 0) === 1 ? 'checked' : '' }}>
                          <span class="selectgroup-button">{{ __('Enabled') }}</span>
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('PlanetWA Base URL') }}</label>
                      <input type="url" class="form-control ltr" name="planetwa_base_url" value="{{ old('planetwa_base_url', $abe->planetwa_base_url ?? 'http://localhost:3010') }}" placeholder="http://localhost:3010">
                      @if ($errors->has('planetwa_base_url'))
                        <p class="mb-0 text-danger">{{ $errors->first('planetwa_base_url') }}</p>
                      @endif
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('PlanetWA User Email') }}</label>
                      <input type="email" class="form-control ltr" name="planetwa_user_email" value="{{ old('planetwa_user_email', $abe->planetwa_user_email ?? '') }}" placeholder="demo@local.test">
                      @if ($errors->has('planetwa_user_email'))
                        <p class="mb-0 text-danger">{{ $errors->first('planetwa_user_email') }}</p>
                      @endif
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('PlanetWA User Password') }}</label>
                      <input type="text" class="form-control ltr" name="planetwa_user_password" value="{{ old('planetwa_user_password', $abe->planetwa_user_password ?? '') }}" placeholder="demo123">
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('PlanetWA API Key') }}</label>
                      <input type="text" class="form-control ltr" name="planetwa_api_key" value="{{ old('planetwa_api_key', $abe->planetwa_api_key ?? '') }}" placeholder="Kosongkan agar auto-generate">
                      <small class="text-muted">Kosongkan untuk auto-generate dari email dan password saat pengiriman pertama.</small>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Nomor Pengirim WhatsApp') }}</label>
                      <input type="text" class="form-control ltr" name="planetwa_sender_number" value="{{ old('planetwa_sender_number', $abe->planetwa_sender_number ?? '') }}" placeholder="6281914996699">
                      @if ($errors->has('planetwa_sender_number'))
                        <p class="mb-0 text-danger">{{ $errors->first('planetwa_sender_number') }}</p>
                      @endif
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Nama Aplikasi untuk OTP') }}</label>
                      <input type="text" class="form-control" name="planetwa_app_name" value="{{ old('planetwa_app_name', $abe->planetwa_app_name ?? 'Resto Local') }}" placeholder="Resto Local">
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Masa Berlaku OTP (menit)') }}</label>
                      <input type="number" min="1" max="120" class="form-control" name="planetwa_expiry_minutes" value="{{ old('planetwa_expiry_minutes', $abe->planetwa_expiry_minutes ?? 5) }}">
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group">
                      <label>{{ __('Nomor Test WhatsApp') }}</label>
                      <input type="text" class="form-control ltr" name="planetwa_test_number" value="{{ old('planetwa_test_number', $abe->planetwa_test_number ?? '') }}" placeholder="62812xxxxxxx">
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group mt-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="planetwa_notify_order" name="planetwa_notify_order" {{ (int) ($abe->planetwa_notify_order ?? 1) === 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="planetwa_notify_order">
                          {{ __('Kirim notifikasi order') }}
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group mt-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="planetwa_notify_register" name="planetwa_notify_register" {{ (int) ($abe->planetwa_notify_register ?? 0) === 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="planetwa_notify_register">
                          {{ __('Kirim notifikasi registrasi customer') }}
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-4">
                    <div class="form-group mt-3">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="planetwa_notify_password_reset" name="planetwa_notify_password_reset" {{ (int) ($abe->planetwa_notify_password_reset ?? 0) === 1 ? 'checked' : '' }}>
                        <label class="form-check-label" for="planetwa_notify_password_reset">
                          {{ __('Kirim notifikasi reset password') }}
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-6">
                    <div class="form-group mt-4">
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="1" id="planetwa_reset_api_key" name="planetwa_reset_api_key">
                        <label class="form-check-label" for="planetwa_reset_api_key">
                          {{ __('Reset API key tersimpan dan generate ulang otomatis saat dipakai') }}
                        </label>
                      </div>
                    </div>
                  </div>

                  <div class="col-12">
                    <div class="alert alert-secondary mt-3 mb-0">
                      <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <div>
                          <strong>{{ __('Test PlanetWA OTP') }}</strong>
                          <p class="mb-0 text-muted">{{ __('Simpan setting terlebih dahulu. Tombol ini akan mengirim OTP percobaan ke nomor test WhatsApp.') }}</p>
                        </div>
                        <div class="mt-3 mt-lg-0">
                          <button type="submit" formaction="{{ route('admin.basicinfo.planetwa.test') }}" formmethod="POST" class="btn btn-primary">
                            {{ __('Send Test OTP') }}
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          </div>
          <div class="card-footer">
            <div class="form">
              <div class="form-group from-show-notify row">
                <div class="col-12 text-center">
                  <button type="submit" id="displayNotif" class="btn btn-success">{{__('Update')}}</button>
                </div>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

@endsection
