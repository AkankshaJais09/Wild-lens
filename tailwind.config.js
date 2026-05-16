/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
    ],
    theme: {
        extend: {
            /* ── Wild Lens Color Palette ── */
            colors: {
                background: '#0A0E0B',
                foreground: '#F2F0E8',
                muted: '#8A8F85',
                savanna: {
                    DEFAULT: '#D4A847',
                    light: '#E2C06A',
                    dark: '#B8902E',
                },
                jungle: {
                    DEFAULT: '#3DBE6E',
                    light: '#5DD98A',
                    dark: '#2A9B52',
                },
                ocean: {
                    DEFAULT: '#2D7DD2',
                    light: '#4E9AE8',
                    dark: '#1D5FA6',
                },
                card: '#111612',
                'card-hover': '#1A201C',
                border: 'rgba(212, 168, 71, 0.12)',
            },

            /* ── Typography ── */
            fontFamily: {
                heading: ['"Playfair Display"', 'serif'],
                body: ['"Outfit"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            fontSize: {
                'display': ['clamp(2.5rem, 6vw, 5rem)', { lineHeight: '1.1', fontWeight: '900' }],
                'hero': ['clamp(2rem, 4.5vw, 3.5rem)', { lineHeight: '1.15', fontWeight: '900' }],
                'section': ['clamp(1.8rem, 3.5vw, 2.75rem)', { lineHeight: '1.2', fontWeight: '700' }],
                'tag': ['0.75rem', { lineHeight: '1', letterSpacing: '0.12em', fontWeight: '600' }],
            },

            /* ── Spacing & Radius ── */
            borderRadius: {
                'card': '16px',
                'habitat': '20px',
                'pill': '100px',
                'glass': '14px',
            },

            /* ── Box Shadows ── */
            boxShadow: {
                'gold-sm': '0 4px 20px rgba(212, 168, 71, 0.2)',
                'gold-md': '0 4px 24px rgba(212, 168, 71, 0.3)',
                'gold-lg': '0 8px 32px rgba(212, 168, 71, 0.45)',
                'card': '0 20px 60px rgba(0, 0, 0, 0.4)',
                'habitat': '0 24px 80px rgba(0, 0, 0, 0.5)',
                'glass': '0 8px 32px rgba(0, 0, 0, 0.3)',
            },

            /* ── Transitions ── */
            transitionTimingFunction: {
                'smooth': 'cubic-bezier(0.16, 1, 0.3, 1)',
                'bounce-soft': 'cubic-bezier(0.34, 1.56, 0.64, 1)',
            },
            transitionDuration: {
                '400': '400ms',
                '600': '600ms',
                '800': '800ms',
            },

            /* ── Backdrop Blur ── */
            backdropBlur: {
                'glass': '20px',
                'glass-heavy': '32px',
            },

            /* ── Animations ── */
            keyframes: {
                'fade-in-up': {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'pulse-dot': {
                    '0%, 100%': { opacity: '0.4' },
                    '50%': { opacity: '1' },
                },
                'float-particle': {
                    '0%': { opacity: '0', transform: 'translateY(100vh) scale(0)' },
                    '20%': { opacity: '0.6' },
                    '80%': { opacity: '0.4' },
                    '100%': { opacity: '0', transform: 'translateY(-20vh) scale(1.5)' },
                },
                'scroll-pulse': {
                    '0%': { opacity: '0.2', height: '20px' },
                    '50%': { opacity: '1', height: '40px' },
                    '100%': { opacity: '0.2', height: '20px' },
                },
            },
            animation: {
                'fade-in-up': 'fade-in-up 0.8s cubic-bezier(0.16, 1, 0.3, 1) both',
                'fade-in': 'fade-in 1s ease both',
                'pulse-dot': 'pulse-dot 2s infinite',
                'float-particle': 'float-particle 8s infinite ease-in-out',
                'scroll-pulse': 'scroll-pulse 2s infinite',
            },
        },
    },
    plugins: [],
};
