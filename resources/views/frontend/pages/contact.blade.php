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
        
        /* Styling untuk Google Maps iframe */
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0;
            transition: filter 0.5s ease;
        }
        
        /* Efek grayscale yang hilang saat hover */
        .map-container iframe {
            filter: grayscale(100%) contrast(90%);
        }
        .map-container:hover iframe {
            filter: grayscale(0%) contrast(100%);
        }
    </style>

    <!-- Main Content -->
    <main class="max-w-container-max-width mx-auto px-margin-desktop py-12">
        <!-- Hero Title -->
        <div class="mb-12 text-center">
            <h1 class="font-display-lg text-display-lg text-on-surface mb-4">
                {{ $page->content['hero_title'] ?? 'Connect With Us' }}
            </h1>
            <p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto">
                {{ $page->content['hero_subtitle'] ?? "Whether you're planning a journey to the highlands or need administrative support, our team is here to assist you with Torajan hospitality." }}
            </p>
        </div>

        <!-- New Balanced Split Layout (Info & Map) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter items-stretch">
            <!-- Left Side: Office Info -->
            <div class="lg:col-span-5 flex flex-col justify-between">
                <!-- Contact Details Card -->
                <div class="bg-surface-container-lowest p-8 rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] h-full flex flex-col justify-center">
                    <h2 class="font-headline-md text-headline-md text-primary mb-8 border-l-4 border-primary pl-4">Get in Touch</h2>
                    <div class="space-y-8">
                        <div class="flex gap-4">
                            <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">location_on</span>
                            <div>
                                <p class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-1">Main Office</p>
                                <p class="font-body-md text-body-md text-on-surface">
                                    {!! nl2br(e($page->content['address'] ?? "Jl. Sam Ratulangi No. 12\nRantepao, North Toraja\nSouth Sulawesi, Indonesia")) !!}
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">call</span>
                            <div>
                                <p class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-1">Phone</p>
                                <p class="font-body-md text-body-md text-on-surface">
                                    {!! nl2br(e($page->content['phone'] ?? "+62 423 21000\nMon - Fri, 08:00 - 17:00")) !!}
                                </p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <span class="material-symbols-outlined text-secondary" style="font-variation-settings: 'FILL' 1;">mail</span>
                            <div>
                                <p class="font-label-md text-label-md text-secondary uppercase tracking-wider mb-1">Email</p>
                                <p class="font-body-md text-body-md text-on-surface">
                                    {!! nl2br(e($page->content['email'] ?? "hello@exploretoraja.com\nsupport@exploretoraja.com")) !!}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Map Container -->
            <div class="lg:col-span-7 flex flex-col">
                <div class="bg-surface-container-lowest p-4 rounded-xl shadow-[0px_4px_20px_rgba(0,0,0,0.05)] h-full flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-4 px-2">
                        <h2 class="font-headline-md text-headline-md text-on-surface">
                            {{ $page->content['map_title'] ?? 'Our Location' }}
                        </h2>
                        <p class="font-label-md text-label-md text-secondary">
                            {{ $page->content['map_label'] ?? 'Rantepao, North Toraja' }}
                        </p>
                    </div>
                    
                    <!-- INTERACTIVE GOOGLE MAPS -->
                    <div class="relative w-full h-[400px] md:h-[500px] bg-surface-container-high rounded-lg overflow-hidden shadow-inner flex-grow">
                        @if(!empty($page->content['map_embed_code']))
                            {{-- Google Maps Interactive dari Admin --}}
                            <div class="map-container absolute inset-0">
                                {!! $page->content['map_embed_code'] !!}
                            </div>
                        @else
                            {{-- Fallback: Default Google Maps Rantepao --}}
                            <div class="map-container absolute inset-0">
                                <iframe 
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3972.8!2d119.12!3d-2.97!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d93!2sRantepao!5e0!3m2!1sen!2sid!4v1"
                                    width="100%" 
                                    height="100%" 
                                    style="border:0;" 
                                    allowfullscreen="" 
                                    loading="lazy" 
                                    referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                        @endif
                        
                        <!-- Floating Info Card on Map -->
                        <div class="absolute bottom-6 left-6 bg-surface-container-lowest p-4 rounded-lg shadow-lg border border-outline-variant max-w-xs hidden sm:block z-10">
                            <div class="flex items-start gap-3">
                                <div class="bg-primary-container p-1.5 rounded">
                                    <span class="material-symbols-outlined text-on-primary-container text-sm">near_me</span>
                                </div>
                                <div>
                                    <h4 class="font-label-md text-label-md text-primary text-sm">
                                        {{ $page->content['map_card_title'] ?? 'Headquarters' }}
                                    </h4>
                                    <p class="font-body-md text-body-md text-xs mt-0.5">
                                        {{ $page->content['map_card_desc'] ?? 'In the heart of Rantepao near the historic market center.' }}
                                    </p>
                                    @if(!empty($page->content['map_card_link']))
                                    <a class="inline-block mt-2 text-primary font-label-sm text-xs hover:underline" 
                                       href="{{ $page->content['map_card_link'] }}" 
                                       target="_blank" 
                                       rel="noopener noreferrer">
                                        {{ $page->content['map_card_link_text'] ?? 'Open in Google Maps' }}
                                    </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
@endsection