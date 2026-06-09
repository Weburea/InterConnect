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
          DEFAULT: '#4F47E6',
          hover: '#4338CA',
          light: '#EEF2FF',
          text: '#191C1D'
        },
        secondary: {
          text: '#464555',
          DEFAULT: '#FFFFFF',
        },
        mainbg: '#F8F9FA',
        brandBorder: '#E2E8F0',
        error: '#EF4444',
        success: '#22C55E',
        warning: '#F59E0B'
      }
    },
  },
  plugins: [],
}
