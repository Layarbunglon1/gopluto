
<footer class="footer-area">
    @if ($bs->top_footer_section == 1)
        <div class="footer-top pt-120 pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-12">
                        <div class="footer-widget" >
                            <div class="navbar-brand">
                                @if ($bs->footer_logo)
                                    <a href="{{ $frontBaseUrl . parse_url(route('front.index'), PHP_URL_PATH) }}">
                                        <img src="{{ asset('assets/front/img/' . $bs->footer_logo) }}" alt="Logo">
                                    </a>
                                @endif

                            </div>
                            <p>{{ $bs->footer_text }}</p>
                            <div class="social-link">


                            </div>
                        </div>
                    </div>
                 
                    <div class="col-lg-2 col-md-2 col-sm-6">
                        <div class="footer-widget" >
                            @php
                                $ulinks = App\Models\Ulink::where('language_id', $currentLang->id)
                                    ->orderby('id', 'desc')
                                    ->get();
                            @endphp
                            <h3>{{ $bs->useful_links_title }}</h3>
                            <ul class="footer-links">
                                @foreach ($ulinks as $ulink)
                                    @php
                                        $footerLink = str_starts_with((string) $ulink->url, '/')
                                            ? $frontBaseUrl . $ulink->url
                                            : $ulink->url;
                                    @endphp
                                    <li><a href="{{ $footerLink }}">{{ $ulink->name }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-6">
                        <div class="footer-widget" >
                            <h3> {{ $bs->contact_info_title }}</h3>

                            <ul class="info-list">
                                <li>
                                    <i class="fal fa-map-marker-alt"></i>
                                    <span>{{ $be->contact_addresses }}</span>
                                </li>
                                <li>
                                    <i class="fal fa-phone"></i>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', explode(',', (string) $be->contact_numbers)[0] ?? '') }}">{{ $be->contact_numbers }}</a>
                                </li>
                                <li>
                                    <i class="fal fa-envelope"></i>
                                    <a href="mailto:{{ trim(explode(',', (string) $be->contact_mails)[0] ?? '') }}">{{ $be->contact_mails }}</a>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-3 col-sm-6">
                        <div class="footer-widget" >
                            <h3>{{ $bs->newsletter_title }}</h3>
                            <p>{{ $bs->newsletter_subtitle }}</p>
                            <form id="footerSubscriber" action="{{ $frontBaseUrl . parse_url(route('front.subscribe'), PHP_URL_PATH) }}" method="POST"
                                class="subscribeForm">
                                @csrf
                                <div class="input-group">
                                    <input class="form-control" placeholder="{{ __('Enter Your Email') }}"
                                        type="text" name="email" autocomplete="off">
                                    <button class="btn btn-sm primary-btn"
                                        type="submit">{{ __('Subscribe') }}</button>
                                </div>
                                <p class="err-email text-danger"></p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if ($bs->copyright_section == 1)
        <div class="copy-right-area">
            <div class="container">
                <div class="copy-right-content">
                    @if ($bs->copyright_section == 1)
                        <span>
                            {!! replaceBaseUrl($bs->copyright_text) !!}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    @endif
</footer>

