<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> @yield('title', 'Home')</title>
    <meta name="description" content="@yield('meta_description', 'Book Boston Express Cab')">
    <meta name='robots' content='index, follow' />

    @php
        $canonicalRoot = app()->environment('production') 
            ? 'https://bostonexpresscab.com' 
            : rtrim(request()->getSchemeAndHttpHost(), '/');
        $canonicalPath = request()->path() === '/' ? '' : '/' . trim(request()->path(), '/');
        $canonicalUrl = $canonicalRoot . $canonicalPath;
    @endphp
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:title" content="@yield('title', 'Boston Express Cab')">
    <meta property="og:description" content="@yield('meta_description', 'Book Boston Express Cab for reliable transfers.')">
    <meta property="og:image" content="@yield('og_image', asset('images/Boston Express Cab Logo.png'))">

    <meta property="article:publisher" content="https://www.facebook.com/bostonexpresscab1">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@bostonexprsscab">
    <meta name="twitter:title" content="@yield('title', 'Boston Express Cab')">
    <meta name="twitter:description" content="@yield('meta_description', 'Book Boston Express Cab for reliable transfers.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/Boston Express Cab Logo.png'))">



   <link rel="sitemap" type="application/xml" title="Sitemap" href="/sitemap.xml">

    @yield('schema')

    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-5TQZPBQ3');</script>
    <!-- End Google Tag Manager -->

    <meta name="google-site-verification" content="7KCLc8w_vDk2W_R7z-hXAcRRscV47KSUv2V0lislJgQ" />
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="icon" type="image/png" href="{{ asset('images/Boston Express Cab Logo.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
        .mobile-quick-bar {
            display: none;
        }
        @media (max-width: 767px) {
            body.has-mobile-bar {
                padding-bottom: 66px;
            }
            .mobile-quick-bar {
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 1030;
                display: flex;
                gap: 10px;
                padding: 10px 14px calc(10px + env(safe-area-inset-bottom, 0px));
                background: #ffffff;
                border-top: 1px solid #e2e8f0;
                box-shadow: 0 -4px 16px rgba(15, 23, 42, 0.12);
            }
            .mobile-quick-bar a {
                flex: 1;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 10px 12px;
                border-radius: 999px;
                font-size: 0.9rem;
                font-weight: 700;
                text-decoration: none;
                white-space: nowrap;
            }
            .mobile-quick-bar .mqb-call {
                background: #f1f5f9;
                color: #0f172a;
                border: 1px solid #cbd5e1;
            }
            .mobile-quick-bar .mqb-book {
                background: #0056b3;
                color: #ffffff;
            }
        }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    @include("frontend.layouts.css.style")

</head>
<body class="{{ !request()->routeIs('step2', 'step3', 'step4') ? 'has-mobile-bar' : '' }}">
    @include("frontend.layouts.includes.header")
    @yield('content')
    @include("frontend.layouts.includes.footer")
    @if(!request()->routeIs('step2', 'step3', 'step4'))
        <nav class="mobile-quick-bar" aria-label="Quick actions">
            <a href="tel:+16172306362" class="mqb-call">
                <i class="fa-solid fa-phone" aria-hidden="true"></i> Call Now
            </a>
            <a href="{{ route('reservation') }}" class="mqb-book" id="mobileBookRideBtn">
                <i class="fa-solid fa-taxi" aria-hidden="true"></i> Book Ride
            </a>
        </nav>
    @endif
    <script>
        function toggleMenu() {
            const menu = document.getElementById('navMenu');
            menu.classList.toggle('active');
        }
        (function () {
            const bookBtn = document.getElementById('mobileBookRideBtn');
            if (bookBtn) {
                bookBtn.addEventListener('click', function (e) {
                    const form = document.getElementById('reservationForm');
                    if (form) {
                        e.preventDefault();
                        form.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                });
            }
            const prefetched = new Set();
            function prefetch(url) {
                if (!url || prefetched.has(url)) return;
                prefetched.add(url);
                const link = document.createElement('link');
                link.rel = 'prefetch';
                link.href = url;
                document.head.appendChild(link);
            }
            function maybePrefetch(e) {
                const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (!a || a.target === '_blank' || a.hasAttribute('download')) return;
                const href = a.getAttribute('href') || '';
                if (!href || href.startsWith('#') || href.startsWith('tel:') || href.startsWith('mailto:') || href.startsWith('javascript:')) return;
                try {
                    const u = new URL(a.href, location.origin);
                    if (u.origin !== location.origin || u.search || /\/step[234](\/|$)/.test(u.pathname) || u.pathname === location.pathname) return;
                    prefetch(u.href);
                } catch (_) {}
            }
            document.addEventListener('pointerenter', maybePrefetch, { capture: true, passive: true });
            document.addEventListener('touchstart', maybePrefetch, { capture: true, passive: true });
        })();
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-5TQZPBQ3"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('booking_success'))
            Swal.fire({
                title: "{{ session('booking_success.title') }}",
                text: "{{ session('booking_success.message') }}",
                icon: 'success',
                confirmButtonColor: '#2563eb',
                confirmButtonText: 'Great!',
                backdrop: `rgba(0,0,123,0.4)`
            });
        @endif

        @if(session('notify') && session('notify')['type'] == 'error')
            Swal.fire({
                title: @json(session('notify')['title'] ?? 'Oops!'),
                text: @json(session('notify')['message'] ?? 'Something went wrong. Please try again.'),
                icon: 'error',
                confirmButtonColor: '#d33'
            });
        @endif
    });
</script>
</body>
</html>
