import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/View/Componentaries/**/*.php',
        './vendor/laravel/laravel-breeze/**/*.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                // Definindo nossos padrões customizados
                titulo: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
                corpo: ['"Poppins"', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
