<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta content="width=device-width, initial-scale=1.0" name="viewport">
<title>ExploreToraja - Discover the Sacred Highlands</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;family=Playfair+Display:wght@600;700&amp;display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet">

<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            "colors": {
                    "background": "#f9f9f9",
                    "tertiary-fixed": "#ffdf9e",
                    "on-primary-container": "#cbffc2",
                    "on-error-container": "#93000a",
                    "on-secondary": "#ffffff",
                    "on-tertiary-fixed": "#261a00",
                    "on-secondary-fixed-variant": "#603f33",
                    "surface": "#f9f9f9",
                    "primary-container": "#2e7d32",
                    "surface-container-high": "#e8e8e8",
                    "surface-container": "#eeeeee",
                    "error": "#ba1a1a",
                    "secondary-container": "#fdcdbc",
                    "surface-container-highest": "#e2e2e2",
                    "on-secondary-fixed": "#2e150b",
                    "tertiary-fixed-dim": "#fabd00",
                    "on-tertiary-container": "#ffefd6",
                    "inverse-primary": "#88d982",
                    "surface-dim": "#dadada",
                    "surface-container-low": "#f3f3f3",
                    "on-primary": "#ffffff",
                    "primary-fixed": "#a3f69c",
                    "primary": "#0d631b",
                    "tertiary": "#6d5100",
                    "surface-tint": "#1b6d24",
                    "on-surface": "#1a1c1c",
                    "outline-variant": "#bfcaba",
                    "primary-fixed-dim": "#88d982",
                    "inverse-surface": "#2f3131",
                    "on-error": "#ffffff",
                    "on-background": "#1a1c1c",
                    "error-container": "#ffdad6",
                    "on-primary-fixed": "#002204",
                    "on-secondary-container": "#795548",
                    "surface-variant": "#e2e2e2",
                    "secondary": "#7a5649",
                    "secondary-fixed": "#ffdbcf",
                    "surface-bright": "#f9f9f9",
                    "on-surface-variant": "#40493d",
                    "on-primary-fixed-variant": "#005312",
                    "outline": "#707a6c", 
                    "surface-container-lowest": "#ffffff",
                    "on-tertiary": "#ffffff",
                    "tertiary-container": "#8c6800",
                    "secondary-fixed-dim": "#ebbcac",
                    "on-tertiary-fixed-variant": "#5b4300",
                    "inverse-on-surface": "#f1f1f1"
            },
            "borderRadius": {
                    "DEFAULT": "0.25rem",
                    "lg": "0.5rem",
                    "xl": "0.75rem",
                    "full": "9999px"
            },
            "spacing": {
                    "gutter": "24px",
                    "margin-desktop": "32px",
                    "container-max-width": "1440px",
                    "margin-mobile": "16px",
                    "base": "8px",
                    "sidebar-width": "280px"
            },
            "fontFamily": {
                    "body-md": ["Inter"],
                    "headline-lg-mobile": ["Playfair Display"],
                    "headline-lg": ["Playfair Display"],
                    "display-lg": ["Playfair Display"],
                    "label-sm": ["Inter"],
                    "headline-md": ["Playfair Display"],
                    "body-lg": ["Inter"],
                    "label-md": ["Inter"]
            },
            "fontSize": {
                    "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                    "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "700"}],
                    "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "700"}],
                    "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                    "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                    "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
                    "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                    "label-md": ["14px", {"lineHeight": "20px", "letterSpacing": "0.01em", "fontWeight": "500"}]
            }
          },
        },
      }
</script>

<style>
    .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    }
    .hero-gradient {
        background: linear-gradient(to bottom, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.1) 50%, rgba(0,0,0,0.6) 100%);
    }
    
    /* Language Switcher Styling */
    .lang-flag {
        font-size: 16px;
        line-height: 1;
    }
    
    /* Hide Google Translate elements that are annoying */
    .goog-te-banner-frame.skiptranslate,
    .skiptranslate {
        display: none !important;
    }
    body {
        top: 0px !important;
        position: relative !important;
    }
    
    /* Sembunyikan widget asli Google Translate (karena kita pakai custom button di navbar) */
    #google_translate_element {
        display: none !important;
    }
    
    /* Sembunyikan semua atribut yang Google Translate tambahkan ke link */
    .goog-text-highlight {
        background: none !important;
        box-shadow: none !important;
    }
    
    /* Style untuk dropdown language yang aktif */
    .lang-active {
        background-color: #2e7d32 !important;
        color: white !important;
    }
</style>
</head>

<body class="bg-background pt-20">
    <header class="fixed top-0 left-0 w-full z-50 bg-surface shadow-sm">
        <nav class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-container-max-width mx-auto">
            <div class="font-display-lg text-headline-md text-primary">ExploreToraja</div>
            <div class="hidden md:flex items-center gap-8 ml-auto">
                
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('home') ? 'text-green-500' : '' }}" href="{{ route('home') }}">Home</a>
                
                <div class="relative group">
                    <a class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors py-1 {{ request()->routeIs('destinations.*') ? 'text-green-500' : '' }}" href="{{ route('destinations.index') }}">
                        Destinations
                        <span class="material-symbols-outlined text-[18px]">keyboard_arrow_down</span>
                    </a>
                    <div class="absolute top-full left-0 mt-2 w-48 bg-surface shadow-xl rounded-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-outline-variant">
                        <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" href="{{ route('destinations.category', 'alam') }}">Alam</a>
                        <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" href="{{ route('destinations.category', 'budaya') }}">Budaya</a>
                        <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" href="{{ route('destinations.category', 'spiritual') }}">Spiritual</a>
                        <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" href="{{ route('destinations.category', 'rekreasi') }}">Rekreasi</a>
                    </div>
                </div>

                <!-- ARTICLES DROPDOWN MENU -->
                <div class="relative group">
                    <a class="flex items-center gap-1 font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors py-1 {{ request()->routeIs('articles.*') ? 'text-green-500' : '' }}" href="{{ route('articles.index') }}">
                        Articles
                        <span class="material-symbols-outlined text-[18px]">keyboard_arrow_down</span>
                    </a>
                    <div class="absolute top-full left-0 mt-2 w-56 bg-surface shadow-xl rounded-lg overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-outline-variant">
                        @php
                            $articleCategories = \App\Models\Category::where('type', 'blog')->orWhere('type', 'Blog / Article')->get();
                        @endphp
                        
                        @forelse($articleCategories as $cat)
                            <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" 
                               href="{{ route('articles.category', $cat->slug) }}">
                                {{ $cat->name }}
                            </a>
                        @empty
                            <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" 
                               href="{{ route('articles.category', 'kuliner-lokal') }}">Kuliner Lokal</a>
                            <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" 
                               href="{{ route('articles.category', 'budaya-toraja') }}">Budaya Toraja</a>
                            <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" 
                               href="{{ route('articles.category', 'alam-toraja') }}">Alam Toraja</a>
                            <a class="block px-6 py-3 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors" 
                               href="{{ route('articles.category', 'ritual-adat-toraja') }}">Ritual Adat Toraja</a>
                        @endforelse
                    </div>
                </div>
                
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('tourGuides.*') ? 'text-green-500' : '' }}" href="{{ route('tourGuides.index') }}">Tour Guide</a>
                
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('about') ? 'text-green-500' : '' }}" href="{{ route('about') }}">About</a>
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('faq') ? 'text-green-500' : '' }}" href="{{ route('faq') }}">FAQ</a>
                
                <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors {{ request()->routeIs('contact') ? 'text-green-500' : '' }}" href="{{ route('contact') }}">Contact</a>
            </div>
            
            <div class="flex items-center gap-3">
                
               
                @php
                    // Ambil bahasa aktif dari cookie Google Translate
                    $currentLang = 'id';
                    if (isset($_COOKIE['googtrans'])) {
                        $parts = explode('/', $_COOKIE['googtrans']);
                        if (count($parts) >= 3) {
                            $currentLang = end($parts);
                        }
                    }
                    
                    $languages = [
                        'id' => ['flag' => '🇮🇩', 'name' => 'Indonesia'],
                        'en' => ['flag' => '🇬🇧', 'name' => 'English'],
                        'zh-CN' => ['flag' => '🇨🇳', 'name' => '中文'],
                        'ja' => ['flag' => '🇯🇵', 'name' => '日本語'],
                        'ko' => ['flag' => '🇰🇷', 'name' => '한국어'],
                    ];
                    
                    $activeLang = $languages[$currentLang] ?? $languages['id'];
                @endphp
                
                <div class="relative group">
                    <button class="flex items-center gap-1.5 px-3 py-2 text-label-md text-on-surface-variant hover:text-primary hover:bg-surface-container-low rounded-lg transition-all">
                        <span class="lang-flag">{{ $activeLang['flag'] }}</span>
                        <span class="hidden sm:inline font-medium">{{ $activeLang['name'] }}</span>
                        <span class="material-symbols-outlined text-[16px]">keyboard_arrow_down</span>
                    </button>
                    
                    <div class="absolute top-full right-0 mt-2 w-44 bg-surface shadow-xl rounded-xl overflow-hidden opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50 border border-outline-variant py-1">
                        @foreach($languages as $code => $lang)
                            <button 
                                onclick="switchLanguage('{{ $code }}')"
                                class="lang-option w-full flex items-center gap-3 px-4 py-2.5 text-label-md text-on-surface-variant hover:bg-primary-container hover:text-primary transition-colors text-left
                                {{ $currentLang == $code ? 'lang-active font-semibold' : '' }}">
                                <span class="lang-flag">{{ $lang['flag'] }}</span>
                                <span class="flex-1">{{ $lang['name'] }}</span>
                                @if($currentLang == $code)
                                    <span class="material-symbols-outlined text-[16px]">check</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                </div>
                
                <button class="md:hidden p-2 text-on-surface-variant">
                    <span class="material-symbols-outlined">menu</span>
                </button>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
    
    <div id="footer">
        <footer class="bg-surface-container-highest dark:bg-surface-dim border-t border-outline-variant py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-gutter px-margin-desktop max-w-container-max-width mx-auto">
                <div class="space-y-6">
                    <div class="font-display-lg text-headline-md text-primary">ExploreToraja</div>
                    <p class="text-on-surface-variant font-body-md">Connecting travelers with the authentic soul of Tana Toraja through sustainable tourism and local storytelling.</p>
                    <div class="flex gap-4">
                        <a class="w-10 h-10 rounded-full bg-surface flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all shadow-sm" href="#">
                            <span class="material-symbols-outlined text-[20px]">public</span>
                        </a>
                        <a class="w-10 h-10 rounded-full bg-surface flex items-center justify-center text-primary hover:bg-primary hover:text-white transition-all shadow-sm" href="#">
                            <span class="material-symbols-outlined text-[20px]">photo_camera</span>
                        </a>
                    </div>
                </div>
                <div class="md:pl-12">
                    <h4 class="font-label-md text-label-md text-on-surface mb-6 uppercase tracking-wider">Quick Links</h4>
                    <ul class="space-y-4 font-body-md text-on-surface-variant">
                        <li><a class="hover:text-primary transition-colors" href="{{ route('destinations.index') }}">Destinations</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('tourGuides.index') }}">Tour Guides</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Cultural Calendar</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Travel Tips</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-label-md text-label-md text-on-surface mb-6 uppercase tracking-wider">Support</h4>
                    <ul class="space-y-4 font-body-md text-on-surface-variant">
                        <li><a class="hover:text-primary transition-colors" href="#">Privacy Policy</a></li>
                        <li><a class="hover:text-primary transition-colors" href="#">Terms of Service</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('faq') }}">FAQ</a></li>
                        <li><a class="hover:text-primary transition-colors" href="{{ route('contact') }}">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-label-md text-label-md text-on-surface mb-6 uppercase tracking-wider">Newsletter</h4>
                    <p class="text-on-surface-variant font-body-md mb-4">Subscribe for travel inspiration and local updates.</p>
                    <div class="flex gap-2">
                        <input class="bg-surface border border-outline-variant rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-primary outline-none text-body-md" placeholder="Your email" type="email">
                        <button class="bg-primary text-on-primary p-2 rounded-lg">
                            <span class="material-symbols-outlined">send</span>
                        </button>
                    </div>
                </div>
            </div>
            <div class="max-w-container-max-width mx-auto px-margin-desktop mt-12 pt-8 border-t border-outline-variant text-center">
                <p class="font-label-sm text-label-sm text-on-surface-variant">© 2026 ExploreToraja. All rights reserved.</p>
            </div>
        </footer>
    </div>


    <div id="google_translate_element"></div>
    
    <script type="text/javascript">
    function googleTranslateElementInit() {
        new google.translate.TranslateElement({
            pageLanguage: 'id',
            includedLanguages: 'id,en,zh-CN,ja,ko',
            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
            autoDisplay: false
        }, 'google_translate_element');
    }
    </script>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <script>

        function switchLanguage(lang) {
            // Set cookie untuk Google Translate
            document.cookie = `googtrans=/id/${lang};path=/`;
            document.cookie = `googtrans=/id/${lang};path=/;domain=${window.location.hostname}`;
            
            // Reload halaman untuk apply translate
            window.location.reload();
        }
        

        window.addEventListener('scroll', () => {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('shadow-md', 'py-2');
                header.classList.remove('py-4');
            } else {
                header.classList.remove('shadow-md', 'py-2');
                header.classList.add('py-4');
            }
        });

        // Simple Fade-in Observer
        const observerOptions = {
            threshold: 0.1
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('opacity-100', 'translate-y-0');
                    entry.target.classList.remove('opacity-0', 'translate-y-8');
                }
            });
        }, observerOptions);

        document.querySelectorAll('section > div').forEach(el => {
            el.classList.add('transition-all', 'duration-700', 'opacity-0', 'translate-y-8');
            observer.observe(el);
        });
        

        window.addEventListener('load', function() {
            setTimeout(() => {
                document.querySelectorAll('a, span, div, p').forEach(el => {
                    if (el.getAttribute('title')) {
                        el.removeAttribute('title');
                    }
                });
            }, 1000);
        });
    </script>
</body>
</html>