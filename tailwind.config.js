// tailwind.config.js
import forms from '@tailwindcss/forms'
import typography from '@tailwindcss/typography'
import lineClamp from '@tailwindcss/line-clamp'
import aspectRatio from '@tailwindcss/aspect-ratio'

export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Poppins', 'system-ui', 'sans-serif'],
        display: ['Fredoka', 'system-ui', 'sans-serif'],
      },
      colors: {
        primary: {
          soft: '#F4D6BA',
          DEFAULT: '#C47A45',
          dark: '#9E5830',
        },
        secondary: {
          soft: '#E3D9C8',
          DEFAULT: '#B59D7A',
          dark: '#8A7351',
        },
        redbrand: {
          soft: '#F9B8B0',
          DEFAULT: '#E1554E',
        },
        yellowbrand: {
          soft: '#F8E3B4',
          DEFAULT: '#D89B36',
        },
        greenbrand: {
          soft: '#D7F0DC',
          DEFAULT: '#2F9B66',
        },
        latte: {
          50: '#FDF9F4',
          100: '#F7EEE1',
          200: '#EFE0CA',
          300: '#E4CFB0',
        },
        cocoa: {
          100: '#F6E8DC',
          200: '#E4CBB5',
          300: '#CFA27C',
          400: '#B98050',
          500: '#9D6439',
          600: '#7B4C2B',
        },
        shell: '#F5F1EB',
        card: '#FFFFFF',
      },
      boxShadow: {
        soft: '0 12px 30px rgba(15,23,42,0.06)',
      },
      borderRadius: {
        '2xl': '1.25rem',
      },
    },
  },
  plugins: [forms, typography, lineClamp, aspectRatio],
}
