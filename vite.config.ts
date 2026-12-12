import { defineConfig } from 'vite';

export default defineConfig({
  base: './',
  build: {
    rollupOptions: {
      input: [
        'index.html',
        'about.html',
        'accommodation.html',
        'contact.html',
        'donate.html',
        'farm-school.html',
        'health-centre-facilities.html',
        'health-centre-overview.html',
        'health-centre-people.html',
        'health-centre-services.html',
        'health-centre.html',
        'media.html',
        'news.html',
        'organisations-audible-voices.html',
        'organisations-gfdi.html',
        'organisations-involve.html',
        'organisations-values.html',
        'organisations.html',
        'partners.html',
      ],
    },
  },
});
