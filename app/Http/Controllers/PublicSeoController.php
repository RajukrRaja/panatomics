<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Str;

class PublicSeoController extends Controller
{
    private const NOINDEX = ['careers', 'portfolio', 'testimonials', 'privacy-policy', 'terms-and-conditions', 'cookie-policy', 'refund-policy', 'delivery-policy', 'payment-policy', 'case-studies', 'team'];

    private function catalog(): array
    {
        $catalog = config('patrozen-seo.services');
        // The admin catalog overrides matching editorial entries; inactive or deleted services stay hidden.
        foreach (Service::withTrashed()->with('category')->orderBy('sort_order')->get() as $service) {
            $slug = $service->slug;
            if (!$service->is_active || $service->trashed()) {
                unset($catalog[$slug]);
                continue;
            }
            $default = $catalog[$slug] ?? [];
            $catalog[$slug] = [
                'title' => $service->name,
                'group' => $default['group'] ?? 'development',
                'category' => $service->category?->is_active ? $service->category->slug : null,
                'description' => trim(strip_tags($service->description ?: $service->tagline ?: '')) ?: ($default['description'] ?? 'Discuss your requirements, scope and expected deliverables with Patrozen.'),
                'items' => $service->deliverables ?: ($default['items'] ?? $service->highlights ?? []),
                'technologies' => $service->technologies ?? [],
                'price' => $service->starting_price,
                'currency' => $service->currency,
                'meta_title' => $service->meta_title,
                'meta_description' => $service->meta_description,
                'noindex' => empty($default) && blank($service->description) && blank($service->deliverables),
                'updated' => $service->updated_at?->toAtomString(),
            ];
        }
        return $catalog;
    }

    private function editorialGuide(string $key): ?array
    {
        // Detail guides are pre-authored local JSON, not generated per request.
        if (!preg_match('/^[a-z0-9-]+$/', $key)) {
            return null;
        }
        $path = resource_path('seo-guides/' . $key . '.json');
        if (!is_file($path)) {
            return null;
        }
        return json_decode(file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
    }

    private function renderPage(string $title, string $description, string $canonical, array $options = [])
    {
        $guide = $options['guide'] ?? null;
        $group = $guide['group'] ?? ($options['imageGroup'] ?? null);
        $imageDescriptions = [
            'development' => 'A software development workspace with laptops and application interfaces',
            'automation' => 'Two professionals reviewing a digital business workflow and process notes',
            'commerce' => 'An ecommerce workspace showing an online product catalogue and packaged goods',
            'marketing' => 'A marketing analyst reviewing search performance and campaign planning notes',
        ];
        $heroImage = isset($imageDescriptions[$group]) ? asset('images/seo/' . $group . '.webp') : null;
        return view('public.seo-page', array_merge([
            'guide' => $guide,
            'heroImage' => $heroImage,
            'heroAlt' => $imageDescriptions[$group] ?? '',
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'metaTitle' => $title . ' | Patrozen',
            'metaDescription' => Str::limit($description, 155, ''),
            'sections' => [],
            'links' => [],
            'noindex' => false,
            'schema' => null,
            'price' => null,
            'contactForm' => false,
        ], $options));
    }

    private function links(array $entries, string $route): array
    {
        return collect($entries)->map(fn ($entry, $slug) => [
            'title' => $entry['title'] ?? $entry[0],
            'description' => $entry['description'] ?? $entry[1],
            'url' => route($route, $slug),
            'price' => isset($entry['price']) ? ($entry['currency'] . ' ' . number_format((float) $entry['price'])) : null,
        ])->values()->all();
    }

    public function services()
    {
        return $this->renderPage('Services & Solutions', 'Explore web development, ecommerce, business automation and digital marketing services for your business.', route('services.index'), [
            'imageGroup' => 'development',
            'links' => $this->links($this->catalog(), 'services.show'),
        ]);
    }

    public function service(string $slug)
    {
        $catalog = $this->catalog();
        abort_unless(isset($catalog[$slug]), 404);
        $entry = $catalog[$slug];
        $related = array_filter($catalog, fn ($item, $key) => $key !== $slug && $item['group'] === $entry['group'], ARRAY_FILTER_USE_BOTH);
        $canonical = route('services.show', $slug);
        $group = config('patrozen-seo.groups.' . $entry['group']);
        return $this->renderPage($entry['title'], $entry['description'], $canonical, [
            'guide' => array_key_exists($slug, config('patrozen-seo.services')) ? $this->editorialGuide($slug) : null,
            'imageGroup' => $entry['group'],
            'metaTitle' => ($entry['meta_title'] ?? null) ?: ($entry['title'] . ' | Patrozen'),
            'metaDescription' => ($entry['meta_description'] ?? null) ?: Str::limit($entry['description'], 155, ''),
            'noindex' => $entry['noindex'] ?? false,
            'sections' => array_filter([
                'What we can help with' => $entry['items'],
                'Technologies' => $entry['technologies'] ?? [],
                'Working together' => ['Share your current requirements and intended outcome.', 'Agree the scope, delivery milestones and acceptance criteria before work begins.'],
            ]),
            'links' => array_slice($this->links($related, 'services.show'), 0, 6),
            'price' => isset($entry['price']) ? $entry['currency'] . ' ' . number_format((float) $entry['price']) : null,
            'schema' => ['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $entry['title'], 'description' => $entry['description'], 'url' => $canonical, 'provider' => ['@type' => 'Organization', 'name' => 'Patrozen', 'url' => route('home')]],
            'parent' => ['title' => 'Services', 'url' => route('services.index')],
        ]);
    }

    private function categoryCatalog(): array
    {
        $groups = config('patrozen-seo.groups');
        foreach (ServiceCategory::withTrashed()->get() as $category) {
            if (!$category->is_active || $category->trashed()) {
                unset($groups[$category->slug]);
                continue;
            }
            $groups[$category->slug] = [$category->name, strip_tags($category->description ?: 'Explore available services in this category.')];
        }
        return $groups;
    }

    public function categories()
    {
        return $this->renderPage('Service Categories', 'Explore services by area of expertise and find the right fit for your project.', route('service-categories.index'), [
            'imageGroup' => 'automation',
            'links' => $this->links($this->categoryCatalog(), 'service-categories.show'),
        ]);
    }

    public function byCategory(string $slug)
    {
        $groups = $this->categoryCatalog();
        abort_unless(isset($groups[$slug]), 404);
        $entries = array_filter($this->catalog(), fn ($item) => $item['group'] === $slug || ($item['category'] ?? null) === $slug);
        return $this->renderPage($groups[$slug][0], $groups[$slug][1], route('service-categories.show', $slug), [
            'guide' => $this->editorialGuide($slug),
            'links' => $this->links($entries, 'services.show'),
            'noindex' => empty($entries),
            'parent' => ['title' => 'Service categories', 'url' => route('service-categories.index')],
        ]);
    }

    public function industries()
    {
        return $this->renderPage('Industry Solutions', 'Explore practical digital solutions for different business environments.', route('industries.index'), [
            'imageGroup' => 'commerce',
            'links' => $this->links(config('patrozen-seo.industries'), 'industries.show'),
        ]);
    }

    public function industry(string $slug)
    {
        $entry = config('patrozen-seo.industries')[$slug] ?? null;
        abort_unless($entry, 404);
        $services = array_intersect_key($this->catalog(), array_flip(array_slice($entry, 2)));
        return $this->renderPage($entry[0], $entry[1], route('industries.show', $slug), [
            'guide' => $this->editorialGuide($slug),
            'links' => $this->links($services, 'services.show'),
            'parent' => ['title' => 'Industries', 'url' => route('industries.index')],
        ]);
    }

    public function blog()
    {
        return $this->renderPage('Blog & Resources', 'Practical guides for better workflows, website launches and organic search visibility.', route('blog.index'), [
            'imageGroup' => 'marketing',
            'links' => $this->links(config('patrozen-seo.blogs'), 'blog.show'),
        ]);
    }

    public function article(string $slug)
    {
        $entry = config('patrozen-seo.blogs')[$slug] ?? null;
        abort_unless($entry, 404);
        return $this->renderPage($entry[0], $entry[1], route('blog.show', $slug), [
            'guide' => $this->editorialGuide($slug),
            'sections' => ['Practical steps' => explode('|', $entry[2])],
            'parent' => ['title' => 'Blog', 'url' => route('blog.index')],
        ]);
    }

    public function blogCategory(string $category)
    {
        $group = config('patrozen-seo.groups')[$category] ?? null;
        abort_unless($group, 404);
        $articles = array_filter(config('patrozen-seo.blogs'), fn ($entry) => $entry[3] === $category);
        abort_if(empty($articles), 404);
        return $this->renderPage($group[0] . ' Resources', $group[1], route('blog.category', $category), [
            'links' => $this->links($articles, 'blog.show'), 'noindex' => true,
        ]);
    }

    public function blogTag(string $tag)
    {
        $group = config('patrozen-seo.groups')[$tag] ?? null;
        abort_unless($group, 404);
        return redirect()->route('blog.category', $tag, 301);
    }

    public function unavailable(string $slug)
    {
        abort(404);
    }

    public function page()
    {
        $slug = request()->path();
        $entry = config('patrozen-seo.pages')[$slug] ?? null;
        abort_unless($entry, 404);
        $options = [
            'sections' => ['' => explode('|', $entry[2])],
            'noindex' => in_array($slug, self::NOINDEX, true),
            'contactForm' => $slug === 'contact',
            'imageGroup' => in_array($slug, self::NOINDEX, true) ? null : 'development',
        ];
        if ($slug === 'pricing') {
            $options['links'] = $this->links($this->catalog(), 'services.show');
        }
        return $this->renderPage($entry[0], $entry[1], url('/' . $slug), $options);
    }

    private function sitemapLinks(): array
    {
        $links = [['title' => 'Home', 'url' => route('home')]];
        foreach (['services.index', 'service-categories.index', 'industries.index', 'blog.index'] as $name) {
            $links[] = ['title' => Str::headline(str_replace('.index', '', $name)), 'url' => route($name)];
        }
        foreach (config('patrozen-seo.pages') as $slug => $entry) {
            if (!in_array($slug, self::NOINDEX, true)) {
                $links[] = ['title' => $entry[0], 'url' => url('/' . $slug)];
            }
        }
        $catalog = $this->catalog();
        foreach ($catalog as $slug => $item) {
            if (!($item['noindex'] ?? false)) {
                $links[] = ['title' => $item['title'], 'url' => route('services.show', $slug), 'updated' => $item['updated'] ?? null];
            }
        }
        foreach ($this->categoryCatalog() as $slug => $group) {
            if (collect($catalog)->contains(fn ($item) => $item['group'] === $slug || ($item['category'] ?? null) === $slug)) {
                $links[] = ['title' => $group[0], 'url' => route('service-categories.show', $slug)];
            }
        }
        return array_merge($links, $this->links(config('patrozen-seo.industries'), 'industries.show'), $this->links(config('patrozen-seo.blogs'), 'blog.show'));
    }

    public function sitemap()
    {
        return $this->renderPage('Website Sitemap', 'Find public pages and resources across the Patrozen website.', route('sitemap'), ['links' => $this->sitemapLinks()]);
    }

    public function xmlSitemap()
    {
        return response()->view('public.sitemap-xml', ['links' => $this->sitemapLinks()])->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
