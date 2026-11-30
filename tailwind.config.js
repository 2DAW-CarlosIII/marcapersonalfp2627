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
                dopetrope: ['"Source Sans 3"', '"Source Sans Pro"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                dope: {
                    red: '#d52349',
                    'red-hover': '#e53359',
                    dark: '#252122',
                    'dark-hover': '#353132',
                    gray: '#827a7c',
                    text: '#5d5d5d',
                    light: '#f7f7f7',
                    footer: '#858484',
                    'footer-link': '#c5c4c4',
                },
            },
        }
    },

    plugins: [forms],
};
