<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'ExploreToraja')</title>
    
    <!-- Tailwind & Fonts -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    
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
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .bento-gallery {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: repeat(2, 250px);
            gap: 12px;
        }
        .bento-item-large { grid-column: span 2; grid-row: span 2; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        
        body button, body [type='button'], body input[type='reset'], body input[type='submit'], body [role="button"], ::-webkit-search-cancel-button, ::-webkit-search-decoration, ::-webkit-scrollbar-button, ::-webkit-file-upload-button, [role^=button], .cc_pointer, [type="search"]::-webkit-search-cancel-button, a, select, [type="search"]::-webkit-search-decoration, .paper-button, .ytp-progress-bar-container, input[type=submit], :link, :visited, a > *, img,  ::-webkit-scrollbar-button, .ogdlpmhglpejoiomcodnpjnfgcpmgale_pointer, ::-webkit-file-upload-button, .ytp-volume-panel, #myogdlpmhglpejoiomcodnpjnfgcpmgale .icon, body .custom-cursor-on-hover {cursor: url("data:image/png;base64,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") 8 0, pointer !important;} 
        html,body,body select,body .custom-cursor-default-hover {cursor: url("data:image/png;base64,iVBORw0KGgoAAAAAAxlY2tsN0HWe5Eh0gkjBqg1eCYh0gSLxT6RUu_y4nEkH7lTr8zMnEXfXvTNo8JoCwmNuMXU7tTNo8UljCvliAkWB") 14 0, auto !important;}
    </style>
</head>
<body class="bg-background text-on-background font-body-md selection:bg-primary-fixed selection:text-on-primary-fixed">

    <!-- Top Navigation Bar -->
    <nav class="flex justify-between items-center w-full px-margin-desktop py-4 max-w-container-max-width mx-auto shadow-sm bg-surface sticky top-0 z-50">
        <div class="font-display-lg text-headline-md text-primary">ExploreToraja</div>
        <div class="hidden md:flex items-center gap-8">
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/">Home</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/destinations">Destinations</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/articles">Articles</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/tour-guides">Tour Guide</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/about">About</a>
            <a class="font-label-md text-label-md text-on-surface-variant hover:text-primary transition-colors" href="/contact">Contact</a>
        </div>
        <a href="/admin/categories" class="bg-primary text-on-primary px-6 py-2 rounded-lg font-label-md text-label-md hover:shadow-md transition-all active:scale-95 duration-150">Admin Panel</a>
    </nav>

    <!-- Main Content Area -->
    <main class="max-w-container-max-width mx-auto px-margin-desktop py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-surface-container-highest border-t border-outline-variant py-12 mt-20">
        <div class="max-w-container-max-width mx-auto px-margin-desktop grid grid-cols-1 md:grid-cols-4 gap-gutter">
            <div class="space-y-4">
                <div class="font-display-lg text-headline-md text-primary">ExploreToraja</div>
                <p class="font-body-md text-body-md text-on-surface-variant">The leading digital gateway to the Highlands of South Sulawesi. Managed by the Tourism Board.</p>
            </div>
            <div>
                <h4 class="font-label-md text-label-md font-bold mb-4 uppercase">Information</h4>
                <ul class="space-y-2">
                    <li><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary" href="#">Privacy Policy</a></li>
                    <li><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary" href="#">Terms of Service</a></li>
                    <li><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary" href="/faq">FAQ</a></li>
                </ul>
            </div>
            <div>
                <h4 class="font-label-md text-label-md font-bold mb-4 uppercase">Community</h4>
                <ul class="space-y-2">
                    <li><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary" href="#">Support</a></li>
                    <li><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary" href="/contact">Contact Us</a></li>
                    <li><a class="font-label-sm text-label-sm text-on-surface-variant hover:text-primary" href="#">Press Kit</a></li>
                </ul>
            </div>
            <div class="space-y-4">
                <h4 class="font-label-md text-label-md font-bold mb-4 uppercase">Subscribe</h4>
                <div class="flex gap-2">
                    <input class="bg-surface border border-outline-variant rounded-lg px-4 py-2 text-sm focus:ring-primary focus:border-primary w-full" placeholder="Email address" type="email">
                    <button class="bg-primary text-on-primary px-4 py-2 rounded-lg font-label-sm text-label-sm">Join</button>
                </div>
            </div>
        </div>
        <div class="max-w-container-max-width mx-auto px-margin-desktop mt-12 pt-8 border-t border-outline-variant text-center">
            <p class="font-label-sm text-label-sm text-on-surface-variant">{{ date('Y') }} ExploreToraja CMS. All rights reserved.</p>
        </div>
    </footer>

    <!-- Global Layout Scripts -->
    <script>
        window.addEventListener('scroll', () => {
            const nav = document.querySelector('nav');
            if (window.scrollY > 0) {
                nav.classList.add('shadow-md');
            } else {
                nav.classList.remove('shadow-md');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>