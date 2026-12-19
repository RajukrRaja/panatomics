<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $metaTitle }}</title>
<meta name="description" content="{{ $metaDescription }}">
<meta name="robots" content="{{ $noindex ? 'noindex,follow' : 'index,follow,max-image-preview:large' }}">
<link rel="canonical" href="{{ $canonical }}">
<link rel="icon" href="{{ asset('favicon.ico') }}">
<meta property="og:title" content="{{ $metaTitle }}">
<meta property="og:description" content="{{ $metaDescription }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:type" content="{{ isset($blogArticle) ? 'article' : 'website' }}">
<meta property="og:site_name" content="Patrozen">
@if($heroImage)
<meta property="og:image" content="{{ $heroImage }}">
<meta property="og:image:alt" content="{{ $heroAlt }}">
<meta name="twitter:image" content="{{ $heroImage }}">
<meta name="twitter:card" content="summary_large_image">
@else
<meta name="twitter:card" content="summary">
@endif
<meta name="twitter:title" content="{{ $metaTitle }}">
<meta name="twitter:description" content="{{ $metaDescription }}">
@if($schema)
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
@endif
@unless($noindex)
@php
$breadcrumbItems = [['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>route('home')]];
if(isset($parent)) $breadcrumbItems[] = ['@type'=>'ListItem','position'=>count($breadcrumbItems)+1,'name'=>$parent['title'],'item'=>$parent['url']];
$breadcrumbItems[] = ['@type'=>'ListItem','position'=>count($breadcrumbItems)+1,'name'=>$title,'item'=>$canonical];
@endphp
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$breadcrumbItems], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) !!}</script>
@endunless
<link rel="stylesheet" href="{{ asset('css/public-seo.css') }}">
<link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2"><script defer src="{{ asset('js/site-resilience.js') }}?v=2"></script>
<link rel="stylesheet" href="{{ asset('css/blog.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/agency-public.css') }}?v=20261219-6">
</head>
<body class="patrozen-public pz-page{{ request()->routeIs('services.show') ? ' pz-service-detail' : '' }}">
<header class="site-header"><div class="pz-top"><div class="wrap"><span>Patrozen · Software, commerce and growth</span><a href="{{ route('login') }}">Client login</a></div></div>
  <nav class="wrap nav" aria-label="Primary">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="140" height="42"></a>
    <div class="nav-links">
      <a href="{{ route('home') }}">Home</a><a href="{{ route('services.index') }}">Services</a><a href="{{ route('portfolio') }}">Our work</a>
      <a href="{{ route('industries.index') }}">Industries</a>
      <a href="{{ route('blog.index') }}">Resources</a>
      <a href="{{ route('about') }}">About</a>
      <a href="{{ route('contact') }}" class="button">Contact us</a>
    </div>
  </nav>
</header>
<main class="wrap">
  <nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="{{ route('home') }}">Home</a>
    @isset($parent)
      <span aria-hidden="true">/</span><a href="{{ $parent['url'] }}">{{ $parent['title'] }}</a>
    @endisset
    <span aria-hidden="true">/</span><span aria-current="page">{{ $title }}</span>
  </nav>
  <section class="intro {{ request()->routeIs('services.index', 'contact', 'portfolio', 'testimonials') ? 'pz-banner pz-motion-scene' : ($heroImage ? 'intro-visual' : '') }}">
    @if(request()->routeIs('services.index','contact','portfolio','testimonials'))<canvas class="pz-motion-canvas" data-pz-canvas aria-hidden="true"></canvas>@endif
    <div class="intro-copy"><h1>{{ $title }}</h1>
    <p>{{ $heroSummary ?? $description }}</p>
    @if($price)<p class="price">Starting from {{ $price }}</p>@endif
    @unless($contactForm)
      <a class="button" href="{{ route('contact') }}">Discuss your requirements</a>
    @else
      <a class="button" href="#project-enquiry">Send an enquiry</a>
    @endunless
    </div>
    @if(request()->routeIs('services.index','contact','portfolio','testimonials'))<div class="pz-page-motion-control"><button type="button" data-pz-motion-toggle hidden aria-pressed="false">Pause animations</button></div>@endif
    @if($heroImage)<figure class="hero-figure"><img src="{{ $heroImage }}" alt="{{ $heroAlt }}" width="1200" height="800" fetchpriority="high" decoding="async"></figure>@endif
  </section>
  @if($contactForm)<div class="pz-contact-options"><a href="#project-enquiry"><strong>Project quotation</strong><span>Share your requirements with our team.</span></a><a href="{{ route('services.index') }}"><strong>Explore our expertise</strong><span>Find the right solution for your business.</span></a><a href="{{ route('login') }}"><strong>Existing clients</strong><span>Access your client workspace.</span></a></div>@endif
  @if(request()->routeIs('services.index'))
  <section class="section pz-catalog-overview"><h2>Discover the right service</h2><div class="pz-catalog-grid pz-catalog-editorial">
    @foreach(['development'=>['Web & software engineering','Websites, mobile apps and custom software.'],'commerce'=>['Ecommerce','Shopify, online stores and product experiences.'],'automation'=>['Automation & AI','CRM, connected workflows and integrations.'],'marketing'=>['Digital growth','SEO, content and customer acquisition.']] as $key=>$category)
      <a href="{{ route('service-categories.show',$key) }}"><img src="{{ asset('images/seo/'.$key.'.webp') }}" alt="" width="1200" height="800" loading="lazy" decoding="async"><div><h3>{{ $category[0] }}</h3><p>{{ $category[1] }}</p><strong>Explore services</strong></div></a>
    @endforeach
  </div></section>
  @elseif(request()->routeIs('portfolio'))
  <section class="section pz-catalog-overview"><h2>Project types we can help you build</h2><p>These are illustrative solution categories, not published client case studies.</p><div class="pz-catalog-grid pz-catalog-editorial">
    @foreach(['development'=>['Custom web applications','Planning, dashboards, portals and integrations.','custom-software-development'],'commerce'=>['Online stores','Product discovery, checkout and order workflows.','ecommerce-development'],'automation'=>['Business systems','CRM, lead management and workflow automation.','crm-solutions'],'marketing'=>['Digital growth projects','Search visibility, useful content and measurement.','seo-services']] as $key=>$project)
      <a href="{{ route('services.show',$project[2]) }}"><img src="{{ asset('images/seo/'.$key.'.webp') }}" alt="" width="1200" height="800" loading="lazy" decoding="async"><div><h3>{{ $project[0] }}</h3><p>{{ $project[1] }}</p><strong>View service details</strong></div></a>
    @endforeach
  </div></section>
  @endif
  @isset($blogListing)
  <section class="section blog-tools">
    <form method="GET" action="{{ url()->current() }}" class="blog-search"><label for="blog-query">Search articles</label><input id="blog-query" name="q" value="{{ $blogQuery }}" maxlength="150" placeholder="Search resources"><button class="button">Search</button></form>
    <nav class="blog-chips" aria-label="Article categories"><a href="{{ route('blog.index') }}">All articles</a>@foreach($blogCategories as $category)<a href="{{ route('blog.category',$category->category_slug) }}">{{ $category->category }}</a>@endforeach @foreach($blogTags as $tag)<a href="{{ route('blog.tag',$tag) }}">{{ \Illuminate\Support\Str::headline($tag) }}</a>@endforeach</nav>
  </section>
  @if($blogPosts)
  <div class="blog-grid pz-publication-list">@foreach($blogPosts as $post)
  <article class="pz-blog-entry{{ $post->featured_image ? ' has-image' : '' }}">@if($post->featured_image)<a href="{{ route('blog.show',$post->slug) }}"><img src="{{ asset($post->featured_image) }}" alt="{{ $post->image_alt }}" loading="lazy" decoding="async" width="600" height="360"></a>@endif
  <div><p class="blog-meta">{{ $post->category }} · {{ $post->published_at->format('d M Y') }}</p><h2><a href="{{ route('blog.show',$post->slug) }}">{{ $post->title }}</a></h2><p>{{ $post->excerpt }}</p></div></article>
  @endforeach</div>
  @if($blogPosts->hasPages())<nav class="blog-chips" aria-label="Pagination">@if($blogPosts->previousPageUrl())<a href="{{ $blogPosts->previousPageUrl() }}">Previous page</a>@endif <span>Page {{ $blogPosts->currentPage() }} of {{ $blogPosts->lastPage() }}</span> @if($blogPosts->nextPageUrl())<a href="{{ $blogPosts->nextPageUrl() }}">Next page</a>@endif</nav>@endif
  @if($blogPosts->isEmpty() && empty($links))<p>No articles found.</p>@endif
  @endif
  @endisset
  @isset($blogArticle)
  <nav class="blog-chips" aria-label="Article topics"><a href="{{ route('blog.category',$blogArticle->category_slug) }}">{{ $blogArticle->category }}</a>@foreach($blogArticle->tags??[] as $tag)<a href="{{ route('blog.tag',$tag) }}">{{ \Illuminate\Support\Str::headline($tag) }}</a>@endforeach <span>{{ $blogArticle->published_at->format('d M Y') }}</span></nav>
  <article class="long-guide blog-content">{!! $blogHtml !!}</article>
  @endisset
  @foreach($sections as $heading => $items)
    @if(count($items))
    <section class="section">
      @if($heading)<h2>{{ $heading }}</h2>@endif
      @if(request()->routeIs('services.show') && $heading === 'Technologies')
        @php $technologies = collect($items)->filter(fn ($item) => is_string($item) && trim($item) !== '')->map(fn ($item) => trim($item))->unique(fn ($item) => \Illuminate\Support\Str::lower($item))->values(); @endphp
        <ul class="pz-technology-list">@foreach($technologies->take(15) as $item)<li>{{ $item }}</li>@endforeach</ul>
        @if($technologies->count() > 15)<details class="pz-more-technology"><summary>View all {{ $technologies->count() }} technologies</summary><ul class="pz-technology-list">@foreach($technologies->slice(15) as $item)<li>{{ $item }}</li>@endforeach</ul></details>@endif
      @else
        <ul class="list{{ request()->routeIs('services.show') && $heading === 'What we can help with' ? ' pz-deliverable-list' : '' }}">@foreach($items as $item)<li>{{ $item }}</li>@endforeach</ul>
      @endif
    </section>
    @endif
  @endforeach
  @if(!empty($serviceDetail))
  <section class="section pz-service-overview"><h2>Service overview</h2><p>{{ $serviceDetail }}</p><a class="button" href="{{ route('contact') }}">Discuss your project</a></section>
  @endif
  @if($guide)

  <section class="section guide-flow">
    <h2>How the work connects</h2>
    <p class="guide-scenario">{{ $guide['scenario'] }}</p>
    <ol class="process-map">
      @foreach($guide['flow'] as $step)
      <li>
        <h3>{{ $step['name'] }}</h3>
        <p>{{ ucfirst($step['action']) }}.</p>
        <span class="flow-result">Output: {{ $step['output'] }}</span>
      </li>
      @endforeach
    </ol>
  </section>
  <div class="pz-guide-layout">
  <nav class="guide-toc" aria-label="On this page">
    <h2>On this page</h2>
    <ul>
    @foreach($guide['sections'] as $index => $chapter)
      <li><a href="#guide-{{ $index }}">{{ $chapter['title'] }}</a></li>
    @endforeach
    </ul>
  </nav>
  <article class="long-guide" aria-label="{{ $title }} detailed guide">
    @foreach($guide['sections'] as $index => $chapter)
    <section class="guide-section" id="guide-{{ $index }}">
      <h2>{{ $chapter['title'] }}</h2>
      @foreach($chapter['paragraphs'] as $paragraph)
        @if($chapter['title'] === 'Frequently asked questions' && str_contains($paragraph, '?'))
          @php
            [$question, $answer] = explode('?', $paragraph, 2);
          @endphp
          <details class="guide-faq"><summary>{{ $question }}?</summary><p>{{ trim($answer) }}</p></details>
        @else
          <p>{{ $paragraph }}</p>
        @endif
      @endforeach
    </section>
    @endforeach
  </article></div>
  @endif
  @if($contactForm)
  <section class="section contact-layout" id="project-enquiry">
    <aside class="contact-aside"><p class="pz-kicker">Start here</p><h2>Let's discuss your idea.</h2><p>Whether you need a new digital product, improvements to an existing website or help connecting your tools, tell us what matters to your business.</p><h3>What happens next?</h3><ul class="list"><li>We review your requirements.</li><li>We discuss scope, priorities and timeline.</li><li>We prepare a proposal for your review.</li></ul><p><a href="{{ route('services.index') }}">Explore our services</a> · <a href="{{ route('faq') }}">Read FAQs</a></p></aside>
    @include('public.partials.project-enquiry', ['quoteTitle'=>'Send us your requirements'])
  </section>
  @endif
  @if(count($links))
  <section class="section">
    <h2>{{ request()->routeIs('services.index') ? 'Explore our services' : 'Explore further' }}</h2>
    @if(request()->routeIs('services.index'))<div class="pz-filter" data-pz-filter="service-directory" hidden aria-label="Filter services"><button type="button" data-value="all" aria-pressed="true">All</button>@foreach(['development'=>'Development','commerce'=>'Ecommerce','automation'=>'Automation & AI','marketing'=>'Marketing'] as $group=>$label)<button type="button" data-value="{{ $group }}" aria-pressed="false">{{ $label }}</button>@endforeach</div>@endif
    <div class="link-list pz-directory" id="service-directory">
    @foreach($links as $link)
      <article data-pz-category="{{ $link['group'] ?? 'other' }}">
        <h3><a href="{{ $link['url'] }}">{{ $link['title'] }}</a></h3>
        @if(!empty($link['description']))<p>{{ request()->routeIs('services.show','services.index') ? \Illuminate\Support\Str::limit($link['description'], 170, '…') : $link['description'] }}</p>@endif
        @if(!empty($link['price']))<p class="price">From {{ $link['price'] }}</p>@endif
      </article>
    @endforeach
    </div>
  </section>
  @endif
  <section class="final-cta">
    <h2>Have a project in mind?</h2>
    <a class="button" href="{{ route('contact') }}">Talk to Patrozen</a>
  </section>
</main>
<footer class="wrap footer">
  <div><a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="140" height="42"></a><p>Technology for ambitious businesses.</p><span>© {{ now()->year }} Patrozen</span></div>
  <nav aria-label="Footer"><a href="{{ route('portfolio') }}">Portfolio</a><a href="{{ route('blog.index') }}">Blog</a><a href="{{ route('about') }}">About</a><a href="{{ route('services.index') }}">Services</a><a href="{{ route('pricing') }}">Pricing</a><a href="{{ route('faq') }}">FAQs</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('sitemap') }}">Sitemap</a><a href="{{ route('privacy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a><a href="{{ route('cookies') }}">Cookies</a><a href="{{ route('refund') }}">Refunds</a><a href="{{ route('delivery') }}">Delivery</a><a href="{{ route('payment') }}">Payments</a></nav>
</footer>
<script defer src="{{ asset('js/agency-public.js') }}?v=20261219-4"></script>
</body>
</html>
