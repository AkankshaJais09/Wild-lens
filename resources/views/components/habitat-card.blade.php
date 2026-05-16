{{-- ═══════════════════════════════════════════════════════
     Component: Habitat Card
     Usage:
       <x-habitat-card
           name="African Savanna"
           description="Vast golden grasslands…"
           image="https://…"
           :species="18"
           temp="25–35 °C"
           area="48,000 km²"
           biome="tropical"
           href="/habitats/african-savanna"
       />
     ═══════════════════════════════════════════════════════ --}}

@props([
    'name',
    'description' => '',
    'image',
    'species'     => 0,
    'temp'        => '',
    'area'        => '',
    'biome'       => '',
    'href'        => '#',
    'delay'       => '0s',
])

<a href="{{ $href }}"
   class="wl-habitat-card"
   data-biome="{{ $biome }}"
   data-animate
   style="animation-delay:{{ $delay }};"
   {{ $attributes->merge(['class' => '']) }}>

    <img src="{{ $image }}" alt="{{ $name }}" class="wl-habitat-card__img" loading="lazy">
    <div class="wl-habitat-card__overlay"></div>

    <div class="wl-habitat-card__body">
        {{-- Badge --}}
        @if($species)
            <span class="wl-habitat-card__badge">
                <span class="wl-habitat-card__dot"></span>
                {{ $species }} Species
            </span>
        @endif

        <h3 class="wl-habitat-card__title">{{ $name }}</h3>

        @if($description)
            <p class="wl-habitat-card__desc">{{ $description }}</p>
        @endif

        {{-- Meta row --}}
        @if($temp || $area)
            <div class="wl-habitat-card__meta">
                @if($temp)<span>🌡️ {{ $temp }}</span>@endif
                @if($area)<span>📐 {{ $area }}</span>@endif
            </div>
        @endif

        <div class="wl-habitat-card__enter">Explore Habitat →</div>
    </div>
</a>

<style>
    /* ── Habitat Card Component ── */
    .wl-habitat-card{position:relative;display:block;border-radius:20px;overflow:hidden;aspect-ratio:16/10;cursor:pointer;border:1px solid var(--border-subtle);transition:all .5s cubic-bezier(.16,1,.3,1);text-decoration:none;color:var(--text-primary);}
    .wl-habitat-card:hover{transform:translateY(-8px) scale(1.01);box-shadow:0 24px 80px rgba(0,0,0,0.5);border-color:rgba(52,211,153,0.3);}

    .wl-habitat-card__img{width:100%;height:100%;object-fit:cover;transition:transform .8s ease;}
    .wl-habitat-card:hover .wl-habitat-card__img{transform:scale(1.1);}

    .wl-habitat-card__overlay{position:absolute;inset:0;background:linear-gradient(180deg,transparent 20%,rgba(10,10,15,0.88) 100%);transition:background .4s ease;pointer-events:none;}
    .wl-habitat-card:hover .wl-habitat-card__overlay{background:linear-gradient(180deg,rgba(10,10,15,0.15) 0%,rgba(10,10,15,0.92) 100%);}

    .wl-habitat-card__body{position:absolute;bottom:0;left:0;right:0;padding:2rem;transform:translateY(8px);transition:transform .4s ease;}
    .wl-habitat-card:hover .wl-habitat-card__body{transform:translateY(0);}

    .wl-habitat-card__badge{display:inline-flex;align-items:center;gap:.4rem;background:rgba(52,211,153,0.15);border:1px solid rgba(52,211,153,0.3);color:var(--accent-emerald);font-size:.7rem;font-weight:600;padding:.25rem .7rem;border-radius:100px;letter-spacing:.05em;text-transform:uppercase;margin-bottom:.6rem;}
    .wl-habitat-card__dot{width:6px;height:6px;border-radius:50%;background:var(--accent-emerald);animation:wlPulse 2s infinite;}
    @keyframes wlPulse{0%,100%{opacity:.4;}50%{opacity:1;}}

    .wl-habitat-card__title{font-family:var(--font-heading);font-size:1.35rem;font-weight:700;margin-bottom:.3rem;}
    .wl-habitat-card__desc{color:var(--text-secondary);font-size:.85rem;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
    .wl-habitat-card__meta{display:flex;gap:1.25rem;margin-top:.75rem;font-size:.78rem;color:var(--text-muted);}
    .wl-habitat-card__meta span{display:flex;align-items:center;gap:.3rem;}

    .wl-habitat-card__enter{display:inline-flex;align-items:center;gap:.4rem;margin-top:.75rem;color:var(--accent-emerald);font-size:.85rem;font-weight:600;opacity:0;transform:translateY(8px);transition:all .4s ease .1s;}
    .wl-habitat-card:hover .wl-habitat-card__enter{opacity:1;transform:translateY(0);}
</style>
