import { defineCollection, z } from 'astro:content';

const caseStudies = defineCollection({
  type: 'content',
  schema: z.object({
    title: z.string(),
    summary: z.string(),
    status: z.enum(['published', 'in_progress']).default('published'),
    location: z.string().optional(),
    heroImage: z
      .object({
        src: z.string(),
        alt: z.string()
      })
      .optional(),
    tags: z.array(z.string()).default([]),
    publishedAt: z.string().optional()
  })
});

export const collections = {
  'case-studies': caseStudies
};


