// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',

  app: {
    head: {
      link: [
        {
          rel: 'preconnect',
          href: 'https://fonts.googleapis.com'
        },
        {
          rel: 'preconnect',
          href: 'https://fonts.gstatic.com',
          crossorigin: 'anonymous'
        },
        {
          rel: 'stylesheet',
          href: 'https://fonts.googleapis.com/css2?family=Mulish&display=swap'
        }
      ]
    }
  },
  
  ssr: false,
  
  modules: [
    'nuxt-auth-sanctum',
    '@vueuse/nuxt',
    '@nuxtjs/tailwindcss',
  ],

  tailwindcss: {
    cssPath: '~/assets/css/main.css',
    configPath: 'tailwind.config.js',
    exposeConfig: false,
    viewer: false,
  },

  sanctum: {
    baseUrl: process.env.NUXT_PUBLIC_API_BASE_URL || 'http://localhost',
    origin: process.env.NUXT_PUBLIC_APP_URL || 'http://localhost',
    
    mode: 'cookie',
    
    endpoints: {
      csrf: '/sanctum/csrf-cookie',
      login: '/api/auth/login',
      logout: '/api/auth/logout',
      user: '/api/auth/me',
    },

    redirect: {
      keepRequestedRoute: false,
      onLogin: false,
      onLogout: false,
      onAuthOnly: false,
      onGuestOnly: false,
    },

    globalMiddleware: {
      enabled: false,
      allow404WithoutAuth: true,
    },
  },

  runtimeConfig: {
    public: {
      apiBaseUrl: process.env.NUXT_PUBLIC_API_BASE_URL || 'http://localhost',
      appUrl: process.env.NUXT_PUBLIC_APP_URL || 'http://localhost',
    },
  },

  typescript: {
    strict: true,
    typeCheck: false,
  },

  devtools: { 
    enabled: false
  },

  imports: {
    dirs: ['types/**/*.ts', 'schemas/**/*.ts'],
  },

  components: [
    {
      path: '~/components',
      pathPrefix: false,
    },
  ],

  css: ['~/assets/css/main.css'],
})