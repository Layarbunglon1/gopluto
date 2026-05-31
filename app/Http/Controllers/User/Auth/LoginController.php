<?php

namespace App\Http\Controllers\User\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Language;
use App\Models\BasicSetting as BS;
use App\Models\Seo;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Session;
use App\Services\PlanetWaApiService;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest', ['except' => ['logout', 'userLogout']]);
        $this->middleware('setlang');
        $bs = BS::first();

        Config::set('captcha.sitekey', $bs->google_recaptcha_site_key);
        Config::set('captcha.secret', $bs->google_recaptcha_secret_key);
    }

    public function showLoginForm()
    {
        if (session()->has('lang')) {
            $currentLang = Language::where('code', session()->get('lang'))->first();
        } else {
            $currentLang = Language::where('is_default', 1)->first();
        }
        $data['seo'] = Seo::where('language_id', $currentLang->id)->first();
        return view('front.auth.login', $data);
    }

    public function login(Request $request)
    {
       $redirectUrl = route('user.dashboard');

        //--- Validation Section
        if (session()->has('lang')) {
            $currentLang = Language::query()->where('code', session()->get('lang'))->first();
        } else {
            $currentLang = Language::query()->where('is_default', 1)->first();
        }

        $bs = $currentLang->basic_setting;

        $loginValue = trim((string) $request->input('email'));
        $isEmailLogin = filter_var($loginValue, FILTER_VALIDATE_EMAIL);
        if (!$isEmailLogin) {
            $loginValue = preg_replace('/\D+/', '', $loginValue) ?: $loginValue;
        }

        $rules = [
            'email'   => $isEmailLogin ? 'required|email' : 'required|string|max:30',
            'password' => 'required'
        ];

        if ($bs->is_recaptcha == 1) {
            $rules['g-recaptcha-response'] = 'required|captcha';
        }
        $messages = [
            'g-recaptcha-response.required' => 'Please verify that you are not a robot.',
            'g-recaptcha-response.captcha' => 'Captcha error! try again later or contact site admin.',
        ];
        $request->validate($rules, $messages);
        //--- Validation Section Ends

        // Attempt to log the user in
        $credentials = ['password' => $request->password];
        if ($isEmailLogin) {
            $credentials['email'] = $loginValue;
        } else {
            $credentials['phone'] = $loginValue;
        }

        if (Auth::guard('web')->attempt($credentials)) {

            try {
                $loggedInUser = Auth::guard('web')->user();
                if (app(PlanetWaApiService::class)->ownerNeedsOtpVerification($loggedInUser)) {
                    Auth::guard('web')->logout();
                    return redirect()->route('user.register.whatsapp.form', ['phone' => $loggedInUser->phone])
                        ->with('err', __('Your WhatsApp OTP is not verified yet.'));
                }
            } catch (\Throwable $exception) {
            }
            if (empty(Auth::guard('web')->user()->phone) && (int) Auth::guard('web')->user()->email_verified === 0) {
                Auth::guard('web')->logout();
                return back()->with('err', __('Your Email is not Verified!'));
            }
            if (Auth::guard('web')->user()->status == '0') {
                Auth::guard('web')->logout();
                return back()->with('err', __('Your account has been banned'));
            }
            return redirect($redirectUrl);
        }
        // if unsuccessful, then redirect back to the login with the form data
        return back()->with('err', __("Credentials Doesn\'t Match !"))->withInput();
    }

    public function logout(): RedirectResponse
    {
        Auth::guard('web')->logout();
        return redirect()->route('user.login');
    }
}
