<div class="js-cookie-consent cookie-consent">
    @php
        $parsedUrl = parse_url(url()->current());
        $host = $parsedUrl['host'];
        $cookieText = '';
        $cookieBtnText = '';
        if (!empty($userBe) && \Request::getHost() != env('WEBSITE_HOST')) {
            $cookieText = $userBe->cookie_alert_text;
            $cookieBtnText = $userBe->cookie_alert_button_text;
        } else {
            if (!empty($userBe) && !empty(Request::route('username'))) {
                $cookieText = $userBe->cookie_alert_text;
                $cookieBtnText = $userBe->cookie_alert_button_text;
            } else {
                if (!empty($be->cookie_alert_text)) {
                    $cookieText = $be->cookie_alert_text;
                }
                if (!empty($be->cookie_alert_button_text)) {
                    $cookieBtnText = $be->cookie_alert_button_text;
                }
            }
        }

        $defaultCookieText = 'Pengalaman Anda di situs ini akan lebih baik dengan mengizinkan cookie.';
        $defaultCookieBtnText = 'Izinkan Cookie';

        if (blank($cookieText) || str_contains(strtolower(strip_tags($cookieText)), 'your experience on this site will be improved by allowing cookies')) {
            $cookieText = $defaultCookieText;
        }

        if (blank($cookieBtnText) || str_contains(strtolower($cookieBtnText), 'allow cookies')) {
            $cookieBtnText = $defaultCookieBtnText;
        }
    @endphp
    <div class="container">
        <div class="cookie-container">
            <span class="cookie-consent__message">
                {!! replaceBaseUrl($cookieText) !!}
            </span>
            <button class="js-cookie-consent-agree cookie-consent__agree">
                {{ $cookieBtnText }}
            </button>
        </div>
    </div>
</div>
