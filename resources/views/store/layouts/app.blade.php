<!DOCTYPE html>
@php
    $globalSettings = \App\Models\Setting::all()->pluck('value', 'key');
    $socialMedia = $globalSettings['social_media'] ?? [];
    if (!is_array($socialMedia) && is_string($socialMedia)) {
        $socialMedia = json_decode($socialMedia, true) ?: [];
    }
@endphp
<html lang="{{ App::getLocale() }}" dir="{{ App::getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        $siteName = $globalSettings['site_name'] ?? 'GR Motors';
        if (is_array($siteName)) {
            $siteName = $siteName[App::getLocale()] ?? ($siteName['ar'] ?? 'GR Motors');
        }
    @endphp
    <title>@yield('title', $siteName)</title>
    <meta name="description" content="@yield('meta_description', __('GR Motors - معرض سيارات فاخر'))">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('store.css') }}">

    @yield('css')

    @if(($globalSettings['page_loader_enabled'] ?? '1') == '1')
    <style>
        /* Page Loader */
        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #0f0f11; /* Dark theme to match luxury cars */
            z-index: 999999;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        .loader-logo img {
            width: 150px;
            margin-bottom: 30px;
            animation: pulseLoader 1.5s infinite ease-in-out;
        }
        .loader-spinner {
            width: 40px;
            height: 40px;
            border: 3px solid rgba(238, 30, 38, 0.2); /* Brand red */
            border-radius: 50%;
            border-top-color: #EE1E26;
            animation: spinLoader 1s linear infinite;
        }
        @keyframes spinLoader {
            to { transform: rotate(360deg); }
        }
        @keyframes pulseLoader {
            0% { transform: scale(0.95); opacity: 0.7; }
            50% { transform: scale(1.05); opacity: 1; }
            100% { transform: scale(0.95); opacity: 0.7; }
        }
        body.page-loaded #page-loader {
            opacity: 0;
            visibility: hidden;
        }
    </style>
    @endif
</head>

<body class="{{ App::getLocale() == 'en' ? 'ltr' : '' }}">
   
    @if(($globalSettings['page_loader_enabled'] ?? '1') == '1')
    {{-- Page Loader --}}
    <div id="page-loader">
        <div class="loader-logo">
            @if(!empty($globalSettings['page_loader_image']))
                <img src="{{ asset('storage/' . $globalSettings['page_loader_image']) }}" alt="Loader Logo">
            @else
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
            @endif
        </div>
        <div class="loader-spinner"></div>
    </div>
    @endif

    {{-- Top Bar --}}
    <div class="top-bar">
        <div class="container top-bar-inner">
            <div class="top-bar-contact d-flex align-items-center gap-3">
                <a href="tel:+966500000000"><i class="bi bi-telephone"></i> +966 50 000 0000</a>
                <a href="mailto:info@cars.com"><i class="bi bi-envelope"></i> info@cars.com</a>
                @php
                    $altLang = App::getLocale() === 'ar' ? 'en' : 'ar';
                    $altLangText = App::getLocale() === 'ar' ? 'English' : 'العربية';
                @endphp
                <a href="{{ route('lang.switch', $altLang) }}" class="lang-switch ms-3">
                    <i class="bi bi-globe"></i> {{ $altLangText }}
                </a>
            </div>
            <div class="top-bar-location">
                <span><i class="bi bi-geo-alt"></i> {{ __('الرياض، المملكة العربية السعودية') }}</span>
            </div>
        </div>
    </div>

    {{-- Main Header --}}
    <header id="site-header">
        <div class="container header-inner">

            {{-- Call To Action --}}
            <div>
                <a href="tel:+966500000000" class="btn-call-now">
                    {{ __('اتصل الآن') }} <i class="bi bi-telephone"></i>
                </a>
            </div>

            {{-- Main Navigation --}}
            <nav class="site-nav" id="siteNav">
                {{-- Sidebar Header: Logo & Close --}}
                <div class="sidebar-header d-lg-none">
                    <div class="sidebar-logo">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
                    </div>
                    <button class="close-nav-btn" onclick="closeNav()">&times;</button>
                </div>

                {{-- Navigation Links --}}
                <div class="sidebar-links">
                    <a href="{{ route('store.home') }}" class="{{ request()->routeIs('store.home') ? 'active' : '' }}">{{ __('الرئيسية') }}</a>
                    <a href="{{ route('store.cars.index') }}" class="{{ request()->routeIs('store.cars.index') ? 'active' : '' }}">{{ __('السيارات') }}</a>
                    <a href="{{ route('store.offers.index') }}" class="{{ request()->routeIs('store.offers.index') ? 'active' : '' }}">{{ __('الإعلانات') }}</a>
                    <a href="{{ route('store.about') }}" class="{{ request()->routeIs('store.about') ? 'active' : '' }}">{{ __('من نحن') }}</a>
                    <a href="{{ route('store.blog.index') }}" class="{{ request()->routeIs('store.blog.index') ? 'active' : '' }}">{{ __('المقالات') }}</a>
                    <a href="{{ route('store.calculator') }}" class="{{ request()->routeIs('store.calculator') ? 'active' : '' }} text-primary fw-bold">{{ __('الحاسبة') }}</a>
                </div>

                {{-- Sidebar Footer: Language & Social --}}
                <div class="sidebar-footer d-lg-none">
                    <div class="sidebar-section-title">{{ __('اللغة') }}</div>
                    <div class="lang-switch-wrapper">
                        <div class="lang-switch-pill">
                            <a href="{{ route('lang.switch', 'ar') }}" class="{{ App::getLocale() == 'ar' ? 'active' : '' }}">العربية</a>
                            <a href="{{ route('lang.switch', 'en') }}" class="{{ App::getLocale() == 'en' ? 'active' : '' }}">English</a>
                            <div class="lang-switch-bg {{ App::getLocale() == 'en' ? 'slide' : '' }}"></div>
                        </div>
                    </div>

                    <div class="sidebar-section-title">{{ __('تابعنا') }}</div>
                    <div class="sidebar-social">
                        @if(isset($socialMedia) && count($socialMedia) > 0)
                            @foreach($socialMedia as $social)
                                <a href="{{ $social['link'] ?? '#' }}" target="_blank" class="social-item" style="color: {{ $social['color'] ?? '#fff' }}">
                                    <i class="{{ $social['icon'] }}"></i>
                                </a>
                            @endforeach
                        @endif
                    </div>
                </div>
            </nav>

            {{-- Mobile Menu Toggle --}}
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu">
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
                <span class="hamburger-line"></span>
            </button>

            {{-- Logo --}}
            <a href="{{ route('store.home') }}" class="site-logo">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
            </a>

        </div>
    </header>

    {{-- Mobile Nav Overlay --}}
    <div class="mob-nav-overlay" id="mobNavOverlay"></div>

    {{-- Main Content --}}
    <main id="main-content">
        @yield('content')
    </main>

    {{-- Newsletter Section Redesigned --}}
    <section class="newsletter-premium-section">
        <div class="container">
            <div class="newsletter-inner-wrap">
                <div class="newsletter-text-side">
                    <h3 class="newsletter-title">
                        {{ __('اشترك في') }} <br>
                        <span class="text-primary" style="background: linear-gradient(0deg, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0)),linear-gradient(270deg, #FD7277 0%, #EE1E26 100%);background-clip: text;-webkit-background-clip: text;-webkit-text-fill-color: transparent;">{{ __('نشرتنا الإخبارية') }}</span>
                    </h3>
                    <p class="newsletter-subtitle">{{ __('احصل على آخر العروض والتحديثات مباشرة في بريدك الإلكتروني') }}</p>
                </div>
                <div class="newsletter-form-side">
                    <form class="premium-newsletter-form" id="newsletterForm" novalidate>
                        @csrf
                        <input type="email" name="email" id="newsletterEmail" class="form-control" placeholder="{{ __('أدخل بريدك الإلكتروني') }}" required>
                        <button type="submit" class="btn-newsletter-submit" id="newsletterBtn">
                             {{ __('اشتراك') }} <i class="bi bi-send-fill ms-2"></i>
                        </button>
                    </form>
                    <div id="newsletterMsg" style="display:none; margin-top:10px; font-size:13px; font-weight:700; padding:8px 14px; border-radius:10px;"></div>
                </div>
            </div>
        </div>
        <div class="newsletter-glow"></div>
    </section>

    <script>
    (function() {
        const form    = document.getElementById('newsletterForm');
        const msgBox  = document.getElementById('newsletterMsg');
        const btn     = document.getElementById('newsletterBtn');
        if (!form) return;

        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const email = document.getElementById('newsletterEmail').value.trim();
            if (!email) return;

            btn.disabled = true;
            btn.innerHTML = '<span style="opacity:0.7">{{ __("جاري الإرسال...") }}</span>';

            try {
                const res = await fetch('{{ route("store.newsletter.subscribe") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ email }),
                });

                const data = await res.json();

                msgBox.style.display = 'block';
                if (data.success) {
                    msgBox.style.background = 'rgba(0,201,80,0.12)';
                    msgBox.style.color = '#007a36';
                    msgBox.style.border = '1px solid rgba(0,201,80,0.25)';
                    msgBox.textContent = data.message;
                    form.reset();
                    btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> {{ __("تم الاشتراك") }}';
                    btn.style.background = '#16a34a';
                } else {
                    msgBox.style.background = 'rgba(237,28,36,0.08)';
                    msgBox.style.color = '#C0152A';
                    msgBox.style.border = '1px solid rgba(237,28,36,0.2)';
                    msgBox.textContent = data.message;
                    btn.disabled = false;
                    btn.innerHTML = '{{ __("اشتراك") }} <i class="bi bi-send-fill ms-2"></i>';
                }

                setTimeout(() => { msgBox.style.display = 'none'; }, 5000);
            } catch (err) {
                msgBox.style.display = 'block';
                msgBox.style.background = 'rgba(237,28,36,0.08)';
                msgBox.style.color = '#C0152A';
                msgBox.textContent = '{{ __("حدث خطأ، يرجى المحاولة مجدداً") }}';
                btn.disabled = false;
                btn.innerHTML = '{{ __("اشتراك") }} <i class="bi bi-send-fill ms-2"></i>';
            }
        });
    })();
    </script>


    {{-- Site Footer Redesigned --}}
    <footer id="site-footer-premium">
        <div class="container">
            <div class="footer-premium-grid">

                {{-- Column 1: Brand & Social --}}
                <div class="footer-premium-col brand-col">
                    <a href="{{ route('store.home') }}" class="footer-logo mb-24">
                        <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
                    </a>
                    <p class="footer-desc mb-32">
                        {{ __('وجهتك الأولى للحصول على أفخم وأرقى السيارات في العالم. نقدم لك تجربة استثنائية مع خدمة متميزة.') }}
                    </p>
                    <div class="social-premium-wrap">
                        @if(isset($socialMedia) && count($socialMedia) > 0)
                            @foreach($socialMedia as $social)
                                <a href="{{ $social['link'] ?? '#' }}" target="_blank" class="social-premium-item">
                                    <i class="{{ $social['icon'] }}"></i>
                                </a>
                            @endforeach
                        @else
                            <a href="#" class="social-premium-item"><i class="bi bi-instagram"></i></a>
                            <a href="#" class="social-premium-item"><i class="bi bi-facebook"></i></a>
                            <a href="#" class="social-premium-item"><i class="bi bi-tiktok"></i></a>
                        @endif
                    </div>
                </div>

                {{-- Column 2: Quick Links --}}
                <div class="footer-premium-col">
                    <h4 class="footer-title-premium">{{ __('روابط سريعة') }}</h4>
                    <ul class="footer-links-premium">
                        <li><a href="{{ route('store.home') }}">{{ __('الرئيسية') }} <i class="bi bi-arrow-left"></i></a></li>
                        <li><a href="{{ route('store.cars.index') }}">{{ __('السيارات') }} <i class="bi bi-arrow-left"></i></a></li>
                        <li><a href="{{ route('store.offers.index') }}">{{ __('الإعلانات') }} <i class="bi bi-arrow-left"></i></a></li>
                        <li><a href="#">{{ __('آراء العملاء') }} <i class="bi bi-arrow-left"></i></a></li>
                    </ul>
                </div>

                {{-- Column 3: Services --}}
                <div class="footer-premium-col">
                    <h4 class="footer-title-premium">{{ __('خدماتنا') }}</h4>
                    <ul class="footer-services-premium">
                        <li><span class="dot"></span> {{ __('بيع السيارات الفاخرة') }}</li>
                        <li><span class="dot"></span> {{ __('استبدال السيارات') }}</li>
                        <li><span class="dot"></span> {{ __('تمويل سيارات') }}</li>
                        <li><span class="dot"></span> {{ __('صيانة دورية') }}</li>
                        <li><span class="dot"></span> {{ __('خدمة ما بعد البيع') }}</li>
                        <li><span class="dot"></span> {{ __('توصيل السيارة') }}</li>
                    </ul>
                </div>

                {{-- Column 4: Contact --}}
                <div class="footer-premium-col contact-col">
                    <h4 class="footer-title-premium">{{ __('تواصل معنا') }}</h4>
                    <div class="contact-premium-list">
                        <div class="contact-premium-item">
                            <div class="cp-info">
                                <span class="cp-label">{{ __('اتصل بنا') }}</span>
                                <strong dir="ltr">+966 12 345 6789</strong>
                            </div>
                            <div class="cp-icon"><i class="bi bi-telephone"></i></div>
                        </div>
                        <div class="contact-premium-item">
                            <div class="cp-info">
                                <span class="cp-label">{{ __('راسلنا') }}</span>
                                <strong>info@elitemotors.com</strong>
                            </div>
                            <div class="cp-icon"><i class="bi bi-envelope"></i></div>
                        </div>
                        <div class="contact-premium-item">
                            <div class="cp-info">
                                <span class="cp-label">{{ __('العنوان') }}</span>
                                <strong>{{ __('الرياض، المملكة العربية السعودية') }}</strong>
                            </div>
                            <div class="cp-icon"><i class="bi bi-geo-alt"></i></div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="footer-bottom-premium">
                <div class="fb-links">
                    <a href="#">{{ __('سياسة الخصوصية') }}</a>
                    <a href="#">{{ __('الشروط والأحكام') }}</a>
                </div>
                <div class="fb-copy">
                    &copy; {{ date('Y') }} GR Motors. {{ __('جميع الحقوق محفوظة.') }}
                </div>
            </div>
        </div>
    </footer>

    {{-- WhatsApp Widget --}}
    <a href="https://wa.me/966500000000" class="whatsapp-widget" target="_blank" rel="noopener noreferrer">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script>
        @if(($globalSettings['page_loader_enabled'] ?? '1') == '1')
        // Page Loader
        window.addEventListener('load', function() {
            setTimeout(function() {
                document.body.classList.add('page-loaded');
            }, 500); // 500ms delay for smooth loading effect
        });
        @endif

        const menuBtn = document.getElementById('mobileMenuBtn');
        const nav = document.getElementById('siteNav');
        const overlay = document.getElementById('mobNavOverlay');

        function openNav() {
            nav.classList.add('open');
            overlay.classList.add('visible');
            document.body.style.overflow = 'hidden';
        }
        function closeNav() {
            nav.classList.remove('open');
            overlay.classList.remove('visible');
            document.body.style.overflow = '';
        }

        if (menuBtn) menuBtn.addEventListener('click', openNav);
        if (overlay) overlay.addEventListener('click', closeNav);
    </script>

    @yield('js')

</body>

</html>