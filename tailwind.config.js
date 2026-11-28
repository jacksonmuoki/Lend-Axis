/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
        './storage/framework/views/*.php',
    ],

    darkMode: 'class',

    theme: {
        extend: {
            fontFamily: {
                sans: ['Manrope', 'sans-serif'],
            },

            colors: {
                navy: {
                    50: '#eef3f9',
                    100: '#dce6f1',
                    500: '#315b8a',
                    600: '#1f5fa8',
                    700: '#12305a',
                    800: '#102847',
                    900: '#0b1c32',
                },

                teal: {
                    500: '#0f7c8a',
                    600: '#096773',
                },

                success: '#1f8a5b',
                warning: '#b7791f',
                danger: '#a32638',
            },

            boxShadow: {
                soft: '0 8px 24px rgba(18,48,90,.09)',
            },

            borderRadius: {
                card: '22px',
            },
        },
    },

    plugins: [],
};