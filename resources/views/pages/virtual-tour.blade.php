@extends('layouts.app')

@section('title', 'Virtual Tour')
@section('meta_description', 'Explore immersive virtual habitats — walk through savannas, rainforests, and arctic tundras from your browser.')

@section('content')

{{-- ═══════════════════════════════════════════════════════
     VIRTUAL TOUR — Simple fullscreen habitat viewer
     ═══════════════════════════════════════════════════════ --}}

<style>
    /* Slow Ken-Burns zoom on the background */
    @keyframes slowZoom {
        from { transform: scale(1); }
        to   { transform: scale(1.08); }
    }
    .scene-zoom {
        animation: slowZoom 20s ease-in-out infinite alternate;
    }

    /* Pulsing ring on hotspot markers */
    @keyframes hotspotPulse {
        0%, 100% { transform: scale(1);   opacity: 0.5; }
        50%      { transform: scale(1.8); opacity: 0; }
    }
    .hotspot-ring {
        animation: hotspotPulse 2.5s ease-in-out infinite;
    }
</style>

<div class="relative w-full h-[calc(100vh-5rem)] overflow-hidden bg-background select-none" id="tourViewport">

    {{-- ── Background Images (one per habitat) ── --}}

    {{-- Savanna --}}
    <div class="habitat-scene absolute inset-0 transition-opacity duration-700 opacity-100 z-[1]" id="scene-savanna">
        <img src="https://images.unsplash.com/photo-1516426122078-c23e76319801?w=1920&h=1080&fit=crop"
             alt="African Savanna"
             class="w-full h-full object-cover scene-zoom">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>

    {{-- Rainforest --}}
    <div class="habitat-scene absolute inset-0 transition-opacity duration-700 opacity-0 z-0" id="scene-rainforest">
        <img src="https://images.unsplash.com/photo-1448375240586-882707db888b?w=1920&h=1080&fit=crop"
             alt="Tropical Rainforest"
             class="w-full h-full object-cover scene-zoom">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>

    {{-- Arctic --}}
    <div class="habitat-scene absolute inset-0 transition-opacity duration-700 opacity-0 z-0" id="scene-arctic">
        <img src="https://images.unsplash.com/photo-1477346611705-65d1883cee1e?w=1920&h=1080&fit=crop"
             alt="Arctic Tundra"
             class="w-full h-full object-cover scene-zoom">
        <div class="absolute inset-0 bg-black/40"></div>
    </div>


    {{-- ── Hotspot Buttons ── --}}

    {{-- Savanna hotspots --}}
    <button class="hotspot absolute z-10 group opacity-100 transition-opacity duration-500"
            style="left: 25%; top: 55%;"
            data-scene="savanna"
            onclick="showAnimal('African Lion', 'Panthera leo', 'Lions are the only cats that live in groups called prides.', 'Vulnerable', 'African Savanna')">
        <span class="absolute inset-0 rounded-full bg-savanna/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-savanna shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-savanna text-savanna text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            African Lion
        </span>
    </button>

    <button class="hotspot absolute z-10 group opacity-100 transition-opacity duration-500"
            style="left: 62%; top: 40%;"
            data-scene="savanna"
            onclick="showAnimal('African Elephant', 'Loxodonta africana', 'Elephants can communicate through vibrations felt in their feet.', 'Endangered', 'African Savanna')">
        <span class="absolute inset-0 rounded-full bg-savanna/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-savanna shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-savanna text-savanna text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            African Elephant
        </span>
    </button>

    <button class="hotspot absolute z-10 group opacity-100 transition-opacity duration-500"
            style="left: 80%; top: 60%;"
            data-scene="savanna"
            onclick="showAnimal('Giraffe', 'Giraffa camelopardalis', 'Each giraffe has a unique coat pattern, like human fingerprints.', 'Vulnerable', 'African Savanna')">
        <span class="absolute inset-0 rounded-full bg-savanna/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-savanna shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-savanna text-savanna text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Giraffe
        </span>
    </button>

    {{-- Rainforest hotspots --}}
    <button class="hotspot absolute z-10 group opacity-0 pointer-events-none transition-opacity duration-500"
            style="left: 30%; top: 35%;"
            data-scene="rainforest"
            onclick="showAnimal('Toucan', 'Ramphastos toco', 'A toucan\'s bill can be over a third of its total body length.', 'Least Concern', 'Tropical Rainforest')">
        <span class="absolute inset-0 rounded-full bg-jungle/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-jungle shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-jungle text-jungle text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Toucan
        </span>
    </button>

    <button class="hotspot absolute z-10 group opacity-0 pointer-events-none transition-opacity duration-500"
            style="left: 55%; top: 65%;"
            data-scene="rainforest"
            onclick="showAnimal('Jaguar', 'Panthera onca', 'Jaguars have the strongest bite force of any big cat.', 'Near Threatened', 'Tropical Rainforest')">
        <span class="absolute inset-0 rounded-full bg-jungle/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-jungle shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-jungle text-jungle text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Jaguar
        </span>
    </button>

    <button class="hotspot absolute z-10 group opacity-0 pointer-events-none transition-opacity duration-500"
            style="left: 75%; top: 45%;"
            data-scene="rainforest"
            onclick="showAnimal('Poison Dart Frog', 'Dendrobatidae', 'Their bright colors warn predators of their extreme toxicity.', 'Endangered', 'Tropical Rainforest')">
        <span class="absolute inset-0 rounded-full bg-jungle/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-jungle shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-jungle text-jungle text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Poison Dart Frog
        </span>
    </button>

    {{-- Arctic hotspots --}}
    <button class="hotspot absolute z-10 group opacity-0 pointer-events-none transition-opacity duration-500"
            style="left: 35%; top: 50%;"
            data-scene="arctic"
            onclick="showAnimal('Polar Bear', 'Ursus maritimus', 'Polar bear skin is actually black — their fur is translucent.', 'Vulnerable', 'Arctic Tundra')">
        <span class="absolute inset-0 rounded-full bg-ocean/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-ocean shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-ocean text-ocean text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Polar Bear
        </span>
    </button>

    <button class="hotspot absolute z-10 group opacity-0 pointer-events-none transition-opacity duration-500"
            style="left: 65%; top: 55%;"
            data-scene="arctic"
            onclick="showAnimal('Arctic Fox', 'Vulpes lagopus', 'Arctic foxes can survive temperatures as low as -70°C.', 'Least Concern', 'Arctic Tundra')">
        <span class="absolute inset-0 rounded-full bg-ocean/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-ocean shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-ocean text-ocean text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Arctic Fox
        </span>
    </button>

    <button class="hotspot absolute z-10 group opacity-0 pointer-events-none transition-opacity duration-500"
            style="left: 50%; top: 35%;"
            data-scene="arctic"
            onclick="showAnimal('Snowy Owl', 'Bubo scandiacus', 'Snowy owls can turn their heads 270 degrees to scan for prey.', 'Vulnerable', 'Arctic Tundra')">
        <span class="absolute inset-0 rounded-full bg-ocean/30 hotspot-ring"></span>
        <span class="relative flex items-center justify-center w-5 h-5 rounded-full bg-ocean shadow-gold-sm transition-transform duration-300 group-hover:scale-150">
            <span class="w-2 h-2 rounded-full bg-background"></span>
        </span>
        <span class="absolute left-1/2 -translate-x-1/2 -top-9 glass-ocean text-ocean text-xs font-semibold px-3 py-1 rounded-pill whitespace-nowrap opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            Snowy Owl
        </span>
    </button>


    {{-- ── Top-left: Scene title ── --}}
    <div class="absolute top-4 left-4 z-20 glass rounded-2xl px-5 py-4 max-w-xs">
        <span class="text-[0.6rem] text-savanna font-bold tracking-[0.2em] uppercase">Now Viewing</span>
        <h2 class="font-heading text-xl font-bold mt-1" id="sceneTitle">African Savanna</h2>
        <p class="text-muted text-xs mt-1">Click the glowing hotspots to discover wildlife</p>
    </div>


    {{-- ── Bottom-center: Habitat switch pills ── --}}
    <div class="absolute bottom-6 left-1/2 -translate-x-1/2 z-20 glass rounded-2xl p-1.5 flex items-center gap-1">
        <button class="habitat-pill px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 cursor-pointer border-none gradient-gold text-background shadow-gold-sm"
                onclick="switchHabitat('savanna', this)" id="pill-savanna">
            🦁 Savanna
        </button>
        <button class="habitat-pill px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 cursor-pointer border-none bg-transparent text-muted hover:text-foreground hover:bg-white/5"
                onclick="switchHabitat('rainforest', this)" id="pill-rainforest">
            🌿 Rainforest
        </button>
        <button class="habitat-pill px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-300 cursor-pointer border-none bg-transparent text-muted hover:text-foreground hover:bg-white/5"
                onclick="switchHabitat('arctic', this)" id="pill-arctic">
            🐻‍❄️ Arctic
        </button>
    </div>


    {{-- ── Right-side: Animal Info Panel ── --}}
    <div class="absolute top-4 right-4 z-30 w-80 max-w-[90vw] glass-heavy rounded-2xl p-5 translate-x-[120%] transition-transform duration-500 ease-[cubic-bezier(0.16,1,0.3,1)]"
         id="infoPanel">

        {{-- Close --}}
        <button class="absolute top-3 right-3 w-7 h-7 rounded-lg flex items-center justify-center glass text-muted hover:text-foreground transition-colors duration-300 cursor-pointer border-none text-sm"
                onclick="closePanel()">✕</button>

        {{-- Status badge --}}
        <span class="inline-block glass-savanna text-savanna text-[0.65rem] font-semibold px-3 py-1 rounded-pill tracking-wide uppercase mb-3"
              id="panelStatus">—</span>

        {{-- Name --}}
        <h3 class="font-heading text-xl font-bold mb-0.5" id="panelName">—</h3>
        <p class="text-muted italic text-sm mb-4" id="panelLatin">—</p>

        {{-- Divider --}}
        <div class="h-px bg-border mb-4"></div>

        {{-- Fun fact --}}
        <div class="glass-card rounded-card p-4 mb-4">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-savanna text-sm">💡</span>
                <span class="text-[0.65rem] text-savanna font-bold tracking-[0.15em] uppercase">Did You Know?</span>
            </div>
            <p class="text-foreground text-sm leading-relaxed" id="panelFact">—</p>
        </div>

        {{-- Habitat label --}}
        <div class="glass-light rounded-xl p-3 mb-4 flex items-center gap-3">
            <span class="text-lg">📍</span>
            <div>
                <div class="text-[0.6rem] text-muted uppercase tracking-widest">Current Habitat</div>
                <div class="text-sm font-semibold" id="panelHabitat">—</div>
            </div>
        </div>

        {{-- Action --}}
        <a href="/animal"
           class="inline-flex items-center justify-center gap-2 w-full gradient-gold text-background font-bold text-sm py-3 rounded-xl shadow-gold-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-gold-md">
            View Full Profile →
        </a>
    </div>

</div>

@push('scripts')
<script>
    // ── Habitat names for the title
    const habitatNames = {
        savanna: 'African Savanna',
        rainforest: 'Tropical Rainforest',
        arctic: 'Arctic Tundra'
    };

    let currentHabitat = 'savanna';

    // ── Switch habitat scene ──
    function switchHabitat(targetId, btn) {
        if (targetId === currentHabitat) return;
        currentHabitat = targetId;

        // Close info panel
        closePanel();

        // Switch background scenes
        document.querySelectorAll('.habitat-scene').forEach(function(scene) {
            if (scene.id === 'scene-' + targetId) {
                scene.classList.remove('opacity-0', 'z-0');
                scene.classList.add('opacity-100', 'z-[1]');
            } else {
                scene.classList.remove('opacity-100', 'z-[1]');
                scene.classList.add('opacity-0', 'z-0');
            }
        });

        // Show/hide hotspots for active scene
        document.querySelectorAll('.hotspot').forEach(function(h) {
            if (h.getAttribute('data-scene') === targetId) {
                h.classList.remove('opacity-0', 'pointer-events-none');
                h.classList.add('opacity-100');
            } else {
                h.classList.remove('opacity-100');
                h.classList.add('opacity-0', 'pointer-events-none');
            }
        });

        // Update pills
        document.querySelectorAll('.habitat-pill').forEach(function(pill) {
            pill.classList.remove('gradient-gold', 'text-background', 'shadow-gold-sm');
            pill.classList.add('bg-transparent', 'text-muted');
        });
        if (btn) {
            btn.classList.remove('bg-transparent', 'text-muted');
            btn.classList.add('gradient-gold', 'text-background', 'shadow-gold-sm');
        }

        // Update title
        document.getElementById('sceneTitle').textContent = habitatNames[targetId] || targetId;
    }

    // ── Show animal info card ──
    function showAnimal(name, latin, fact, status, habitat) {
        document.getElementById('panelName').textContent    = name;
        document.getElementById('panelLatin').textContent   = latin;
        document.getElementById('panelFact').textContent    = fact;
        document.getElementById('panelStatus').textContent  = status;
        document.getElementById('panelHabitat').textContent = habitat;

        // Slide panel in
        document.getElementById('infoPanel').style.transform = 'translateX(0)';
    }

    // ── Close info panel ──
    function closePanel() {
        document.getElementById('infoPanel').style.transform = 'translateX(120%)';
    }

    // ── Keyboard: Escape closes panel ──
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closePanel();
    });
</script>
@endpush

@endsection
