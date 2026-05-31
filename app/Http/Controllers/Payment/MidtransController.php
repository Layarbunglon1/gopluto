<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\User\UserCheckoutController;
use App\Http\Controllers\Front\CheckoutController;
use App\Http\Helpers\UserPermissionHelper;
use App\Models\Package;
use App\Http\Helpers\MegaMailer;
use App\Models\Language;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Midtrans\Snap;
use Midtrans\Config as MidtransConfig;

class MidtransController extends Controller
{
    private const PENDING_PAYMENT_TTL_MINUTES = 1440;

    private $information;

    public function __construct()
    {
        $data = PaymentGateway::whereKeyword('midtrans')->first();
        $this->information = $data->convertAutoData();
    }

    public function paymentProcess(Request $request, $_amount, $_success_url, $cancel_url, $be)
    {
        $paymentFor = Session::get('paymentFor');
        if ($paymentFor == "membership") {
            $first_name = $request->first_name;
            $email = $request->email;
            $phone = $request->phone;
            $data['title'] = 'Package Purchase via Midtrans';
        } else {
            $first_name = Auth::guard('web')->user()->first_name;
            $email = $request->email;
            $phone = Auth::guard('web')->user()->phone;
            $data['title'] = 'Package Extends via Midtrans';
        }
        if (is_null($this->information)) {
            session()->flash('error', 'Credentials are not set yet');
            return redirect()->back();
        }

        if (empty($this->information['server_key']) || empty($this->information['client_key'])) {
            session()->flash('error', 'Midtrans server key dan client key wajib diisi.');
            return redirect()->back();
        }

        $price = $_amount;
        $success_url = $_success_url;

        /*******************************************************
         *************** Payment Gateway Info **************
         *******************************************************/


        // will come from database
        MidtransConfig::$serverKey = $this->information['server_key'];
        MidtransConfig::$isProduction = (int) ($this->information['is_production'] ?? 0) === 1;
        MidtransConfig::$isSanitized = true;
        MidtransConfig::$is3ds = true;
        $token = uniqid();
        Session::put('token', $token);
        $params = [
            'transaction_details' => [
                'order_id' => $token,
                'gross_amount' => (int) round($_amount),
            ],
            'customer_details' => [
                'first_name' => $first_name,
                'email' => $email,
                'phone' => $phone,
            ],
            'callbacks' => [
                'finish' => route('membership.midtrans.success'),
            ],
        ];

        $transaction = Snap::createTransaction($params);

        Session::put('request', $request->all());
        Session::put('amount', $_amount);
        Session::put('midtrans_payment_type', 'membership');
        $this->storePendingPayment($token, $request, $_amount, $cancel_url);

        return redirect()->away($transaction->redirect_url);
    }

    public function successPayment(Request $request)
    {
        $cancel_url = route('membership.cancel');

        if (empty($request->order_id)) {
            return redirect($cancel_url);
        }

        $processedRedirect = $this->getProcessedRedirect($request->order_id);
        if (!empty($processedRedirect)) {
            session()->flash('success', __('successful_payment'));
            return redirect($processedRedirect);
        }

        $token = Session::get('token');
        if ($token == $request->order_id && (int) $request->status_code === 201) {
            Session::flash('warning', 'Pembayaran Midtrans masih menunggu penyelesaian. Silakan selesaikan transfer terlebih dahulu, lalu klik Check status pada popup Midtrans.');
            return redirect()->route('front.registration.step2');
        }

        if ($this->isPendingTransaction($request)) {
            Session::flash('warning', 'Pembayaran Midtrans masih menunggu penyelesaian. Silakan selesaikan transfer terlebih dahulu. Setelah transfer berhasil, membership akan otomatis aktif.');
            return redirect()->route('front.registration.step2');
        }

        if ($this->isSuccessfulTransaction($request)) {
            $redirectUrl = $this->finalizeMembershipPayment($request->order_id, $request->all());
            if (!empty($redirectUrl)) {
                session()->flash('success', __('successful_payment'));
                return redirect($redirectUrl);
            }
        }

        return redirect($cancel_url);
    }

    public function handleNotification(Request $request)
    {
        if (!$this->isValidNotification($request)) {
            return response()->json(['message' => 'Invalid Midtrans signature.'], 403);
        }

        if ($this->isPendingTransaction($request)) {
            return response()->json(['message' => 'Pending transaction received.']);
        }

        if (!$this->isSuccessfulTransaction($request)) {
            return response()->json(['message' => 'Notification ignored.']);
        }

        $redirectUrl = $this->finalizeMembershipPayment($request->order_id, $request->all());

        if (empty($redirectUrl)) {
            return response()->json(['message' => 'Pending payment data not found.'], 404);
        }

        return response()->json(['message' => 'OK']);
    }

    private function finalizeMembershipPayment(string $orderId, array $transactionPayload): ?string
    {
        $processedRedirect = $this->getProcessedRedirect($orderId);
        if (!empty($processedRedirect)) {
            return $processedRedirect;
        }

        $pendingPayment = $this->getPendingPayment($orderId);
        if (empty($pendingPayment['request'])) {
            return null;
        }

        $requestData = $pendingPayment['request'];
        $paymentFor = $pendingPayment['paymentFor'] ?? Session::get('paymentFor');
        $currentLang = !empty($pendingPayment['lang'])
            ? Language::where('code', $pendingPayment['lang'])->first()
            : (session()->has('lang')
                ? Language::where('code', session()->get('lang'))->first()
                : Language::where('is_default', 1)->first());
        $currentLang = $currentLang ?: Language::where('is_default', 1)->first();
        $be = $currentLang->basic_extended;
        $bs = $currentLang->basic_setting;
        $package = Package::find($requestData['package_id']);
        $transaction_id = UserPermissionHelper::uniqueId(8);
        $transaction_details = json_encode($transactionPayload);

        if ($paymentFor == 'membership') {
            $amount = $requestData['price'];
            $password = $requestData['password'];
            $checkout = new CheckoutController();
            $user = $checkout->store($requestData, $transaction_id, $transaction_details, $amount, $be, $password);

            $lastMemb = $user->memberships()->orderBy('id', 'DESC')->first();
            $activation = Carbon::parse($lastMemb->start_date);
            $expire = Carbon::parse($lastMemb->expire_date);
            $file_name = $this->makeInvoice($requestData, 'membership', $user, $password, $amount, 'Midtrans', $requestData['phone'], $be->base_currency_symbol_position, $be->base_currency_symbol, $be->base_currency_text, $transaction_id, $package->title, $lastMemb);

            $mailer = new MegaMailer();
            $data = [
                'toMail' => $user->email,
                'toName' => $user->first_name . ' ' . $user->last_name,
                'username' => $user->username,
                'package_title' => $package->title,
                'package_price' => ($be->base_currency_text_position == 'left' ? $be->base_currency_text . ' ' : '') . $package->price . ($be->base_currency_text_position == 'right' ? ' ' . $be->base_currency_text : ''),
                'discount' => ($be->base_currency_text_position == 'left' ? $be->base_currency_text . ' ' : '') . $lastMemb->discount . ($be->base_currency_text_position == 'right' ? ' ' . $be->base_currency_text : ''),
                'total' => ($be->base_currency_text_position == 'left' ? $be->base_currency_text . ' ' : '') . $lastMemb->price . ($be->base_currency_text_position == 'right' ? ' ' . $be->base_currency_text : ''),
                'activation_date' => $activation->toFormattedDateString(),
                'expire_date' => Carbon::parse($expire->toFormattedDateString())->format('Y') == '9999' ? 'Lifetime' : $expire->toFormattedDateString(),
                'membership_invoice' => $file_name,
                'website_title' => $bs->website_title,
                'templateType' => 'registration_with_premium_package',
                'type' => 'registrationWithPremiumPackage'
            ];
            $mailer->mailFromAdmin($data);
        } elseif ($paymentFor == 'extend') {
            $amount = $requestData['price'];
            $password = uniqid('qrcode');
            $checkout = new UserCheckoutController();
            $user = $checkout->store($requestData, $transaction_id, $transaction_details, $amount, $be, $password);

            $lastMemb = $user->memberships()->orderBy('id', 'DESC')->first();
            $activation = Carbon::parse($lastMemb->start_date);
            $expire = Carbon::parse($lastMemb->expire_date);
            $file_name = $this->makeInvoice($requestData, 'extend', $user, $password, $amount, 'Midtrans', $user->phone, $be->base_currency_symbol_position, $be->base_currency_symbol, $be->base_currency_text, $transaction_id, $package->title, $lastMemb);

            $mailer = new MegaMailer();
            $data = [
                'toMail' => $user->email,
                'toName' => $user->first_name . ' ' . $user->last_name,
                'username' => $user->username,
                'package_title' => $package->title,
                'package_price' => ($be->base_currency_text_position == 'left' ? $be->base_currency_text . ' ' : '') . $package->price . ($be->base_currency_text_position == 'right' ? ' ' . $be->base_currency_text : ''),
                'activation_date' => $activation->toFormattedDateString(),
                'expire_date' => Carbon::parse($expire->toFormattedDateString())->format('Y') == '9999' ? 'Lifetime' : $expire->toFormattedDateString(),
                'membership_invoice' => $file_name,
                'website_title' => $bs->website_title,
                'templateType' => 'membership_extend',
                'type' => 'membershipExtend'
            ];
            $mailer->mailFromAdmin($data);
        } else {
            return null;
        }

        $redirectUrl = route('success.page');
        Cache::put($this->processedCacheKey($orderId), $redirectUrl, now()->addDays(7));
        Cache::forget($this->pendingCacheKey($orderId));

        return $redirectUrl;
    }

    private function storePendingPayment(string $orderId, Request $request, $amount, string $cancelUrl): void
    {
        Cache::put($this->pendingCacheKey($orderId), [
            'request' => $request->all(),
            'amount' => $amount,
            'paymentFor' => Session::get('paymentFor'),
            'lang' => session()->get('lang'),
            'cancel_url' => $cancelUrl,
        ], now()->addMinutes(self::PENDING_PAYMENT_TTL_MINUTES));
    }

    private function getPendingPayment(string $orderId): array
    {
        $pendingPayment = Cache::get($this->pendingCacheKey($orderId), []);

        if (!empty($pendingPayment)) {
            return $pendingPayment;
        }

        if (Session::get('token') === $orderId && Session::has('request')) {
            return [
                'request' => Session::get('request'),
                'amount' => Session::get('amount'),
                'paymentFor' => Session::get('paymentFor'),
                'lang' => session()->get('lang'),
            ];
        }

        return [];
    }

    private function pendingCacheKey(string $orderId): string
    {
        return 'midtrans_membership_pending_' . $orderId;
    }

    private function processedCacheKey(string $orderId): string
    {
        return 'midtrans_membership_processed_' . $orderId;
    }

    private function getProcessedRedirect(string $orderId): ?string
    {
        return Cache::get($this->processedCacheKey($orderId));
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
        if (empty($request->signature_key) || empty($request->order_id) || empty($request->status_code) || empty($request->gross_amount) || empty($this->information['server_key'])) {
            return false;
        }

        $expectedSignature = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $this->information['server_key']);

        return hash_equals($expectedSignature, (string) $request->signature_key);
    }
}
