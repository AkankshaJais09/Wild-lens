@extends('layouts.app')

@section('title', 'Habitats')
@section('meta_description', 'Discover the diverse ecosystems of Wild Lens — from African savannas to Arctic tundras. Browse all habitats and the species that call them home.')

@section('content')

@php
    $habitats = [
        ['name'=>'African Savanna','biome'=>'tropical','species'=>18,'temp'=>'25–35 °C','area'=>'48,000 km²','desc'=>'Vast golden grasslands where lions, elephants, and giraffes roam beneath endless African skies. The heartbeat of the wild.','img'=>'https://images.unsplash.com/photo-1516426122078-c23e76319801?w=900&h=560&fit=crop','animals'=>['Lion','Elephant','Giraffe']],
        ['name'=>'Tropical Rainforest','biome'=>'tropical','species'=>24,'temp'=>'24–30 °C','area'=>'120,000 km²','desc'=>'Dense emerald canopy alive with exotic birds, primates, and vibrant flora spanning every vertical layer.','img'=>'https://images.unsplash.com/photo-1448375240586-882707db888b?w=900&h=560&fit=crop','animals'=>['Toucan','Jaguar','Dart Frog']],
        ['name'=>'Arctic Tundra','biome'=>'polar','species'=>12,'temp'=>'-30–5 °C','area'=>'22,000 km²','desc'=>'Frozen landscapes stretching to infinity, where polar bears and arctic foxes brave the eternal cold.','img'=>'https://images.unsplash.com/photo-1477346611705-65d1883cee1e?w=900&h=560&fit=crop','animals'=>['Polar Bear','Arctic Fox','Snowy Owl']],
        ['name'=>'Coral Reef Ocean','biome'=>'aquatic','species'=>30,'temp'=>'22–28 °C','area'=>'8,500 km²','desc'=>'Crystal waters teeming with sea turtles, manta rays, and thousands of tropical fish in living coral cathedrals.','img'=>'https://images.unsplash.com/photo-1546026423-cc4642628d2b?w=900&h=560&fit=crop','animals'=>['Sea Turtle','Manta Ray','Clownfish']],
        ['name'=>'Bamboo Forest','biome'=>'temperate','species'=>14,'temp'=>'10–22 °C','area'=>'15,000 km²','desc'=>'Misty Asian groves sheltering red pandas, pangolins, and graceful cranes among towering bamboo stalks.','img'=>'https://images.unsplash.com/photo-1502082553048-f009c37129b9?w=900&h=560&fit=crop','animals'=>['Red Panda','Pangolin','Crane']],
        ['name'=>'Sahara Desert','biome'=>'arid','species'=>10,'temp'=>'15–50 °C','area'=>'9,200,000 km²','desc'=>'Sun-scorched dunes and hidden oases where life persists against all odds in the world\'s largest hot desert.','img'=>'https://images.unsplash.com/photo-1509316785289-025f5b846b35?w=900&h=560&fit=crop','animals'=>['Fennec Fox','Scorpion','Camel']],
    ];

    $featured = [
        ['name'=>'African Lion','latin'=>'Panthera leo','badge'=>'Apex','img'=>'https://images.unsplash.com/photo-1614027164847-1b28cfe1df60?w=500&h=375&fit=crop'],
        ['name'=>'Polar Bear','latin'=>'Ursus maritimus','badge'=>'Vulnerable','img'=>'https://images.unsplash.com/photo-1589656966895-2f33e7653819?w=500&h=375&fit=crop'],
        ['name'=>'Sea Turtle','latin'=>'Chelonia mydas','badge'=>'Endangered','img'=>'https://images.unsplash.com/photo-1591025207163-942350e47db2?w=500&h=375&fit=crop'],
        ['name'=>'Red Panda','latin'=>'Ailurus fulgens','badge'=>'Endangered','img'=>'https://images.unsplash.com/photo-1527118732049-c88155f2107c?w=500&h=375&fit=crop'],
    ];

    $biomes = [
        ['name'=>'Tropical','color'=>'bg-emerald-400','count'=>2],
        ['name'=>'Arid','color'=>'bg-amber-400','count'=>1],
        ['name'=>'Temperate','color'=>'bg-blue-400','count'=>1],
        ['name'=>'Polar','color'=>'bg-violet-300','count'=>1],
        ['name'=>'Aquatic','color'=>'bg-cyan-400','count'=>1],
    ];
@endphp


{{-- ═══════════════════════════════════════════════════════
     HERO — Panoramic banner
     ═══════════════════════════════════════════════════════ --}}
<section class="relative h-[70vh] flex items-end overflow-hidden -mt-20" id="habitatHero">
    <img src="https://images.unsplash.com/photo-1564760055775-d63b17a55c44?w=1920&h=1080&fit=crop&q=80"
         alt="Wildlife habitat panorama"
         class="absolute inset-0 w-full h-full object-cover scale-105"
         id="heroImg">

    {{-- Cinematic overlays --}}
    <div class="absolute inset-0 bg-gradient-to-t from-background via-background/50 to-transparent"></div>
    <div class="absolute inset-0 overlay-radial-gold opacity-40"></div>

    {{-- Content --}}
    <div class="relative z-[2] w-full max-w-7xl mx-auto px-6 md:px-12 pb-16 pt-40">
        <div class="max-w-2xl animate-fade-in-up">
            <div class="flex items-center gap-3 mb-5">
                <div class="w-12 h-px bg-jungle"></div>
                <span class="text-jungle text-xs font-bold tracking-[0.2em] uppercase">
                    🌍 Ecosystems of the Wild
                </span>
            </div>
            <h1 class="font-heading text-[clamp(2.5rem,6vw,4.5rem)] font-black leading-[1.05] mb-4">
                Explore Every
                <span class="text-gradient-gold">Habitat</span>
            </h1>
            <p class="text-foreground/60 text-lg leading-relaxed max-w-lg">
                From scorching deserts to frozen tundras — discover the ecosystems that shape
                the wild and the extraordinary creatures that thrive within them.
            </p>
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     BIOME FILTER — Pill chips
     ═══════════════════════════════════════════════════════ --}}
<section class="py-8 px-6 border-b border-border" data-animate>
    <div class="max-w-7xl mx-auto flex flex-wrap items-center gap-3 justify-center">
        <button class="biome-filter-btn glass text-foreground text-xs font-semibold
                       px-5 py-2.5 rounded-pill border-savanna/30
                       transition-all duration-300 cursor-pointer active"
                data-filter="all">All Biomes</button>
        @foreach ($biomes as $b)
            <button class="biome-filter-btn glass-light text-muted text-xs font-semibold
                           px-5 py-2.5 rounded-pill
                           transition-all duration-300 cursor-pointer
                           hover:text-foreground hover:border-savanna/20"
                    data-filter="{{ strtolower($b['name']) }}">
                <span class="inline-block w-2 h-2 rounded-full {{ $b['color'] }} mr-1.5"></span>
                {{ $b['name'] }}
                <span class="text-muted/60 ml-1">({{ $b['count'] }})</span>
            </button>
        @endforeach
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     HABITAT GRID — Premium cards
     ═══════════════════════════════════════════════════════ --}}
<section class="py-20 px-6 md:px-12" id="habitatGrid">
    <div class="max-w-7xl mx-auto">

        {{-- Featured large card (first habitat) --}}
        <div class="group habitat-card relative rounded-3xl overflow-hidden mb-6
                    border border-border cursor-pointer
                    transition-all duration-500 ease-smooth
                    hover:-translate-y-2 hover:border-jungle/25 hover:shadow-habitat"
             data-biome="{{ $habitats[0]['biome'] }}" data-animate>

            <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[420px]">
                {{-- Image side --}}
                <div class="relative overflow-hidden h-64 lg:h-auto">
                    <img src="{{ $habitats[0]['img'] }}" alt="{{ $habitats[0]['name'] }}"
                         class="absolute inset-0 w-full h-full object-cover
                                transition-transform duration-[1.2s] ease-smooth
                                group-hover:scale-110" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-r from-transparent to-background/80
                                hidden lg:block"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-background to-transparent lg:hidden"></div>
                </div>

                {{-- Info side --}}
                <div class="relative p-8 lg:p-12 flex flex-col justify-center bg-background">
                    <span class="inline-flex items-center gap-1.5 w-fit
                                 glass-jungle text-jungle text-[0.65rem] font-bold
                                 px-3 py-1 rounded-pill tracking-widest uppercase mb-4">
                        <span class="w-1.5 h-1.5 rounded-full bg-jungle animate-pulse-dot"></span>
                        {{ $habitats[0]['species'] }} Species
                    </span>
                    <h2 class="font-heading text-3xl lg:text-4xl font-bold mb-3">{{ $habitats[0]['name'] }}</h2>
                    <p class="text-muted text-sm leading-relaxed mb-6 max-w-md">{{ $habitats[0]['desc'] }}</p>

                    <div class="flex items-center gap-5 text-xs text-muted mb-6">
                        <span>🌡️ {{ $habitats[0]['temp'] }}</span>
                        <span>📐 {{ $habitats[0]['area'] }}</span>
                        <span>🐾 {{ implode(', ', $habitats[0]['animals']) }}</span>
                    </div>

                    <a href="{{ url('/tour') }}"
                       class="inline-flex items-center gap-2 w-fit
                              gradient-gold text-background text-sm font-bold
                              px-6 py-3 rounded-xl shadow-gold-sm
                              transition-all duration-300
                              hover:-translate-y-0.5 hover:shadow-gold-md">
                        Explore Habitat →
                    </a>
                </div>
            </div>
        </div>

        {{-- Remaining habitat cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach (array_slice($habitats, 1) as $i => $hab)
                <div class="habitat-card group relative rounded-2xl overflow-hidden
                            aspect-[4/3] border border-border cursor-pointer
                            transition-all duration-500 ease-smooth
                            hover:-translate-y-2 hover:border-jungle/25 hover:shadow-habitat"
                     data-biome="{{ $hab['biome'] }}"
                     data-animate style="animation-delay: {{ $i * 80 }}ms;">

                    <img src="{{ $hab['img'] }}" alt="{{ $hab['name'] }}"
                         class="absolute inset-0 w-full h-full object-cover
                                transition-transform duration-[1.2s] ease-smooth
                                group-hover:scale-110" loading="lazy">

                    {{-- Overlay --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-background/95 via-background/40 to-transparent
                                transition-all duration-500 group-hover:from-background"></div>

                    {{-- Content --}}
                    <div class="absolute bottom-0 inset-x-0 p-6
                                translate-y-2 transition-transform duration-400
                                group-hover:translate-y-0">

                        <span class="inline-flex items-center gap-1.5
                                     glass-jungle text-jungle text-[0.6rem] font-bold
                                     px-2.5 py-1 rounded-pill tracking-widest uppercase mb-3">
                            <span class="w-1.5 h-1.5 rounded-full bg-jungle animate-pulse-dot"></span>
                            {{ $hab['species'] }} Species
                        </span>

                        <h3 class="font-heading text-xl font-bold mb-1.5">{{ $hab['name'] }}</h3>
                        <p class="text-muted text-sm leading-relaxed line-clamp-2 mb-2">{{ $hab['desc'] }}</p>

                        <div class="flex items-center gap-4 text-[0.7rem] text-muted mb-3">
                            <span>🌡️ {{ $hab['temp'] }}</span>
                            <span>📐 {{ $hab['area'] }}</span>
                        </div>

                        <div class="text-jungle text-sm font-semibold
                                    opacity-0 translate-y-2
                                    transition-all duration-400 delay-100
                                    group-hover:opacity-100 group-hover:translate-y-0">
                            Explore Habitat →
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     FEATURED ANIMALS — Residents of the wild
     ═══════════════════════════════════════════════════════ --}}
<section class="py-24 px-6 md:px-12 bg-card/40 border-y border-border">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-6 mb-14" data-animate>
            <div class="max-w-lg">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-8 h-px bg-savanna"></div>
                    <span class="text-savanna text-xs font-bold tracking-[0.15em] uppercase">Across All Habitats</span>
                </div>
                <h2 class="font-heading text-[clamp(1.8rem,3.5vw,2.75rem)] font-bold leading-snug">
                    Iconic Residents of the Wild
                </h2>
            </div>
            <a href="{{ url('/animal') }}"
               class="text-savanna text-sm font-semibold tracking-wide
                      transition-opacity duration-300 hover:opacity-70">
                View All Species →
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($featured as $i => $f)
                <a href="{{ url('/animal') }}"
                   class="group block rounded-2xl overflow-hidden
                          bg-card border border-border
                          transition-all duration-500 ease-smooth
                          hover:-translate-y-2 hover:border-savanna/25 hover:shadow-card"
                   data-animate style="animation-delay: {{ $i * 80 }}ms;">
                    <div class="overflow-hidden">
                        <img src="{{ $f['img'] }}" alt="{{ $f['name'] }}"
                             class="w-full aspect-[4/3] object-cover
                                    transition-transform duration-700 ease-smooth
                                    group-hover:scale-110" loading="lazy">
                    </div>
                    <div class="p-4">
                        <span class="text-[0.6rem] text-savanna font-bold tracking-widest uppercase">{{ $f['badge'] }}</span>
                        <h4 class="font-heading text-base font-bold mt-1 mb-0.5">{{ $f['name'] }}</h4>
                        <p class="text-muted text-xs italic">{{ $f['latin'] }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>


{{-- ═══════════════════════════════════════════════════════
     CTA — Explore in tour
     ═══════════════════════════════════════════════════════ --}}
<section class="py-24 px-6 text-center" data-animate>
    <div class="max-w-3xl mx-auto py-16 px-8 glass-savanna rounded-3xl relative overflow-hidden">
        <div class="absolute -top-1/2 -right-1/4 w-96 h-96 bg-savanna/10 rounded-full blur-3xl pointer-events-none"></div>
        <h2 class="font-heading text-[clamp(1.5rem,3vw,2.25rem)] font-bold mb-4 relative">
            Ready to Step Inside?
        </h2>
        <p class="text-muted text-base max-w-md mx-auto mb-8 leading-relaxed relative">
            Experience these habitats in immersive 360° — walk through the savanna,
            dive into the reef, and explore the frozen tundra.
        </p>
        <a href="{{ url('/tour') }}"
           class="relative inline-flex items-center gap-2 px-8 py-4 rounded-2xl overflow-hidden
                  gradient-gold text-background font-bold shadow-gold-md
                  transition-all duration-500 ease-smooth
                  hover:-translate-y-1 hover:shadow-gold-lg group">
            <span class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/20 to-transparent
                         transition-transform duration-700 ease-smooth group-hover:translate-x-full"></span>
            <span class="relative">🎬</span>
            <span class="relative">Launch Virtual Tour</span>
        </a>
    </div>
</section>


@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btns  = document.querySelectorAll('.biome-filter-btn');
        const cards = document.querySelectorAll('.habitat-card');

        btns.forEach(btn => {
            btn.addEventListener('click', () => {
                btns.forEach(b => {
                    b.classList.remove('active', 'text-foreground', 'border-savanna/30');
                    b.classList.add('text-muted');
                });
                btn.classList.add('active', 'text-foreground', 'border-savanna/30');
                btn.classList.remove('text-muted');

                const filter = btn.dataset.filter;
                cards.forEach(card => {
                    const match = filter === 'all' || card.dataset.biome === filter;
                    card.style.display = match ? '' : 'none';
                    if (match) card.style.animation = 'fade-in-up 0.5s ease both';
                });
            });
        });

        // Hero parallax
        const heroImg = document.getElementById('heroImg');
        if (heroImg && window.innerWidth > 768) {
            window.addEventListener('scroll', () => {
                const y = window.scrollY;
                if (y < window.innerHeight) {
                    heroImg.style.transform = `scale(1.05) translateY(${y * 0.2}px)`;
                }
            }, { passive: true });
        }
    });
</script>
@endpush

@endsection
