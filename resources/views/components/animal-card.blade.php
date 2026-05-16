{{-- ═══════════════════════════════════════════════════════
     Component: Animal Card
     Usage:
       <x-animal-card
           name="Bengal Tiger"
           latin="Panthera tigris"
           habitat="Tropical Forest"
           image="https://…"
           href="/animal"
       />
     ═══════════════════════════════════════════════════════ --}}

@props([
    'name',
    'latin'   => '',
    'habitat' => '',
    'image',
    'href'    => url('/animal'),
    'badge'   => '',
])

<a href="{{ $href }}"
   {{ $attributes->merge(['class' => 'group block h-full rounded-2xl overflow-hidden bg-card border border-border transition-all duration-500 ease-smooth hover:-translate-y-2 hover:border-savanna/25 hover:shadow-card flex flex-col']) }}>

    {{-- Image — fixed aspect ratio --}}
    <div class="relative overflow-hidden flex-shrink-0">
        <img src="{{ $image }}" alt="{{ $name }}"
             class="w-full aspect-[4/3] object-cover transition-transform duration-700 ease-smooth
                    group-hover:scale-110"
             loading="lazy">

        {{-- Gradient fade into content --}}
        <div class="absolute bottom-0 inset-x-0 h-16 bg-gradient-to-t from-card to-transparent pointer-events-none"></div>
    </div>

    {{-- Content — grows to fill remaining height --}}
    <div class="p-4 flex flex-col flex-1">
        @if($badge)
            <span class="inline-block self-start glass-savanna text-savanna text-[0.6rem] font-bold
                         px-2.5 py-0.5 rounded-pill tracking-widest uppercase mb-2">
                {{ $badge }}
            </span>
        @endif

        <h3 class="font-heading text-lg font-bold leading-tight mb-0.5">{{ $name }}</h3>

        @if($latin)
            <p class="text-muted text-xs italic mb-2">{{ $latin }}</p>
        @endif

        @if($habitat)
            <span class="inline-flex items-center gap-1.5 self-start glass-light text-muted text-[0.65rem]
                         font-medium px-2.5 py-1 rounded-lg">
                📍 {{ $habitat }}
            </span>
        @endif

        {{-- Hover reveal — pushed to bottom --}}
        <div class="mt-auto pt-3 text-savanna text-sm font-semibold
                    opacity-0 translate-y-2 transition-all duration-400 delay-75
                    group-hover:opacity-100 group-hover:translate-y-0">
            Discover →
        </div>
    </div>
</a>
