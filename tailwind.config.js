import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                ink: {
                    DEFAULT: '#0a0f1a',
                    soft: '#151c2c',
                    muted: '#2a3348',
                },
                stone: {
                    DEFAULT: '#eef1f4',
                    soft: '#f7f8fa',
                },
                gold: {
                    DEFAULT: '#c9a86c',
                    bright: '#e0c48a',
                    dim: '#9a7d4a',
                },
                mist: '#6b7285',
            },
            fontFamily: {
                display: ['Syne', ...defaultTheme.fontFamily.sans],
                sans: ['Karla', ...defaultTheme.fontFamily.sans],
            },
            backgroundImage: {
                'atelier': 'radial-gradient(ellipse 80% 60% at 70% 20%, rgba(201,168,108,0.18), transparent 55%), radial-gradient(ellipse 60% 50% at 10% 80%, rgba(42,51,72,0.9), transparent 50%), linear-gradient(160deg, #0a0f1a 0%, #151c2c 55%, #0a0f1a 100%)',
                'mesh': 'linear-gradient(135deg, rgba(201,168,108,0.08) 0%, transparent 40%), linear-gradient(225deg, rgba(10,15,26,0.03) 0%, transparent 50%)',
            },
            keyframes: {
                'fade-up': {
                    '0%': { opacity: '0', transform: 'translateY(18px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'shimmer': {
                    '0%': { backgroundPosition: '200% 0' },
                    '100%': { backgroundPosition: '-200% 0' },
                },
                'soft-pulse': {
                    '0%, 100%': { opacity: '0.55' },
                    '50%': { opacity: '1' },
                },
            },
            animation: {
                'fade-up': 'fade-up 0.7s ease-out both',
                'fade-up-delay': 'fade-up 0.7s ease-out 0.15s both',
                'fade-up-late': 'fade-up 0.7s ease-out 0.3s both',
                'shimmer': 'shimmer 8s linear infinite',
                'soft-pulse': 'soft-pulse 4s ease-in-out infinite',
            },
        },
    },
    plugins: [],
};
