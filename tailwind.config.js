import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    // Modo escuro por classe no <html> (ver resources/views/components/tema-script.blade.php).
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        // Classes de cor definidas em PHP (ex.: mapas de cor do DashboardStats).
        './app/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"IBM Plex Sans"', ...defaultTheme.fontFamily.sans],
                mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
            },
            // Identidade visual: verde-petróleo (etiqueta patrimonial) em vez do índigo padrão.
            colors: {
                // Tons neutros vêm de variáveis CSS (resources/css/app.css): no modo
                // escuro a escala inverte e todas as telas acompanham sem dark: em cada classe.
                stone: {
                    50: 'rgb(var(--c-stone-50) / <alpha-value>)',
                    100: 'rgb(var(--c-stone-100) / <alpha-value>)',
                    200: 'rgb(var(--c-stone-200) / <alpha-value>)',
                    300: 'rgb(var(--c-stone-300) / <alpha-value>)',
                    400: 'rgb(var(--c-stone-400) / <alpha-value>)',
                    500: 'rgb(var(--c-stone-500) / <alpha-value>)',
                    600: 'rgb(var(--c-stone-600) / <alpha-value>)',
                    700: 'rgb(var(--c-stone-700) / <alpha-value>)',
                    800: 'rgb(var(--c-stone-800) / <alpha-value>)',
                    900: 'rgb(var(--c-stone-900) / <alpha-value>)',
                    950: 'rgb(var(--c-stone-950) / <alpha-value>)',
                },
                brand: {
                    50: '#eef7f6',
                    100: '#d5ebe8',
                    200: '#acd6d1',
                    300: '#7bb9b3',
                    400: '#4f9993',
                    500: '#357d77',
                    600: '#296660',
                    700: '#23534f',
                    800: '#1f4441',
                    900: '#1c3a38',
                    950: '#0c2120',
                },
            },
        },
    },

    plugins: [forms],
};
