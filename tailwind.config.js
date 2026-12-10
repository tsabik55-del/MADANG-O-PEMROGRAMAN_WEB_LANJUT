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
                // Body: Plus Jakarta Sans — dirancang di Jakarta, cocok untuk
                // warung Indonesia. Bukan default Figtree/Tailwind.
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                // Display: Bricolage Grotesque untuk heading & angka besar.
                display: ['"Bricolage Grotesque"', ...defaultTheme.fontFamily.sans],
                // Data: angka pesanan, harga, label nota.
                term: ['"JetBrains Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'Consolas', 'monospace'],
            },
            colors: {
                // Merah sambal — tetap menjadi identitas utama.
                brand: {
                    50: '#FEF2F2',
                    100: '#FEE2E2',
                    200: '#FECACA',
                    300: '#FCA5A5',
                    400: '#F87171',
                    500: '#EF4444',
                    600: '#DC2626',
                    700: '#B91C1C',
                    800: '#991B1B',
                    900: '#7F1D1D',
                    950: '#450A0A',
                    DEFAULT: '#B91C1C',
                },
                // Tinta & kertas: dasar arah "nota warung".
                ink: {
                    DEFAULT: '#1B1310',
                    soft: '#4B3F39',
                    faint: '#8A7A70',
                },
                paper: {
                    DEFAULT: '#FBF7F1',
                    deep: '#F2EADF',
                    line: '#E4D8C8',
                },
                ember: {
                    DEFAULT: '#F2A007',
                    deep: '#C97E00',
                    soft: '#FDF0D5',
                },
            },
        },
    },

    plugins: [forms],
};
