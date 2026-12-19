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
<link rel="stylesheet" href="{{ asset('css/public-seo.css') }}">
<link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2"><script defer src="{{ asset('js/site-resilience.js') }}?v=2"></script>
<link rel="stylesheet" href="{{ asset('css/blog.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/patrozen-light.css') }}?v=1">
</head>
<body class="patrozen-public">
<header class="site-header">
  <nav class="wrap nav" aria-label="Primary">
    <a class="brand" href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen" width="140" height="42"></a>
    <div class="nav-links">
      <a href="{{ route('services.index') }}">Services</a>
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
  <section class="intro {{ $heroImage ? 'intro-visual' : '' }}">
    <div class="intro-copy"><h1>{{ $title }}</h1>
    <p>{{ $description }}</p>
    @if($price)<p class="price">Starting from {{ $price }}</p>@endif
    @unless($contactForm)
      <a class="button" href="{{ route('contact') }}">Discuss your requirements</a>
    @endunless
    </div>
    @if($heroImage)<figure class="hero-figure"><img src="{{ $heroImage }}" alt="{{ $heroAlt }}" width="1200" height="800" fetchpriority="high" decoding="async"></figure>@endif
  </section>
  @isset($blogListing)
  <section class="section blog-tools">
    <form method="GET" action="{{ url()->current() }}" class="blog-search"><label for="blog-query">Search articles</label><input id="blog-query" name="q" value="{{ $blogQuery }}" maxlength="150" placeholder="Search resources"><button class="button">Search</button></form>
    <nav class="blog-chips" aria-label="Article categories"><a href="{{ route('blog.index') }}">All articles</a>@foreach($blogCategories as $category)<a href="{{ route('blog.category',$category->category_slug) }}">{{ $category->category }}</a>@endforeach @foreach($blogTags as $tag)<a href="{{ route('blog.tag',$tag) }}">{{ \Illuminate\Support\Str::headline($tag) }}</a>@endforeach</nav>
  </section>
  @if($blogPosts)
  <div class="blog-grid">@foreach($blogPosts as $post)
  <article class="blog-card">@if($post->featured_image)<a href="{{ route('blog.show',$post->slug) }}"><img src="{{ asset($post->featured_image) }}" alt="{{ $post->image_alt }}" loading="lazy" decoding="async" width="600" height="360"></a>@endif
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
      <ul class="list">@foreach($items as $item)<li>{{ $item }}</li>@endforeach</ul>
    </section>
    @endif
  @endforeach
  @if($guide)
  <nav class="guide-toc" aria-label="On this page">
    <h2>On this page</h2>
    <ul>
    @foreach($guide['sections'] as $index => $chapter)
      <li><a href="#guide-{{ $index }}">{{ $chapter['title'] }}</a></li>
    @endforeach
    </ul>
  </nav>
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
  </article>
  @endif
  @if($contactForm)
  <section class="section">
    <h2>Request a callback</h2>
    @if(session('success'))<p role="status">{{ session('success') }}</p>@endif
    <form method="POST" action="{{ route('instant-contact.store') }}" class="contact-form">
      @csrf
      <label for="name">Name</label><input id="name" name="name" autocomplete="name" maxlength="100" value="{{ old('name') }}" required>
      @error('name')<p role="alert">{{ $message }}</p>@enderror
      <label for="phone">Phone number</label><input id="phone" type="tel" name="phone" autocomplete="tel" maxlength="20" value="{{ old('phone') }}" required>
      @error('phone')<p role="alert">{{ $message }}</p>@enderror
      <label for="email">Email (optional)</label><input id="email" type="email" name="email" autocomplete="email" maxlength="150" value="{{ old('email') }}">
      @error('email')<p role="alert">{{ $message }}</p>@enderror
      <label for="service">Service or requirement</label><input id="service" name="service" maxlength="180" value="{{ old('service') }}" required>
      @error('service')<p role="alert">{{ $message }}</p>@enderror
      <p class="contact-privacy">We use your details to respond to your request. See our <a href="{{ route('privacy') }}">privacy policy</a>.</p><button type="submit" class="button">Request a callback</button>
    </form>
  </section>
  @endif
  @if(count($links))
  <section class="section">
    <h2>Explore further</h2>
    <div class="link-list">
    @foreach($links as $link)
      <article>
        <h3><a href="{{ $link['url'] }}">{{ $link['title'] }}</a></h3>
        @if(!empty($link['description']))<p>{{ $link['description'] }}</p>@endif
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
  <span>© {{ now()->year }} Patrozen</span>
  <nav aria-label="Footer"><a href="{{ route('services.index') }}">Services</a><a href="{{ route('pricing') }}">Pricing</a><a href="{{ route('faq') }}">FAQs</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('sitemap') }}">Sitemap</a><a href="{{ route('privacy') }}">Privacy</a><a href="{{ route('terms') }}">Terms</a><a href="{{ route('cookies') }}">Cookies</a><a href="{{ route('refund') }}">Refunds</a><a href="{{ route('delivery') }}">Delivery</a><a href="{{ route('payment') }}">Payments</a></nav>
</footer>
</body>
</html>
