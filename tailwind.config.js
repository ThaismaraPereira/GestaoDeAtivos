import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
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
