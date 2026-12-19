# Blog management

Admin: /admin/blog (requires an active admin account). Public: /blog.

- Draft, published, scheduled (future publication date), archived articles; private saved preview.
- Stable slug, Markdown content, excerpt, image upload, alt attribute, category and tag links; SEO title, description, focus keyword and noindex control.
- Public listing, search and pagination; BlogPosting schema and canonical URL. Only published, indexable articles enter XML sitemap. Category, tag, search pages are noindex.
- Legacy editorial articles keep their original URLs and remain available until managed through the explicit import action. Import copies the existing guide to the editor as published.
- Publishing is checked at request time; no cron needed. Date inputs are IST.
- Archive hides article without deleting the row. No bulk deletion is included.

## Deployment

Use the normal tested release process, back up the database first and review pending migrations. Run the new additive blog migration (no existing data changes):
```bash
php artisan migrate:status
php artisan migrate --path=database/migrations/2026_12_19_135000_create_blog_posts_table.php --force
php artisan storage:link
php artisan optimize:clear
```
The public disk must be writable by the site user and the storage link should point to the app's own storage directory. If it already exists, verify rather than overwrite. Do not run migrate:fresh or destructive migrations in production.
