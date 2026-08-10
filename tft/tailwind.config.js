/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './*.php',
    './inc/**/*.php',
    './template-parts/**/*.php',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        display: ['Sora', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      colors: {
        tft: {
          slate: '#0f172a',
          navy: '#1e293b',
          steel: '#64748b',
          gold: '#a66b1f',
          pale: '#faf3e7',
        },
      },
    },
  },
  plugins: [],
};
