# Landing expansion and SEO audit — 19 Dec 2026

## Observed production before deployment
- Homepage, /services, /services/technical-seo, /about, /blog, /industries, /service-categories and HTML /sitemap returned HTTP 200 when checked.
- /robots.txt returned HTTP 200 and referenced https://patrozen.com/sitemap.xml.
- /sitemap.xml returned HTTP 500 while HTML /sitemap worked. The exact production exception was not available. The fix returns escaped XML directly rather than using the Blade XML template, and deduplicates canonical links. It must be tested on the deployed host.
- Private account, dashboard, admin, portal, invoice, verification and POST-only enquiry/chat paths are excluded from crawling. Robots.txt does not provide access control; authentication remains essential.

## Search intent and original content
Search results reviewed:
- https://www.connecttoindia.com/custom-web-development
- https://www.adelsocial.com/web-development-services/
- https://www.acsius.com/
Observed useful patterns: service-specific deliverables, technology stack, pricing context, FAQs and a direct consultation path. No competitor prices, testimonials, text or client logos were reused. Query patterns are qualitative, not verified search volumes.

| Intent cluster | Canonical destination | Supporting homepage section |
|---|---|---|
| Website development, responsive business website, website redesign | /services/website-development | Website design, accessibility and launch |
| Mobile app development, Android and iOS application planning | /services/mobile-app-development | Mobile product |
| Shopify store development, ecommerce website | /services/shopify-development | Commerce platform selection |
| WordPress website development, CMS | /services/wordpress-development | Commerce / directory |
| Laravel development, custom web application | /services/laravel-development | Laravel engineering |
| Custom software, secure workflows, business portals | /services/custom-software-development | Data governance |
| CRM software development, lead capture | /services/crm-solutions | CRM pipelines and example workflow |
| Workflow automation, API integration | /services/workflow-automation | API connections |
| AI integration, business AI assistant | /services/ai-integration | AI assistants |
| SEO services, organic search visibility | /services/seo-services | Search strategy |
| Technical SEO, sitemap, canonical, indexing | /services/technical-seo | SEO foundation |
| Local SEO, local search business discovery | /services/local-seo | Local discovery |
| Ecommerce SEO, product and collection optimization | /services/ecommerce-seo | Store search |
| Content marketing, SEO content strategy | /services/content-marketing | Content system |
| Digital marketing, conversion measurement | /services/digital-marketing | Campaign measurement |
| Website maintenance, website migration | /services/website-maintenance | Maintenance and hosting |
| Project pricing / quote | /pricing and /contact | Project planner and contact form |

The 23 added sections remain in server-rendered HTML. Interactive modules enhance real user tasks, not fake live data: project brief uses published starting prices only, service directory filters locally, CRM example is illustrative, and launch checklist is self-assessment. No keyword stuffing or fabricated results.

## Deployment QA
1. Pull in /home/patrozen/htdocs/patrozen.com and rebuild Laravel caches as the site user.
2. Verify homepage, service pages, /robots.txt and /sitemap.xml return 200; sitemap must have application/xml and parse as XML. Inspect canonical URL host and count entries.
3. In Search Console, submit sitemap.xml and use URL Inspection for important pages; monitor coverage, crawl status and qualified enquiries. Indexing/rankings cannot be guaranteed.
4. Check planner, directory, workflow demo, checklist, marquee, mobile layout and enquiry submission with test consent.
