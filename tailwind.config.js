/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/Filament/**/*.php',
        './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                primary:       '#6B46C1',
                'primary-hover': '#553C9A',
                secondary:     '#FFD166',
                accent:        '#06D6A0',
                'bg-dark':     '#1A1A2E',
                'bg-darker':   '#12122A',
                'card-dark':   '#2E2E4A',
                'border-dark': '#4A4A6D',
            },
            fontFamily: {
                sans: ['DM Sans', 'sans-serif'],
            },
            borderRadius: {
                DEFAULT: '0.75rem',
            },
        },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
    ],
}
