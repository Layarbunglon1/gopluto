@php
    use App\Constants\Constant;
    use App\Models\Package;

    $frontActionUrl = static function (?string $url): ?string {
        if (blank($url)) {
            return $url;
        }

        if (preg_match('/^(?:[a-z]+:)?\/\//i', $url) || str_starts_with($url, '#') || str_starts_with($url, 'javascript:')) {
            return $url;
        }

        return rtrim(request()->root(), '/') . '/' . ltrim($url, '/');
    };
@endphp
@extends('front.layout')

@section('pagename')
    - {{ __('Home') }}
@endsection

@section('meta-description', !empty($seo) ? $seo->home_meta_description : '')
@section('meta-keywords', !empty($seo) ? $seo->home_meta_keywords : '')

@section('styles')
    <style>
        .header-area {
            position: absolute;
            inset: 0 0 auto 0;
            z-index: 30;
        }

        .header-area .main-responsive-nav {
            padding-top: 14px;
        }

        .header-area .main-responsive-nav .container,
        .header-area .main-navbar .container {
            max-width: min(1180px, calc(100% - 32px));
        }

        .header-area .main-responsive-nav .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 74px;
            padding: 14px 18px;
            border: 1px solid rgba(31, 36, 68, 0.06);
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 22px 48px rgba(22, 24, 61, 0.08);
            backdrop-filter: blur(16px);
        }

        .header-area .main-responsive-nav .logo img,
        .header-area .main-navbar .navbar-brand img {
            max-height: 54px;
            width: auto;
        }

        .header-area .menu-toggler {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 56px;
            height: 56px;
            border-radius: 18px;
            border: 1px solid rgba(31, 36, 68, 0.08);
            background: rgba(255, 255, 255, 0.92);
            box-shadow: 0 16px 34px rgba(22, 24, 61, 0.08);
            transition: transform 0.24s ease, box-shadow 0.24s ease, border-color 0.24s ease;
        }

        .header-area .menu-toggler span {
            width: 20px;
            height: 2px;
            border-radius: 999px;
            background: #23265f;
            transition: transform 0.24s ease, background-color 0.24s ease;
        }

        .header-area .menu-toggler span + span {
            margin-top: 4px;
        }

        .header-area .menu-toggler:hover {
            transform: translateY(-2px);
            border-color: rgba(255, 88, 80, 0.18);
            box-shadow: 0 20px 40px rgba(255, 88, 80, 0.16);
        }

        .header-area .menu-toggler:hover span:nth-child(1) {
            transform: translateY(-1px);
        }

        .header-area .menu-toggler:hover span:nth-child(3) {
            transform: translateY(1px);
        }

        .home-banner {
            position: relative;
            min-height: min(920px, 100vh);
            padding: 156px 0 110px;
            overflow: clip;
        }

        .home-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            background:
                radial-gradient(circle at 15% 18%, rgba(255, 100, 72, 0.16), transparent 24%),
                radial-gradient(circle at 80% 12%, rgba(255, 177, 86, 0.16), transparent 22%),
                linear-gradient(180deg, rgba(255, 247, 242, 0.96) 0%, rgba(255, 255, 255, 1) 72%);
            pointer-events: none;
        }

        .home-banner > .container-fluid,
        .store-area > .container,
        .template-area > .container,
        .choose-area > .container,
        .pricing-area > .container,
        .user-profile-area > .container,
        .testimonial-area > .container,
        .blog-area > .container,
        .sponsor > .container {
            position: relative;
            z-index: 1;
        }

        .home-banner > .container-fluid {
            padding-inline: clamp(20px, 5vw, 72px);
        }

        .home-banner .row {
            min-height: calc(min(920px, 100vh) - 220px);
        }

        .home-banner .fluid-left {
            max-width: 720px;
        }

        .home-banner .content {
            max-width: 640px;
        }

        .home-banner .subtitle {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding: 10px 16px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 16px 32px rgba(20, 24, 59, 0.08);
            color: #23265f;
            font-size: 15px;
            font-weight: 700;
        }

        .home-banner .subtitle img {
            width: 24px;
            height: 24px;
        }

        .home-banner .title {
            max-width: 12ch;
            margin-bottom: 24px;
            font-size: clamp(2.8rem, 6vw, 5.4rem);
            line-height: 0.96;
            letter-spacing: -0.05em;
        }

        .home-banner .content-botom {
            gap: 18px;
            flex-wrap: wrap;
        }

        .home-banner .primary-btn,
        .template-area .primary-btn,
        .choose-area .primary-btn,
        .pricing-area .primary-btn,
        .pricing-area .secondary-btn,
        .user-profile-area .secondary-btn,
        .blog-area .card-btn,
        .cookie .cookie-consent__agree,
        .header-area .more-option .primary-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 56px;
            padding-inline: 28px;
            border-radius: 18px;
            border: 1px solid rgba(255, 88, 80, 0.08);
            background: linear-gradient(135deg, #ff4d6d 0%, #ff7b54 52%, #ffb357 100%);
            box-shadow: 0 18px 38px rgba(255, 88, 80, 0.18);
            overflow: hidden;
            transition: transform 0.24s ease, box-shadow 0.24s ease, filter 0.24s ease;
        }

        .home-banner .primary-btn::before,
        .template-area .primary-btn::before,
        .choose-area .primary-btn::before,
        .pricing-area .primary-btn::before,
        .pricing-area .secondary-btn::before,
        .user-profile-area .secondary-btn::before,
        .blog-area .card-btn::before,
        .cookie .cookie-consent__agree::before,
        .header-area .more-option .primary-btn::before {
            content: "";
            position: absolute;
            inset: 1px;
            border-radius: inherit;
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.22), rgba(255, 255, 255, 0));
            pointer-events: none;
        }

        .home-banner .primary-btn::after,
        .template-area .primary-btn::after,
        .choose-area .primary-btn::after,
        .pricing-area .primary-btn::after,
        .pricing-area .secondary-btn::after,
        .user-profile-area .secondary-btn::after,
        .blog-area .card-btn::after,
        .cookie .cookie-consent__agree::after,
        .header-area .more-option .primary-btn::after {
            content: "↗";
            position: relative;
            z-index: 1;
            font-size: 0.95em;
            font-weight: 800;
            transform: translateX(0);
            transition: transform 0.24s ease;
        }

        .home-banner .primary-btn:hover,
        .template-area .primary-btn:hover,
        .choose-area .primary-btn:hover,
        .pricing-area .primary-btn:hover,
        .pricing-area .secondary-btn:hover,
        .user-profile-area .secondary-btn:hover,
        .blog-area .card-btn:hover,
        .cookie .cookie-consent__agree:hover,
        .header-area .more-option .primary-btn:hover {
            transform: translateY(-3px);
            filter: saturate(1.08);
            box-shadow: 0 24px 48px rgba(255, 88, 80, 0.22);
        }

        .home-banner .primary-btn:hover::after,
        .template-area .primary-btn:hover::after,
        .choose-area .primary-btn:hover::after,
        .pricing-area .primary-btn:hover::after,
        .pricing-area .secondary-btn:hover::after,
        .user-profile-area .secondary-btn:hover::after,
        .blog-area .card-btn:hover::after,
        .cookie .cookie-consent__agree:hover::after,
        .header-area .more-option .primary-btn:hover::after {
            transform: translateX(3px);
        }

        .home-banner .video-btn {
            position: relative;
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: linear-gradient(135deg, #ff7b54 0%, #ffb357 100%);
            box-shadow: 0 18px 38px rgba(255, 88, 80, 0.18);
            transition: transform 0.24s ease, box-shadow 0.24s ease;
        }

        .home-banner .video-btn::before {
            content: "";
            position: absolute;
            inset: -7px;
            border: 1px solid rgba(255, 123, 84, 0.24);
            border-radius: 50%;
            animation: heroPlayPulse 2.1s ease-out infinite;
        }

        .home-banner .video-btn:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 18px 38px rgba(255, 88, 80, 0.18);
        }

        .home-banner .video-btn i {
            position: relative;
            z-index: 1;
        }

        .home-banner .content-botom .btn,
        .choose-area .d-flex .btn,
        .pricing-area .card .d-flex .btn,
        .user-profile-area .cta-btns .btn,
        .blog-area .card-btn {
            margin-top: 4px;
        }

        .template-area .show-more-wrap {
            margin-top: clamp(22px, 4vw, 36px);
            padding-top: 8px;
            padding-bottom: clamp(20px, 3vw, 34px);
        }

        .template-area .show-more-wrap .primary-btn {
            min-width: min(100%, 240px);
        }

        .home-banner .banner-img {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100%;
        }

        .home-banner .banner-img img {
            width: min(100%, 780px);
            max-width: 100%;
            height: auto;
            filter: drop-shadow(0 36px 70px rgba(22, 24, 61, 0.12));
        }

        .store-area,
        .template-area,
        .choose-area,
        .pricing-area,
        .user-profile-area,
        .testimonial-area,
        .blog-area,
        .sponsor {
            position: relative;
        }

        .store-area,
        .template-area,
        .choose-area,
        .pricing-area,
        .user-profile-area,
        .testimonial-area,
        .blog-area,
        .sponsor {
            padding-top: clamp(82px, 9vw, 124px);
        }

        .section-title .subtitle,
        .title-inline .title {
            letter-spacing: -0.03em;
        }

        .section-title .title,
        .title-inline .title,
        .choose-content .title,
        .testimonial-area .title {
            font-size: clamp(2rem, 4vw, 3.4rem);
            line-height: 1.04;
        }

        .store-area .card,
        .template-area .card,
        .choose-area .card,
        .pricing-area .card,
        .user-profile-area .card,
        .blog-area .card,
        .testimonial-area .slider-item,
        .sponsor .card {
            border: 1px solid rgba(31, 36, 68, 0.08);
            border-radius: 28px;
            box-shadow: 0 24px 56px rgba(22, 24, 61, 0.08);
            backdrop-filter: blur(14px);
        }

        .store-area .card,
        .template-area .card,
        .choose-area .card,
        .pricing-area .card,
        .user-profile-area .card,
        .blog-area .card {
            height: 100%;
        }

        .store-area .card,
        .choose-area .card,
        .user-profile-area .card,
        .blog-area .card,
        .pricing-area .card,
        .template-area .card {
            overflow: hidden;
        }

        .store-area .card:hover,
        .template-area .card:hover,
        .choose-area .card:hover,
        .pricing-area .card:hover,
        .user-profile-area .card:hover,
        .blog-area .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 30px 70px rgba(22, 24, 61, 0.12);
        }

        .store-area .card,
        .template-area .card,
        .choose-area .card,
        .pricing-area .card,
        .user-profile-area .card,
        .blog-area .card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .store-area {
            counter-reset: process-step;
        }

        .store-area .row.justify-content-center > [class*="col-"] {
            display: flex;
        }

        .store-area .card {
            position: relative;
            flex: 1 1 auto;
            padding: 28px 28px 26px;
            border-radius: 30px;
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 247, 243, 0.94) 100%);
            box-shadow: 0 28px 60px rgba(22, 24, 61, 0.08);
            isolation: isolate;
            overflow: hidden;
            counter-increment: process-step;
        }

        .store-area .card::before {
            content: "0" counter(process-step);
            position: absolute;
            top: 20px;
            right: 22px;
            font-size: clamp(2.4rem, 4vw, 3.6rem);
            line-height: 1;
            font-weight: 800;
            letter-spacing: -0.06em;
            color: rgba(35, 38, 95, 0.08);
            z-index: 0;
        }

        .store-area .card::after {
            content: "";
            position: absolute;
            inset: auto -40px -56px auto;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 123, 84, 0.18) 0%, rgba(255, 179, 87, 0.06) 58%, transparent 70%);
            z-index: 0;
            transition: transform 0.3s ease;
        }

        .store-area .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 34px 72px rgba(255, 88, 80, 0.14);
        }

        .store-area .card:hover::after {
            transform: scale(1.08);
        }

        .store-area .card-icon,
        .store-area .card-content {
            position: relative;
            z-index: 1;
        }

        .store-area .card-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 84px;
            height: 84px;
            margin-bottom: 22px;
            border-radius: 24px;
            background:
                linear-gradient(135deg, rgba(255, 255, 255, 0.96) 0%, rgba(255, 242, 236, 0.92) 100%);
            border: 1px solid rgba(255, 88, 80, 0.1);
            box-shadow:
                0 18px 38px rgba(255, 88, 80, 0.12),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
            transition: transform 0.26s ease, box-shadow 0.26s ease;
        }

        .store-area .card:hover .card-icon {
            transform: translateY(-4px) rotate(-4deg);
            box-shadow:
                0 22px 44px rgba(255, 88, 80, 0.18),
                inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }

        .store-area .card-icon i {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            background: linear-gradient(135deg, #23265f 0%, #ff5860 56%, #ffb357 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            filter: drop-shadow(0 8px 16px rgba(255, 88, 80, 0.14));
        }

        .store-area .card-title {
            margin-bottom: 14px;
            font-size: clamp(1.55rem, 2.8vw, 2rem);
            line-height: 1.08;
            letter-spacing: -0.04em;
        }

        .store-area .card-text {
            max-width: 18ch;
            margin: 0;
            font-size: 1.05rem;
            line-height: 1.8;
            color: #666d80;
        }

        .store-area .section-title.title-inline {
            margin-bottom: 18px;
        }

        .store-area .section-title.title-inline .title {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 14px;
        }

        .store-area .section-title.title-inline .title::after {
            content: "";
            width: 56px;
            height: 14px;
            border-radius: 999px;
            background: linear-gradient(135deg, rgba(255, 88, 80, 0.24) 0%, rgba(255, 179, 87, 0.32) 100%);
        }

        .template-area.bg-light,
        .pricing-area,
        .testimonial-area {
            background: linear-gradient(180deg, rgba(255, 246, 242, 0.72) 0%, rgba(255, 255, 255, 0.96) 100%);
        }

        .template-area .card-image,
        .blog-area .card .card-top,
        .user-profile-area .card .icon {
            overflow: hidden;
            border-radius: 22px;
        }

        .template-area .card-image img,
        .blog-area .card .card-top img,
        .user-profile-area .card .icon img {
            transition: transform 0.3s ease;
        }

        .template-area .card:hover .card-image img,
        .blog-area .card:hover .card-top img,
        .user-profile-area .card:hover .icon img {
            transform: scale(1.04);
        }

        .pricing-area .card.active {
            background: linear-gradient(180deg, rgba(255, 255, 255, 0.98) 0%, rgba(255, 245, 242, 0.98) 100%);
            border-color: rgba(255, 88, 80, 0.16);
            box-shadow: 0 30px 72px rgba(255, 88, 80, 0.16);
        }

        .pricing-area .price {
            font-size: clamp(2.4rem, 5vw, 3.6rem);
            letter-spacing: -0.04em;
        }

        .pricing-area .nav-tabs {
            gap: 12px;
            justify-content: center;
            border: 0;
        }

        .pricing-area .nav-tabs .nav-link {
            border: 1px solid rgba(31, 36, 68, 0.08);
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.88);
            padding: 12px 22px;
            font-weight: 700;
            transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
        }

        .pricing-area .nav-tabs .nav-link.active {
            background: linear-gradient(135deg, #ff5860 0%, #ff8d56 100%);
            color: #fff;
            border-color: transparent;
        }

        .pricing-area .nav-tabs .nav-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(255, 88, 80, 0.12);
        }

        .testimonial-area .image-left img {
            width: 100%;
            border-radius: 30px;
            box-shadow: 0 24px 56px rgba(22, 24, 61, 0.1);
        }

        .testimonial-area .slider-item {
            padding: 30px;
            background: rgba(255, 255, 255, 0.96);
        }

        .blog-area .card .card-content {
            padding: 24px;
        }

        .sponsor .brand-img {
            padding: 26px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 18px 40px rgba(22, 24, 61, 0.06);
        }

        .cookie .js-cookie-consent {
            position: fixed;
            left: 16px;
            right: 16px;
            bottom: 16px;
            z-index: 60;
        }

        .cookie .container {
            max-width: 980px;
            padding: 0;
        }

        .cookie .cookie-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 18px 22px;
            border: 1px solid rgba(31, 36, 68, 0.08);
            border-radius: 22px;
            background: rgba(27, 31, 52, 0.94);
            box-shadow: 0 24px 54px rgba(12, 16, 34, 0.24);
            backdrop-filter: blur(18px);
        }

        .cookie .cookie-consent__message {
            color: rgba(255, 255, 255, 0.94);
            font-size: 15px;
            line-height: 1.6;
            font-weight: 600;
        }

        .cookie .cookie-consent__agree {
            min-width: 180px;
            min-height: 52px;
            padding: 12px 22px;
            border: 0;
            border-radius: 16px;
            background: linear-gradient(135deg, #24d67b 0%, #39df95 100%);
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            box-shadow: 0 16px 34px rgba(32, 214, 124, 0.24);
        }

        .cookie .cookie-consent__agree::after {
            content: "✓";
        }

        .cookie .cookie-consent__agree:hover {
            box-shadow: 0 22px 42px rgba(32, 214, 124, 0.26);
        }

        @keyframes heroPlayPulse {
            0% {
                opacity: 0.9;
                transform: scale(0.92);
            }

            70% {
                opacity: 0;
                transform: scale(1.12);
            }

            100% {
                opacity: 0;
                transform: scale(1.12);
            }
        }

        @media (max-width: 991.98px) {
            .header-area .main-responsive-nav .container {
                min-height: 68px;
                border-radius: 20px;
                padding: 12px 16px;
            }

            .home-banner {
                min-height: auto;
                padding: 132px 0 72px;
            }

            .home-banner .row {
                min-height: auto;
                row-gap: 18px;
            }

            .home-banner .title {
                max-width: none;
            }

            .home-banner .banner-img img {
                width: min(100%, 560px);
            }
        }

        @media (max-width: 767.98px) {
            .header-area .main-responsive-nav {
                padding-top: 10px;
            }

            .header-area .main-responsive-nav .container,
            .header-area .main-navbar .container {
                max-width: calc(100% - 20px);
            }

            .header-area .main-responsive-nav .container {
                min-height: 62px;
                padding: 10px 14px;
                border-radius: 18px;
            }

            .header-area .main-responsive-nav .logo img,
            .header-area .main-navbar .navbar-brand img {
                max-height: 44px;
            }

            .header-area .menu-toggler {
                width: 48px;
                height: 48px;
                border-radius: 16px;
            }

            .home-banner .primary-btn,
            .template-area .primary-btn,
            .choose-area .primary-btn,
            .pricing-area .primary-btn,
            .pricing-area .secondary-btn,
            .user-profile-area .secondary-btn,
            .blog-area .card-btn,
            .cookie .cookie-consent__agree,
            .header-area .more-option .primary-btn {
                gap: 10px;
                padding-inline: 22px;
            }

            .home-banner {
                padding: 112px 0 48px;
            }

            .home-banner > .container-fluid {
                padding-inline: 16px;
            }

            .home-banner .subtitle {
                font-size: 13px;
                padding: 8px 12px;
                margin-bottom: 14px;
            }

            .home-banner .title {
                font-size: clamp(2.3rem, 12vw, 3.6rem);
                line-height: 1.02;
                margin-bottom: 18px;
            }

            .home-banner .content-botom {
                gap: 12px;
            }

            .home-banner .primary-btn {
                min-height: 52px;
                width: auto;
            }

            .home-banner .video-btn {
                width: 58px;
                height: 58px;
            }

            .store-area,
            .template-area,
            .choose-area,
            .pricing-area,
            .user-profile-area,
            .testimonial-area,
            .blog-area,
            .sponsor {
                padding-top: 64px;
            }

            .section-title .title,
            .title-inline .title,
            .choose-content .title,
            .testimonial-area .title {
                font-size: clamp(1.8rem, 9vw, 2.5rem);
            }

            .store-area .card,
            .template-area .card,
            .choose-area .card,
            .pricing-area .card,
            .user-profile-area .card,
            .blog-area .card,
            .testimonial-area .slider-item {
                border-radius: 22px;
            }

            .store-area .card {
                padding: 22px 20px 20px;
            }

            .store-area .card::before {
                top: 16px;
                right: 16px;
                font-size: 2.4rem;
            }

            .store-area .card-icon {
                width: 72px;
                height: 72px;
                margin-bottom: 18px;
                border-radius: 20px;
            }

            .store-area .card-icon i {
                font-size: 30px;
            }

            .store-area .card-title {
                margin-bottom: 10px;
                font-size: 1.85rem;
            }

            .store-area .card-text {
                max-width: none;
                font-size: 1rem;
                line-height: 1.65;
            }

            .store-area .section-title.title-inline .title::after {
                width: 40px;
                height: 10px;
            }

            .cookie .js-cookie-consent {
                left: 10px;
                right: 10px;
                bottom: 10px;
            }

            .cookie .cookie-container {
                flex-direction: column;
                align-items: stretch;
                padding: 16px;
                gap: 12px;
                border-radius: 18px;
            }

            .cookie .cookie-consent__message {
                font-size: 14px;
                text-align: center;
            }

            .cookie .cookie-consent__agree {
                width: 100%;
                min-width: 0;
                min-height: 48px;
            }
        }
    </style>
@endsection

@section('content')

    @if ($bs->home_section == 1)

        <section id="home" class="home-banner pb-90">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="fluid-left">
                            <div class="content mb-30" data-aos="fade-down">
                                <span class="subtitle">
                                    {{ $be->hero_section_title }}
                                    <img src="{{ asset('assets/restaurant/images/icon-trophy.png') }}" alt="Icon"></span>
                                <h1 class="title">
                                    {{ $be->hero_section_text }}
                                </h1>
                                <div class="content-botom d-flex align-items-center">
                                    @if ($be->hero_section_button_url)
                                        <a href="{{ $frontActionUrl($be->hero_section_button_url) }}"
                                            class="btn primary-btn">{{ $be->hero_section_button_text }}</a>
                                    @endif
                                    @if ($be->hero_section_video_url)
                                        <a href="{{ $be->hero_section_video_url }}" class="btn video-btn youtube-popup"><i
                                                class="fas fa-play"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="banner-img mb-30" data-aos="fade-right">
                            <img src="{{ asset('assets/front/img/' . $be->hero_img) }}" alt="Banner Image">
                        </div>
                    </div>
                </div>
            </div>

            <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-1.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-2.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-3.png') }}" alt="Shape">
                <img class="shape-4" src="{{ asset('assets/restaurant/images/shape/shape-4.png') }}" alt="Shape">
                <img class="shape-5" src="{{ asset('assets/restaurant/images/shape/shape-5.png') }}" alt="Shape">
                <img class="shape-6" src="{{ asset('assets/restaurant/images/shape/shape-7.png') }}" alt="Shape">
                <img class="shape-7" src="{{ asset('assets/restaurant/images/shape/shape-6.png') }}" alt="Shape">
            </div>
        </section>

    @endif

    @if ($bs->process_section == 1)

        <section class="store-area pb-90">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="section-title title-inline" data-aos="fade-up" data-aos-delay="100">
                            <h2 class="title mb-0">{{ $bs->work_process_title }}</h2>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="row justify-content-center">
                            @if ($processes->count() > 0)
                                @foreach ($processes as $process)
                                    <div class="col-sm-6 col-lg-6 col-xl-3" data-aos="fade-up">
                                        <div class="card mb-30">
                                            <div class="card-icon">
                                                <i class="{{ $process->icon }}"></i>
                                            </div>
                                            <div class="card-content">
                                                <a href="#">
                                                    <h3 class="card-title">{{ $process->title }}</h3>
                                                </a>
                                                <p class="card-text">{{ $process->text }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                        </div>
                    @else
                        <h3 class="text-center py-2" data-aos="fade-up" data-aos-delay="100">{{ __('No Data Found!') }}
                        </h3>
    @endif
    </div>
    </div>
    </div>

    <div class="shape">
        <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-2.png') }}" alt="Shape">
        <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-3.png') }}" alt="Shape">
        <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-9.png') }}" alt="Shape">
    </div>
    </section>

    @endif


    <!-- Template Start -->
    @if ($bs->template_section == 1)
        <section class="template-area pt-120 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up">
                            <span class="subtitle">{{ $bs->preview_templates_title }}</span>
                            <h2 class="title"> {{ $bs->preview_templates_subtitle }}</h2>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="row justify-content-center">

                            @foreach ($templates as $template)
                                <div class="col-lg-4 col-sm-6" data-aos="fade-up" data-aos-delay="50">
                                    <div class="card text-center mb-30">
                                        <div class="card-image">
                                            <a href="{{ detailsUrl($template) }}" class="lazy-container" target="_blank">
                                                <img class="lazyload lazy-image"
                                                    data-src="{{ asset('assets/front/img/template-previews/' . $template->template_img) }}"
                                                    alt="Demo Image" />
                                            </a>
                                        </div>
                                        <h4 class="py-3 theme-name">{{ $template->theme_name }}</h4>
                                    </div>
                                </div>
                            @endforeach
                        </div>
    
                        <div class="row col-12 justify-content-center show-more-wrap">
                            <a href="{{ rtrim(request()->root(), '/') . parse_url(route('front.templates'), PHP_URL_PATH) }}"
                                            class="btn primary-btn" style="width: 200px;">{{ __('Show More') }}</a>
                        </div>
                    </div>
                </div>
            </div>
            {{-- <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-1.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-2.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-3.png') }}" alt="Shape">
                <img class="shape-4" src="{{ asset('assets/restaurant/images/shape/shape-4.png') }}" alt="Shape">
                <img class="shape-5" src="{{ asset('assets/restaurant/images/shape/shape-5.png') }}" alt="Shape">
                <img class="shape-6" src="{{ asset('assets/restaurant/images/shape/shape-7.png') }}" alt="Shape">
                <img class="shape-7" src="{{ asset('assets/restaurant/images/shape/shape-6.png') }}" alt="Shape">
            </div> --}}
        </section>
    @endif
    <!-- Template End -->


    @if ($bs->intro_section == 1)

        <section class="choose-area pt-120 pb-90">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-5">
                        <div class="choose-content mb-30" data-aos="fade-right">
                            <span class="subtitle">{{ $bs->intro_title }}</span>
                            <h2 class="title">{{ $bs->intro_subtitle }}</h2>
                            <p class="text">{!! nl2br($bs->intro_text) !!}</p>
                            <div class="d-flex align-items-center">
                                @if ($bs->intro_section_button_url)
                                    <a href="{{ $frontActionUrl($bs->intro_section_button_url) }}" target="_blank"
                                        class="btn primary-btn">
                                        {{ $bs->intro_section_button_text }}
                                    </a>
                                @endif
                                @if ($bs->intro_section_video_url)
                                    <a href="{{ $bs->intro_section_video_url }}" class="btn video-btn youtube-popup"><i
                                            class="fas fa-play"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="row justify-content-center">
                            @foreach ($features as $feature)
                                <div class="col-xl-4 col-sm-6" data-aos="fade-up">
                                    <div class="card mb-30">
                                        <div class="card-icon">
                                            <img src="{{ asset('assets/front/img/features/' . $feature->image) }}"
                                                alt="Icon">
                                        </div>
                                        <div class="card-content">
                                            <a href="javascript:void(0);">
                                                <h5 class="card-title">{{ $feature->title }}</h5>
                                            </a>
                                            <p class="card-text">{{ $feature->text }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-5.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-2.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-7.png') }}" alt="Shape">
            </div>
        </section>

    @endif

    @if ($bs->pricing_section == 1)

        <section class="pricing-area pb-90">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up">
                            <span class="subtitle">{{ $bs->pricing_title }}</span>
                            <h2 class="title">{{ $bs->pricing_subtitle }}</h2>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="nav-tabs-navigation text-center" data-aos="fade-up">
                            <ul class="nav nav-tabs">
                                @if (count($terms) > 1)
                                    @foreach ($terms as $term)
                                        <li class="nav-item">
                                            <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                data-bs-toggle="tab" data-bs-target="#{{ __("$term") }}"
                                                type="button">
                                                @if ($term == 'Month')
                                                    {{ __("$term" . 'ly') }}
                                                @endif
                                                @if ($term == 'Year')
                                                    {{ __("$term" . 'ly') }}
                                                @endif
                                                @if ($term == 'Lifetime')
                                                    {{ __("$term") }}
                                                @endif
                                            </button>
                                        </li>
                                    @endforeach
                                @endif
                            </ul>
                        </div>
                        <div class="tab-content">
                            @foreach ($terms as $term)
                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                    id="{{ __("$term") }}">
                                    @php
                                        $packages = Package::query()
                                            ->where('status', '1')
                                            ->where('featured', '1')
                                            ->where('term', strtolower($term))
                                            ->get();
                                    @endphp
                                    <div class="row justify-content-center">
                                        @foreach ($packages as $package)
                                            @php
                                                $pFeatures = json_decode($package->features);
                                            @endphp
                                            <div class="col-md-6 col-lg-4">
                                                <div class="card mb-30 {{ $package->recommended == '1' ? 'active' : '' }}"
                                                    data-aos="fade-up" data-aos-delay="100">
                                                    <div class="d-flex align-items-center">
                                                        <div class="icon"><i class="{{ $package->icon }}"></i></div>
                                                        <div class="label">
                                                            <h3>{{ __($package->title) }}</h3>
                                                            @if ($package->recommended)
                                                                <span>{{ __('Recommended') }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    <p class="text"></p>
                                                    <div class="d-flex align-items-center">
                                                        <span
                                                            class="price">{{ $package->price != 0 && $be->base_currency_symbol_position == 'left' ? $be->base_currency_symbol : '' }}{{ $package->price == 0 ? 'Free' : $package->price }}{{ $package->price != 0 && $be->base_currency_symbol_position == 'right' ? $be->base_currency_symbol : '' }}</span>
                                                        @php
                                                            $termname = ucfirst($package->term);
                                                        @endphp
                                                        <span class="period">/ {{ __("$termname") }} </span>
                                                    </div>
                                                    <h5>{{ __('Whats Included') }}</h5>

                                                    <ul class="pricing-list list-unstyled p-0">
                                                        <li>
                                                            <i class="fal fa-check"></i>
                                                            {{ __('Categories') }}
                                                            {{ $package->categories_limit == 999999 ? '(' . __('Unlimited') . ')' : ' (' . $package->categories_limit . ')' }}
                                                        </li>
                                                        <li>
                                                            <i class="fal fa-check"></i>
                                                            {{ __('Subcategories') }}
                                                            {{ $package->subcategories_limit == 999999 ? '(' . __('Unlimited') . ')' : ' (' . $package->subcategories_limit . ')' }}
                                                        </li>
                                                        <li>
                                                            <i class="fal fa-check"></i>
                                                            {{ __('Items') }}
                                                            {{ $package->items_limit == 999999 ? '(' . __('Unlimited') . ')' : ' (' . $package->items_limit . ')' }}
                                                        </li>
                                                        <li>
                                                            <i class="fal fa-check"></i>
                                                            {{ __('Languages') }}
                                                            {{ $package->language_limit == 999999 ? '(' . __('Unlimited') . ')' : ' (' . $package->language_limit . ')' }}
                                                        </li>
                                                        @if (is_array($pFeatures) && in_array('Storage Limit', $pFeatures))
                                                            <li>
                                                                <i class=" fal fa-check"></i>
                                                                {{ __('Storage Limit') }}
                                                                @if ($package->storage_limit == 999999)
                                                                    {{ '(' . __('Unlimited') . ')' }}
                                                                @elseif ($package->storage_limit == 0 || $package->storage_limit == 999999)
                                                                    {{ __("$feature") }}
                                                                @elseif($package->storage_limit < 1024)
                                                                    {{ '(' . $package->storage_limit . 'MB )' }}
                                                                @else
                                                                    {{ '(' . ceil($package->storage_limit / 1024) . 'GB)' }}
                                                                @endif
                                                            </li>
                                                        @endif

                                                        @if (is_array($pFeatures) && in_array('Amazon AWS s3', $pFeatures))
                                                            <li>
                                                                <i class=" fal fa-check"></i>
                                                                {{ __('Amazon AWS s3') }}
                                                            </li>
                                                        @endif

                                                        @foreach ($allPfeatures as $feature)
                                                            <li
                                                                class="{{ is_array($pFeatures) && in_array($feature, $pFeatures) ? '' : 'disabled' }}">
                                                                <i
                                                                    class="{{ is_array($pFeatures) && in_array($feature, $pFeatures) ? 'fal fa-check' : 'fal fa-times' }}"></i>
                                                                @if ($feature == 'Staffs')
                                                                    {{ __("$feature") }}
                                                                    @if (is_array($pFeatures) && in_array($feature, $pFeatures))
                                                                        {{ $package->staff_limit == 999999 ? '(' . __('Unlimited') . ')' : ' (' . $package->staff_limit . ')' }}
                                                                    @endif
                                                                @elseif($feature == 'Table Reservation')
                                                                    {{ __("$feature") . 's' }}
                                                                    {{ $package->table_reservation_limit == 999999 ? '(' . __('Unlimited') . ')' : ' (' . $package->table_reservation_limit . ')' }}
                                                                @elseif($feature == 'Online Order')
                                                                    {{ __("$feature") }}
                                                                @elseif($feature == 'Live Orders')
                                                                    {{ __('Realtime Order Refresh & Notification') }}
                                                                @else
                                                                    {{ __("$feature") }}
                                                                @endif
                                                            </li>
                                                            @if ($feature == 'Online Order')
                                                                <li
                                                                    class="{{ is_array($pFeatures) && in_array($feature, $pFeatures) ? '' : 'disabled' }}">
                                                                    <i
                                                                        class="{{ is_array($pFeatures) && in_array($feature, $pFeatures) ? 'fal fa-check' : 'fal fa-times' }}">
                                                                    </i>
                                                                    {{ __('Orders') }}
                                                                    @if (is_array($pFeatures) && in_array($feature, $pFeatures))
                                                                        {{ $package->order_limit == 999999 ? '(' . __('Unlimited') . ')' : ' (' . $package->order_limit . ')' }}
                                                                    @endif

                                                                </li>
                                                            @endif
                                                        @endforeach

                                                    </ul>
                                                    <div class="d-flex align-items-center">
                                                        @if ($package->is_trial === '1' && $package->price != 0)
                                                            <a href="{{ rtrim(request()->root(), '/') . parse_url(route('front.register.view', ['status' => 'trial', 'id' => $package->id]), PHP_URL_PATH) }}"
                                                                class="btn secondary-btn">{{ __('Trial') }}</a>
                                                        @endif
                                                        @if ($package->price == 0)
                                                            <a href="{{ rtrim(request()->root(), '/') . parse_url(route('front.register.view', ['status' => 'regular', 'id' => $package->id]), PHP_URL_PATH) }}"
                                                                class="btn primary-btn">{{ __('Signup') }}</a>
                                                        @else
                                                            <a href="{{ rtrim(request()->root(), '/') . parse_url(route('front.register.view', ['status' => 'regular', 'id' => $package->id]), PHP_URL_PATH) }}"
                                                                class="btn primary-btn">{{ __('Purchase') }}</a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-2.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-9.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-10.png') }}" alt="Shape">
                <img class="shape-4" src="{{ asset('assets/restaurant/images/shape/shape-4.png') }}" alt="Shape">
            </div>
        </section>

    @endif

    @if ($bs->featured_users_section == 1)

        <section class="user-profile-area pb-120">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="section-title text-center" data-aos="fade-up">
                            @if (!empty($bs->featured_users_title))
                                <span class="subtitle">{{ $bs->featured_users_title }}</span>
                            @endif
                            @if (!empty($bs->featured_users_subtitle))
                                <h2 class="title">{{ $bs->featured_users_subtitle }}</h2>
                            @endif
                        </div>
                    </div>
                    @if ($featured_users->count() > 0)
                        <div class="col-12">
                            <div class="swiper user-slider">
                                <div class="swiper-wrapper">

                                    @foreach ($featured_users as $featured_user)
                                        <div class="swiper-slide">
                                            <div class="card" data-aos="fade-up" data-aos-delay="100">
                                                <div class="icon">
                                                    <img src="{{ $featured_user->image ? asset(Constant::WEBSITE_TENANT_USER_IMAGE . '/' . $featured_user->image) : asset('assets/front/img/user/profile.jpg') }}"
                                                        alt="User">
                                                </div>
                                                <div class="card-content">

                                                    <h3 class="card-title">
                                                        {{ $featured_user->restaurant_name }}
                                                    </h3>

                                                    <div class="social-link">
                                                        @foreach ($featured_user->social_media as $social)
                                                            <a href="{{ $social->url }}" target="_blank"><i
                                                                    class="{{ $social->icon }}"></i></a>
                                                        @endforeach
                                                    </div>
                                                    <div class="cta-btns">
                                                        <a href="{{ detailsUrl($featured_user) }}" target="_blank"
                                                            class="btn btn-sm secondary-btn rounded-pill">{{ __('View Website') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach

                                </div>
                                <div class="swiper-pagination" data-aos="fade-up"></div>
                            </div>
                        </div>
                    @else
                        <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                            <h3 class="text-center py-2">{{ __('No Featured User Found!') }}</h3>
                        </div>
                    @endif
                </div>
            </div>

            <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-5.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-2.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-7.png') }}" alt="Shape">
            </div>
        </section>

    @endif

    @if ($bs->testimonial_section == 1)

        <section class="testimonial-area">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title ms-0" data-aos="fade-right">
                            <h2 class="title">{{ $bs->testimonial_title }}</h2>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="row align-items-center gx-xl-5">
                            <div class="col-lg-6">
                                <div class="image image-left mb-30" data-aos="fade-right">
                                    <img src="{{ asset('assets/front/img/testimonials/' . $be->testimonial_img) }}"
                                        alt="Image">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="swiper testimonial-slider" data-aos="fade-left">
                                    <div class="swiper-wrapper">
                                        @for ($i = 0; $i <= count($testimonials); $i = $i + 2)
                                            @if ($i < count($testimonials) - 1)
                                                <div class="swiper-slide">
                                                    <div class="slider-item">
                                                        <div class="quote">
                                                            <span class="icon"><i class="fas fa-quote-right"></i></span>
                                                            <p class="text">
                                                                {{ $testimonials[$i]->comment }}
                                                            </p>
                                                        </div>
                                                        <div class="client">
                                                            <div class="image">
                                                                <div class="lazy-container aspect-ratio-1-1">
                                                                    <img class="lazyload lazy-image"
                                                                        data-src="{{ $testimonials[$i]->image ? asset('assets/front/img/testimonials/' . $testimonials[$i]->image) : asset('assets/restaurant/images/client/client-1.jpg') }}"
                                                                        alt="Person Image">
                                                                </div>
                                                            </div>
                                                            <div class="content">
                                                                <h6 class="name">{{ $testimonials[$i]->name }}</h6>
                                                                <span
                                                                    class="designation">{{ $testimonials[$i]->rank }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="slider-item">
                                                        <div class="quote">
                                                            <span class="icon"><i class="fas fa-quote-right"></i></span>
                                                            <p class="text">
                                                                {{ $testimonials[$i + 1]->comment }}
                                                            </p>
                                                        </div>
                                                        <div class="client">
                                                            <div class="image">
                                                                <div class="lazy-container aspect-ratio-1-1">
                                                                    <img class="lazyload lazy-image"
                                                                        data-src="{{ $testimonials[$i + 1]->image ? asset('assets/front/img/testimonials/' . $testimonials[$i + 1]->image) : asset('assets/restaurant/images/client/client-1.jpg') }}"
                                                                        alt="Person Image">
                                                                </div>
                                                            </div>
                                                            <div class="content">
                                                                <h6 class="name">{{ $testimonials[$i + 1]->name }}</h6>
                                                                <span
                                                                    class="designation">{{ $testimonials[$i + 1]->rank }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                        @endfor
                                    </div>
                                    <div class="swiper-pagination" id="testimonial-slider-pagination" data-min data-max>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-2.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-9.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-10.png') }}" alt="Shape">
                <img class="shape-4" src="{{ asset('assets/restaurant/images/shape/shape-4.png') }}" alt="Shape">
            </div>
        </section>

    @endif

    @if ($bs->news_section == 1)

        <section class="blog-area ptb-90">
            <div class="container">

                <div class="section-title text-center" data-aos="fade-up">
                    @if (!empty($bs->blog_title))
                        <span class="subtitle">{{ $bs->blog_title }}</span>
                    @endif
                    @if (!empty($bs->blog_subtitle))
                        <h2 class="title">{{ $bs->blog_subtitle }}</h2>
                    @endif
                </div>
                <div class="row justify-content-center">
                    @if ($blogs->count() > 0)
                        @foreach ($blogs as $blog)
                            <div class="col-md-4 col-lg-4">
                                <article class="card mb-30" data-aos="fade-up" data-aos-delay="100">
                                    <div class="card-image">
                                        <a href="{{ rtrim(request()->root(), '/') . parse_url(route('front.blog.details', ['id' => $blog->id, 'slug' => $blog->slug]), PHP_URL_PATH) }}"
                                            class="lazy-container aspect-ratio-16-9">
                                            <img class="lazyload lazy-image"
                                                src="{{ asset('assets/front/img/blogs/' . $blog->main_image) }}"
                                                data-src="{{ asset('assets/front/img/blogs/' . $blog->main_image) }}"
                                                alt="Blog Image">
                                        </a>
                                        <ul class="info-list">
                                            <li><i class="fal fa-user"></i>{{ __('Admin') }}</li>
                                            <li>
                                                <i
                                                    class="fal fa-calendar"></i>{{ \Carbon\Carbon::parse($blog->created_at)->translatedFormat('j F Y') }}
                                            </li>
                                            <li><i class="fal fa-tag"></i>{{ $blog->bcategory->name }}</li>
                                        </ul>
                                    </div>
                                    <div class="content">
                                        <h4 class="card-title">
                                            <a
                                                href="{{ rtrim(request()->root(), '/') . parse_url(route('front.blog.details', ['id' => $blog->id, 'slug' => $blog->slug]), PHP_URL_PATH) }}">
                                                {{ strlen($blog->title) > 120 ? mb_substr($blog->title, 0, 120, 'UTF-8') . '...' : $blog->title }}
                                            </a>
                                        </h4>
                                        <div class="card-text">
                                            {!! strlen($blog->content) > 120
                                                ? mb_substr(strip_tags($blog->content), 0, 120, 'UTF-8') . '...'
                                                : strip_tags($blog->content) !!}
                                        </div>
                                        <a href="{{ rtrim(request()->root(), '/') . parse_url(route('front.blog.details', ['id' => $blog->id, 'slug' => $blog->slug]), PHP_URL_PATH) }}"
                                            class="card-btn">{{ __('Read More') }}</a>
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                            <h3 class="text-center py-2">{{ __('No Blog Posts') }}</h3>
                        </div>
                    @endif
                </div>
            </div>

            <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-10.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-6.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-1.png') }}" alt="Shape">
                <img class="shape-4" src="{{ asset('assets/restaurant/images/shape/shape-3.png') }}" alt="Shape">
            </div>
        </section>

    @endif

    @if ($bs->partners_section == 1)

        <section class="sponsor pb-120">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title text-center" data-aos="fade-up">
                            <span class="subtitle">{{ $bs->partner_title }}</span>
                            <h2 class="title">{{ $bs->partner_subtitle }}</h2>
                        </div>
                    </div>
                    <div class="col-12">
                        @if ($partners->count() > 0)
                            <div class="swiper sponsor-slider">
                                <div class="swiper-wrapper">
                                    @foreach ($partners as $partner)
                                        <div class="swiper-slide">
                                            <div class="item-single d-flex justify-content-center" data-aos="fade-up"
                                                data-aos-delay="100">
                                                <div class="sponsor-img">
                                                    <a href="{{ $partner->url }}" target="blank">
                                                        <img class="lazyload blur-up"
                                                            src="{{ asset('assets/front/img/partners/' . $partner->image) }}"
                                                            alt="Sponsor">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="swiper-pagination" data-aos="fade-up"></div>
                            </div>
                        @else
                            <h3 class="text-center py-2" data-aos="fade-up" data-aos-delay="100">
                                {{ __('No Partner Found!') }}</h3>
                        @endif
                    </div>
                </div>
            </div>

            <div class="shape">
                <img class="shape-1" src="{{ asset('assets/restaurant/images/shape/shape-10.png') }}" alt="Shape">
                <img class="shape-2" src="{{ asset('assets/restaurant/images/shape/shape-9.png') }}" alt="Shape">
                <img class="shape-3" src="{{ asset('assets/restaurant/images/shape/shape-7.png') }}" alt="Shape">
                <img class="shape-4" src="{{ asset('assets/restaurant/images/shape/shape-8.png') }}" alt="Shape">
                <img class="shape-5" src="{{ asset('assets/restaurant/images/shape/shape-1.png') }}" alt="Shape">
            </div>
        </section>

    @endif

@endsection
