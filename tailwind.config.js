import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            'cppts-primary': '#F4F7F6',   // Light Background
            'cppts-secondary': '#FFFFFF', // White Card/Header
            'cppts-accent': '#FF8200',    // Orange
            'cppts-light': '#222222',     // Dark Text (Semantic drift accepted for now)
            'cppts-blue': '#0056A3',      // Added explicit Blue for brand usage if needed
        },
    },

    plugins: [forms],
};
