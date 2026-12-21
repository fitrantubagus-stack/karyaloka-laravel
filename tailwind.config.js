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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                display: ['"Space Grotesk"', ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                canvas: '#F6F8F7',
                studio: '#EEF3F0',
                ink: '#0F172A',
                terracotta: '#A37E2C',
                rolex: {
                    deep: '#006039',
                    green: '#127749',
                    dark: '#004629',
                    gold: '#A37E2C',
                    goldLight: '#C8A550',
                    cream: '#F5F7F6',
                },
            },
        },
    },

    plugins: [forms],
};
