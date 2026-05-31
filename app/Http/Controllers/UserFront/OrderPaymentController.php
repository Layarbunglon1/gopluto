<?php

namespace App\Http\Controllers\UserFront;

use App\Http\Controllers\Payment\product\PaymentController;
use App\Http\Controllers\Payment\product\MidtransController as ProductMidtransController;
use App\Http\Controllers\Payment\product\XenditController as ProductXenditController;
use App\Models\User\PaymentGateway;
use App\Models\User\ProductOrder;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\View;

class OrderPaymentController extends PaymentController
{
    private function directPaymentGateways(int $userId): array
    {
        $gateways = PaymentGateway::query()
            ->where('user_id', $userId)
            ->where('keyword', 'midtrans')
            ->where('status', 1)
            ->get()
            ->map(function (PaymentGateway $gateway) {
                $information = json_decode($gateway->information, true) ?: [];
                $credentialField = 'server_key';
                $usesPlatformGateway = $gateway->keyword === 'midtrans' && $this->hasCentralizedMidtransGateway();
                $hasCredentials = $usesPlatformGateway || !empty($information[$credentialField]);
                $sandboxEnabled = (int) ($information['sandbox_enabled'] ?? 0) === 1;

                return [
                    'keyword' => $gateway->keyword,
                    'label' => strtoupper($gateway->keyword),
                    'available' => $hasCredentials || $sandboxEnabled,
                    'sandbox_enabled' => $sandboxEnabled,
                    'mode' => !$hasCredentials && $sandboxEnabled ? 'sandbox' : 'live',
                    'message' => $usesPlatformGateway
                        ? 'Diproses via Midtrans platform. Pencairan owner mengikuti H+3 hari kerja.'
                        : ($hasCredentials ? null : ($sandboxEnabled ? 'Mode sandbox aktif. Pembayaran akan disimulasikan berhasil.' : 'Konfigurasi gateway belum lengkap.')),
                ];
            })
            ->values()
            ->all();

        if (empty($gateways) && $this->hasCentralizedMidtransGateway()) {
            return [[
                'keyword' => 'midtrans',
                'label' => 'MIDTRANS',
                'available' => true,
                'sandbox_enabled' => false,
                'mode' => 'live',
                'message' => 'Diproses via Midtrans platform. Pencairan owner mengikuti H+3 hari kerja.',
            ]];
        }

        return $gateways;
    }

    private function gatewayConfig(array $gateways, string $keyword): ?array
    {
        foreach ($gateways as $gateway) {
            if (($gateway['keyword'] ?? null) === $keyword) {
                return $gateway;
            }
        }

        return null;
    }

    private function payableOrder(int $userId, int $orderId): ProductOrder
    {
        $order = ProductOrder::query()
            ->with('orderItems')
            ->where('user_id', $userId)
            ->findOrFail($orderId);

        abort_if(strtolower((string) $order->payment_status) === 'completed', 404);
        abort_if(!in_array($order->type, ['website', 'qr'], true), 404);

        return $order;
    }

    public function show(string $domain, int $order): View
    {
        $user = getUser();
        $productOrder = $this->payableOrder($user->id, $order);
        $gateways = $this->directPaymentGateways($user->id);

        return view('user-front.product.order-payment', [
            'order' => $productOrder,
            'gateways' => $gateways,
        ]);
    }

    public function pay(string $domain, int $order, string $gateway)
    {
        $user = getUser();
        $productOrder = $this->payableOrder($user->id, $order);
        $gateways = $this->directPaymentGateways($user->id);
        $gatewayConfig = $this->gatewayConfig($gateways, $gateway);

        abort_if(is_null($gatewayConfig), 404);

        if (($gatewayConfig['available'] ?? false) !== true) {
            return redirect()->signedRoute('user.front.order.payment', [getParam(), 'order' => $productOrder->id])
                ->with('error', $gatewayConfig['message'] ?? 'Gateway pembayaran belum siap digunakan.');
        }

        if (($gatewayConfig['sandbox_enabled'] ?? false) === true && ($gatewayConfig['mode'] ?? 'live') === 'sandbox') {
            return $this->processSandboxPayment($productOrder, $gatewayConfig['keyword']);
        }

        if ($gateway === 'midtrans') {
            return app(ProductMidtransController::class)->apiRequest($productOrder->id);
        }

        abort(404);
    }

    private function processSandboxPayment(ProductOrder $order, string $gateway)
    {
        $user = getUser();

        $order->method = strtoupper($gateway) . ' Sandbox';
        $order->gateway_type = 'automatic';
        $order->txnid = 'sandbox_txn_' . Str::lower(Str::random(10));
        $order->charge_id = 'sandbox_charge_' . Str::lower(Str::random(10));
        $order->payment_status = 'Completed';
        $order->save();

        if ($gateway === 'midtrans') {
            $order->method = 'midtrans';
            $order->save();
            $this->markPlatformMidtransPayoutHold($order);
        }

        $this->sendNotifications($order, $user->email, $user);

        if ($order->type === 'website') {
            return redirect()->route('product.payment.return', [getParam(), $order->order_number])
                ->with('success', 'Pembayaran sandbox berhasil disimulasikan.');
        }

        return redirect()->route('user.qr.payment.return', [$order->order_number])
            ->with('success', 'Pembayaran sandbox berhasil disimulasikan.');
    }
}
