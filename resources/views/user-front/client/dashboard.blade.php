@php
    use App\Constants\Constant;
    use App\Http\Helpers\Uploader;
@endphp
@extends('user-front.layout')
@section('pageHeading')
    {{ $keywords['Dashboard'] ?? __('Dashboard') }}
@endsection
@section('content')

    <section class="page-title-area d-flex align-items-center"
        style="background-image: url('{{ $userBs->breadcrumb ? Uploader::getImageUrl(Constant::WEBSITE_BREADCRUMB, $userBs->breadcrumb, $userBs) : asset('assets/restaurant/images/breadcrum.jpg') }}');background-size:cover;">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="page-title-item text-center">
                        <h2 class="title">{{ $keywords['Dashboard'] ?? __('Dashboard') }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="user-dashbord">
        <div class="container">
            <div class="row">
                @include('user-front.client.inc.site_bar')
                <div class="col-lg-9">
                    <div class="row mb-5">
                        <div class="col-lg-12">
                            <div class="user-profile-details">
                                <div class="account-info">
                                    <div class="title">
                                        <h4>{{ $keywords['Account Information'] ?? __('Account Information') }}</h4>
                                    </div>
                                    <div class="main-info">
                                        <h5>{{ $keywords['Pengguna'] ?? __('Pengguna') }}</h5>
                                        <ul class="list">
                                            <li><span>{{ $keywords['Nama_Pengguna'] ?? __('Nama Pengguna') }}:</span></li>
                                            <li><span>{{ $keywords['Alamat_Email'] ?? __('Alamat Email') }}:</span></li>
                                            <li><span>{{ $keywords['Telepon'] ?? __('Telepon') }}:</span></li>
                                            <li><span>{{ $keywords['Faks'] ?? __('Faks') }}:</span></li>
                                            <li><span>{{ $keywords['Kota'] ?? __('Kota') }}:</span></li>
                                            <li><span>{{ $keywords['Provinsi'] ?? __('Provinsi') }}:</span></li>
                                            <li><span>{{ $keywords['Negara'] ?? __('Negara') }}:</span></li>
                                            <li><span>{{ $keywords['Alamat'] ?? __('Alamat') }}:</span></li>
                                        </ul>
                                        <ul class="list">
                                            <li>{{ convertUtf8($customer->username) }}</li>
                                            <li>{{ convertUtf8($customer->email) }}</li>
                                            <li>{{ convertUtf8($customer->number) }}</li>
                                            <li>{{ convertUtf8($customer->fax) }}</li>
                                            <li>{{ convertUtf8($customer->city) }}</li>
                                            <li>{{ convertUtf8($customer->state) }}</li>
                                            <li>{{ convertUtf8($customer->country) }}</li>
                                            <li>{{ convertUtf8($customer->address) }}</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="account-info">
                                <div class="title">
                                    <h4>{{ $keywords['Pesanan Terbaru'] ?? __('Pesanan Terbaru') }}</h4>
                                </div>
                                <div class="main-info">
                                    <div class="main-table">
                                        <div class="table-responsiv">
                                            <table id="example"
                                                class="dataTables_wrapper dt-responsive table-striped dt-bootstrap4 w-100">
                                                <thead>
                                                    <tr>
                                                        <th>{{ $keywords['Nomor Pesanan'] ?? __('Nomor Pesanan') }}</th>
                                                        <th>{{ $keywords['Type'] ?? __('Type') }}</th>
                                                        <th>{{ $keywords['Metode_Penyajian'] ?? __('Metode Penyajian') }}</th>
                                                        <th>{{ $keywords['Tanggal'] ?? __('Tanggal') }}</th>
                                                        <th>{{ $keywords['Total Harga'] ?? __('Total Harga') }}</th>
                                                        <th>{{ $keywords['Aksi'] ?? __('Aksi') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @if ($orders)
                                                        @foreach ($orders as $order)
                                                            <tr>
                                                                <td>{{ $order->order_number }}</td>
                                                                <td>
                                                                    @if ($order->type == 'website')
                                                                        {{ $keywords['Website'] ?? __('Website') }}
                                                                    @elseif ($order->type == 'qr')
                                                                        {{ $keywords['QR'] ?? __('QR') }}
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    @if ($order->serving_method == 'on_table')
                                                                        {{ $keywords['Di Meja'] ?? __('Di Meja') }}
                                                                    @elseif ($order->serving_method == 'home_delivery')
                                                                        {{ $keywords['Antar ke Rumah'] ?? __('Antar ke Rumah') }}
                                                                    @elseif ($order->serving_method == 'pick_up')
                                                                        {{ $keywords['Ambil Sendiri'] ?? __('Ambil Sendiri') }}
                                                                    @endif
                                                                </td>
                                                                <td>{{ $order->created_at->format('d-m-Y') }}</td>
                                                                <td>{{ $order->currency_symbol_position == 'left' ? $order->currency_symbol : '' }}
                                                                    {{ $order->total }}
                                                                    {{ $order->currency_symbol_position == 'right' ? $order->currency_symbol : '' }}
                                                                </td>
                                                                <td>
                                                                    <a href="{{ route('user.client.orders.details', [getParam(), $order->id]) }}"
                                                                        class="btn">{{ $keywords['Detail'] ?? __('Detail') }}</a>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @else
                                                        <tr class="text-center">
                                                            <td colspan="4">
                                                                {{ $keywords['Belum Ada Pesanan'] ?? __('Belum Ada Pesanan') }}
                                                            </td>
                                                        </tr>
                                                    @endif
                                                </tbody>
                                            </table>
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
