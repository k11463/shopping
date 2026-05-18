import { defineConfig, loadEnv } from "vite";
import laravel from "laravel-vite-plugin";
import tailwindcss from "@tailwindcss/vite";
import vue from "@vitejs/plugin-vue";

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), "");
    const tunnelURL = env.VITE_TUNNEL_URL ?? "localhost";
    const isTunnel = tunnelURL !== "localhost";

    return {
        plugins: [
            laravel({
                input: ["resources/css/app.css", "resources/js/app.js"],
                refresh: true,
                // 告訴 Laravel 資源從哪個 URL 載入 Tunnel用
                valetTls: false,
                detectTls: false,
            }),
            vue({
                template: {
                    transformAssetUrls: {
                        base: null,
                        includeAbsolute: false,
                    },
                },
            }),
            tailwindcss(),
        ],
        resolve: {
            alias: {
                vue: "vue/dist/vue.esm-bundler.js",
            },
        },
        server: {
            watch: {
                ignored: ["**/storage/framework/views/**"],
                usePolling: true,
                interval: 500,
            },
            // 關鍵：讓瀏覽器知道要用 localhost 而不是 0.0.0.0
            host: "0.0.0.0",
            port: 5173,
            origin: isTunnel
                ? `https://${tunnelURL}` // tunnel 環境：資源從 tunnel 載入
                : "http://localhost:5173", // 本地環境：資源從 localhost 載入
            hmr: isTunnel
                ? false
                : {
                      host: "localhost",
                      protocol: "ws",
                      port: 5173,
                  },
            cors: true,
        },
    };
});
