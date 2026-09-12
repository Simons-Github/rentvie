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
                    DEFAULT: '#222222',
                },
                brass: {
                    DEFAULT: '#B8963E',
                },
                background: '#FFFFFF',
                foreground: '#222222',
                muted: {
                    DEFAULT: '#F7F7F7',
                    foreground: '#717171',
                },
                border: '#DDDDDD',
                primary: {
                    DEFAULT: '#1F3D2B',
                    dark: '#15281C',
                    foreground: '#FFFFFF',
                },
            },
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            boxShadow: {
                card: '0 6px 16px rgba(34, 34, 34, 0.12)',
            },
        },
    },

    plugins: [forms],
};
