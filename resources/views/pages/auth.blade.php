@extends('layouts.app')

@section('title', 'Sign In')
@section('meta_description', 'Sign in or create your Wild Lens account to save favorites, track tours, and unlock premium wildlife experiences.')

@section('content')

<div class="flex flex-col lg:flex-row min-h-[calc(100vh-5rem)] -mt-20">

    {{-- ── LEFT: Fullscreen wildlife image ── --}}
    <div class="relative hidden lg:block lg:w-1/2 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1564760055775-d63b17a55c44?w=1200&h=1600&fit=crop&q=80"
             alt="Majestic lion in the wild"
             class="absolute inset-0 w-full h-full object-cover scale-105
                    transition-transform duration-[25s] ease-linear hover:scale-110">

        {{-- Overlays --}}
        <div class="absolute inset-0 bg-gradient-to-r from-transparent to-background/90"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-background/60 via-transparent to-background/40"></div>
        <div class="absolute inset-0 overlay-radial-gold opacity-30"></div>

        {{-- Bottom quote --}}
        <div class="absolute bottom-12 left-10 right-10 z-10 animate-fade-in [animation-delay:600ms]">
            <div class="text-savanna text-3xl mb-3">❝</div>
            <blockquote class="font-heading text-xl font-bold leading-relaxed italic mb-3 max-w-md">
                In every walk with nature, one receives far more than he seeks.
            </blockquote>
            <div class="text-muted text-sm">— John Muir</div>
        </div>

        {{-- Floating brand badge --}}
        <div class="absolute top-28 left-10 z-10 animate-fade-in-up">
            <a href="{{ url('/') }}" class="flex items-center gap-3 no-underline group">
                <span class="w-11 h-11 rounded-xl gradient-gold flex items-center justify-center text-xl
                             shadow-gold-sm transition-transform duration-300 group-hover:-rotate-6">🔭</span>
                <span class="font-heading text-2xl font-bold text-gradient-gold">Wild Lens</span>
            </a>
        </div>
    </div>

    {{-- ── RIGHT: Auth form panel ── --}}
    <div class="relative flex-1 flex items-center justify-center px-6 py-28 lg:py-20 bg-background">

        {{-- Subtle radial glow --}}
        <div class="absolute inset-0 bg-radial-[ellipse_at_center] from-savanna/[0.03] to-transparent pointer-events-none"></div>

        <div class="relative w-full max-w-md animate-fade-in-up">

            {{-- Mobile brand --}}
            <div class="lg:hidden text-center mb-10">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-3 no-underline">
                    <span class="w-10 h-10 rounded-xl gradient-gold flex items-center justify-center text-lg
                                 shadow-gold-sm">🔭</span>
                    <span class="font-heading text-xl font-bold text-gradient-gold">Wild Lens</span>
                </a>
            </div>

            {{-- Heading --}}
            <div class="mb-8">
                <h1 class="font-heading text-3xl lg:text-4xl font-bold mb-2" id="authHeading">
                    Welcome Back
                </h1>
                <p class="text-muted text-sm" id="authSubtext">
                    Sign in to continue your wildlife journey.
                </p>
            </div>

            {{-- Tab switcher --}}
            <div class="glass rounded-xl p-1 flex mb-8" id="authTabs">
                <button class="auth-tab flex-1 py-2.5 rounded-lg text-sm font-semibold
                               transition-all duration-300 cursor-pointer border-none
                               gradient-gold text-background shadow-gold-sm"
                        data-tab="login" id="tabLogin">Sign In</button>
                <button class="auth-tab flex-1 py-2.5 rounded-lg text-sm font-semibold
                               transition-all duration-300 cursor-pointer border-none
                               bg-transparent text-muted hover:text-foreground"
                        data-tab="register" id="tabRegister">Create Account</button>
            </div>

            {{-- ═══ LOGIN FORM ═══ --}}
            <form class="auth-form space-y-5" id="loginForm">
                <div>
                    <label class="block text-xs text-muted font-semibold tracking-widest uppercase mb-2"
                           for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" placeholder="you@example.com"
                           class="w-full px-4 py-3.5 rounded-xl bg-card border border-border
                                  text-foreground text-sm placeholder:text-muted/50
                                  outline-none transition-all duration-300
                                  focus:border-savanna/40 focus:shadow-gold-sm focus:bg-card-hover">
                </div>
                <div>
                    <label class="block text-xs text-muted font-semibold tracking-widest uppercase mb-2"
                           for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" placeholder="••••••••"
                           class="w-full px-4 py-3.5 rounded-xl bg-card border border-border
                                  text-foreground text-sm placeholder:text-muted/50
                                  outline-none transition-all duration-300
                                  focus:border-savanna/40 focus:shadow-gold-sm focus:bg-card-hover">
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox"
                               class="w-4 h-4 rounded bg-card border-border accent-savanna">
                        <span class="text-muted text-xs">Remember me</span>
                    </label>
                    <a href="#" class="text-savanna text-xs font-semibold hover:opacity-70 transition-opacity">
                        Forgot password?
                    </a>
                </div>

                <button type="submit"
                        class="group relative w-full py-3.5 rounded-xl overflow-hidden
                               gradient-gold text-background font-bold text-sm
                               shadow-gold-sm transition-all duration-500 ease-smooth
                               hover:-translate-y-0.5 hover:shadow-gold-md
                               border-none cursor-pointer">
                    <span class="absolute inset-0 -translate-x-full bg-gradient-to-r
                                 from-transparent via-white/20 to-transparent
                                 transition-transform duration-700 group-hover:translate-x-full"></span>
                    <span class="relative">Sign In →</span>
                </button>
            </form>

            {{-- ═══ REGISTER FORM ═══ --}}
            <form class="auth-form space-y-5 hidden" id="registerForm">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-muted font-semibold tracking-widest uppercase mb-2"
                               for="regFirst">First Name</label>
                        <input type="text" id="regFirst" placeholder="Jane"
                               class="w-full px-4 py-3.5 rounded-xl bg-card border border-border
                                      text-foreground text-sm placeholder:text-muted/50
                                      outline-none transition-all duration-300
                                      focus:border-savanna/40 focus:shadow-gold-sm focus:bg-card-hover">
                    </div>
                    <div>
                        <label class="block text-xs text-muted font-semibold tracking-widest uppercase mb-2"
                               for="regLast">Last Name</label>
                        <input type="text" id="regLast" placeholder="Goodall"
                               class="w-full px-4 py-3.5 rounded-xl bg-card border border-border
                                      text-foreground text-sm placeholder:text-muted/50
                                      outline-none transition-all duration-300
                                      focus:border-savanna/40 focus:shadow-gold-sm focus:bg-card-hover">
                    </div>
                </div>
                <div>
                    <label class="block text-xs text-muted font-semibold tracking-widest uppercase mb-2"
                           for="regEmail">Email</label>
                    <input type="email" id="regEmail" placeholder="you@example.com"
                           class="w-full px-4 py-3.5 rounded-xl bg-card border border-border
                                  text-foreground text-sm placeholder:text-muted/50
                                  outline-none transition-all duration-300
                                  focus:border-savanna/40 focus:shadow-gold-sm focus:bg-card-hover">
                </div>
                <div>
                    <label class="block text-xs text-muted font-semibold tracking-widest uppercase mb-2"
                           for="regPassword">Password</label>
                    <input type="password" id="regPassword" placeholder="••••••••"
                           class="w-full px-4 py-3.5 rounded-xl bg-card border border-border
                                  text-foreground text-sm placeholder:text-muted/50
                                  outline-none transition-all duration-300
                                  focus:border-savanna/40 focus:shadow-gold-sm focus:bg-card-hover">
                </div>

                <label class="flex items-start gap-2 cursor-pointer">
                    <input type="checkbox"
                           class="w-4 h-4 mt-0.5 rounded bg-card border-border accent-savanna">
                    <span class="text-muted text-xs leading-relaxed">
                        I agree to the <a href="#" class="text-savanna hover:opacity-70">Terms</a>
                        and <a href="#" class="text-savanna hover:opacity-70">Privacy Policy</a>
                    </span>
                </label>

                <button type="submit"
                        class="group relative w-full py-3.5 rounded-xl overflow-hidden
                               gradient-gold text-background font-bold text-sm
                               shadow-gold-sm transition-all duration-500 ease-smooth
                               hover:-translate-y-0.5 hover:shadow-gold-md
                               border-none cursor-pointer">
                    <span class="absolute inset-0 -translate-x-full bg-gradient-to-r
                                 from-transparent via-white/20 to-transparent
                                 transition-transform duration-700 group-hover:translate-x-full"></span>
                    <span class="relative">Create Account →</span>
                </button>
            </form>

            {{-- Divider --}}
            <div class="flex items-center gap-4 my-7">
                <div class="flex-1 h-px bg-border"></div>
                <span class="text-muted text-[0.65rem] tracking-widest uppercase">or continue with</span>
                <div class="flex-1 h-px bg-border"></div>
            </div>

            {{-- Social login --}}
            <div class="flex gap-3">
                <button class="flex-1 flex items-center justify-center gap-2.5
                               glass rounded-xl py-3 text-sm font-medium text-foreground/80
                               transition-all duration-300 border-none cursor-pointer
                               hover:text-foreground hover:border-savanna/20 hover:bg-savanna/[0.04]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"/>
                        <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                        <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                        <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                    </svg>
                    Google
                </button>
                <button class="flex-1 flex items-center justify-center gap-2.5
                               glass rounded-xl py-3 text-sm font-medium text-foreground/80
                               transition-all duration-300 border-none cursor-pointer
                               hover:text-foreground hover:border-savanna/20 hover:bg-savanna/[0.04]">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0 0 24 12c0-6.63-5.37-12-12-12z"/>
                    </svg>
                    GitHub
                </button>
            </div>

            {{-- Footer note --}}
            <p class="text-center text-muted text-xs mt-8">
                By signing in, you agree to our
                <a href="#" class="text-savanna hover:opacity-70">Terms of Service</a>.
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const tabs     = document.querySelectorAll('.auth-tab');
        const login    = document.getElementById('loginForm');
        const register = document.getElementById('registerForm');
        const heading  = document.getElementById('authHeading');
        const subtext  = document.getElementById('authSubtext');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const isLogin = tab.dataset.tab === 'login';

                // Toggle forms
                login.classList.toggle('hidden', !isLogin);
                register.classList.toggle('hidden', isLogin);

                // Toggle tab styles
                tabs.forEach(t => {
                    const active = t === tab;
                    t.classList.toggle('gradient-gold', active);
                    t.classList.toggle('text-background', active);
                    t.classList.toggle('shadow-gold-sm', active);
                    t.classList.toggle('bg-transparent', !active);
                    t.classList.toggle('text-muted', !active);
                });

                // Update heading
                heading.textContent = isLogin ? 'Welcome Back' : 'Join Wild Lens';
                subtext.textContent = isLogin
                    ? 'Sign in to continue your wildlife journey.'
                    : 'Create an account to unlock the full experience.';

                // Animate form entrance
                const form = isLogin ? login : register;
                form.style.animation = 'none';
                form.offsetHeight; // trigger reflow
                form.style.animation = 'fade-in-up 0.4s ease both';
            });
        });
    });
</script>
@endpush

@endsection
