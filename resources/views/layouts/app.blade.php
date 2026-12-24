@php
    if (!function_exists('getSettingLang')) {
        function getSettingLang($val, $default = '') {
            if (is_array($val)) {
                return $val[app()->getLocale()] ?? $val['sw'] ?? $default;
            }
            
            if (is_string($val) && is_json($val)) {
                $decoded = json_decode($val, true);
                if (is_array($decoded)) {
                    return $decoded[app()->getLocale()] ?? $decoded['sw'] ?? $default;
                }
            }

            return !empty($val) ? $val : $default;
        }
    }

    if (!function_exists('is_json')) {
        function is_json($string) {
            if (!is_string($string)) {
                return false;
            }
            json_decode($string);
            return json_last_error() === JSON_ERROR_NONE;
        }
    }
    
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @php
        $siteTitle = getSettingLang($settings['site_name'] ?? null, 'Leafellow');
        $siteDesc = getSettingLang($settings['site_description'] ?? null, __('Mayai, Kuku & Vifaranga'));
        $defaultImage = !empty($settings['logo']) ? asset('storage/' . $settings['logo']) : asset('images/hero-bg.jpg');
        $navBg            = $settings['nav_bg']            ?? '#ffffff';
        $navLinkBg        = $settings['nav_link_bg']       ?? '#dcfce7';
        $navLinkText      = $settings['nav_link_text']     ?? '#166534';
        $navLinkHoverBg   = $settings['nav_link_hover_bg'] ?? '#16a34a';
        $navLinkHoverText = $settings['nav_link_hover_text'] ?? '#ffffff';
        $logoRing         = $settings['logo_ring_color']   ?? '#16a34a';
    @endphp

    <title>@yield('title', $siteTitle . ' - ' . $siteDesc)</title>
    
    {{-- Open Graph / Social Media Meta Tags za Kawaida --}}
    <meta property="og:site_name" content="{{ $siteTitle }}">
    <meta property="og:title" content="@yield('og_title', $siteTitle)">
    <meta property="og:description" content="@yield('og_description', $siteDesc)">
    <meta property="og:image" content="@yield('og_image', $defaultImage)">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="@yield('og_type', 'website')">

    {{-- X (Twitter) Card Tags --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', $siteTitle)">
    <meta name="twitter:description" content="@yield('og_description', $siteDesc)">
    <meta name="twitter:image" content="@yield('og_image', $defaultImage)">

    {{-- Hapa ndipo meta maalum za kila ukurasa (kama za Bidhaa) zinapojazwa --}}
    @yield('meta') 

    {{-- Favicon --}}
    @if(!empty($settings['favicon']))
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $settings['favicon']) }}">
    @endif

    <!-- Tailwind CSS CDN & FontAwesome -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <!-- Sehemu iliyobaki ya head inaendelea hapa... -->
    <style>
        .hero-bg {
            background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('images/hero-bg.jpg') }}');
            background-size: cover;
            background-position: center;
        }
            :root {
        --nav-bg: {{ $navBg }};
        --nav-link-bg: {{ $navLinkBg }};
        --nav-link-text: {{ $navLinkText }};
        --nav-link-hover-bg: {{ $navLinkHoverBg }};
        --nav-link-hover-text: {{ $navLinkHoverText }};
        --logo-ring: {{ $logoRing }};
    }
    .main-nav { background: var(--nav-bg); }

    .nav-pill {
        background: var(--nav-link-bg);
        color: var(--nav-link-text);
        padding: .5rem 1rem;
        border-radius: .75rem;
        font-weight: 600;
        transition: all .2s ease;
    }
    .nav-pill:hover,
    .nav-pill.is-active {
        background: var(--nav-link-hover-bg);
        color: var(--nav-link-hover-text);
    }

    .site-logo {
        height: 4rem;
        width: 4rem;
        border-radius: 9999px;
        object-fit: contain;      /* badilisha kuwa 'cover' kama unataka ijaze duara */
        padding: 3px;
        background: #fff;         /* logo ya PNG isiyo na background nayo itaonekana */
        border: 3px solid var(--logo-ring);
        box-shadow: 0 2px 8px rgba(0,0,0,.25);
    }
    @media (min-width: 768px) {
        .site-logo { height: 4.5rem; width: 4.5rem; }
    }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @yield('styles')
</head>
<body class="bg-gray-50 font-sans flex flex-col min-h-screen">

    {{-- Navbar --}}
 <nav class="main-nav shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-24">

                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" class="flex items-center gap-2">
                        @if(!empty($settings['logo']))
                           <img src="{{ asset('storage/' . $settings['logo']) }}"
                                alt="{{ getSettingLang($settings['site_name'] ?? null, 'Leafellow') }}"
                                class="site-logo">
                        @else
                            <span class="text-2xl font-bold text-green-600 flex items-center gap-2">
                                <i class="fas fa-leaf"></i>
                                {{ getSettingLang($settings['site_name'] ?? null, 'Leafellow') }}
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Menu ya Desktop -->
               <div class="hidden md:flex items-center gap-3 text-sm">
                    <a href="{{ route('welcome') }}" class="nav-pill {{ request()->routeIs('welcome') ? 'is-active' : '' }}">{{ __('Nyumbani') }}</a>
                    <a href="{{ route('products.index') }}" class="nav-pill {{ request()->routeIs('products.*') ? 'is-active' : '' }}">{{ __('Bidhaa') }}</a>
                    <a href="{{ route('categories.index') }}" class="nav-pill {{ request()->routeIs('categories.*') ? 'is-active' : '' }}">{{ __('Kategoria') }}</a>
                    <a href="{{ route('contact') }}" class="nav-pill {{ request()->routeIs('contact') ? 'is-active' : '' }}">{{ __('Wasiliana Nasi') }}</a>
                    <a href="{{ route('tracking.index') }}" class="nav-pill {{ request()->routeIs('tracking.*') ? 'is-active' : '' }}">{{ __('Fuatilia Mizigo Yako') }}</a>
                </div>

                <!-- Right Side (Language Switcher, Search, Cart & Auth) -->
                <div class="flex items-center gap-3 sm:gap-5">

                    <!-- Language Switcher -->
                    <div class="relative flex items-center bg-gray-100 rounded-lg p-1 border text-xs font-semibold">
                        <a href="{{ route('lang.switch', 'sw') }}" 
                           class="px-2 py-1 rounded-md transition-all {{ app()->getLocale() == 'sw' ? 'bg-green-600 text-white shadow-sm' : 'text-gray-600 hover:text-green-600' }}">
                            SW
                        </a>
                        <a href="{{ route('lang.switch', 'en') }}" 
                           class="px-2 py-1 rounded-md transition-all {{ app()->getLocale() == 'en' ? 'bg-green-600 text-white shadow-sm' : 'text-gray-600 hover:text-green-600' }}">
                            EN
                        </a>
                    </div>

                    <!-- Search Popup / Dropdown Container -->
                    <div class="relative">
                        <button id="search-toggle-btn" type="button" class="text-gray-600 hover:text-green-600 p-2 focus:outline-none" aria-label="{{ __('Tafuta bidhaa...') }}">
                            <i class="fas fa-search text-xl"></i>
                        </button>

                        <form id="search-box" action="{{ route('search') }}" method="GET" 
                              class="hidden absolute right-0 top-12 w-72 bg-white p-2 rounded-xl shadow-xl border border-gray-100 z-50">
                            <div class="relative">
                                <label class="flex items-center gap-2 mt-2 px-1 text-xs text-gray-600 cursor-pointer">
                                    <input type="checkbox" name="free_delivery" value="1" {{ request()->boolean('free_delivery') ? 'checked' : '' }}>
                                    <i class="fas fa-shipping-fast text-green-600"></i> {{ __('Delivery ya bure tu') }}
                                </label>
                                <input 
                                    type="text" 
                                    name="q" 
                                    value="{{ request('q') }}"
                                    placeholder="{{ __('Tafuta bidhaa...') }}" 
                                    class="w-full pl-4 pr-10 py-2 text-sm bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:border-green-600 focus:bg-white transition-all text-gray-800 placeholder-gray-400"
                                    required
                                >
                                <button type="submit" class="absolute right-0 top-0 bottom-0 px-3 flex items-center justify-center text-gray-500 hover:text-green-600">
                                    <i class="fas fa-search text-sm"></i>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Cart Icon -->
                    <a href="{{ route('cart.index') }}" class="relative text-gray-600 hover:text-green-600 p-2" aria-label="{{ __('Cart Yangu') }}">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count"
                              class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 hidden items-center justify-center font-bold">
                            0
                        </span>
                    </a>

                    <!-- Auth Links (Desktop) -->
                    <div class="hidden md:flex items-center gap-4">
                        @auth
                            <div class="flex items-center gap-3">
                                <a href="{{ route('dashboard') }}"
                                   class="text-sm font-medium text-gray-700 hover:text-green-600">
                                    {{ __('Angalia Dashboard') }}
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium">
                                        {{ __('Toka') }}
                                    </button>
                                </form>
                            </div>
                        @else
                            <a href="{{ route('login') }}"
                               class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-green-600">
                                {{ __('Ingia') }}
                            </a>
                            <a href="{{ route('register') }}"
                               class="bg-green-600 text-white px-5 py-2 rounded-xl text-sm font-medium hover:bg-green-700 transition">
                                {{ __('Jiunge') }}
                            </a>
                        @endauth
                    </div>

                    <!-- Hamburger Button (Mobile) -->
                    <button id="mobile-menu-btn" type="button"
                            class="md:hidden text-gray-700 hover:text-green-600 text-2xl focus:outline-none p-1">
                        <i class="fas fa-bars" id="mobile-menu-icon"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Dropdown -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t shadow-inner">
            <div class="px-6 py-4 space-y-3">
                <a href="{{ route('welcome') }}" class="block py-2 hover:text-green-600 transition">
                    <i class="fas fa-home mr-2 w-5"></i>{{ __('Nyumbani') }}
                </a>
                <a href="{{ route('products.index') }}" class="block py-2 hover:text-green-600 transition">
                    <i class="fas fa-box mr-2 w-5"></i>{{ __('Bidhaa') }}
                </a>
                <a href="{{ route('categories.index') }}" class="block py-2 hover:text-green-600 transition">
                    <i class="fas fa-tags mr-2 w-5"></i>{{ __('Kategoria') }}
                </a>
                <a href="{{ route('contact') }}" class="block py-2 hover:text-green-600 transition">
                    <i class="fas fa-envelope mr-2 w-5"></i>{{ __('Wasiliana Nasi') }}
                </a>

                <a href="{{ route('tracking.index') }}" class="block py-2 hover:text-green-600 transition">
                    <i class="fas fa-truck mr-2 w-5"></i>{{ __('Fuatilia Mizigo Yako') }}
                </a>

                <hr class="my-2">

                @auth
                    <a href="{{ route('dashboard') }}" class="block py-2 font-medium hover:text-green-600 transition">
                        <i class="fas fa-user mr-2 w-5"></i>{{ __('Angalia Dashboard') }}
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-1">
                        @csrf
                        <button type="submit" class="w-full text-left py-2 text-red-600 hover:text-red-700">
                            <i class="fas fa-sign-out-alt mr-2 w-5"></i>{{ __('Toka') }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 font-medium hover:text-green-600 transition">
                        <i class="fas fa-sign-in-alt mr-2 w-5"></i>{{ __('Ingia') }}
                    </a>
                    <a href="{{ route('register') }}"
                       class="block text-center bg-green-600 text-white py-2 rounded-xl font-medium hover:bg-green-700 transition mt-2">
                        {{ __('Jiunge') }}
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 pt-12 pb-8 mt-16">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
            
            <!-- Taarifa za Tovuti -->
            <div>
                <h3 class="text-white text-lg font-bold mb-4">
                    {{ getSettingLang($settings['site_name'] ?? null, 'Leafellow') }}
                </h3>
                <p class="text-sm text-gray-400 mb-4">
                    {{ getSettingLang($settings['site_description'] ?? null, __('Nunua na uuze bidhaa za kuku, mayai na vifaranga kwa urahisi.')) }}
                </p>
            </div>

            <!-- Links za Haraka -->
            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('Links') }}</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('welcome') }}" class="hover:text-green-500 transition">{{ __('Nyumbani') }}</a></li>
                    <li><a href="{{ route('products.index') }}" class="hover:text-green-500 transition">{{ __('Bidhaa') }}</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-green-500 transition">{{ __('Kategoria') }}</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-green-500 transition">{{ __('Wasiliana Nasi') }}</a></li>
                </ul>
            </div>

            <!-- Mawasiliano -->
            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('Mawasiliano') }}</h4>
                <ul class="space-y-2 text-sm text-gray-400">
                    @if(!empty($settings['site_phone']))
                        <li><i class="fas fa-phone mr-2 text-green-500"></i>{{ $settings['site_phone'] }}</li>
                    @endif
                    @if(!empty($settings['site_email']))
                        <li><i class="fas fa-envelope mr-2 text-green-500"></i>{{ $settings['site_email'] }}</li>
                    @endif
                    @if(!empty($settings['site_address']))
                        <li><i class="fas fa-map-marker-alt mr-2 text-green-500"></i>{{ $settings['site_address'] }}</li>
                    @endif
                </ul>
            </div>

            <!-- Mitandao ya Kijamii -->
            <div>
                <h4 class="text-white font-semibold mb-4">{{ __('Tufuatilie') }}</h4>
                <div class="flex items-center gap-4 text-2xl">
                    @if(!empty($settings['facebook_url']))
                        <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-blue-600 transition" aria-label="Facebook">
                            <i class="fab fa-facebook"></i>
                        </a>
                    @endif

                    @if(!empty($settings['instagram_url']))
                        <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-pink-500 transition" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif

                    @if(!empty($settings['youtube_url']))
                        <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-red-600 transition" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    @endif

                     @if(!empty($settings['tiktok_url']))
                        <a href="{{ $settings['tiktok_url'] }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-white transition" aria-label="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    @endif


                    @if(!empty($settings['whatsapp_number']))
                        @php
                            $cleanWhatsapp = preg_replace('/[^0-9]/', '', $settings['whatsapp_number']);
                        @endphp
                        <a href="https://wa.me/{{ $cleanWhatsapp }}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-green-500 transition" aria-label="WhatsApp">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    @endif
                </div>
            </div>

        </div>

        <div class="border-t border-gray-800 text-center text-sm text-gray-500 pt-6">
            &copy; {{ date('Y') }} {{ getSettingLang($settings['site_name'] ?? null, 'Leafellow') }}. {{ __('Haki Zote Zimehifadhiwa.') }}
        </div>
    </footer>

    @yield('scripts')

    <script>
        tailwind.config = {
            theme: { extend: {} }
        }

        document.addEventListener('DOMContentLoaded', function () {
            // Mobile Menu Toggle
            const menuBtn = document.getElementById('mobile-menu-btn');
            const menu = document.getElementById('mobile-menu');
            const icon = document.getElementById('mobile-menu-icon');

            if (menuBtn && menu && icon) {
                menuBtn.addEventListener('click', function () {
                    menu.classList.toggle('hidden');
                    icon.classList.toggle('fa-bars');
                    icon.classList.toggle('fa-times');
                });

                menu.querySelectorAll('a, button[type="submit"]').forEach(function (el) {
                    el.addEventListener('click', function () {
                        menu.classList.add('hidden');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    });
                });
            }

            // Search Box Toggle
            const searchBtn = document.getElementById('search-toggle-btn');
            const searchBox = document.getElementById('search-box');

            if (searchBtn && searchBox) {
                searchBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    searchBox.classList.toggle('hidden');
                    if (!searchBox.classList.contains('hidden')) {
                        const searchInput = searchBox.querySelector('input[name="q"]');
                        if (searchInput) searchInput.focus();
                    }
                });

                document.addEventListener('click', function (e) {
                    if (!searchBox.contains(e.target) && !searchBtn.contains(e.target)) {
                        searchBox.classList.add('hidden');
                    }
                });
            }

            updateCartCount();
        });

        // Cart Count Updater
        function updateCartCount() {
            fetch('/cart/count')
                .then(res => res.json())
                .then(data => {
                    const badge = document.getElementById('cart-count');
                    if (badge) {
                        badge.textContent = data.count || 0;
                        badge.style.display = data.count > 0 ? 'flex' : 'none';
                    }
                })
                .catch(() => {});
        }

        // Global Add to Cart Handler via AJAX
        document.addEventListener('submit', function(e) {
            if (!e.target.classList.contains('add-to-cart-form')) return;

            e.preventDefault();
            e.stopPropagation();

            const form = e.target;
            const btn = form.querySelector('button[type=submit]');
            if (!btn || btn.disabled) return;

            btn.disabled = true;
            const originalHTML = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> {{ __("Inatuma ombi...") }}';

            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { 
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('Network response failed');
                return res.json();
            })
            .then(data => {
                if (data && data.success) {
                    const badge = document.getElementById('cart-count');
                    if (badge) {
                        badge.textContent = data.count;
                        badge.style.display = 'flex';
                    }
                    btn.innerHTML = '<i class="fas fa-check"></i> {{ __("Order Imefanikiwa!") }}';
                    btn.classList.add('bg-green-800');
                    
                    setTimeout(() => {
                        btn.disabled = false;
                        btn.innerHTML = originalHTML;
                        btn.classList.remove('bg-green-800');
                    }, 1500);
                }
            })
            .catch(() => {
                alert('{{ __("Imeshindwa kuongeza. Tafadhali refresh ukurasa na ujaribu tena.") }}');
                btn.disabled = false;
                btn.innerHTML = originalHTML;
            });
        }, true);
    </script>
</body>
</html>