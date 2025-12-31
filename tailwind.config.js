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
            colors: {
                'brand-pastel': '#FFF7ED', // Orange-50 (Cream Background) - 60%
                'brand-maroon': '#881337', // Rose-900 (Deep Elegant Maroon) - 30%
                'brand-yellow': '#F59E0B', // Amber-500 (Gold Accent) - 10%
                'brand-gold': '#FBBF24',   // Amber-400 (Lighter Gold)
            },
        },
    },

    plugins: [forms],
};
