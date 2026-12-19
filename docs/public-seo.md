# Public SEO pages

- /services and /services/{slug}: editorial service pages and active admin services. Admin records with a matching slug override the editorial copy. Inactive and deleted records are excluded.
- /service-categories, /industries, /blog and their detail pages: crawlable internal navigation.
- /about, /contact, /pricing, /faq, /how-we-work and additional existing public page URLs.
- /sitemap.xml and /sitemap: generated from public content. Empty/unverified portfolio, testimonial, career, team, case study and policy pages are marked noindex until approved content is published.
- Edit editorial content in config/patrozen-seo.php; existing admin services retain their SEO metadata, slug, pricing, and content fields. Keep service slugs stable.
- Contact enquiries use the existing leads table through the rate-limited instant-contact route.
- Run php artisan test --filter=PublicSeoTest after installing dependencies and migrating a test database.
- Verify production sitemap, canonical URLs, robots.txt and the enquiry flow after deployment before submitting the sitemap to Search Console.
