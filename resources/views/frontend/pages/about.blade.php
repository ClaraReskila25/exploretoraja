@extends('layouts.app')

@section('content')
<div id="isi">
    
    @php
        // Siapkan URL Hero Banner dengan fallback
        $heroBanner = isset($page->content['hero_banner']) 
            ? asset('storage/' . $page->content['hero_banner']) 
            : 'https://lh3.googleusercontent.com/aida-public/AB6AXuCT-d4rzrxxrhBvQh8RDv3d6xKTPCTrzGSfrBzlt8mtJq_GLpPJ41D0PjSonL8EKhkCFs5HAjqy5XtgsXADV_Zkz8IpIMof-I-vpWP0aB7JpGQmwimM6NgaV7hGA6Gxr9ep4AFmppcrzaGlOzX4DFScBndhpOjtKLDwiTolgDMWruZFT9O-IvqOgBwjY6elO7goSI_jfdNfboMX9wErOH_zOoWKZugVypuyiZG0mDQRyrfqEtZMOyIYR9NXnnuPNyFf9UDKUc7-e6qk';
        
        // Siapkan URL foto tim dengan fallback
        $teamImages = [];
        for ($i = 1; $i <= 4; $i++) {
            $teamImages[$i] = isset($page->content['team_'.$i.'_image']) 
                ? asset('storage/' . $page->content['team_'.$i.'_image']) 
                : 'https://via.placeholder.com/400x500?text=Team+'.$i;
        }
    @endphp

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
        .hero-gradient {
            background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6));
        }
        .bento-grid {
            display: grid;
            grid-template-columns: repeat(12, 1fr);
            gap: 24px;
        }
    </style>

<main>
<!-- Hero Section -->
<section class="relative h-[716px] w-full overflow-hidden flex items-center justify-center">
<div class="absolute inset-0 z-0">
<img class="w-full h-full object-cover" alt="Tana Toraja Highlands" src="{{ $heroBanner }}"/>
<div class="hero-gradient absolute inset-0"></div>
</div>
<div class="relative z-10 text-center max-w-4xl px-margin-desktop">
<span class="text-on-primary-container bg-primary-container/20 backdrop-blur-md px-4 py-1 rounded-full font-label-sm text-label-sm mb-6 inline-block">
    {{ $page->content['hero_label'] ?? 'ESTABLISHED 1998' }}
</span>
<h1 class="font-display-lg text-display-lg text-white mb-6">
    {{ $page->content['hero_title'] ?? 'Preserving the Heritage of the Celestial Kings' }}
</h1>
<p class="font-body-lg text-body-lg text-surface-container-low max-w-2xl mx-auto">
    {{ $page->content['hero_subtitle'] ?? 'Connecting the world to the sacred traditions and breathtaking landscapes of Tana Toraja through sustainable tourism and authentic storytelling.' }}
</p>
</div>
</section>

<!-- Mission & Vision (Bento-style layout) -->
<section class="max-w-container-max-width mx-auto px-margin-desktop py-24">
<div class="bento-grid">
<!-- Mission Card -->
<div class="col-span-12 md:col-span-7 bg-surface-container-lowest p-10 rounded-xl shadow-sm border border-outline-variant hover:shadow-lg transition-shadow duration-300">
<div class="flex flex-col h-full justify-between">
<div>
<div class="w-12 h-12 bg-primary-container flex items-center justify-center rounded-lg mb-8">
<span class="material-symbols-outlined text-white">volunteer_activism</span>
</div>
<h2 class="font-headline-md text-headline-md mb-4">
    {{ $page->content['mission_title'] ?? 'Our Mission' }}
</h2>
<p class="font-body-md text-body-md text-on-surface-variant leading-relaxed mb-6">
    {{ $page->content['mission_desc'] ?? 'To empower local Torajan communities by providing a digital gateway that showcases their rich cultural tapestry. We aim to foster deep respect for ancestral traditions while facilitating meaningful exchanges between visitors and the guardians of this land.' }}
</p>
</div>
<ul class="space-y-3">
    @php
        $missionItems = !empty($page->content['mission_items']) 
            ? explode("\n", $page->content['mission_items']) 
            : ['Sustainable Community Growth', 'Cultural Integrity Preservation'];
    @endphp
    @foreach($missionItems as $item)
        @if(trim($item))
        <li class="flex items-center gap-3 text-on-surface-variant font-label-md text-label-md">
            <span class="material-symbols-outlined text-primary text-[18px]">check_circle</span>
            {{ trim($item) }}
        </li>
        @endif
    @endforeach
</ul>
</div>
</div>

<!-- Vision Card -->
<div class="col-span-12 md:col-span-5 bg-secondary-container p-10 rounded-xl shadow-sm border border-outline-variant flex flex-col justify-between">
<div>
<div class="w-12 h-12 bg-secondary flex items-center justify-center rounded-lg mb-8">
<span class="material-symbols-outlined text-white">visibility</span>
</div>
<h2 class="font-headline-md text-headline-md text-on-secondary-container mb-4">
    {{ $page->content['vision_title'] ?? 'Our Vision' }}
</h2>
<p class="font-body-md text-body-md text-on-secondary-fixed-variant leading-relaxed">
    {{ $page->content['vision_desc'] ?? 'To be the global reference for authentic Torajan tourism, where the ancient world meets modern accessibility without losing its soul.' }}
</p>
</div>
<div class="mt-8 pt-8 border-t border-secondary/20">
<div class="flex -space-x-4">
<div class="w-10 h-10 rounded-full border-2 border-white bg-surface-dim"></div>
<div class="w-10 h-10 rounded-full border-2 border-white bg-surface-dim"></div>
<div class="w-10 h-10 rounded-full border-2 border-white bg-surface-dim"></div>
<div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-white bg-primary text-white text-[10px] font-bold">+5k</div>
</div>
<p class="mt-4 font-label-sm text-label-sm text-secondary">Trusted by over 5,000 visitors annually.</p>
</div>
</div>
</div>
</section>

<!-- Meet Our Team -->
<section class="bg-surface-container py-24">
<div class="max-w-container-max-width mx-auto px-margin-desktop">
<div class="mb-16">
<span class="font-label-sm text-label-sm text-primary uppercase tracking-widest mb-2 block">THE CUSTODIANS</span>
<h2 class="font-headline-lg text-headline-lg">Meet Our Team</h2>
<p class="font-body-md text-body-md text-on-surface-variant max-w-xl mt-4">A collective of cultural experts, local guides, and travel enthusiasts dedicated to your journey.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter">
    @for ($i = 1; $i <= 4; $i++)
    <!-- Member {{ $i }} -->
    <div class="group">
        <div class="aspect-[3/4] overflow-hidden rounded-xl mb-6 relative">
            <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110" 
                 alt="Team Member {{ $i }}" 
                 src="{{ $teamImages[$i] }}">
            <div class="absolute inset-0 bg-primary/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
        </div>
        <h3 class="font-headline-md text-headline-md text-[20px]">
            {{ $page->content['team_'.$i.'_name'] ?? 'Nama Anggota '.$i }}
        </h3>
        <p class="font-label-md text-label-md text-secondary">
            {{ $page->content['team_'.$i.'_role'] ?? 'Role/Jabatan' }}
        </p>
    </div>
    @endfor
</div>
</div>
</section>

<!-- CTA Section -->
<section class="max-w-container-max-width mx-auto px-margin-desktop py-32 text-center">
<div class="bg-surface-container-highest rounded-2xl p-16 relative overflow-hidden">
<!-- Abstract nature-inspired background decoration -->
<div class="absolute top-0 right-0 w-64 h-64 bg-primary/5 rounded-full -mr-32 -mt-32"></div>
<div class="absolute bottom-0 left-0 w-48 h-48 bg-secondary/5 rounded-full -ml-24 -mb-24"></div>
<h2 class="font-display-lg text-headline-lg mb-4">
    {{ $page->content['cta_title'] ?? 'Want to Collaborate?' }}
</h2>
<p class="font-body-lg text-body-lg text-on-surface-variant max-w-2xl mx-auto mb-10">
    {{ $page->content['cta_desc'] ?? "We are always looking for partners, storytellers, and travel enthusiasts who share our passion for Toraja. Let's create something extraordinary together." }}
</p>
<div class="flex flex-col md:flex-row gap-4 justify-center">
<button class="bg-primary text-white px-10 py-4 rounded-lg font-label-md text-label-md hover:bg-on-primary-fixed-variant transition-colors shadow-sm">
    {{ $page->content['cta_btn_1'] ?? 'Become a Partner' }}
</button>
<button class="bg-surface border border-secondary text-secondary px-10 py-4 rounded-lg font-label-md text-label-md hover:bg-surface-dim transition-colors">
    {{ $page->content['cta_btn_2'] ?? 'Send a Message' }}
</button>
</div>
</div>
</section>
</main>

<script>
        // Micro-interactions and subtle scroll effects
        document.addEventListener('DOMContentLoaded', () => {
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

            // Select elements to animate
            const animateElements = document.querySelectorAll('section > div, .bento-grid > div');
            animateElements.forEach(el => {
                el.classList.add('transition-all', 'duration-1000', 'opacity-0', 'translate-y-8');
                observer.observe(el);
            });
        });
    </script>
</div>
@endsection