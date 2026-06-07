/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./public/**/*.php",
    "./public/**/*.html",
    "./frontend/**/*.php",
    "./backend/**/*.php"
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
      fontSize: {
        'h1': ['72px', { lineHeight: '60px', fontWeight: '700' }],
        'h2': ['48px', { lineHeight: '50px', fontWeight: '700' }],
        'h3': ['36px', { lineHeight: '38px', fontWeight: '600' }],
        'h4': ['18px', { lineHeight: '22px', fontWeight: '500' }],
        'paragraph': ['14px', { lineHeight: '24px' }],
      },
      colors: {
        primary: {
          DEFAULT: '#2563eb',
          light: '#3b82f6',
          dark: '#1d4ed8',
        },
      }
    },
  },
  plugins: [],
}
