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
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms, require("daisyui")],

    // Configuration des thèmes DaisyUI
    daisyui: {
        themes: [
            "light",
            "dark",
            "retro",
            "cupcake",
            "forest",
            "cyberpunk",
            "wireframe",
        ], // Liste des thèmes disponibles
        darkTheme: "dark", // thème sombre par défaut
        base: true, // applique les couleurs de base
        styled: true, // applique les styles par défaut
        utils: true, // ajoute les classes utilitaires
        prefix: "", // préfixe pour les classes (optionnel)
        logs: true, // affiche les logs dans la console
    },
};
