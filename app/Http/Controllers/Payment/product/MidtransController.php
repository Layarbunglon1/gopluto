<?php

namespace App\Http\Controllers\Payment\product;

use App\Models\PaymentGateway as PlatformPaymentGateway;
use App\Models\User\BasicExtended;
use App\Models\User\BasicSetting;
use App\Models\User\PaymentGateway as UserPaymentGateway;
use App\Models\User\PostalCode;
use App\Models\User\ProductOrder;
use App\Models\User\ShippingCharge;
use App\Traits\UserCurrentLanguageTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Midtrans\Snap;
use Midtrans\Config as MidtransConfig;

class MidtransController extends PaymentController
{
    use UserCurrentLanguageTrait;
    private const PENDING_PAYMENT_TTL_MINUTES = 1440;
    private $information;

    public function __construct()
    {
        if (app()->runningInConsole() && !app()->runningUnitTests()) {
            return;
        }

        $this->information = $this->resolveGatewayInformation();
    }

    public function store(Request $request)
    {
        if (is_null($this->information)) {

            session()->flash('error', 'Credentials are not set yet');
            return redirect()->back();
        }

        if (empty($this->information['server_key']) || empty($this->information['client_key'])) {
            session()->flash('error', 'Midtrans server key dan client key wajib diisi.');
            return redirect()->back();
        }

        $user = getUser();
        $this->information = $this->resolveGatewayInformation($user->id);

        if (is_null($this->information)) {
            session()->flash('error', 'Kredensial Midtrans tenant belum diatur.');
            return redirect()->back();
        }

        $currentLang = $this->getUserCurrentLanguage($user);

        $be = BasicExtended::query()
            ->where('user_id', $user->id)
            ->where('language_id', $currentLang->id)
            ->first();


        $available_currency = array('IDR');
        if (!in_array($be->base_currency_text, $available_currency)) {
            return redirect()->back()->with('error', 'Invalid Currency For Midtrans.');
        }

        if ($this->orderValidation($request)) {
            return $this->orderValidation($request);
        }

        $bs = BasicSetting::query()
            ->where('user_id', $user->id)
            ->select('postal_code')
            ->first();

        if ($request->serving_method == 'home_delivery') {
            if ($bs->postal_code == 0) {
                if ($request->has('shipping_charge')) {
                    $shipping = ShippingCharge::query()
                        ->where('user_id', $user->id)
                        ->findOrFail($request->shipping_charge);
                    $shipping_charge = $shipping->charge;
                } else {
                    $shipping = NULL;
                    $shipping_charge = 0;
                }
            } else {
                $shipping = PostalCode::query()
                    ->where('user_id', $user->id)
                    ->findOrFail($request->postal_code);
                $shipping_charge = $shipping->charge;
            }
            if (!empty($shipping) && !empty($shipping->free_delivery_amount) && cartTotal() >= $shipping->free_delivery_amount) {
                $shipping_charge = 0;
            }
        } else {
            $shipping = NULL;
            $shipping_charge = 0;
        }
        $total = $this->orderTotal($shipping_charge);


        // saving data in database
        $txnId = 'txn_' . Str::random(8) . time();
        $chargeId = 'ch_' . Str::random(9) . time();
        $order = $this->saveOrder($request, $shipping, $total, $txnId, $chargeId);
        $order_id = $order->id;

        // save ordered items
        $this->saveOrderItem($order_id);

        return $this->apiRequest($order_id);
    }


    public function apiRequest($orderId)
    {
        $user = getUser();
        $this->information = $this->resolveGatewayInformation($user->id);
        $order = ProductOrder::query()
            ->where('user_id', $user->id)
            ->find($orderId);
        $bs = BasicSetting::query()
            ->where('user_id', $user->id)
            ->select('postal_code')
            ->first();
        if ($order->type == 'website') {
            $cancel_url = route('product.payment.cancel', getParam());
        } elseif ($order->type == 'qr') {
            $cancel_url = route('user.qr.payment.cancel', getParam());
        }
        $notify_url = route('product.midtrans.notify', getParam());

        $item_amount = (float)$order->total;

        MidtransConfig::$serverKey = $this->information['server_key'];
        MidtransConfig::$isProduction = (int) ($this->information['is_production'] ?? 0) === 1;
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;
        $token = $this->createPendingPaymentToken($order);
        Session::put('token', $token);
        $params = [
            'transaction_details' => [
                'order_id' => $token,
                'gross_amount' => (int) round($item_amount),
            ],
            'customer_details' => [
                'first_name' => $order->billing_fname,
                'email' => $order->billing_email,
                'phone' => $order->billing_number,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        // put some data in session before redirect to midtrans url
        $is_production = (int) ($this->information['is_production'] ?? 0);
        $data['snapToken'] = $snapToken;
        $data['is_production'] = $is_production;
        $data['success_url'] = $notify_url;
        $data['_cancel_url'] = $cancel_url;
        $data['client_key'] = $this->information['client_key'];
        Session::put('order_data', $order);
        Session::put('amount', $item_amount);
        Session::put('midtrans_payment_type', 'product');
        Session::put('user', getUser());
        Session::put('get_param', getParam());
        $this->storePendingPayment($token, $order, getParam());
        return view('payments.product-midtrans', $data);
    }



    public function notify(Request $request)
    {
        if ($request->isMethod('post')) {
            if (!$this->isValidNotification($request)) {
                return response()->json(['message' => 'Invalid Midtrans signature.'], 403);
            }

            if ($this->isPendingTransaction($request)) {
                return response()->json(['message' => 'Pending transaction received.']);
            }

            if (!$this->isSuccessfulTransaction($request)) {
                return response()->json(['message' => 'Notification ignored.']);
            }

            $redirects = $this->finalizePayment($request->order_id, $request->all());
            if (empty($redirects['success_url'])) {
                return response()->json(['message' => 'Pending payment data not found.'], 404);
            }

            return response()->json(['message' => 'OK']);
        }

        $redirects = $this->resolveRedirects($request->order_id);
        $cancel_url = $redirects['cancel_url'] ?? route('product.payment.cancel', getParam());

        if (empty($request->order_id)) {
            return redirect($cancel_url);
        }

        $token = Session::get('token');
        if ($request->status_code == 200 && $this->canFinalizeClientReturn($request->order_id, $token)) {
            $redirects = $this->finalizePayment($request->order_id, $request->all());
            if (!empty($redirects['success_url'])) {
                return redirect($redirects['success_url']);
            }
        }
        return redirect($cancel_url);
    }

    public function bankNotify(Request $request)
    {
        $redirects = $this->resolveRedirects($request->order_id);
        $cancel_url = $redirects['cancel_url'] ?? route('product.payment.cancel', getParam());

        $token = Session::get('token');
        if ($request->status_code == 200 && $this->canFinalizeClientReturn($request->order_id, $token)) {
            $redirects = $this->finalizePayment($request->order_id, $request->all());
            return $redirects['success_url'] ?? $cancel_url;
        }
        return $cancel_url;
    }

    private function resolveGatewayInformation(?int $userId = null): ?array
    {
        if (!is_null($userId)) {
            $tenantGateway = UserPaymentGateway::query()
                ->where('user_id', $userId)
                ->where('keyword', 'midtrans')
                ->where('status', 1)
                ->first();

            $tenantInformation = !is_null(optional($tenantGateway)->information)
                ? json_decode($tenantGateway->information, true)
                : null;

            if (!empty($tenantInformation['server_key']) && !empty($tenantInformation['client_key'])) {
                return $tenantInformation;
            }
        }

        $platformGateway = PlatformPaymentGateway::query()
            ->where('keyword', 'midtrans')
            ->where('status', 1)
            ->first();

        return !is_null(optional($platformGateway)->information)
            ? json_decode($platformGateway->information, true)
            : null;
    }

    private function finalizePayment(string $midtransOrderId, array $payload): array
    {
        $pendingPayment = $this->getPendingPayment($midtransOrderId);
        if (empty($pendingPayment['order_id'])) {
            return [];
        }

        $order = ProductOrder::query()->find($pendingPayment['order_id']);
        if (!$order) {
            return [];
        }

        $user = $order->user;
        $getParam = $pendingPayment['get_param'] ?? ($user?->username);
        $redirects = $this->buildRedirects($order, $getParam);

        if (strtolower((string) $order->payment_status) !== 'completed') {
            $order->txnid = $payload['transaction_id'] ?? $payload['order_id'] ?? uniqid('mid_');
            $order->charge_id = $payload['transaction_id'] ?? $payload['paymentId'] ?? $order->charge_id;
            $order->payment_status = 'Completed';
            $order->save();

            if ($user) {
                $this->markPlatformMidtransPayoutHold($order);
                $this->sendNotifications($order, $user->email, $user);
                Session::forget($user->username . '_cart');
            }
        }

        Cache::put($this->processedCacheKey($midtransOrderId), $redirects, now()->addDays(7));
        Cache::forget($this->pendingCacheKey($midtransOrderId));
        Session::forget('order_data');

        return $redirects;
    }

    private function createPendingPaymentToken(ProductOrder $order): string
    {
        return 'prod_' . $order->id . '_' . Str::lower(Str::random(8));
    }

    private function storePendingPayment(string $midtransOrderId, ProductOrder $order, string $getParam): void
    {
        Cache::put($this->pendingCacheKey($midtransOrderId), [
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'get_param' => $getParam,
        ], now()->addMinutes(self::PENDING_PAYMENT_TTL_MINUTES));
    }

    private function getPendingPayment(string $midtransOrderId): array
    {
        $pendingPayment = Cache::get($this->pendingCacheKey($midtransOrderId), []);
        if (!empty($pendingPayment)) {
            return $pendingPayment;
        }

        $sessionOrder = Session::get('order_data');
        if (Session::get('token') === $midtransOrderId && !empty($sessionOrder['id'])) {
            return [
                'order_id' => $sessionOrder['id'],
                'user_id' => $sessionOrder['user_id'] ?? null,
                'get_param' => Session::get('get_param'),
            ];
        }

        return [];
    }

    private function resolveRedirects(?string $midtransOrderId): array
    {
        if (empty($midtransOrderId)) {
            return [];
        }

        $processed = Cache::get($this->processedCacheKey($midtransOrderId));
        if (!empty($processed)) {
            return $processed;
        }

        $pending = $this->getPendingPayment($midtransOrderId);
        if (empty($pending['order_id'])) {
            return [];
        }

        $order = ProductOrder::query()->find($pending['order_id']);
        if (!$order) {
            return [];
        }

        $getParam = $pending['get_param'] ?? ($order->user?->username);
        return $this->buildRedirects($order, $getParam);
    }

    private function buildRedirects(ProductOrder $order, ?string $getParam): array
    {
        $getParam = $getParam ?: ($order->user?->username);

        if ($order->type === 'qr') {
            return [
                'success_url' => route('user.qr.payment.return', [$getParam, $order->order_number]),
                'cancel_url' => route('user.qr.payment.cancel', $getParam),
            ];
        }

        return [
            'success_url' => route('product.payment.return', [$getParam, $order->order_number]),
            'cancel_url' => route('product.payment.cancel', $getParam),
        ];
    }

    private function pendingCacheKey(string $midtransOrderId): string
    {
        return 'midtrans_product_pending_' . $midtransOrderId;
    }

    private function processedCacheKey(string $midtransOrderId): string
    {
        return 'midtrans_product_processed_' . $midtransOrderId;
    }

    private function isPendingTransaction(Request $request): bool
    {
        return (int) $request->status_code === 201 || Str::lower((string) $request->transaction_status) === 'pending';
    }

    private function isSuccessfulTransaction(Request $request): bool
    {
        $transactionStatus = Str::lower((string) $request->transaction_status);

        return (int) $request->status_code === 200 || in_array($transactionStatus, ['capture', 'settlement'], true);
    }

    private function isValidNotification(Request $request): bool
    {
        $pendingPayment = !empty($request->order_id) ? $this->getPendingPayment($request->order_id) : [];
        $gatewayInformation = $this->resolveGatewayInformation($pendingPayment['user_id'] ?? null);

        if (empty($request->signature_key) || empty($request->order_id) || empty($request->status_code) || empty($request->gross_amount) || empty($gatewayInformation['server_key'])) {
            return false;
        }

        $expectedSignature = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $gatewayInformation['server_key']);

        return hash_equals($expectedSignature, (string) $request->signature_key);
    }

    private function canFinalizeClientReturn(?string $midtransOrderId, ?string $sessionToken): bool
    {
        if (empty($midtransOrderId)) {
            return false;
        }

        if (!empty($sessionToken) && hash_equals($sessionToken, $midtransOrderId)) {
            return true;
        }

        $pendingPayment = $this->getPendingPayment($midtransOrderId);
        $gatewayInformation = $this->resolveGatewayInformation($pendingPayment['user_id'] ?? null);
        if (empty($gatewayInformation['server_key'])) {
            return false;
        }

        $statusResponse = $this->fetchTransactionStatus($midtransOrderId, $gatewayInformation);
        if (empty($statusResponse)) {
            return false;
        }

        $transactionStatus = Str::lower((string) ($statusResponse['transaction_status'] ?? ''));

        return in_array($transactionStatus, ['capture', 'settlement'], true);
    }

    private function fetchTransactionStatus(string $midtransOrderId, array $gatewayInformation): array
    {
        $baseUrl = ((int) ($gatewayInformation['is_production'] ?? 0) === 1)
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';

        $response = Http::withBasicAuth($gatewayInformation['server_key'], '')
            ->acceptJson()
            ->get($baseUrl . $midtransOrderId . '/status');

        if (!$response->successful()) {
            return [];
        }

        return $response->json();
    }
}
