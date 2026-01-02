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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: 'rgb(var(--color-primary) / <alpha-value>)',
                secondary: 'rgb(var(--color-secondary) / <alpha-value>)',
                accent: 'rgb(var(--color-accent) / <alpha-value>)',

                success: 'rgb(var(--color-success) / <alpha-value>)',
                warning: 'rgb(var(--color-warning) / <alpha-value>)',
                danger: 'rgb(var(--color-danger) / <alpha-value>)',

                'background-light': 'rgb(var(--color-background-light) / <alpha-value>)',
                'background-dark': 'rgb(var(--color-background-dark) / <alpha-value>)',

                'neutral-light': 'rgb(var(--color-neutral-light) / <alpha-value>)',
                'neutral-dark': 'rgb(var(--color-neutral-dark) / <alpha-value>)',

                'neutral-bg': 'rgb(var(--color-neutral-bg) / <alpha-value>)',

                'neutral-text': 'rgb(var(--color-neutral-text) / <alpha-value>)',
                'neutral-text-dark': 'rgb(var(--color-neutral-text-dark) / <alpha-value>)',
                'neutral-border': 'rgb(var(--color-neutral-border) / <alpha-value>)',
                'neutral-border-dark': 'rgb(var(--color-neutral-border-dark) / <alpha-value>)',

                'border-color': 'rgb(var(--color-border-color) / <alpha-value>)',

                'text-main': 'rgb(var(--color-text-main) / <alpha-value>)',
                'text-light': 'rgb(var(--color-text-light) / <alpha-value>)',
                'text-dark': 'rgb(var(--color-text-dark) / <alpha-value>)',
                'text-muted-light': 'rgb(var(--color-text-muted-light) / <alpha-value>)',
                'text-muted-dark': 'rgb(var(--color-text-muted-dark) / <alpha-value>)',

                'border-light': 'rgb(var(--color-border-light) / <alpha-value>)',
                'border-dark': 'rgb(var(--color-border-dark) / <alpha-value>)',

                'accent-blue': 'rgb(var(--color-accent-blue) / <alpha-value>)',

                'custom-blue': 'rgb(var(--color-custom-blue) / <alpha-value>)',
                'custom-yellow': 'rgb(var(--color-custom-yellow) / <alpha-value>)',
                'custom-red': 'rgb(var(--color-custom-red) / <alpha-value>)',

                'status-paid': 'rgb(var(--color-status-paid) / <alpha-value>)',
                'status-partial': 'rgb(var(--color-status-partial) / <alpha-value>)',
                'status-unpaid': 'rgb(var(--color-status-unpaid) / <alpha-value>)',
            },
        },
    },

    plugins: [forms],
};
