/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',

  content: [
    './pages/**/*.php',
    './include/**/*.php',
    './admin/**/*.php',
    './assets/css/**/*.css',
  ],

  theme: {
    extend: {
      colors: {
        gold:    { DEFAULT: '#c9922a', light: '#f0b840', dim: 'rgba(201,146,42,0.18)' },
        carbon:  { DEFAULT: '#0d0d0d', 2: '#141414', 3: '#1c1c1c' },
        cream:   '#e8dcc8',
        muted:   '#9b9b9b',
        surface: { DEFAULT: 'rgba(255,255,255,0.035)', strong: 'rgba(255,255,255,0.055)' },
        avail:   { DEFAULT: '#16a34a', bg: 'rgba(22,163,74,0.14)',  border: 'rgba(22,163,74,0.38)' },
        sold:    { DEFAULT: '#dc2626', bg: 'rgba(220,38,38,0.14)',   border: 'rgba(220,38,38,0.38)' },
      },

      fontFamily: {
        disp: ['"Bebas Neue"', 'sans-serif'],
        body: ['"DM Sans"',   'sans-serif'],
        mono: ['"DM Mono"',   'monospace'],
      },

      borderRadius: {
        card:  '10px',
        badge: '6px',
      },

      boxShadow: {
        card: '0 10px 24px rgba(0,0,0,0.24)',
        lift: '0 20px 46px rgba(0,0,0,0.36)',
        gold: '0 10px 28px rgba(201,146,42,0.25)',
      },

      transitionTimingFunction: {
        'out-expo': 'cubic-bezier(0.16, 1, 0.3, 1)',
      },

      transitionDuration: {
        320:  '320ms',
        1350: '1350ms',
      },

      aspectRatio: {
        'card-img': '16 / 9',
      },
    },
  },

  plugins: [],
};
