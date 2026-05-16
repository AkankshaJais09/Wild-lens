<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Wild Lens') — Cinematic Virtual Zoo</title>
    <meta name="description" content="@yield('meta_description', 'Explore wildlife like never before with immersive virtual tours and rich animal profiles.')">

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&display=swap" rel="stylesheet">

    {{-- Vite / Tailwind --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page-specific head --}}
    @stack('head')
</head>

<body class="bg-background text-foreground font-body antialiased overflow-x-hidden">

    {{-- ── Navbar ── --}}
    <x-navbar />

    {{-- ── Page Content ── --}}
    <main class="min-h-screen pt-20">
        @yield('content')
    </main>

    {{-- ── Footer ── --}}
    <x-footer />

    {{-- ── Global Scripts ── --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

            document.querySelectorAll('[data-animate]').forEach(el => observer.observe(el));
        });
    </script>

    {{-- Page-specific scripts --}}
    @stack('scripts')
</body>
</html>
