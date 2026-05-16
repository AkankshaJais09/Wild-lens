{{-- ═══════════════════════════════════════════════════════
     Component: Footer
     Usage:     <x-footer />
     ═══════════════════════════════════════════════════════ --}}

<footer class="footer-main" id="siteFooter">
    <div class="footer-grid">
        {{-- Brand column --}}
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="nav-logo" style="display:inline-flex;">
                <span class="nav-logo-icon">🔭</span>
                <span class="nav-logo-text">Wild Lens</span>
            </a>
            <p>Experience the majestic beauty of wildlife through a cinematic lens. Immersive virtual tours, rich animal profiles, and breathtaking photography — all from your screen.</p>
        </div>

        {{-- Explore --}}
        <div>
            <h4 class="footer-heading">Explore</h4>
            <ul class="footer-links">
                <li><a href="{{ url('/') }}">Home</a></li>
                <li><a href="{{ url('/tour') }}">Virtual Tour</a></li>
                <li><a href="{{ url('/habitats') }}">Habitats</a></li>
                <li><a href="{{ url('/animal') }}">Animals</a></li>
            </ul>
        </div>

        {{-- Categories --}}
        <div>
            <h4 class="footer-heading">Categories</h4>
            <ul class="footer-links">
                <li><a href="#">Big Cats</a></li>
                <li><a href="#">Primates</a></li>
                <li><a href="#">Aquatic</a></li>
                <li><a href="#">Birds of Prey</a></li>
            </ul>
        </div>

        {{-- Connect --}}
        <div>
            <h4 class="footer-heading">Connect</h4>
            <ul class="footer-links">
                <li><a href="#">About Us</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Support</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
    </div>

    {{-- Bottom bar --}}
    <div class="footer-bottom">
        <span>&copy; {{ date('Y') }} Wild Lens. Crafted with 🤎 for wildlife lovers.</span>
        <div class="footer-socials">
            <a href="#" aria-label="Instagram">📷</a>
            <a href="#" aria-label="Twitter">🐦</a>
            <a href="#" aria-label="YouTube">🎬</a>
        </div>
    </div>
</footer>

<style>
    /* ── Footer Component Styles ── */
    .footer-main{padding:4rem 2rem 2rem;background:var(--bg-secondary);border-top:1px solid var(--border-subtle);}
    .footer-grid{max-width:1200px;margin:0 auto;display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:3rem;}
    .footer-brand p{color:var(--text-secondary);font-size:.9rem;line-height:1.7;margin-top:1rem;max-width:320px;}
    .footer-heading{font-family:var(--font-heading);font-size:1rem;font-weight:700;color:var(--accent-gold);margin-bottom:1.25rem;letter-spacing:.05em;text-transform:uppercase;}
    .footer-links{list-style:none;display:flex;flex-direction:column;gap:.6rem;padding:0;margin:0;}
    .footer-links a{color:var(--text-secondary);text-decoration:none;font-size:.88rem;transition:color .3s ease,padding-left .3s ease;}
    .footer-links a:hover{color:var(--accent-gold);padding-left:4px;}
    .footer-bottom{max-width:1200px;margin:3rem auto 0;padding-top:1.5rem;border-top:1px solid var(--border-subtle);display:flex;align-items:center;justify-content:space-between;font-size:.8rem;color:var(--text-muted);}
    .footer-socials{display:flex;gap:.75rem;}
    .footer-socials a{width:36px;height:36px;border-radius:50%;background:rgba(212,168,83,0.1);border:1px solid var(--border-subtle);display:flex;align-items:center;justify-content:center;color:var(--text-secondary);text-decoration:none;font-size:.85rem;transition:all .3s ease;}
    .footer-socials a:hover{background:var(--accent-gold);color:var(--bg-primary);transform:translateY(-2px);box-shadow:0 4px 16px rgba(212,168,83,0.3);}

    @media(max-width:768px){
        .footer-grid{grid-template-columns:1fr;gap:2rem;}
        .footer-bottom{flex-direction:column;gap:1rem;text-align:center;}
    }
</style>
