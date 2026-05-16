@extends('layouts.app')

@section('title', 'Dashboard')
@section('meta_description', 'Wild Lens admin dashboard — manage animals, monitor habitats, and track conservation status.')

@section('content')

@php
    $stats = [
        ['icon'=>'🐾','label'=>'Total Species','value'=>'124','change'=>'+3 this week','up'=>true],
        ['icon'=>'🌍','label'=>'Active Habitats','value'=>'6','change'=>'All monitored','up'=>true],
        ['icon'=>'🛡️','label'=>'Endangered','value'=>'18','change'=>'-2 from last month','up'=>false],
        ['icon'=>'👁️','label'=>'Tour Views','value'=>'52.4K','change'=>'+12% this month','up'=>true],
    ];

    $animals = [
        ['name'=>'Bengal Tiger','latin'=>'Panthera tigris','habitat'=>'Tropical Forest','status'=>'Endangered','pop'=>'4,500','img'=>'https://images.unsplash.com/photo-1561731216-c3a4d99437d5?w=80&h=80&fit=crop'],
        ['name'=>'African Lion','latin'=>'Panthera leo','habitat'=>'African Savanna','status'=>'Vulnerable','pop'=>'23,000','img'=>'https://images.unsplash.com/photo-1614027164847-1b28cfe1df60?w=80&h=80&fit=crop'],
        ['name'=>'Polar Bear','latin'=>'Ursus maritimus','habitat'=>'Arctic Tundra','status'=>'Vulnerable','pop'=>'26,000','img'=>'https://images.unsplash.com/photo-1589656966895-2f33e7653819?w=80&h=80&fit=crop'],
        ['name'=>'Sea Turtle','latin'=>'Chelonia mydas','habitat'=>'Coral Reef','status'=>'Endangered','pop'=>'85,000','img'=>'https://images.unsplash.com/photo-1591025207163-942350e47db2?w=80&h=80&fit=crop'],
        ['name'=>'Red Panda','latin'=>'Ailurus fulgens','habitat'=>'Bamboo Forest','status'=>'Endangered','pop'=>'10,000','img'=>'https://images.unsplash.com/photo-1527118732049-c88155f2107c?w=80&h=80&fit=crop'],
        ['name'=>'Snow Leopard','latin'=>'Panthera uncia','habitat'=>'Alpine','status'=>'Vulnerable','pop'=>'4,000','img'=>'https://images.unsplash.com/photo-1456926631375-92c8ce872def?w=80&h=80&fit=crop'],
    ];

    $statusClasses = [
        'Endangered'    => 'bg-red-500/15 text-red-400 border-red-500/25',
        'Vulnerable'    => 'bg-amber-500/15 text-amber-400 border-amber-500/25',
        'Near Threatened'=> 'bg-yellow-500/15 text-yellow-400 border-yellow-500/25',
        'Least Concern' => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/25',
    ];

    $sidebarLinks = [
        ['icon'=>'📊','label'=>'Overview','active'=>true],
        ['icon'=>'🐾','label'=>'Animals','active'=>false],
        ['icon'=>'🌍','label'=>'Habitats','active'=>false],
        ['icon'=>'🎬','label'=>'Tours','active'=>false],
        ['icon'=>'📷','label'=>'Gallery','active'=>false],
        ['icon'=>'👤','label'=>'Users','active'=>false],
        ['icon'=>'⚙️','label'=>'Settings','active'=>false],
    ];

    $activity = [
        ['text'=>'Bengal Tiger profile updated','time'=>'2 min ago','icon'=>'✏️'],
        ['text'=>'New habitat "Bamboo Forest" added','time'=>'1 hour ago','icon'=>'🌿'],
        ['text'=>'Conservation report exported','time'=>'3 hours ago','icon'=>'📄'],
        ['text'=>'Arctic Tundra tour republished','time'=>'5 hours ago','icon'=>'🎬'],
    ];
@endphp

<div class="flex min-h-[calc(100vh-5rem)] -mt-20 pt-20">

    {{-- ═══ SIDEBAR ═══ --}}
    <aside class="hidden lg:flex flex-col w-64 flex-shrink-0
                  bg-card border-r border-border px-4 py-6 sticky top-20 h-[calc(100vh-5rem)]
                  overflow-y-auto" id="sidebar">

        {{-- User --}}
        <div class="flex items-center gap-3 px-3 mb-8">
            <div class="w-10 h-10 rounded-full gradient-gold flex items-center justify-center
                        text-background font-bold text-sm shadow-gold-sm">WL</div>
            <div>
                <div class="text-sm font-semibold">Admin User</div>
                <div class="text-[0.65rem] text-muted">admin@wildlens.com</div>
            </div>
        </div>

        {{-- Nav links --}}
        <nav class="flex-1 space-y-1">
            <div class="text-[0.6rem] text-muted font-bold tracking-[0.2em] uppercase px-3 mb-3">Main</div>
            @foreach ($sidebarLinks as $link)
                <a href="#"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                          transition-all duration-300
                          {{ $link['active']
                              ? 'bg-savanna/10 text-savanna border border-savanna/15'
                              : 'text-muted hover:text-foreground hover:bg-white/[0.03] border border-transparent' }}">
                    <span class="text-base">{{ $link['icon'] }}</span>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Bottom --}}
        <div class="glass-card rounded-xl p-4 mt-4">
            <div class="text-xs font-semibold mb-1">🔭 Wild Lens Pro</div>
            <p class="text-[0.65rem] text-muted leading-relaxed mb-3">
                Unlock analytics, bulk export & API access.
            </p>
            <button class="w-full py-2 rounded-lg gradient-gold text-background text-xs font-bold
                           shadow-gold-sm transition-all duration-300 border-none cursor-pointer
                           hover:shadow-gold-md hover:-translate-y-0.5">
                Upgrade
            </button>
        </div>
    </aside>

    {{-- ═══ MAIN CONTENT ═══ --}}
    <main class="flex-1 overflow-x-hidden">

        {{-- ── Top bar ── --}}
        <div class="sticky top-20 z-20 glass px-6 py-3 flex items-center justify-between border-b border-border">
            <div>
                <h1 class="font-heading text-xl font-bold">Dashboard</h1>
                <p class="text-muted text-xs">Welcome back, Admin. Here's your wildlife overview.</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="glass w-9 h-9 rounded-xl flex items-center justify-center
                               text-muted text-sm transition-all duration-300 border-none cursor-pointer
                               hover:text-foreground hover:border-savanna/20">🔔</button>
                <button class="glass w-9 h-9 rounded-xl flex items-center justify-center
                               text-muted text-sm transition-all duration-300 border-none cursor-pointer
                               hover:text-foreground hover:border-savanna/20">🔍</button>
            </div>
        </div>

        <div class="p-6 lg:p-8 space-y-8">

            {{-- ── Stat cards ── --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4" data-animate>
                @foreach ($stats as $i => $s)
                    <div class="glass-card rounded-card p-5
                                transition-all duration-400 ease-smooth
                                hover:-translate-y-1 hover:border-savanna/25 hover:shadow-card"
                         style="animation-delay:{{ $i * 80 }}ms;">
                        <div class="flex items-center justify-between mb-4">
                            <span class="w-10 h-10 rounded-xl bg-savanna/10 border border-savanna/15
                                         flex items-center justify-center text-lg">{{ $s['icon'] }}</span>
                            <span class="text-[0.6rem] font-semibold px-2 py-0.5 rounded-pill
                                         {{ $s['up'] ? 'bg-emerald-500/15 text-emerald-400' : 'bg-red-500/15 text-red-400' }}">
                                {{ $s['change'] }}
                            </span>
                        </div>
                        <div class="text-muted text-xs uppercase tracking-widest mb-1">{{ $s['label'] }}</div>
                        <div class="font-heading text-3xl font-black text-gradient-gold">{{ $s['value'] }}</div>
                    </div>
                @endforeach
            </div>

            {{-- ── Animals table + Quick add ── --}}
            <div class="grid grid-cols-1 xl:grid-cols-[1fr_360px] gap-6">

                {{-- Table --}}
                <div class="glass-card rounded-card overflow-hidden" data-animate>
                    <div class="flex items-center justify-between px-6 py-4 border-b border-border">
                        <div>
                            <h2 class="font-heading text-lg font-bold">Species Directory</h2>
                            <p class="text-muted text-xs mt-0.5">{{ count($animals) }} animals registered</p>
                        </div>
                        <a href="{{ url('/animal') }}"
                           class="text-savanna text-xs font-semibold hover:opacity-70 transition-opacity">
                            View All →
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-border text-left">
                                    <th class="px-6 py-3 text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase">Animal</th>
                                    <th class="px-4 py-3 text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase hidden sm:table-cell">Habitat</th>
                                    <th class="px-4 py-3 text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase">Status</th>
                                    <th class="px-4 py-3 text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase hidden md:table-cell">Population</th>
                                    <th class="px-4 py-3 text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($animals as $i => $a)
                                    <tr class="border-b border-border/50 transition-colors duration-300
                                               hover:bg-savanna/[0.03]">
                                        <td class="px-6 py-3.5">
                                            <div class="flex items-center gap-3">
                                                <img src="{{ $a['img'] }}" alt="{{ $a['name'] }}"
                                                     class="w-9 h-9 rounded-lg object-cover border border-border">
                                                <div>
                                                    <div class="font-semibold text-foreground">{{ $a['name'] }}</div>
                                                    <div class="text-[0.65rem] text-muted italic">{{ $a['latin'] }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 hidden sm:table-cell">
                                            <span class="glass-light text-xs text-muted font-medium
                                                         px-2.5 py-1 rounded-lg">
                                                {{ $a['habitat'] }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="{{ $statusClasses[$a['status']] ?? 'bg-gray-500/15 text-gray-400' }}
                                                         text-[0.6rem] font-bold px-2.5 py-1
                                                         rounded-pill tracking-wide uppercase border">
                                                {{ $a['status'] }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3.5 text-muted hidden md:table-cell">~{{ $a['pop'] }}</td>
                                        <td class="px-4 py-3.5">
                                            <button class="glass w-8 h-8 rounded-lg flex items-center justify-center
                                                           text-muted text-xs border-none cursor-pointer
                                                           transition-all duration-300
                                                           hover:text-savanna hover:border-savanna/25">
                                                ✏️
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Right column --}}
                <div class="space-y-5">

                    {{-- Quick add form --}}
                    <div class="glass-card rounded-card p-6" data-animate>
                        <div class="flex items-center gap-2 mb-5">
                            <span class="text-sm">➕</span>
                            <h3 class="font-heading text-base font-bold">Quick Add Animal</h3>
                        </div>

                        <form class="space-y-4">
                            <div>
                                <label class="block text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase mb-1.5">
                                    Animal Name</label>
                                <input type="text" placeholder="e.g. Snow Leopard"
                                       class="w-full px-3.5 py-3 rounded-xl bg-card border border-border
                                              text-foreground text-sm placeholder:text-muted/50
                                              outline-none transition-all duration-300
                                              focus:border-savanna/40 focus:shadow-gold-sm">
                            </div>
                            <div>
                                <label class="block text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase mb-1.5">
                                    Scientific Name</label>
                                <input type="text" placeholder="e.g. Panthera uncia"
                                       class="w-full px-3.5 py-3 rounded-xl bg-card border border-border
                                              text-foreground text-sm placeholder:text-muted/50
                                              outline-none transition-all duration-300
                                              focus:border-savanna/40 focus:shadow-gold-sm">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase mb-1.5">
                                        Habitat</label>
                                    <select class="w-full px-3.5 py-3 rounded-xl bg-card border border-border
                                                   text-foreground text-sm outline-none appearance-none
                                                   transition-all duration-300
                                                   focus:border-savanna/40 focus:shadow-gold-sm">
                                        <option>Savanna</option>
                                        <option>Rainforest</option>
                                        <option>Arctic</option>
                                        <option>Ocean</option>
                                        <option>Desert</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[0.6rem] text-muted font-bold tracking-[0.15em] uppercase mb-1.5">
                                        Status</label>
                                    <select class="w-full px-3.5 py-3 rounded-xl bg-card border border-border
                                                   text-foreground text-sm outline-none appearance-none
                                                   transition-all duration-300
                                                   focus:border-savanna/40 focus:shadow-gold-sm">
                                        <option>Endangered</option>
                                        <option>Vulnerable</option>
                                        <option>Near Threatened</option>
                                        <option>Least Concern</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit"
                                    class="w-full py-3 rounded-xl gradient-gold text-background
                                           font-bold text-sm shadow-gold-sm border-none cursor-pointer
                                           transition-all duration-300
                                           hover:-translate-y-0.5 hover:shadow-gold-md">
                                Add Animal →
                            </button>
                        </form>
                    </div>

                    {{-- Recent activity --}}
                    <div class="glass-card rounded-card p-6" data-animate>
                        <div class="flex items-center gap-2 mb-5">
                            <span class="text-sm">🕒</span>
                            <h3 class="font-heading text-base font-bold">Recent Activity</h3>
                        </div>
                        <div class="space-y-4">
                            @foreach ($activity as $a)
                                <div class="flex items-start gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-savanna/10 border border-savanna/15
                                                 flex items-center justify-center text-xs flex-shrink-0 mt-0.5">
                                        {{ $a['icon'] }}
                                    </span>
                                    <div>
                                        <div class="text-sm text-foreground/80 leading-snug">{{ $a['text'] }}</div>
                                        <div class="text-[0.6rem] text-muted mt-0.5">{{ $a['time'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

@endsection
