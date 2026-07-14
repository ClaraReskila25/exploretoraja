@extends('layouts.app')

@section('content')
<div id="isi" class="bg-background text-on-surface font-body-md min-h-screen">
    <!-- Tailwind & Google Fonts Resources -->
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "surface-container-high": "#e8e8e8",
                        "inverse-primary": "#88d982",
                        "tertiary-fixed-dim": "#fabd00",
                        "secondary-fixed": "#ffdbcf",
                        "tertiary-container": "#8c6800",
                        "surface": "#f9f9f9",
                        "on-tertiary-container": "#ffefd6",
                        "surface-dim": "#dadada",
                        "outline-variant": "#bfcaba",
                        "error": "#ba1a1a",
                        "secondary-container": "#fdcdbc",
                        "on-primary": "#ffffff",
                        "inverse-on-surface": "#f1f1f1",
                        "primary-container": "#2e7d32",
                        "on-primary-fixed-variant": "#005312",
                        "secondary": "#7a5649",
                        "on-surface-variant": "#40493d",
                        "on-error-container": "#93000a",
                        "on-primary-fixed": "#002204",
                        "surface-tint": "#1b6d24",
                        "on-secondary-fixed": "#2e150b",
                        "error-container": "#ffdad6",
                        "on-secondary-container": "#795548",
                        "surface-container-low": "#f3f3f3",
                        "on-tertiary-fixed-variant": "#5b4300",
                        "on-surface": "#1a1c1c",
                        "background": "#f9f9f9",
                        "surface-container-lowest": "#ffffff",
                        "on-secondary": "#ffffff",
                        "on-primary-container": "#cbffc2",
                        "surface-bright": "#f9f9f9",
                        "primary-fixed": "#a3f69c",
                        "tertiary": "#6d5100",
                        "outline": "#707a6c",
                        "inverse-surface": "#2f3131",
                        "on-secondary-fixed-variant": "#603f33",
                        "surface-variant": "#e2e2e2",
                        "surface-container-highest": "#e2e2e2",
                        "on-error": "#ffffff",
                        "on-tertiary": "#ffffff",
                        "secondary-fixed-dim": "#ebbcac",
                        "primary-fixed-dim": "#88d982",
                        "surface-container": "#eeeeee",
                        "tertiary-fixed": "#ffdf9e",
                        "on-tertiary-fixed": "#261a00",
                        "primary": "#0d631b",
                        "on-background": "#1a1c1c"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "sidebar-width": "280px",
                        "margin-mobile": "16px",
                        "base": "8px",
                        "gutter": "24px",
                        "container-max-width": "1440px",
                        "margin-desktop": "32px"
                    },
                    "fontFamily": {
                        "label-sm": ["Inter"],
                        "headline-lg": ["Playfair Display"],
                        "display-lg": ["Playfair Display"],
                        "headline-lg-mobile": ["Playfair Display"],
                        "body-md": ["Inter"],
                        "body-lg": ["Inter"],
                        "headline-md": ["Playfair Display"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "label-sm": ["12px", {"lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600"}],
                        "headline-lg": ["32px", {"lineHeight": "40px", "fontWeight": "700"}],
                        "display-lg": ["48px", {"lineHeight": "56px", "letterSpacing": "-0.02em", "fontWeight": "700"}],
                        "headline-lg-mobile": ["28px", {"lineHeight": "36px", "fontWeight": "700"}],
                        "body-md": ["16px", {"lineHeight": "24px", "fontWeight": "400"}],
                        "body-lg": ["18px", {"lineHeight": "28px", "fontWeight": "400"}],
                        "headline-md": ["24px", {"lineHeight": "32px", "fontWeight": "600"}],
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
    </style>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-margin-mobile md:px-margin-desktop py-16">
        <!-- Hero Title (DINAMIS) -->
        <div class="mb-16 text-center">
            <h1 class="font-display-lg text-display-lg text-on-surface mb-4">
                {{ $page->content['hero_title'] ?? 'Frequently Asked Questions' }}
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
                {{ $page->content['hero_subtitle'] ?? 'Clear answers to common inquiries about our highland journeys, bookings, and cultural heritage experiences.' }}
            </p>
        </div>

        <!-- FAQ Accordion Layout (DINAMIS) -->
        <div class="space-y-4">
            @for ($i = 1; $i <= 4; $i++)
                @if(!empty($page->content['faq_'.$i.'_q']))
                <!-- FAQ Item {{ $i }} -->
                <div class="bg-surface-container-lowest p-6 rounded-xl border border-outline-variant shadow-[0px_4px_20px_rgba(0,0,0,0.02)]">
                    <h3 class="font-headline-md text-body-lg text-primary font-semibold mb-2 flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-xl">help</span>
                        {{ $page->content['faq_'.$i.'_q'] }}
                    </h3>
                    <p class="font-body-md text-on-surface-variant pl-7">
                        {{ $page->content['faq_'.$i.'_a'] ?? 'Jawaban belum tersedia.' }}
                    </p>
                </div>
                @endif
            @endfor
        </div>

        <!-- Call to Action Banner (DINAMIS) -->
        <div class="mt-16 bg-primary-container text-on-primary-container p-8 rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] text-center">
            <h3 class="font-headline-md text-headline-md mb-2">
                {{ $page->content['cta_title'] ?? 'Still have questions?' }}
            </h3>
            <p class="font-body-md mb-6 opacity-90 max-w-xl mx-auto">
                {{ $page->content['cta_desc'] ?? 'If you didn\'t find the answer you were looking for, please don\'t hesitate to contact our customer support team directly.' }}
            </p>
            <a href="{{ route('contact') }}" class="inline-block bg-surface-container-lowest text-primary px-8 py-3 rounded-lg font-label-md hover:bg-surface transition-colors">
                {{ $page->content['cta_btn_text'] ?? 'Contact Support' }}
            </a>
        </div>
    </main>
</div>
@endsection