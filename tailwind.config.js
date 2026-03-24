/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                // ✨ 這邊就是你要的 Noto Sans TC
                yang: ["YangFont", "sans-serif"],
            },
        },
    },
    plugins: [],
};
