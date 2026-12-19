# Project planning library

- 25 service topics, 20 industry contexts and 6 planning outputs provide exactly 3,000 individual leaf URLs.
- Example: /project-guides/website-development/professional-services/requirements
- Browse /project-guides; the HTML /sitemap links to 30 inventory pages (100 individual URLs each).
- The ten individually edited pages in the published map and the library index are included in /sitemap.xml. Other worksheets deliberately have noindex,follow until reviewed. Hubs and inventory pagination are also noindex.
- Before publishing a worksheet, review actual search intent, service relevance, accuracy, and original practical guidance, then add at least two substantive paragraphs specific to that exact topic/context/artifact in config/patrozen-project-guides.php under published. Avoid near-duplicate content, fictitious clients, locations, or guaranteed results. Clear Laravel config and route caches after deploying.
- Do not submit the paginated HTML inventory as an XML sitemap. Google recommends sitemap URLs that are canonical and intended for indexing.
- No database migration is needed. Run php artisan test --filter=ProjectGuideLibraryTest.
