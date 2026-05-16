@extends('layouts.app')

@section('content')

@php
    $animal = $animal ?? [
        'name' => 'Bengal Tiger', 'latin' => 'Panthera tigris tigris',
        'category' => 'Big Cat', 'status' => 'Endangered', 'statusLevel' => 'endangered',
        'img' => 'https://images.unsplash.com/photo-1561731216-c3a4d99437d5?w=1200&h=900&fit=crop',
        'habitat' => 'Tropical & Subtropical Forests', 'diet' => 'Carnivore',
        'lifespan' => '10–15 years (wild)', 'weight' => '180–260 kg',
        'region' => 'Indian Subcontinent', 'population' => '~4,500 in the wild',
        'speed' => '65 km/h', 'length' => '2.7–3.1 m',
        'description' => 'The Bengal tiger is the most numerous tiger subspecies, native to the Indian subcontinent. It inhabits grasslands, subtropical and tropical rainforests, scrub forests, and mangroves. A powerful apex predator and iconic symbol of wildlife conservation worldwide.',
        'behavior' => 'Bengal tigers are solitary and territorial animals. Males maintain large territories that overlap with several females. They are primarily nocturnal hunters, using stealth and explosive speed to ambush prey. Their distinctive orange coat with black stripes provides camouflage in forest habitats.',
        'funFacts' => [
            'No two tigers have the same stripe pattern — they are as unique as fingerprints.',
            'A tiger\'s roar can be heard from over 3 kilometers away.',
            'Tigers are excellent swimmers and often cool off in pools and streams.',
        ],
        'gallery' => [
            'https://images.unsplash.com/photo-1615963244664-5b845b2025ee?w=500&h=375&fit=crop',
            'https://images.unsplash.com/photo-1602491453631-e2a5ad90a131?w=500&h=375&fit=crop',
            'https://images.unsplash.com/photo-1549480017-d76466a4b7e8?w=500&h=375&fit=crop',
        ],
    ];

    $related = [
        ['name' => 'Snow Leopard', 'latin' => 'Panthera uncia',    'badge' => 'Big Cat', 'img' => 'https://images.unsplash.com/photo-1456926631375-92c8ce872def?w=400&h=300&fit=crop'],
        ['name' => 'Arctic Wolf',  'latin' => 'Canis lupus arctos','badge' => 'Canid',   'img' => 'https://images.unsplash.com/photo-1474511320723-9a56873571b7?w=400&h=300&fit=crop'],
        ['name' => 'Red Panda',    'latin' => 'Ailurus fulgens',   'badge' => 'Endangered','img' => 'https://images.unsplash.com/photo-1527118732049-c88155f2107c?w=400&h=300&fit=crop'],
    ];

    $statusColors = [
        'critical'   => 'bg-red-500/15 border-red-500/30 text-red-400',
        'endangered' => 'bg-amber-500/15 border-amber-500/30 text-amber-400',
        'vulnerable' => 'bg-yellow-500/15 border-yellow-500/30 text-yellow-400',
        'safe'       => 'bg-emerald-500/15 border-emerald-500/30 text-emerald-400',
    ];
    $statusBarWidths = ['critical' => 'w-[20%]', 'endangered' => 'w-[40%]', 'vulnerable' => 'w-[60%]', 'safe' => 'w-[85%]'];
    $statusBarColors = ['critical' => 'from-red-500 to-red-600', 'endangered' => 'from-amber-500 to-amber-600', 'vulnerable' => 'from-yellow-400 to-amber-500', 'safe' => 'from-emerald-400 to-emerald-500'];
    $lvl = $animal['statusLevel'] ?? 'endangered';
@endphp

@section('title', $animal['name'] ?? 'Animal Detail')
@section('meta_description', 'Learn about the ' . ($animal['name'] ?? 'animal') . ' — habitat, diet, conservation status, and stunning photography at Wild Lens.')

{{-- ═══════════════════════════════════════════════════════
     SPLIT SCREEN LAYOUT
     ═══════════════════════════════════════════════════════ --}}
<div class="flex flex-col lg:flex-row min-h-[calc(100vh-5rem)] -mt-20">

    {{-- ── LEFT: Sticky fullscreen image ── --}}
    <div class="relative lg:sticky lg:top-0 lg:w-1/2 h-[60vh] lg:h-screen overflow-hidden">
        <img src="{{ $animal['img'] }}" alt="{{ $animal['name'] }}"
             class="absolute inset-0 w-full h-full object-cover scale-105
                    transition-transform duration-[20s] ease-linear hover:scale-110">

        {{-- Overlays --}}
        <div class="absolute inset-0 bg-gradient-to-t from-background via-background/30 to-transparent lg:from-transparent"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-transparent to-background/80 hidden lg:block"></div>
        <div class="absolute inset-0 bg-radial-[ellipse_at_center] from-transparent to-background/40"></div>

        {{-- Back button --}}
        <a href="{{ url('/') }}"
           class="absolute top-24 left-5 z-10 glass rounded-xl px-4 py-2
                  text-sm text-muted font-medium
                  transition-all duration-300
                  hover:text-savanna hover:border-savanna/30
                  animate-fade-in">
            ← Back
        </a>

        {{-- Bottom-left mobile heading (shown only on mobile) --}}
        <div class="absolute bottom-0 inset-x-0 p-6 lg:hidden animate-fade-in-up">
            <div class="flex gap-2 mb-3">
                <span class="glass-savanna text-savanna text-[0.65rem] font-bold px-3 py-1
                             rounded-pill tracking-widest uppercase">{{ $animal['category'] }}</span>
                <span class="{{ $statusColors[$lvl] }} text-[0.65rem] font-bold px-3 py-1
                             rounded-pill tracking-widest uppercase border">{{ $animal['status'] }}</span>
            </div>
            <h1 class="font-heading text-4xl font-black leading-none mb-1">{{ $animal['name'] }}</h1>
            <p class="text-muted italic text-sm">{{ $animal['latin'] }}</p>
        </div>
    </div>

    {{-- ── RIGHT: Scrollable info panel ── --}}
    <div class="relative lg:w-1/2 lg:pt-28 pb-32 px-6 md:px-10 lg:px-12
                bg-background lg:overflow-y-auto lg:h-screen">

        {{-- Desktop heading --}}
        <div class="hidden lg:block mb-10 animate-fade-in-up">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-px bg-savanna"></div>
                <span class="text-savanna text-[0.65rem] font-bold tracking-[0.2em] uppercase">
                    {{ $animal['category'] }}
                </span>
            </div>
            <div class="flex gap-2 mb-4">
                <span class="glass-savanna text-savanna text-[0.65rem] font-bold px-3 py-1
                             rounded-pill tracking-widest uppercase">{{ $animal['category'] }}</span>
                <span class="{{ $statusColors[$lvl] }} text-[0.65rem] font-bold px-3 py-1
                             rounded-pill tracking-widest uppercase border">{{ $animal['status'] }}</span>
            </div>
            <h1 class="font-heading text-[clamp(2.5rem,4vw,3.5rem)] font-black leading-[1.05] mb-2">
                {{ $animal['name'] }}
            </h1>
            <p class="text-muted italic text-lg">{{ $animal['latin'] }}</p>
        </div>

        {{-- ── Stat cards grid ── --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-10" data-animate>
            @php
                $stats = [
                    ['icon' => '🌍', 'label' => 'Habitat',  'value' => $animal['habitat']],
                    ['icon' => '🥩', 'label' => 'Diet',     'value' => $animal['diet']],
                    ['icon' => '⏳', 'label' => 'Lifespan', 'value' => $animal['lifespan']],
                    ['icon' => '⚖️', 'label' => 'Weight',   'value' => $animal['weight']],
                    ['icon' => '📍', 'label' => 'Region',   'value' => $animal['region']],
                    ['icon' => '💨', 'label' => 'Speed',    'value' => $animal['speed'] ?? '—'],
                ];
            @endphp
            @foreach ($stats as $i => $s)
                <div class="glass-card rounded-card p-4 transition-all duration-400 ease-smooth
                            hover:border-savanna/25 hover:-translate-y-0.5"
                     style="animation-delay: {{ $i * 60 }}ms;">
                    <div class="text-lg mb-2">{{ $s['icon'] }}</div>
                    <div class="text-[0.6rem] text-muted uppercase tracking-[0.15em] mb-1">{{ $s['label'] }}</div>
                    <div class="text-foreground text-sm font-semibold leading-tight">{{ $s['value'] }}</div>
                </div>
            @endforeach
        </div>

        {{-- ── Conservation status ── --}}
        <div class="glass-card rounded-card p-5 mb-10" data-animate>
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <span class="text-sm">🛡️</span>
                    <span class="text-[0.65rem] text-savanna font-bold tracking-[0.15em] uppercase">Conservation Status</span>
                </div>
                <span class="{{ $statusColors[$lvl] }} text-[0.65rem] font-bold px-3 py-1
                             rounded-pill tracking-widest uppercase border">{{ $animal['status'] }}</span>
            </div>
            <div class="w-full h-2 bg-white/5 rounded-full overflow-hidden mb-3">
                <div class="h-full rounded-full bg-gradient-to-r {{ $statusBarColors[$lvl] }}
                            {{ $statusBarWidths[$lvl] }} transition-all duration-1000"></div>
            </div>
            <div class="flex items-center justify-between text-xs text-muted">
                <span>Population: <strong class="text-foreground">{{ $animal['population'] }}</strong></span>
                <span class="text-[0.6rem]">Critical → Safe</span>
            </div>
        </div>

        {{-- ── About ── --}}
        <div class="mb-10" data-animate>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-px bg-savanna"></div>
                <span class="text-savanna text-[0.65rem] font-bold tracking-[0.15em] uppercase">About</span>
            </div>
            <p class="text-muted text-[0.95rem] leading-relaxed">{{ $animal['description'] }}</p>
        </div>

        {{-- ── Behavior ── --}}
        <div class="mb-10" data-animate>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-px bg-savanna"></div>
                <span class="text-savanna text-[0.65rem] font-bold tracking-[0.15em] uppercase">Behavior & Lifestyle</span>
            </div>
            <p class="text-muted text-[0.95rem] leading-relaxed">{{ $animal['behavior'] }}</p>
        </div>

        {{-- ── Fun Facts ── --}}
        @if(!empty($animal['funFacts']))
        <div class="glass-card rounded-card p-5 mb-10" data-animate>
            <div class="flex items-center gap-2 mb-4">
                <span class="text-sm">💡</span>
                <span class="text-[0.65rem] text-savanna font-bold tracking-[0.15em] uppercase">Fun Facts</span>
            </div>
            <ul class="space-y-3">
                @foreach ($animal['funFacts'] as $fact)
                    <li class="flex items-start gap-3">
                        <span class="mt-1.5 w-1.5 h-1.5 rounded-full bg-savanna flex-shrink-0"></span>
                        <span class="text-foreground/80 text-sm leading-relaxed">{{ $fact }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- ── Gallery ── --}}
        @if(!empty($animal['gallery']))
        <div class="mb-10" data-animate>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-px bg-savanna"></div>
                <span class="text-savanna text-[0.65rem] font-bold tracking-[0.15em] uppercase">Gallery</span>
            </div>
            <div class="grid grid-cols-3 gap-2">
                @foreach ($animal['gallery'] as $j => $photo)
                    <div class="group rounded-xl overflow-hidden aspect-square border border-border
                                transition-all duration-400 ease-smooth cursor-pointer
                                hover:border-savanna/30 hover:shadow-card"
                         style="animation-delay: {{ $j * 80 }}ms;">
                        <img src="{{ $photo }}" alt="{{ $animal['name'] }} photo {{ $j + 1 }}"
                             class="w-full h-full object-cover transition-transform duration-600
                                    group-hover:scale-110" loading="lazy">
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- ── Related Animals ── --}}
        <div class="mb-10" data-animate>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-8 h-px bg-savanna"></div>
                <span class="text-savanna text-[0.65rem] font-bold tracking-[0.15em] uppercase">Related Species</span>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach ($related as $i => $r)
                    <a href="{{ url('/animal') }}"
                       class="group block rounded-xl overflow-hidden border border-border bg-card
                              transition-all duration-400 ease-smooth
                              hover:-translate-y-1 hover:border-savanna/25 hover:shadow-card">
                        <div class="overflow-hidden">
                            <img src="{{ $r['img'] }}" alt="{{ $r['name'] }}"
                                 class="w-full aspect-[4/3] object-cover
                                        transition-transform duration-600
                                        group-hover:scale-110" loading="lazy">
                        </div>
                        <div class="p-3">
                            <span class="text-[0.6rem] text-savanna font-bold tracking-widest uppercase">{{ $r['badge'] }}</span>
                            <h4 class="font-heading text-sm font-bold mt-0.5">{{ $r['name'] }}</h4>
                            <p class="text-muted text-xs italic">{{ $r['latin'] }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ── Sticky bottom action bar ── --}}
<div class="fixed bottom-0 inset-x-0 z-40 glass px-6 py-3
            flex items-center justify-between gap-4
            animate-fade-in-up [animation-delay:600ms]"
     id="actionBar">
    <div class="hidden sm:block">
        <div class="font-heading text-sm font-bold">{{ $animal['name'] }}</div>
        <div class="text-muted text-xs italic">{{ $animal['latin'] }}</div>
    </div>
    <div class="flex items-center gap-2 ml-auto">
        <button class="glass text-muted text-sm font-medium px-4 py-2.5 rounded-xl
                       transition-all duration-300 border-none cursor-pointer
                       hover:text-red-400 hover:border-red-400/30 hover:bg-red-400/5">
            ❤️ Save
        </button>
        <a href="{{ url('/tour') }}"
           class="gradient-gold text-background text-sm font-bold px-5 py-2.5 rounded-xl
                  shadow-gold-sm transition-all duration-300
                  hover:-translate-y-0.5 hover:shadow-gold-md">
            🎬 See in Tour
        </a>
    </div>
</div>

@endsection
