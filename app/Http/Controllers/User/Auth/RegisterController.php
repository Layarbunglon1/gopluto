<?php

namespace App\Http\Controllers\User\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Helpers\MegaMailer;
use App\Models\User;
use App\Models\Language;
use App\Models\BasicSetting as BS;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use App\Services\PlanetWaApiService;


class RegisterController extends Controller
{
    private const OWNER_PLACEHOLDER_EMAIL_DOMAIN = 'owner-whatsapp.test';

    public function __construct()
    {
        $this->middleware('setlang');
        $bs = BS::first();

        Config::set('captcha.sitekey', $bs->google_recaptcha_site_key);
        Config::set('captcha.secret', $bs->google_recaptcha_secret_key);
    }

    public function registerPage()
    {
        return view('user.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'phone' => preg_replace('/\D+/', '', (string) $request->phone),
        ]);

        if (session()->has('lang')) {
            $currentLang = Language::where('code', session()->get('lang'))->first();
        } else {
            $currentLang = Language::where('is_default', 1)->first();
        }

        $bs = $currentLang->basic_setting;

        $messages = [
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
            'g-recaptcha-response.captcha' => 'Captcha error! try again later or contact site admin.',
        ];

        $rules = [
            'username' => 'required|unique:users',
            'phone' => 'required|max:30|unique:users,phone',
            'password' => 'required|confirmed'
        ];

        if ($bs->is_recaptcha == 1) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }

        $request->validate($rules, $messages);

        $user = new User;
        $input = $request->all();
        $input['email'] = $this->makeOwnerPlaceholderEmail($request->phone);
        $input['status'] = 1;
        $input['password'] = bcrypt($request['password']);
        $input['verification_link'] = null;
        $input['email_verified'] = 0;
        $user->fill($input)->save();

        try {
            if (!empty($user->phone)) {
                app(PlanetWaApiService::class)->issueOwnerRegistrationOtp($user);
                Session::flash('owner_register_phone', $user->phone);
            }
        } catch (\Throwable $exception) {
        }

        return redirect()->route('user.register.whatsapp.form', ['phone' => $user->phone])
            ->with('success', 'OTP WhatsApp sudah dikirim ke nomor owner. Silakan verifikasi untuk melanjutkan.');
    }

    public function showWhatsappOtpForm(Request $request)
    {
        return view('front.auth.verify-whatsapp-otp', [
            'phone' => $request->query('phone', old('phone', session('owner_register_phone'))),
        ]);
    }

    public function verifyWhatsappOtp(Request $request, PlanetWaApiService $planetWaApiService)
    {
        $request->validate([
            'phone' => 'required|string|max:30',
            'otp' => 'required|string|min:4|max:10',
        ]);

        try {
            $user = $planetWaApiService->verifyOwnerRegistrationOtp($request->phone, $request->otp);
            Session::flash('success', 'OTP WhatsApp berhasil diverifikasi.');

            if ($user->email_verified == 1) {
                Auth::guard('web')->login($user);
                return redirect()->route('user.dashboard');
            }

            return redirect()->route('user.login')->with('success', 'OTP WhatsApp berhasil diverifikasi. Silakan login dengan nomor WhatsApp Anda.');
        } catch (\Throwable $exception) {
            return back()->withInput()->with('err', $exception->getMessage());
        }
    }

    public function resendWhatsappOtp(Request $request, PlanetWaApiService $planetWaApiService)
    {
        $request->validate([
            'phone' => 'required|string|max:30',
        ]);

        try {
            $planetWaApiService->resendOwnerRegistrationOtp($request->phone);
            return back()->with('success', 'OTP WhatsApp berhasil dikirim ulang.');
        } catch (\Throwable $exception) {
            return back()->withInput()->with('err', $exception->getMessage());
        }
    }

    private function makeOwnerPlaceholderEmail(string $phone): string
    {
        $normalizedPhone = preg_replace('/\D+/', '', $phone) ?: 'owner';

        return $normalizedPhone . '@' . self::OWNER_PLACEHOLDER_EMAIL_DOMAIN;
    }

    public function token($mode,$token)
    {
        $user = User::where('verification_link', $token)->first();
        if (isset($user)) {
            $user->email_verified = 1;
            $user->update();
         
            Session::flash('success', 'Verifikasi akun berhasil.');
            if ($mode === "online"){
                Auth::guard('web')->login($user);
                return redirect()->route('user.dashboard');
            }else{
                return redirect()->route('user.login');
            }
        }
    }
}
