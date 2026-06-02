import tailwindcss from "@tailwindcss/vite";

export default defineNuxtConfig({
  srcDir: "app/",

  css: ["~/assets/css/main.css"],

  compatibilityDate: "2025-07-15",

  devtools: {
    enabled: true,
  },

  modules: ["@pinia/nuxt"],

  vite: {
    plugins: [tailwindcss()],
  },

  runtimeConfig: {
    public: {
      apiBaseUrl: process.env.NUXT_PUBLIC_API_BASE_URL || "http://localhost:9001/api",
    },
  },
});
