import defaultTheme from "tailwindcss/defaultTheme.js";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",

    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                poppins: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    10: '#FFFEFE',
                    20: '#FFD4B7',
                    30: '#FFB88A',
                    40: '#FF9D5C',
                    50: '#FF812E',
                    60: '#FF6600',
                    70: '#D65600',
                    80: '#AD4500',
                    90: '#853500',
                    100: '#5C2500',
                },
                warning: {
                    10: '#FFFEFE',
                    20: '#FFF5B7',
                    30: '#FFEEBA',
                    40: '#FFEB5C',
                    50: '#FFE12E',
                    60: '#FFD000',
                    70: '#D6B800',
                    80: '#AD9500',
                    90: '#857200',
                    100: '#5C4F00',
                },
                success: {
                    10: '#F5FFEB',
                    20: '#E3FFC0',
                    30: '#D1FF98',
                    40: '#BFFF70',
                    50: '#ADFF48',
                    60: '#8EEB1D',
                    70: '#6EC207',
                    80: '#549900',
                    90: '#3E7000',
                    100: '#274800',
                },
                error: {
                    10: '#FFDEDE',
                    20: '#FFCECE',
                    30: '#FFAFAF',
                    40: '#FF9890',
                    50: '#FF7171',
                    60: '#FA5050',
                    70: '#D22D2D',
                    80: '#A91212',
                    90: '#800000',
                    100: '#570000',
                },
                info: {
                    10: '#ECF2FF',
                    20: '#C3D5FF',
                    30: '#99B9FF',
                    40: '#709CFF',
                    50: '#4379F2',
                    60: '#2F61D0',
                    70: '#1F4BAE',
                    80: '#12388C',
                    90: '#08266A',
                    100: '#021848',
                },
                black: {
                    10: '#FFFFFF',
                    20: '#E5E5E5',
                    30: '#D1D1D1',
                    40: '#BCBCBC',
                    50: '#A8A8A8',
                    60: '#939393',
                    70: '#7F7F7F',
                    80: '#6B6B6B',
                    90: '#565656',
                    100: '#424242',
                },
            }
        },
        container: {
            center: true,
            padding: "1rem",
        },
    },
    plugins: [],
}