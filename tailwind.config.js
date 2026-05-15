import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Filament/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                mahreen: {
                    bg: '#FAF7F2',
                    primary: '#C98F8F',
                    secondary: '#E8D8CC',
                    text: '#2B2623',
                    gold: '#C7A76C',
                    white: '#FFFFFF',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
