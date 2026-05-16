{{-- ═══════════════════════════════════════════════════════
     Component: Navbar — Cinematic Glassmorphism
     Usage:     <x-navbar />  or  <x-navbar transparent />
     ═══════════════════════════════════════════════════════ --}}

@props(['transparent' => false])

<nav id="mainNav"
     class="fixed top-0 inset-x-0 z-50 glass transition-all duration-400 ease-smooth
            px-6 py-4 flex items-center justify-between
            {{ $transparent ? 'bg-transparent border-transparent backdrop-blur-none' : '' }}"
     data-transparent="{{ $transparent ? 'true' : 'false' }}">

    {{-- ── Logo ── --}}
    <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline group" id="navLogo">
        <span class="w-11 h-11 rounded-xl gradient-gold flex items-center justify-center text-xl
                     shadow-gold-sm transition-transform duration-300 ease-smooth
                     group-hover:-rotate-6 group-hover:scale-105">
            🔭
        </span>
        <span class="font-heading text-2xl font-bold text-gradient-gold">
            Wild Lens
        </span>
    </a>

    {{-- ── Desktop Links ── --}}
    <ul class="hidden md:flex items-center gap-1 list-none" id="navLinks">
        @php
            $links = [
                ['url' => '/',          'match' => '/',       'label' => 'Home',         'id' => 'navHome'],
                ['url' => '/tour',      'match' => 'tour',    'label' => 'Virtual Tour', 'id' => 'navTour'],
                ['url' => '/habitats',  'match' => 'habitats','label' => 'Habitats',     'id' => 'navHabitats'],
                ['url' => '/animal',    'match' => 'animal*', 'label' => 'Animals',      'id' => 'navAnimals'],
                ['url' => '/auth',      'match' => 'auth',    'label' => 'Sign In',      'id' => 'navAuth'],
            ];
        @endphp

        @foreach ($links as $link)
            <li>
                <a href="{{ url($link['url']) }}"
                   id="{{ $link['id'] }}"
                   class="relative px-4 py-2 rounded-lg text-sm font-medium tracking-wide
                          transition-all duration-300
                          {{ request()->is($link['match']) 
                              ? 'text-savanna bg-savanna/10' 
                              : 'text-muted hover:text-savanna hover:bg-savanna/[0.06]' }}">
                    {{ $link['label'] }}
                    {{-- Underline indicator --}}
                    <span class="absolute bottom-0.5 left-1/2 -translate-x-1/2 h-0.5 rounded-full bg-savanna
                                 transition-all duration-300
                                 {{ request()->is($link['match']) ? 'w-5' : 'w-0' }}
                                 group-hover:w-5"></span>
                </a>
            </li>
        @endforeach
    </ul>

    {{-- ── Mobile Toggle ── --}}
    <button id="navToggle"
            class="flex md:hidden flex-col gap-[5px] p-1 bg-transparent border-none cursor-pointer z-[1001]"
            aria-label="Toggle navigation">
        <span class="nav-bar w-6 h-0.5 bg-foreground rounded-full transition-all duration-300"></span>
        <span class="nav-bar w-6 h-0.5 bg-foreground rounded-full transition-all duration-300"></span>
        <span class="nav-bar w-6 h-0.5 bg-foreground rounded-full transition-all duration-300"></span>
    </button>

    {{-- ── Mobile Menu Overlay ── --}}
    <div id="mobileMenu"
         class="fixed inset-0 z-[999] glass-heavy flex flex-col items-center justify-center gap-6
                translate-x-full transition-transform duration-500 ease-smooth md:hidden">

        @foreach ($links as $link)
            <a href="{{ url($link['url']) }}"
               class="mobile-link text-xl font-semibold tracking-wide px-8 py-3 rounded-xl
                      transition-all duration-300
                      {{ request()->is($link['match'])
                          ? 'text-savanna bg-savanna/10'
                          : 'text-muted hover:text-savanna hover:bg-savanna/[0.06]' }}">
                {{ $link['label'] }}
            </a>
        @endforeach
    </div>
</nav>

{{-- ── Navbar Script ── --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const nav      = document.getElementById('mainNav');
        const toggle   = document.getElementById('navToggle');
        const mobile   = document.getElementById('mobileMenu');
        const bars     = toggle.querySelectorAll('.nav-bar');
        const isTransparent = nav.dataset.transparent === 'true';

        // Scroll: shrink + solidify
        window.addEventListener('scroll', () => {
            const scrolled = window.scrollY > 40;
            nav.classList.toggle('py-2', scrolled);
            nav.classList.toggle('py-4', !scrolled);

            if (isTransparent) {
                nav.classList.toggle('bg-transparent', !scrolled);
                nav.classList.toggle('backdrop-blur-none', !scrolled);
                nav.classList.toggle('border-transparent', !scrolled);
                nav.classList.toggle('glass', scrolled);
            }
        });

        // Mobile toggle
        let open = false;
        toggle.addEventListener('click', () => {
            open = !open;
            mobile.classList.toggle('translate-x-full', !open);
            mobile.classList.toggle('translate-x-0', open);

            // Animate hamburger → X
            bars[0].style.transform = open ? 'rotate(45deg) translate(4px, 4px)' : '';
            bars[1].style.opacity   = open ? '0' : '1';
            bars[2].style.transform = open ? 'rotate(-45deg) translate(4px, -4px)' : '';
        });

        // Close on link click
        mobile.querySelectorAll('.mobile-link').forEach(a =>
            a.addEventListener('click', () => {
                open = false;
                mobile.classList.add('translate-x-full');
                mobile.classList.remove('translate-x-0');
                bars[0].style.transform = '';
                bars[1].style.opacity   = '1';
                bars[2].style.transform = '';
            })
        );

        // Hover glow on desktop links
        document.querySelectorAll('#navLinks a').forEach(link => {
            link.addEventListener('mouseenter', () => {
                link.querySelector('span')?.classList.add('w-5');
            });
            link.addEventListener('mouseleave', () => {
                if (!link.classList.contains('text-savanna')) {
                    link.querySelector('span')?.classList.remove('w-5');
                }
            });
        });
    });
</script>
