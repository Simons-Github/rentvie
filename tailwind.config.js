import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './app/Livewire/**/*.php',
    ],

    theme: {
        extend: {
            colors: {
                pine: {
                    DEFAULT: '#1F3D2B',
                    dark: '#15281C',
                    light: '#2D5640',
                },
                brick: {
                    DEFAULT: '#9C3B32',
                    dark: '#7A2E28',
                },
                limestone: {
                    DEFAULT: '#E8E2D6',
                    light: '#F4F0E8',
                },
                ink: {
                    DEFAULT: '#1A1A18',
                },
                brass: {
                    DEFAULT: '#B8963E',
                },
            },
            fontFamily: {
                sans: ['"Source Sans 3"', ...defaultTheme.fontFamily.sans],
                serif: ['"Source Serif 4"', ...defaultTheme.fontFamily.serif],
            },
        },
    },

    plugins: [forms],
};
