/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  darkMode: 'class',
  theme: {
    extend: {
      fontFamily: {JetBrains_Mono: "JetBrains Mono", inter:"Inter"}
    },
    colors:{
      black: "#020114",
      white: "#ffffff",
      normalBlue: "#0A4ddc",
      darkBlue: "#09062c",
      lightBlue: "#eff3f8",
      border: "#09062c",
      footerBorderClr: "#4f4f4f",
      borderPrimary: "#D0D5DD",
      textSecondary: "#344054",
      borderSecondary: "#C9C9C9",
    }
  },
  plugins: [],
}