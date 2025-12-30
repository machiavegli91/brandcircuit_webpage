import type { APIRoute } from 'astro';
import { getCollection } from 'astro:content';

export const prerender = true;

const STATIC_LASTMOD = '2025-12-12';

function escapeXml(value: string): string {
  return value
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&apos;');
}

function normalizePath(path: string): string {
  if (path === '/') return '/';
  return path.endsWith('/') ? path : `${path}/`;
}

export const GET: APIRoute = async ({ site }) => {
  const base = site ?? new URL(process.env.SITE ?? 'https://brandcircuit.de');

  const staticPaths = ['/', '/services', '/process', '/about', '/contact', '/call', '/case-studies'];
  const cases = await getCollection('case-studies');

  const urls: Array<{ loc: string; lastmod?: string }> = [
    ...staticPaths.map((p) => ({
      loc: new URL(normalizePath(p), base).toString(),
      lastmod: STATIC_LASTMOD
    })),
    ...cases.map((entry) => ({
      loc: new URL(normalizePath(`/case-studies/${entry.slug}`), base).toString(),
      lastmod: entry.data.publishedAt ?? STATIC_LASTMOD
    }))
  ];

  const body = `<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
${urls
  .map(
    (u) => `  <url>
    <loc>${escapeXml(u.loc)}</loc>
    <lastmod>${escapeXml(u.lastmod ?? STATIC_LASTMOD)}</lastmod>
  </url>`
  )
  .join('\n')}
</urlset>
`;

  return new Response(body, {
    headers: {
      'Content-Type': 'application/xml; charset=utf-8'
    }
  });
};


