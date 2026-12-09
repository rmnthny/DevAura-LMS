<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UBNHS Library')</title>

    <link rel="icon" type="image/png" href="{{ asset('images/devaura-logo.png') }}">

    <script>
        try {
            document.documentElement.dataset.theme =
                localStorage.getItem('theme') === 'dark' ? 'dark' : 'light';
        } catch {}
    </script>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    @stack('public-page-styles')
    <link rel="stylesheet" href="{{ asset('css/public-site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/public-home.css') }}?v=2">
    <script src="{{ asset('js/public-home.js') }}?v=2" defer></script>
    @if (($activePage ?? 'home') === 'about')
    <link rel="stylesheet" href="{{ asset('css/public-about.css') }}">
    @endif

    @if (($activePage ?? 'home') === 'home')
        @viteReactRefresh
        @vite('resources/js/public-react/main.jsx')
    @endif

</head>
<body class="public-site">
    @php
        $isPreview = $preview ?? false;
        $currentPage = $activePage ?? 'home';

        $publicLinks = [
    'home' => [
        'label' => 'Home',
        'url' => \Illuminate\Support\Facades\Route::has('public.home')
            ? route('public.home', [], false)
            : '/ui-preview-home.html',
    ],
    'about' => [
        'label' => 'About',
        'url' => \Illuminate\Support\Facades\Route::has('public.about')
            ? route('public.about', [], false)
            : '/ui-preview-about.html',
    ],
    'login' => [
        'label' => 'Login',
        'url' => route('login', [], false),
    ],
];

$currentPublicPage = request()->routeIs('login')
    ? 'login'
    : (request()->routeIs('public.about') || trim($__env->yieldContent('public-page')) === 'about'
        ? 'about'
        : 'home');
    @endphp

    <header class="public-header">
        <div class="public-container public-header-inner">
            <span class="public-brand">
                <img src="{{ asset('images/school-logo.png') }}"
                     alt="" width="36" height="36">
                UPPER BICUTAN NATIONAL HIGHSCHOOL
            </span>

                <nav class="public-nav" aria-label="Main navigation">
                    @foreach ($publicLinks as $key => $link)
                        <a href="{{ $link['url'] }}"
                        @if ($currentPublicPage === $key) aria-current="page" @endif>
                            {{ $link['label'] }}
                        </a>
                    @endforeach
                </nav>
            </nav>

            <button class="public-theme" id="publicTheme" type="button"
                    aria-label="Dark mode" aria-pressed="false">
                <span aria-hidden="true">☾</span>
            </button>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="public-footer">
        <div class="public-container public-footer-grid">
            <div>
                <div class="public-brand">
                    <img src="{{ asset('images/school-logo.png') }}"
                         alt="" width="36" height="36">
                    UBNHS Library
                </div>

                <p>
                    The library of Upper Bicutan National High School supports
                    reading, research, and learning for the school community.
                </p>
            </div>

            <div>
                <h2>Explore</h2>
<ul>
    @foreach ($publicLinks as $key => $link)
        <li>
            <a href="{{ $link['url'] }}"
               @if ($currentPublicPage === $key) aria-current="page" @endif>
                {{ $link['label'] }}
            </a>
        </li>
    @endforeach
</ul>
            </div>

            <div>
                <h2>Connect</h2>
                <ul>
                    <li>
                        <a href="https://www.facebook.com/Ubnhspageofficial/">
                            UBNHS on Facebook
                        </a>
                    </li>
                    <li>
                        <a href="mailto:320605@deped.gov.ph">Email the school</a>
                    </li>
                </ul>
            </div>

            <div>
                <h2>Visit</h2>
                <p>Upper Bicutan, Taguig City</p>
                <ul>
                    <li>
                        <a href="https://www.bing.com/maps?ty=18&amp;q=Upper%20Bicutan%20National%20High%20School&amp;ss=ypid.YN5C4ED8691404CF03&amp;ppois=14.490495681762695_121.05406188964844_Upper%20Bicutan%20National%20High%20School_YN5C4ED8691404CF03~&amp;cp=14.490496~121.054062&amp;v=2">
                            View school location <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                    <li>
                        <a href="https://sites.google.com/deped.gov.ph/ubnhs-official/home">
                            Official school website <span aria-hidden="true">↗</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </footer>

    <script>
        const root = document.documentElement;
        const button = document.getElementById('publicTheme');
        const icon = button.querySelector('span');

        function applyTheme(theme) {
            root.dataset.theme = theme;
            button.setAttribute('aria-pressed', String(theme === 'dark'));
            icon.textContent = theme === 'dark' ? '☀' : '☾';
        }

        applyTheme(root.dataset.theme);

        button.addEventListener('click', () => {
            const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
            applyTheme(next);

            try {
                localStorage.setItem('theme', next);
            } catch {}
        });
    </script>
    @stack('scripts')
</body>
</html>