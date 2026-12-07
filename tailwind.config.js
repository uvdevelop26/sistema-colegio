import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './vendor/laravel/jetstream/**/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            backgroundImage: {
                'escuela-gradiente':
                'linear-gradient(225deg, hsla(197, 100%, 63%, 1) 0%, hsla(217, 100%, 50%, 1) 100%)',
                'caja-cerrar-gradiente':
                'linear-gradient(225deg, hsla(346, 100%, 63%, 1) 0%, hsla(0, 61%, 30%, 1) 100%)',
            },
        },
    },

    plugins: [forms, typography],
};
