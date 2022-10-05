module.exports = {
  purge: {
    enabled: true,
    layers: ["components", "utilities"],
    content: ["./inc/**/*.php"],
  },
  theme: {
    extend: {},
  },
  variants: {
    extend: {},
  },
  plugins: [
    require('tailwindcss'),
    require('autoprefixer'),
  ],
}