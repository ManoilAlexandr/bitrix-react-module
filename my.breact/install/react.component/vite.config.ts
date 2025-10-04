import { defineConfig, loadEnv } from "vite";
import react from "@vitejs/plugin-react";
import path from "path";

// https://vite.dev/config/
export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd());

    return {
        plugins: [react()],
        resolve: {
            alias: {
                "@": path.resolve(__dirname),
                "@images": path.resolve(__dirname, "src/assets/images"),
            },
        },
        base: env.VITE_PATH_TO_FILES,
        build: {
            outDir: path.resolve(__dirname, env.VITE_BUILD_OUT_DIR),
            emptyOutDir: true,
            assetsDir: "images",
            rollupOptions: {
                input: "src/main.tsx",
                output: {
                    entryFileNames: "bundle.js",
                    assetFileNames: (assetInfo) => {
                        // Получаем исходное имя файла
                        const name =
                            assetInfo.name ||
                            assetInfo.originalFileNames?.[0] ||
                            "";

                        // Все картинки (png, jpg, svg, gif) в dist/assets/images/
                        if (/\.(png|jpe?g|svg|gif|webp)$/i.test(name)) {
                            return "assets/images/[name][extname]";
                        }

                        return "[name][extname]";
                    },
                },
            },
        },
    };
});
