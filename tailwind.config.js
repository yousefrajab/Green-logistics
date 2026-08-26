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
                sans: ['Cairo', ...defaultTheme.fontFamily.sans],
                display: ['Almarai', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // هوية "المائدة" — دفء وكرم: الألوان الأساسية للمنصة بالكامل
                cream: {
                    DEFAULT: '#FBF6F0',
                    50: '#FEFDFB',
                    100: '#FBF6F0',
                    200: '#F3EBE0',
                    300: '#E9DBC8',
                },
                charcoal: {
                    DEFAULT: '#2A2118',
                    muted: '#6B5D4F',
                    soft: '#8C7C6A',
                },
                terracotta: {
                    50: '#FDF0E9',
                    100: '#F7E4D8',
                    200: '#ECC1A5',
                    300: '#DE9A6E',
                    400: '#D0733D',
                    500: '#C4501F',
                    600: '#A33D14',
                    700: '#7E2F10',
                    800: '#5C220C',
                    900: '#3D1608',
                },
                honey: {
                    50: '#FBF0D9',
                    100: '#F5E2B3',
                    300: '#D9A93A',
                    500: '#B8860B',
                    600: '#946C09',
                    700: '#6F5107',
                },
            },
        },
    },

    plugins: [forms],
};
