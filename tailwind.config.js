import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const brand = {
    50: '#f0f9ec',
    100: '#dcf0d3',
    200: '#bce3ab',
    300: '#92d078',
    400: '#6bbb4a',
    500: '#4caf30',
    600: '#3a8f24',
    700: '#2e711f',
    800: '#27591c',
    900: '#0f3d17',
};

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: { brand, indigo: brand },
            fontFamily: {
                sans: ['Noto Sans Bengali', 'Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
