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
<<<<<<< HEAD
=======
            container: {
                center: true,
                padding: "1rem",
            },
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
            fontFamily: {
                outfit: ["Outfit", "sans-serif"],
                titanone: ["TitanOne", "sans-serif"],
            },
            colors: {
<<<<<<< HEAD
                primary: "#4CAF50", // Hijau → warna utama brand
                secondary: "#8E7CC3", // Ungu → warna aksen
                accent: "#F7A440", // Orange → CTA (call-to-action)
                neutral: "#2C2C2C", // Warna teks utama
                background: "#F5F5F5", // Background netral
=======
                colorprimarywhite: "#FFFFFF",
                colorprimaryorange: "#E74C25",
                colorprimaryblack: "#0A303A",
                colorprimarytosca: "#167287",
                colorsecondorangemuda: "#FFDBD2",
                colorsecondtoscamuda: "#DFF8FF",
                colorsecondyellowtua: "#F68F29",
                colorsecondyellowmuda: "#FFEDDB",
                colorsecondgreen: "#5E9F5A",
                colorsecondgreenmuda: "#E6F9E5",
                colorsecondpurple: "#5872E0",
                colorsecondpurplemuda: "#F3DBFF",
                colorfooter: "#F3F0E9",
>>>>>>> 7f1b4c08d0899433287b123e4e6f40127643ff06
            },
        },
    },
    plugins: [require("daisyui"), require("flowbite/plugin")],
};

