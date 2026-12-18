import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                void: {
                    bg: "#07070b",
                    panel: "#0d0c14",
                    line: "#2b2540",
                    accent: "#8b6fe8",
                    text: "#d9d9e3",
                    muted: "#7d7a90",
                    akane: "#93030f",
                },
            },
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
                display: ["Orbitron", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
