/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'samba': {
          brown:    '#5C3D2E',
          coffee:   '#8B5E3C',
          latte:    '#C8A882',
          cream:    '#F5ECD7',
          warm:     '#FFF8EE',
          yellow:   '#F5C842',
          dark:     '#2C1810',
        }
      },
      fontFamily: {
        'display': ['"Playfair Display"', 'serif'],
        'body':    ['"Nunito"', 'sans-serif'],
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
  ],
}