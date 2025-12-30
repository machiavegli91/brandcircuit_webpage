// @ts-check
import { defineConfig } from 'astro/config';

import tailwindcss from '@tailwindcss/vite';

// https://astro.build/config
export default defineConfig({
  output: 'static',
  // Used for canonical URLs + sitemap generation.
  // Set in hosting env via `SITE=https://your-domain.tld` if needed.
  site: process.env.SITE ?? 'https://brandcircuit.de',
  vite: {
    plugins: [tailwindcss()]
  }
});