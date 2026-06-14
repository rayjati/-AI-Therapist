/** @type {import('tailwindcss').Config} */
export default {
  content: ["./index.html", "./src/**/*.{vue,js,ts,jsx,tsx}"],
  theme: {
    extend: {
      colors: {
        "bento-bg": "#020617",
        "bento-card": "#0f172a",
        "bento-accent": "#10b981",
      },
    },
  },
  plugins: [],
};
