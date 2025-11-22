// tailwind.config.js
import forms from '@tailwindcss/forms'
import typography from '@tailwindcss/typography'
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
        // Default body & UI text
        sans: ['Poppins', 'Helvetica', 'Arial', 'sans-serif'],
        // Heading yang tegas / judul section
        heading: ['Poppins', 'Helvetica', 'Arial', 'sans-serif'],
        // Huruf sambung (dipakai di logo brand / aksen teks)
        script: ['"Pacifico"', 'cursive'],
      },
      colors: {
        // Pink bubble gum → warna utama utama (button, accent kuat)
        primary: {
          50:  '#FFF1F7',
          100: '#FFD9EC',
          200: '#FFB3DA',
          300: '#FF8CC7',
          400: '#FF6FB8',
          soft: '#FFE3F3', // buat background lembut
          DEFAULT: '#FF6FB8',
          dark: '#E05296',
        },

        // Biru bubble gum → warna utama kedua (badge, link, secondary CTA)
        secondary: {
          50:  '#EDF4FF',
          100: '#D8E7FF',
          200: '#B7CEFF',
          300: '#8DAFFF',
          400: '#5E8CFF',
          soft: '#E3EDFF',
          DEFAULT: '#5E8CFF',
          dark: '#2F63D6',
        },

        // Aksen status (success / warning / error) tetap disiapin
        redbrand: {
          soft: '#FEE2E2',
          DEFAULT: '#EF4444',
        },
        yellowbrand: {
          soft: '#FEF3C7',
          DEFAULT: '#F59E0B',
        },
        greenbrand: {
          soft: '#DCFCE7',
          DEFAULT: '#22C55E',
        },

        // Background lembut & card
        shell: '#F9FAFB',  // background utama body
        card: '#FFFFFF',   // card / panel
      },
      boxShadow: {
        soft: '0 18px 45px rgba(15,23,42,0.08)', // shadow lembut buat card & navbar
      },
      borderRadius: {
        '2xl': '1.25rem', // sudut agak bulat, modern
      },
    },
  },
  plugins: [forms, typography, aspectRatio],
}
