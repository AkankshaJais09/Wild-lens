{{-- ═══════════════════════════════════════════════════════
     Component: Glass Button
     Usage:
       <x-glass-button>Explore</x-glass-button>
       <x-glass-button href="/tour" variant="gold">Start Tour</x-glass-button>
       <x-glass-button variant="jungle" size="sm">View</x-glass-button>
     ═══════════════════════════════════════════════════════ --}}

@props([
    'href'    => null,
    'variant' => 'default',
    'size'    => 'md',
    'type'    => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 font-semibold rounded-pill border-none cursor-pointer transition-all duration-400 ease-smooth';

    $variants = [
        'default' => 'glass text-foreground/80 hover:text-savanna hover:border-savanna/25 hover:bg-savanna/[0.04]',
        'gold'    => 'gradient-gold text-background shadow-gold-sm hover:-translate-y-0.5 hover:shadow-gold-md',
        'jungle'  => 'glass-jungle text-jungle hover:-translate-y-0.5 hover:shadow-card',
        'ocean'   => 'glass-ocean text-ocean hover:-translate-y-0.5 hover:shadow-card',
        'ghost'   => 'bg-transparent text-muted hover:text-foreground hover:bg-white/5',
    ];

    $sizes = [
        'sm' => 'text-xs px-4 py-2',
        'md' => 'text-sm px-6 py-3',
        'lg' => 'text-base px-8 py-3.5',
    ];

    $classes = $base . ' ' . ($variants[$variant] ?? $variants['default']) . ' ' . ($sizes[$size] ?? $sizes['md']);
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
