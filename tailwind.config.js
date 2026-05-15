import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // InterviewPrep Ecosystem — Material 3 Dark Palette
                'surface':                  '#141218',
                'surface-dim':              '#141218',
                'surface-bright':           '#3b383e',
                'surface-container-lowest': '#0f0d13',
                'surface-container-low':    '#1d1b20',
                'surface-container':        '#211f24',
                'surface-container-high':   '#2b292f',
                'surface-container-highest':'#36343a',
                'on-surface':               '#e6e0e9',
                'on-surface-variant':       '#cbc4d2',
                'inverse-surface':          '#e6e0e9',
                'inverse-on-surface':       '#322f35',
                'outline':                  '#948e9c',
                'outline-variant':          '#494551',
                'surface-tint':             '#cfbcff',
                'surface-variant':          '#36343a',

                'primary':                  '#cfbcff',
                'on-primary':               '#381e72',
                'primary-container':        '#6750a4',
                'on-primary-container':     '#e0d2ff',
                'inverse-primary':          '#6750a4',
                'primary-fixed':            '#e9ddff',
                'primary-fixed-dim':        '#cfbcff',
                'on-primary-fixed':         '#22005d',
                'on-primary-fixed-variant': '#4f378a',

                'secondary':                '#cdc0e9',
                'on-secondary':             '#342b4b',
                'secondary-container':      '#4d4465',
                'on-secondary-container':   '#bfb2da',
                'secondary-fixed':          '#e9ddff',
                'secondary-fixed-dim':      '#cdc0e9',
                'on-secondary-fixed':       '#1f1635',
                'on-secondary-fixed-variant':'#4b4263',

                'tertiary':                 '#e7c365',
                'on-tertiary':              '#3e2e00',
                'tertiary-container':       '#c9a74d',
                'on-tertiary-container':    '#503d00',
                'tertiary-fixed':           '#ffdf93',
                'tertiary-fixed-dim':       '#e7c365',
                'on-tertiary-fixed':        '#241a00',
                'on-tertiary-fixed-variant':'#594400',

                'error':                    '#ffb4ab',
                'on-error':                 '#690005',
                'error-container':          '#93000a',
                'on-error-container':       '#ffdad6',

                'background':               '#141218',
                'on-background':            '#e6e0e9',
            },
            fontFamily: {
                sans:       ['Geist', ...defaultTheme.fontFamily.sans],
                'code-sm':  ['JetBrains Mono', 'monospace'],
                'display':  ['Geist', 'sans-serif'],
                'headline': ['Geist', 'sans-serif'],
                'body':     ['Geist', 'sans-serif'],
                'label':    ['Geist', 'sans-serif'],
            },
            fontSize: {
                'display-lg': ['48px', { lineHeight: '1.1', letterSpacing: '-0.04em', fontWeight: '700' }],
                'headline-md': ['24px', { lineHeight: '1.3', letterSpacing: '-0.02em', fontWeight: '600' }],
                'body-base': ['15px', { lineHeight: '1.6', letterSpacing: '-0.01em', fontWeight: '400' }],
                'code-sm': ['13px', { lineHeight: '1.5', letterSpacing: '0', fontWeight: '400' }],
                'label-caps': ['11px', { lineHeight: '1', letterSpacing: '0.05em', fontWeight: '600' }],
            },
            borderRadius: {
                'DEFAULT': '0.5rem',
                'xl': '0.75rem',
            },
            spacing: {
                'container-max': '1280px',
                'stack-sm': '8px',
                'stack-md': '16px',
                'stack-lg': '32px',
                'gutter': '24px',
                'margin-mobile': '16px',
                'unit': '4px',
            },
        },
    },

    plugins: [forms],
};
