@extends('layouts.app')

@section('title', 'Home')
@section('meta_description', 'Wild Lens — A cinematic virtual zoo experience. Immersive 360° tours, stunning wildlife photography, and rich animal profiles inspired by National Geographic.')

@section('content')

{{-- ═══════════════════════════════════════════════════════
     HERO — Fullscreen wildlife cinematic
     ═══════════════════════════════════════════════════════ --}}
<section class="relative min-h-screen flex items-end overflow-hidden -mt-20" id="hero">

    {{-- Background image --}}
    <img src="https://images.unsplash.com/photo-1564760055775-d63b17a55c44?w=1920&h=1080&fit=crop&q=80"
         alt="Majestic lion in the golden savanna"
         class="absolute inset-0 w-full h-full object-cover scale-105
                transition-transform duration-[20s] ease-linear"
         id="heroImage">

    {{-- Cinematic overlays --}}
    <div class="absolute inset-0 bg-gradient-to-t from-background via-background/60 to-transparent"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-background/70 via-transparent to-transparent"></div>
    <div class="absolute inset-0 overlay-radial-gold opacity-60"></div>

    {{-- Floating particles --}}
    <div class="absolute inset-0 overflow-hidden z-[1]" id="heroParticles"></div>

    {{-- Hero content — bottom-left cinematic layout --}}
    <div class="relative z-[2] w-full max-w-7xl mx-auto px-6 md:px-12 pb-24 pt-40">
        <div class="max-w-2xl">

            {{-- Accent line --}}
            <div class="flex items-center gap-3 mb-6 animate-fade-in-up">
                <div class="w-12 h-px bg-savanna"></div>
                <span class="text-savanna text-xs font-semibold tracking-[0.2em] uppercase">
                    Cinematic Wildlife Experience
                </span>
            </div>

            {{-- Main heading --}}
            <h1 class="font-heading text-[clamp(3rem,7vw,5.5rem)] font-black leading-[1.05]
                       mb-6 animate-fade-in-up [animation-delay:150ms]">
                Where the
                <span class="block text-gradient-gold">Wild Roams Free</span>
            </h1>

            {{-- Subtitle --}}
            <p class="text-foreground/70 text-lg md:text-xl leading-relaxed max-w-lg
                      mb-10 animate-fade-in-up [animation-delay:300ms]">
                Step beyond the screen into breathtaking habitats. Witness the untamed beauty
                of wildlife through immersive 360° tours and cinematic storytelling.
            </p>

            {{-- CTA row --}}
            <div class="flex items-center gap-4 flex-wrap animate-fade-in-up [animation-delay:450ms]">
                {{-- Primary glass CTA --}}
                <a href="{{ url('/tour') }}" id="ctaTour"
                   class="group relative inline-flex items-center gap-3
                          px-8 py-4 rounded-2xl overflow-hidden
                          gradient-gold text-background font-bold text-base
                          shadow-gold-md
                          transition-all duration-500 ease-smooth
                          hover:-translate-y-1 hover:shadow-gold-lg">
                    {{-- Shine sweep --}}
                    <span class="absolute inset-0 -translate-x-full
                                 bg-gradient-to-r from-transparent via-white/20 to-transparent
                                 transition-transform duration-700 ease-smooth
                                 group-hover:translate-x-full"></span>
                    <span class="relative">🎬</span>
                    <span class="relative">Begin the Tour</span>
                </a>

                {{-- Secondary glass CTA --}}
                <a href="{{ url('/habitats') }}" id="ctaHabitats"
                   class="inline-flex items-center gap-2
                          px-7 py-4 rounded-2xl
                          glass text-foreground/80 font-medium text-base
                          transition-all duration-400 ease-smooth
                          hover:text-savanna hover:border-savanna/25 hover:bg-savanna/[0.04]">
                    Explore Habitats
                    <span class="transition-transform duration-300 group-hover:translate-x-1">→</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Scroll cue --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-[2]
                flex flex-col items-center gap-2
                text-muted text-[0.65rem] tracking-[0.15em] uppercase
                animate-fade-in [animation-delay:1s]">
        <span>Discover</span>
        <div class="w-px h-10 bg-gradient-to-b from-savanna to-transparent animate-scroll-pulse"></div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     MISSION — Editorial intro strip
     ═══════════════════════════════════════════════════════ --}}
<section class="py-24 px-6 md:px-12 border-b border-border" data-animate>
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-[auto_1fr] gap-12 items-center">

        {{-- Left accent --}}
        <div class="hidden md:flex flex-col items-center gap-3">
            <div class="w-px h-16 bg-gradient-to-b from-savanna to-transparent"></div>
            <span class="text-savanna text-2xl">🔭</span>
            <div class="w-px h-16 bg-gradient-to-t from-savanna to-transparent"></div>
        </div>

        {{-- Text --}}
        <div class="max-w-3xl">
            <h2 class="font-heading text-[clamp(1.6rem,3.5vw,2.5rem)] font-bold leading-snug mb-5">
                We bring the <span class="text-gradient-gold">untamed wilderness</span>
                to your screen — every roar, every ripple, every breath of the wild.
            </h2>
            <p class="text-muted text-base md:text-lg leading-relaxed">
                Wild Lens is a cinematic virtual zoo crafted for explorers, dreamers, and wildlife
                enthusiasts. Navigate living ecosystems in stunning detail, meet endangered species
                face-to-face, and discover stories that the wild keeps hidden.
            </p>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     STATS — Key numbers
     ═══════════════════════════════════════════════════════ --}}
<section class="py-16 px-6 bg-card border-b border-border" data-animate>
    <div class="max-w-5xl mx-auto grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
        @php
            $stats = [
                ['num' => '120+',  'label' => 'Species Documented',  'icon' => '🐾'],
                ['num' => '360°',  'label' => 'Immersive Tours',     'icon' => '🗺️'],
                ['num' => '4K',    'label' => 'Cinematic Quality',   'icon' => '🎬'],
                ['num' => '50K+',  'label' => 'Global Explorers',    'icon' => '🌍'],
            ];
        @endphp
        @foreach ($stats as $i => $s)
            <div class="py-4" data-animate style="animation-delay: {{ $i * 100 }}ms;">
                <div class="text-2xl mb-2">{{ $s['icon'] }}</div>
                <div class="font-heading text-4xl md:text-5xl font-black text-gradient-gold">
                    {{ $s['num'] }}
                </div>
                <div class="text-muted text-xs mt-2 tracking-widest uppercase">
                    {{ $s['label'] }}
                </div>
            </div>
        @endforeach
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     FEATURED ANIMALS — Cinematic card grid
     ═══════════════════════════════════════════════════════ --}}
<section class="py-24 px-6 md:px-12" id="featuredAnimals">

    {{-- Section header --}}
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-14"
         data-animate>
        <div class="max-w-lg">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-px bg-savanna"></div>
                <span class="text-savanna text-xs font-semibold tracking-[0.15em] uppercase">
                    Featured Wildlife
                </span>
            </div>
            <h2 class="font-heading text-[clamp(1.8rem,3.5vw,2.75rem)] font-bold leading-snug">
                Meet the Icons of the Wild
            </h2>
        </div>
        <a href="{{ url('/animal') }}"
           class="text-savanna text-sm font-semibold tracking-wide
                  transition-opacity duration-300 hover:opacity-70">
            View All Species →
        </a>
    </div>

    {{-- Animal grid — equal-height flex cards --}}
    <div class="max-w-6xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @php
            $animals = [
                ['name' => 'Bengal Tiger',        'latin' => 'Panthera tigris tigris', 'badge' => 'Big Cat',     'img' => 'https://images.unsplash.com/photo-1561731216-c3a4d99437d5?w=600&h=450&fit=crop',  'slug' => 'bengal-tiger'],
                ['name' => 'Silverback Gorilla',  'latin' => 'Gorilla beringei',       'badge' => 'Primate',    'img' => 'https://images.unsplash.com/photo-1598439210625-5067c578f3f6?w=600&h=450&fit=crop',  'slug' => 'silverback-gorilla'],
                ['name' => 'Arctic Wolf',         'latin' => 'Canis lupus arctos',     'badge' => 'Canid',      'img' => 'https://images.unsplash.com/photo-1568393691622-c7ba131d63b4?w=600&h=450&fit=crop',  'slug' => 'arctic-wolf'],
                ['name' => 'Red Panda',           'latin' => 'Ailurus fulgens',        'badge' => 'Endangered', 'img' => 'https://images.unsplash.com/photo-1527118732049-c88155f2107c?w=600&h=450&fit=crop',  'slug' => 'red-panda'],
                ['name' => 'Snow Leopard',        'latin' => 'Panthera uncia',         'badge' => 'Big Cat',    'img' => 'https://images.unsplash.com/photo-1456926631375-92c8ce872def?w=600&h=450&fit=crop',  'slug' => 'snow-leopard'],
                ['name' => 'Scarlet Macaw',       'latin' => 'Ara macao',              'badge' => 'Avian',      'img' => 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=600&h=450&fit=crop',  'slug' => 'scarlet-macaw'],
            ];
        @endphp

        @foreach ($animals as $i => $animal)
            <a href="{{ url('/animal') }}"
               class="group block h-full rounded-2xl overflow-hidden
                      bg-card border border-border
                      flex flex-col
                      transition-all duration-500 ease-smooth
                      hover:-translate-y-2 hover:border-savanna/25 hover:shadow-habitat"
               data-animate
               style="animation-delay: {{ $i * 80 }}ms;"
               id="animalCard{{ $i }}">

                {{-- Image — fixed aspect ratio with object-cover --}}
                <div class="relative overflow-hidden flex-shrink-0">
                    <img src="{{ $animal['img'] }}"
                         alt="{{ $animal['name'] }}"
                         class="w-full aspect-[4/3] object-cover
                                transition-transform duration-700 ease-smooth
                                group-hover:scale-110"
                         loading="lazy">

                    {{-- Gradient fade into content --}}
                    <div class="absolute bottom-0 inset-x-0 h-20
                                bg-gradient-to-t from-card to-transparent
                                pointer-events-none"></div>
                </div>

                {{-- Content — flex-grow fills remaining space for equal height --}}
                <div class="p-5 flex flex-col flex-1">
                    <span class="inline-block self-start glass-savanna text-savanna
                                 text-[0.65rem] font-bold px-3 py-1
                                 rounded-pill tracking-widest uppercase mb-3">
                        {{ $animal['badge'] }}
                    </span>

                    <h3 class="font-heading text-xl font-bold leading-tight mb-0.5">
                        {{ $animal['name'] }}
                    </h3>
                    <p class="text-muted text-sm italic">{{ $animal['latin'] }}</p>

                    {{-- Hover reveal arrow — pushed to bottom --}}
                    <div class="mt-auto pt-3 text-savanna text-sm font-semibold
                                opacity-0 translate-y-2
                                transition-all duration-400 delay-75
                                group-hover:opacity-100 group-hover:translate-y-0">
                        Discover →
                    </div>
                </div>
            </a>
        @endforeach
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     HABITATS — Showcase cards
     ═══════════════════════════════════════════════════════ --}}
<section class="py-24 px-6 md:px-12 bg-card/40 border-y border-border" id="habitatShowcase">

    <div class="max-w-6xl mx-auto flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-14"
         data-animate>
        <div class="max-w-lg">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-8 h-px bg-jungle"></div>
                <span class="text-jungle text-xs font-semibold tracking-[0.15em] uppercase">
                    Explore Ecosystems
                </span>
            </div>
            <h2 class="font-heading text-[clamp(1.8rem,3.5vw,2.75rem)] font-bold leading-snug">
                Step Into Their World
            </h2>
        </div>
        <a href="{{ url('/habitats') }}"
           class="text-jungle text-sm font-semibold tracking-wide
                  transition-opacity duration-300 hover:opacity-70">
            All Habitats →
        </a>
    </div>

    {{-- Large + small asymmetric grid --}}
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-5">
        @php
            $habitats = [
                ['name' => 'African Savanna',     'species' => 18, 'img' => 'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=900&h=560&fit=crop',  'desc' => 'Vast golden grasslands alive with lions, elephants, and giraffes beneath endless skies.'],
                ['name' => 'Tropical Rainforest', 'species' => 24, 'img' => 'https://images.unsplash.com/photo-1448375240586-882707db888b?w=900&h=560&fit=crop',  'desc' => 'Dense canopy teeming with exotic birds, primates, and vibrant flora spanning every layer.'],
                ['name' => 'Arctic Tundra',       'species' => 12, 'img' => 'https://images.unsplash.com/photo-1477346611705-65d1883cee1e?w=900&h=560&fit=crop',  'desc' => 'Frozen landscapes where polar bears and arctic foxes brave the eternal cold.'],
                ['name' => 'Coral Reef Ocean',    'species' => 30, 'img' => 'https://images.unsplash.com/photo-1546026423-cc4642628d2b?w=900&h=560&fit=crop',  'desc' => 'Crystal waters teeming with sea turtles, manta rays, and thousands of tropical fish.'],
            ];
        @endphp

        @foreach ($habitats as $i => $hab)
            <div class="group relative rounded-2xl overflow-hidden
                        {{ $i === 0 ? 'md:row-span-2 aspect-[3/4] md:aspect-auto' : 'aspect-[16/9]' }}
                        border border-border cursor-pointer
                        transition-all duration-500 ease-smooth
                        hover:-translate-y-1 hover:border-jungle/25 hover:shadow-habitat"
                 data-animate style="animation-delay: {{ $i * 100 }}ms;">

                <img src="{{ $hab['img'] }}"
                     alt="{{ $hab['name'] }}"
                     class="absolute inset-0 w-full h-full object-cover
                            transition-transform duration-[1.2s] ease-smooth
                            group-hover:scale-110"
                     loading="lazy">

                {{-- Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-t from-background/95 via-background/30 to-transparent
                            transition-all duration-500
                            group-hover:from-background"></div>

                {{-- Content --}}
                <div class="absolute bottom-0 inset-x-0 p-6 md:p-8
                            translate-y-2 transition-transform duration-400
                            group-hover:translate-y-0">

                    <span class="inline-flex items-center gap-1.5
                                 glass-jungle text-jungle
                                 text-[0.65rem] font-bold px-3 py-1
                                 rounded-pill tracking-widest uppercase mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-jungle animate-pulse-dot"></span>
                        {{ $hab['species'] }} Species
                    </span>

                    <h3 class="font-heading text-2xl font-bold mb-1.5">{{ $hab['name'] }}</h3>
                    <p class="text-muted text-sm leading-relaxed
                              {{ $i === 0 ? 'max-w-xs' : 'line-clamp-2' }}">
                        {{ $hab['desc'] }}
                    </p>

                    <div class="mt-4 text-jungle text-sm font-semibold
                                opacity-0 translate-y-2
                                transition-all duration-400 delay-100
                                group-hover:opacity-100 group-hover:translate-y-0">
                        Enter Habitat →
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     TESTIMONIAL — Editorial pull quote
     ═══════════════════════════════════════════════════════ --}}
<section class="py-24 px-6" data-animate>
    <div class="max-w-3xl mx-auto text-center">
        <div class="text-savanna text-4xl mb-6">❝</div>
        <blockquote class="font-heading text-[clamp(1.3rem,2.5vw,2rem)] font-bold leading-relaxed italic mb-6">
            Wild Lens made me feel closer to nature than any documentary ever could.
            It's like stepping into a living, breathing planet.
        </blockquote>
        <div class="flex items-center justify-center gap-3">
            <div class="w-10 h-10 rounded-full gradient-gold flex items-center justify-center
                        text-background font-bold text-sm">NM</div>
            <div class="text-left">
                <div class="text-foreground text-sm font-semibold">Natasha Mercer</div>
                <div class="text-muted text-xs">Wildlife Photographer & Explorer</div>
            </div>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     CTA — Final call to action
     ═══════════════════════════════════════════════════════ --}}
<section class="py-24 px-6" data-animate>
    <div class="max-w-4xl mx-auto relative rounded-3xl overflow-hidden">

        {{-- Background image --}}
        <img src="https://images.unsplash.com/photo-1535338454528-1b4ad127a5f8?w=1200&h=500&fit=crop"
             alt="Tiger in the wild"
             class="absolute inset-0 w-full h-full object-cover"
             loading="lazy">
        <div class="absolute inset-0 bg-background/80 backdrop-blur-sm"></div>
        <div class="absolute inset-0 overlay-radial-gold opacity-40"></div>

        {{-- Content --}}
        <div class="relative py-20 px-8 text-center">
            <h2 class="font-heading text-[clamp(1.5rem,3vw,2.5rem)] font-bold mb-4">
                Ready to Witness the Wild?
            </h2>
            <p class="text-muted text-base max-w-md mx-auto mb-8 leading-relaxed">
                Explore 360° habitats, meet endangered species, and experience
                nature like never before — no ticket required.
            </p>
            <a href="{{ url('/tour') }}" id="ctaBannerTour"
               class="group relative inline-flex items-center gap-3
                      px-8 py-4 rounded-2xl overflow-hidden
                      gradient-gold text-background font-bold text-base
                      shadow-gold-md
                      transition-all duration-500 ease-smooth
                      hover:-translate-y-1 hover:shadow-gold-lg">
                <span class="absolute inset-0 -translate-x-full
                             bg-gradient-to-r from-transparent via-white/20 to-transparent
                             transition-transform duration-700 ease-smooth
                             group-hover:translate-x-full"></span>
                <span class="relative">🎬</span>
                <span class="relative">Launch Virtual Tour</span>
            </a>
        </div>
    </div>
</section>


{{-- ═══ Scripts ═══ --}}
@push('scripts')
<script>
    (() => {
        // Floating gold particles
        const particles = document.getElementById('heroParticles');
        if (particles) {
            for (let i = 0; i < 20; i++) {
                const p = document.createElement('div');
                p.className = 'absolute w-[3px] h-[3px] bg-savanna rounded-full opacity-0 animate-float-particle';
                p.style.left = Math.random() * 100 + '%';
                p.style.animationDelay = (Math.random() * 8).toFixed(1) + 's';
                p.style.animationDuration = (7 + Math.random() * 6).toFixed(1) + 's';
                particles.appendChild(p);
            }
        }

        // Slow hero zoom on load
        const heroImg = document.getElementById('heroImage');
        if (heroImg) {
            setTimeout(() => { heroImg.style.transform = 'scale(1)'; }, 100);
        }

        // Parallax on hero
        const hero = document.getElementById('hero');
        if (hero && heroImg && window.innerWidth > 768) {
            window.addEventListener('scroll', () => {
                const y = window.scrollY;
                if (y < window.innerHeight) {
                    heroImg.style.transform = `scale(${1 + y * 0.0001}) translateY(${y * 0.25}px)`;
                }
            }, { passive: true });
        }
    })();
</script>
@endpush

@endsection
