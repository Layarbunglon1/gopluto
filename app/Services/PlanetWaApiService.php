<?php

namespace App\Services;

use App\Models\Client;
use App\Models\BasicExtended;
use App\Models\User;
use App\Models\User\ProductOrder;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use RuntimeException;

class PlanetWaApiService
{
    public function normalizePhoneNumber(string $phone): string
    {
        return $this->normalizePhone($phone);
    }

    public function settings(): ?BasicExtended
    {
        return BasicExtended::query()->first();
    }

    public function isEnabled(): bool
    {
        $settings = $this->settings();

        return (bool) ($settings?->planetwa_enabled ?? false);
    }

    public function sendOrderNotification(ProductOrder $order): array
    {
        $settings = $this->getConfiguredSettings();
        if (!(bool) ($settings->planetwa_notify_order ?? true)) {
            return ['success' => false, 'message' => 'PlanetWA order notifications are disabled.'];
        }

        $recipient = $this->normalizePhone(($order->billing_country_code ?? '') . ($order->billing_number ?? ''));

        if (empty($recipient)) {
            throw new RuntimeException('Nomor pelanggan tidak tersedia untuk notifikasi WhatsApp.');
        }

        $message = $this->buildOrderMessage($order, [
            'headline' => 'Pesanan baru berhasil dibuat dan sedang diproses restoran.',
            'statusLabel' => 'Status Order Saat Ini',
            'includePaymentLink' => true,
        ]);

        return $this->sendText($recipient, $message, $settings);
    }

    public function sendOrderStatusNotification(ProductOrder $order): array
    {
        $settings = $this->getConfiguredSettings();
        if (!(bool) ($settings->planetwa_notify_order ?? true)) {
            return ['success' => false, 'message' => 'PlanetWA order notifications are disabled.'];
        }

        $recipient = $this->normalizePhone(($order->billing_country_code ?? '') . ($order->billing_number ?? ''));

        if (empty($recipient)) {
            throw new RuntimeException('Nomor pelanggan tidak tersedia untuk notifikasi WhatsApp.');
        }

        $message = $this->buildOrderMessage($order, [
            'headline' => $this->statusHeadline($order),
            'statusLabel' => 'Update Status Order',
            'includePaymentLink' => $this->shouldIncludePaymentLink($order),
        ]);

        return $this->sendText($recipient, $message, $settings);
    }

    public function sendPaymentStatusNotification(ProductOrder $order): array
    {
        $settings = $this->getConfiguredSettings();
        if (!(bool) ($settings->planetwa_notify_order ?? true)) {
            return ['success' => false, 'message' => 'PlanetWA order notifications are disabled.'];
        }

        $recipient = $this->normalizePhone(($order->billing_country_code ?? '') . ($order->billing_number ?? ''));

        if (empty($recipient)) {
            throw new RuntimeException('Nomor pelanggan tidak tersedia untuk notifikasi WhatsApp.');
        }

        $message = $this->buildOrderMessage($order, [
            'headline' => $this->paymentHeadline($order),
            'statusLabel' => 'Status Order Saat Ini',
            'includePaymentLink' => $this->shouldIncludePaymentLink($order),
            'paymentNote' => $this->paymentGuidance($order),
        ]);

        return $this->sendText($recipient, $message, $settings);
    }

    public function sendRegistrationNotice(Client $client): array
    {
        $settings = $this->getConfiguredSettings();
        if (!(bool) ($settings->planetwa_notify_register ?? false)) {
            return ['success' => false, 'message' => 'PlanetWA registration notifications are disabled.'];
        }

        $recipient = $this->resolveClientPhone($client);
        if (empty($recipient)) {
            throw new RuntimeException('Nomor WhatsApp pelanggan belum tersedia.');
        }

        $message = implode("\n", array_filter([
            'Registrasi akun berhasil.',
            !empty($client->username) ? 'Username: ' . $client->username : null,
            !empty($settings->planetwa_app_name) ? 'Aplikasi: ' . $settings->planetwa_app_name : null,
            'Silakan cek email Anda untuk verifikasi akun.',
        ]));

        return $this->sendText($recipient, $message, $settings);
    }

    public function sendPasswordResetNotice(Client $client, string $resetLink): array
    {
        $settings = $this->getConfiguredSettings();
        if (!(bool) ($settings->planetwa_notify_password_reset ?? false)) {
            return ['success' => false, 'message' => 'PlanetWA password reset notifications are disabled.'];
        }

        $recipient = $this->resolveClientPhone($client);
        if (empty($recipient)) {
            throw new RuntimeException('Nomor WhatsApp pelanggan belum tersedia.');
        }

        $message = implode("\n", array_filter([
            'Permintaan reset password diterima.',
            'Gunakan link berikut untuk membuat password baru:',
            $resetLink,
            !empty($settings->planetwa_app_name) ? 'Aplikasi: ' . $settings->planetwa_app_name : null,
        ]));

        return $this->sendText($recipient, $message, $settings);
    }

    public function sendTestOtp(?string $to = null): array
    {
        $settings = $this->getConfiguredSettings();
        $recipient = $this->normalizePhone($to ?: ($settings->planetwa_test_number ?: ''));

        if (empty($recipient)) {
            throw new RuntimeException('Nomor test PlanetWA belum diisi.');
        }

        return $this->sendOtp($recipient, (string) random_int(100000, 999999), [
            'appName' => $settings->planetwa_app_name ?: 'Resto Local',
            'expiryMinutes' => (int) ($settings->planetwa_expiry_minutes ?: 5),
            'footer' => 'Pesan test dari panel admin resto.',
        ]);
    }

    public function issueOwnerRegistrationOtp(User $user): array
    {
        $settings = $this->getConfiguredSettings();
        $recipient = $this->normalizePhone((string) ($user->phone ?? ''));

        if (empty($recipient)) {
            throw new RuntimeException('Nomor WhatsApp owner belum tersedia.');
        }

        $otp = (string) random_int(100000, 999999);
        $user->whatsapp_otp = $otp;
        $user->whatsapp_otp_expires_at = Carbon::now()->addMinutes((int) ($settings->planetwa_expiry_minutes ?: 5));
        $user->whatsapp_verified_at = null;
        $user->save();

        return $this->sendOtp($recipient, $otp, [
            'appName' => $settings->planetwa_app_name ?: 'Resto Local',
            'expiryMinutes' => (int) ($settings->planetwa_expiry_minutes ?: 5),
            'footer' => 'Gunakan kode ini untuk verifikasi akun owner Anda.',
        ]);
    }

    public function resendOwnerRegistrationOtp(string $identifier): array
    {
        $user = $this->findOwnerByIdentifier($identifier);
        if (!$user) {
            throw new RuntimeException('Akun owner tidak ditemukan.');
        }

        return $this->issueOwnerRegistrationOtp($user);
    }

    public function verifyOwnerRegistrationOtp(string $identifier, string $code): User
    {
        $user = $this->findOwnerByIdentifier($identifier);
        if (!$user) {
            throw new RuntimeException('Akun owner tidak ditemukan.');
        }

        if (empty($user->whatsapp_otp) || empty($user->whatsapp_otp_expires_at)) {
            throw new RuntimeException('OTP WhatsApp belum dibuat untuk akun ini.');
        }

        if ($user->whatsapp_verified_at) {
            return $user;
        }

        if (Carbon::parse($user->whatsapp_otp_expires_at)->isPast()) {
            throw new RuntimeException('OTP WhatsApp sudah kedaluwarsa. Silakan kirim ulang kode OTP.');
        }

        if (trim($code) !== (string) $user->whatsapp_otp) {
            throw new RuntimeException('Kode OTP WhatsApp tidak valid.');
        }

        $user->whatsapp_verified_at = Carbon::now();
        $user->email_verified = 1;
        $user->whatsapp_otp = null;
        $user->whatsapp_otp_expires_at = null;
        $user->save();

        return $user;
    }

    public function ownerNeedsOtpVerification(User $user): bool
    {
        if (!$this->isEnabled()) {
            return false;
        }

        return !empty($user->phone) && empty($user->whatsapp_verified_at);
    }

    public function sendOtp(string $to, string $code, array $overrides = []): array
    {
        $settings = $this->getConfiguredSettings();

        return $this->postJson('/api/qr/rest/send_otp', [
            'token' => $this->ensureApiKey($settings),
            'from' => $this->normalizePhone($settings->planetwa_sender_number),
            'to' => $this->normalizePhone($to),
            'code' => $code,
            'appName' => $overrides['appName'] ?? ($settings->planetwa_app_name ?: 'Resto Local'),
            'expiryMinutes' => (int) ($overrides['expiryMinutes'] ?? ($settings->planetwa_expiry_minutes ?: 5)),
            'footer' => $overrides['footer'] ?? null,
        ], $settings);
    }

    public function sendText(string $to, string $text, ?BasicExtended $settings = null): array
    {
        $settings = $settings ?: $this->getConfiguredSettings();

        return $this->postJson('/api/qr/rest/send_text', [
            'token' => $this->ensureApiKey($settings),
            'from' => $this->normalizePhone($settings->planetwa_sender_number),
            'to' => $this->normalizePhone($to),
            'text' => $text,
        ], $settings);
    }

    private function getConfiguredSettings(): BasicExtended
    {
        $settings = $this->settings();

        if (!$settings || !(bool) $settings->planetwa_enabled) {
            throw new RuntimeException('PlanetWA belum diaktifkan di admin settings.');
        }

        $required = [
            'planetwa_base_url',
            'planetwa_user_email',
            'planetwa_user_password',
            'planetwa_sender_number',
        ];

        foreach ($required as $field) {
            if (empty($settings->{$field})) {
                throw new RuntimeException('PlanetWA setting belum lengkap: ' . $field);
            }
        }

        return $settings;
    }

    private function ensureApiKey(BasicExtended $settings): string
    {
        if (!empty($settings->planetwa_api_key)) {
            return $settings->planetwa_api_key;
        }

        $loginResponse = Http::asJson()
            ->timeout(20)
            ->post(rtrim($settings->planetwa_base_url, '/') . '/api/user/login', [
                'email' => $settings->planetwa_user_email,
                'password' => $settings->planetwa_user_password,
            ]);

        if (!$loginResponse->successful() || empty($loginResponse->json('token'))) {
            throw new RuntimeException('Login PlanetWA gagal.');
        }

        $apiKeyResponse = Http::withToken($loginResponse->json('token'))
            ->timeout(20)
            ->get(rtrim($settings->planetwa_base_url, '/') . '/api/user/generate_api_keys');

        $apiKey = $apiKeyResponse->json('token');
        if (!$apiKeyResponse->successful() || empty($apiKey)) {
            throw new RuntimeException('Generate API key PlanetWA gagal.');
        }

        $settings->planetwa_api_key = $apiKey;
        $settings->save();

        return $apiKey;
    }

    private function postJson(string $path, array $payload, BasicExtended $settings): array
    {
        $payload = Arr::where($payload, static fn($value) => !is_null($value));

        $response = Http::asJson()
            ->timeout(20)
            ->post(rtrim($settings->planetwa_base_url, '/') . $path, $payload);

        if (!$response->successful() || !$response->json('success')) {
            throw new RuntimeException($response->json('message') ?: 'PlanetWA request gagal.');
        }

        return $response->json();
    }

    private function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?: '';
    }

    private function findOwnerByIdentifier(string $identifier): ?User
    {
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return User::query()->where('email', $identifier)->first();
        }

        $phone = $this->normalizePhone($identifier);
        if ($phone === '') {
            return null;
        }

        $user = User::query()
            ->where('phone', $identifier)
            ->orWhere('phone', $phone)
            ->first();

        if ($user) {
            return $user;
        }

        return User::query()->get()->first(function (User $candidate) use ($phone) {
            return $this->normalizePhone((string) ($candidate->phone ?? '')) === $phone;
        });
    }

    private function resolveClientPhone(Client $client): string
    {
        $candidates = [
            ($client->billing_country_code ?? '') . ($client->billing_number ?? ''),
            ($client->shipping_country_code ?? '') . ($client->shipping_number ?? ''),
            $client->number ?? '',
        ];

        foreach ($candidates as $candidate) {
            $normalized = $this->normalizePhone((string) $candidate);
            if (!empty($normalized)) {
                return $normalized;
            }
        }

        return '';
    }

    private function buildOrderMessage(ProductOrder $order, array $options = []): string
    {
        $order->loadMissing(['orderItems', 'user']);

        $owner = $order->user;
        $restaurantName = trim((string) ($owner?->restaurant_name ?: $owner?->username ?: 'Resto Anda'));
        $invoiceNumber = trim((string) ($order->invoice_number ?: '-'));
        $detailUrl = $this->buildOrderDetailUrl($order);
        $invoiceUrl = $this->buildInvoiceUrl($order);
        $paymentUrl = $this->buildPaymentUrl($order);

        $itemLines = [];
        foreach ($order->orderItems as $item) {
            $parts = [];
            $parts[] = '- ' . (int) ($item->qty ?? 1) . 'x ' . trim((string) $item->title);

            $variantNames = [];
            foreach ((array) json_decode((string) ($item->variations ?? '[]'), true) as $variantGroup) {
                if (!empty($variantGroup['name'])) {
                    $variantNames[] = $variantGroup['name'];
                }
            }

            if (!empty($variantNames)) {
                $parts[] = '(' . implode(', ', $variantNames) . ')';
            }

            $itemLines[] = implode(' ', array_filter($parts));
        }

        if (empty($itemLines)) {
            $itemLines[] = '- Detail item tersedia di link pesanan.';
        }

        $summaryLines = [
            'No. Order: ' . $order->order_number,
            'Invoice: ' . $invoiceNumber,
            'Tanggal: ' . optional($order->created_at)->format('d-m-Y H:i'),
            ($options['statusLabel'] ?? 'Status Order') . ': ' . $this->humanizeOrderStatus((string) $order->order_status),
            'Status Pembayaran: ' . $this->humanizePaymentStatus((string) $order->payment_status),
            'Metode Layanan: ' . $this->humanizeServingMethod((string) $order->serving_method),
            'Metode Bayar: ' . $this->humanizePaymentMethod((string) $order->method),
            'Total: ' . $this->formatMoney($order->total, $order),
        ];

        if (!empty($order->txnid)) {
            $summaryLines[] = 'Ref Pembayaran: ' . trim((string) $order->txnid);
        } elseif (!empty($order->charge_id)) {
            $summaryLines[] = 'Charge ID: ' . trim((string) $order->charge_id);
        }

        if ((float) ($order->coupon ?? 0) > 0) {
            $summaryLines[] = 'Diskon: ' . $this->formatMoney($order->coupon, $order);
        }

        if ((float) ($order->shipping_charge ?? 0) > 0) {
            $summaryLines[] = 'Biaya Kirim: ' . $this->formatMoney($order->shipping_charge, $order);
        }

        if ((float) ($order->tax ?? 0) > 0) {
            $summaryLines[] = 'Pajak: ' . $this->formatMoney($order->tax, $order);
        }

        $serviceDetails = array_filter([
            !empty($order->delivery_date) ? 'Jadwal Kirim: ' . trim($order->delivery_date . ' ' . ($order->delivery_time_start ?? '') . ' - ' . ($order->delivery_time_end ?? '')) : null,
            !empty($order->pick_up_date) ? 'Jadwal Ambil: ' . trim($order->pick_up_date . ' ' . ($order->pick_up_time ?? '')) : null,
            !empty($order->table_number) ? 'Nomor Meja: ' . $order->table_number : null,
            !empty($order->token_no) ? 'Token Meja: ' . $order->token_no : null,
        ]);

        $billingName = trim((string) (($order->billing_fname ?? '') . ' ' . ($order->billing_lname ?? '')));
        $deliveryAddress = trim(implode(', ', array_filter([
            $order->billing_address ?? null,
            $order->billing_city ?? null,
            $order->billing_country ?? null,
        ])));

        $lines = array_filter([
            '*' . $restaurantName . '*',
            $options['headline'] ?? 'Ada pembaruan untuk pesanan Anda.',
            '',
            '[Ringkasan Pesanan]',
            ...$summaryLines,
            '',
            '[Item Pesanan]',
            implode("\n", $itemLines),
            !empty($serviceDetails) ? '' : null,
            !empty($serviceDetails) ? '[Detail Layanan]' : null,
            !empty($serviceDetails) ? implode("\n", $serviceDetails) : null,
            !empty($billingName) ? '' : null,
            !empty($billingName) ? '[Pelanggan]' : null,
            !empty($billingName) ? 'Nama: ' . $billingName : null,
            !empty($deliveryAddress) ? 'Alamat: ' . $deliveryAddress : null,
            !empty($order->order_notes) ? 'Catatan: ' . trim((string) $order->order_notes) : null,
            !empty($options['paymentNote']) ? '' : null,
            !empty($options['paymentNote']) ? '[Info Pembayaran]' : null,
            !empty($options['paymentNote']) ? $options['paymentNote'] : null,
            '',
            '[Tautan Penting]',
            !empty($detailUrl) ? 'Detail Order: ' . $detailUrl : null,
            !empty($invoiceUrl) ? 'Invoice PDF: ' . $invoiceUrl : null,
            !empty($paymentUrl) && !empty($options['includePaymentLink']) ? 'Bayar Sekarang: ' . $paymentUrl : null,
            '',
            'Simpan pesan ini sebagai ringkasan order dan invoice Anda.',
        ]);

        return implode("\n", $lines);
    }

    private function buildOrderDetailUrl(ProductOrder $order): ?string
    {
        $owner = $order->user ?: User::query()->find($order->user_id);
        if (!$owner) {
            return null;
        }

        return route('user.client.orders.details', [$owner->username, 'id' => $order->id]);
    }

    private function buildInvoiceUrl(ProductOrder $order): ?string
    {
        if (empty($order->invoice_number)) {
            return null;
        }

        $owner = $order->user ?: User::query()->find($order->user_id);
        if (!$owner) {
            return null;
        }

        return URL::temporarySignedRoute(
            'user.client.order.invoice.signed',
            Carbon::now()->addDays(30),
            [$owner->username, 'order' => $order->id]
        );
    }

    private function buildPaymentUrl(ProductOrder $order): ?string
    {
        if (!$this->shouldIncludePaymentLink($order)) {
            return null;
        }

        $owner = $order->user ?: User::query()->find($order->user_id);
        if (!$owner) {
            return null;
        }

        return URL::signedRoute('user.front.order.payment', [$owner->username, 'order' => $order->id]);
    }

    private function shouldIncludePaymentLink(ProductOrder $order): bool
    {
        return strtolower((string) $order->payment_status) !== 'completed'
            && in_array((string) $order->type, ['website', 'qr'], true);
    }

    private function humanizeServingMethod(string $servingMethod): string
    {
        return match ($servingMethod) {
            'home_delivery' => 'Delivery',
            'pick_up' => 'Pickup',
            'on_table' => 'Makan di Tempat',
            default => ucwords(str_replace('_', ' ', $servingMethod)),
        };
    }

    private function humanizeOrderStatus(string $status): string
    {
        return match ($status) {
            'pending' => 'Menunggu Konfirmasi',
            'received' => 'Pesanan Diterima',
            'preparing' => 'Sedang Disiapkan',
            'ready_to_pick_up' => 'Siap Diambil',
            'picked_up' => 'Sedang Dikirim / Sudah Diambil',
            'delivered' => 'Sudah Diterima',
            'cancelled' => 'Dibatalkan',
            'ready_to_serve' => 'Siap Disajikan',
            'served' => 'Sudah Disajikan',
            default => ucwords(str_replace('_', ' ', $status)),
        };
    }

    private function humanizePaymentStatus(string $status): string
    {
        return match (strtolower($status)) {
            'completed' => 'Lunas',
            'pending' => 'Menunggu Pembayaran',
            'rejected' => 'Ditolak',
            default => ucwords($status),
        };
    }

    private function humanizePaymentMethod(string $method): string
    {
        return ucwords(str_replace(['_', '-'], ' ', $method));
    }

    private function formatMoney($amount, ProductOrder $order): string
    {
        $formatted = number_format((float) $amount, 0, ',', '.');
        $symbol = trim((string) ($order->currency_symbol ?? ''));
        $position = strtolower((string) ($order->currency_symbol_position ?? 'left'));

        if ($symbol === '') {
            return $formatted;
        }

        return $position === 'right'
            ? $formatted . ' ' . $symbol
            : $symbol . ' ' . $formatted;
    }

    private function statusHeadline(ProductOrder $order): string
    {
        return match ((string) $order->order_status) {
            'received' => 'Restoran sudah menerima pesanan Anda.',
            'preparing' => 'Pesanan Anda sedang disiapkan oleh tim dapur.',
            'ready_to_pick_up' => 'Pesanan Anda sudah siap untuk diambil atau diproses lebih lanjut.',
            'picked_up' => 'Pesanan Anda sedang dalam perjalanan atau sudah diambil.',
            'delivered' => 'Pesanan Anda telah selesai dikirim. Selamat menikmati.',
            'cancelled' => 'Pesanan Anda dibatalkan. Silakan hubungi restoran bila perlu bantuan.',
            'ready_to_serve' => 'Pesanan Anda siap disajikan ke meja.',
            'served' => 'Pesanan Anda sudah disajikan ke meja.',
            default => 'Ada pembaruan untuk pesanan Anda.',
        };
    }

    private function paymentHeadline(ProductOrder $order): string
    {
        $gateway = $this->humanizePaymentMethod((string) $order->method);

        return match (strtolower((string) $order->payment_status)) {
            'completed' => 'Pembayaran order Anda melalui ' . $gateway . ' sudah kami terima.',
            'pending' => 'Pembayaran order Anda melalui ' . $gateway . ' masih menunggu penyelesaian.',
            'rejected' => 'Pembayaran order Anda melalui ' . $gateway . ' belum berhasil diproses.',
            default => 'Status pembayaran order Anda melalui ' . $gateway . ' baru saja diperbarui.',
        };
    }

    private function paymentGuidance(ProductOrder $order): string
    {
        $gateway = $this->humanizePaymentMethod((string) $order->method);

        return match (strtolower((string) $order->payment_status)) {
            'completed' => 'Invoice resmi sudah siap. Simpan link invoice PDF di bawah untuk arsip pembayaran Anda.',
            'pending' => 'Silakan selesaikan pembayaran ' . $gateway . ' melalui tautan bayar jika masih tersedia, lalu tunggu konfirmasi otomatis dari sistem.',
            'rejected' => 'Silakan ulangi pembayaran melalui ' . $gateway . ' atau hubungi restoran untuk bantuan verifikasi transaksi.',
            default => 'Pantau detail order dan invoice Anda melalui tautan di bawah untuk pembaruan terbaru.',
        };
    }
}