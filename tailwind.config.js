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
                sans: ['"Noto Sans JP"', 'Figtree', ...defaultTheme.fontFamily.sans],
                num: ['Inter', '"Noto Sans JP"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // 爽やかグリーン（UI修正 仕様書 3章）
                canvas: '#F6FAF7',    // 画面の背景（text-base と名前が重ならないように canvas）
                ink: '#1F2A24',       // 文字
                muted: '#4F5E56',     // 補足の文字
                line: '#D9E6DE',      // 枠線
                divider: '#EDF2EF',   // 区切り線
                brand: {
                    DEFAULT: '#1F7A52', // ボタン・文字（白文字が読める濃さ）
                    hover: '#165C3D',
                    chart: '#2E9E6B',   // グラフの線
                    soft: '#E9F5EE',    // 薄い背景
                    border: '#CDE6D7',
                },
                meal: {
                    DEFAULT: '#8A4A07', // 食べた量の文字
                    icon: '#B45309',
                    bar: '#F59E0B',     // 食べた量のグラフ
                    soft: '#FEF6E7',
                    border: '#F3DDB8',
                },
                danger: {
                    DEFAULT: '#B42318',
                    soft: '#FEF3F2',
                    border: '#F1C4C0',
                },
            },
        },
    },

    plugins: [forms],
};
