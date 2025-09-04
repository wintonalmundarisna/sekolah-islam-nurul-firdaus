/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        extend: {
            fontFamily: {
                outfit: ["Outfit", "sans-serif"],
                titanone: ["TitanOne", "sans-serif"],
            },
            colors: {
                primary: "#4CAF50", // Hijau → warna utama brand
                secondary: "#8E7CC3", // Ungu → warna aksen
                accent: "#F7A440", // Orange → CTA (call-to-action)
                neutral: "#2C2C2C", // Warna teks utama
                background: "#F5F5F5", // Background netral
                threet: "#3396D3", // Background ketiga
            },
        },
    },
    plugins: [require("daisyui"), require("flowbite/plugin")],
};

